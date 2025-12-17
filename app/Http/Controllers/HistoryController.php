<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $transaksi = Transaksi::with(['detailTransaksi.produk', 'pengiriman', 'pembayaran'])
            ->where('id_user', Auth::id())
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(10);

        return view('pembeli.histori.index', compact('transaksi'));
    }

    public function detail($transaksiId)
    {
        $transaksi = Transaksi::with(['detailTransaksi.produk', 'pengiriman', 'pembayaran'])
            ->where('id', $transaksiId)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $whatsappNumber = config('shop.whatsapp');
        $whatsappMessage = "Halo, saya ingin menanyakan status pesanan {$transaksi->merchant_ref}";
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($whatsappMessage);

        return view('pembeli.histori.detail', compact('transaksi', 'whatsappUrl'));
    }

    public function confirmReceipt(Request $request, $transaksiId)
    {
        try {
            $transaksi = Transaksi::with(['pengiriman'])
                ->where('id', $transaksiId)
                ->where('id_user', Auth::id())
                ->firstOrFail();

            // Validasi: hanya bisa konfirmasi jika status transaksi adalah 'dikirim'
            if ($transaksi->status !== 'dikirim') {
                return redirect()->back()->with('error', 'Pesanan hanya dapat dikonfirmasi jika sudah dalam status dikirim.');
            }

            // Update status transaksi menjadi 'selesai'
            $transaksi->update(['status' => 'selesai']);

            // Update status pengiriman menjadi 'diterima'
            if ($transaksi->pengiriman) {
                $transaksi->pengiriman->update(['status' => 'diterima']);
            }

            // Send completion notification
            try {
                $this->notificationService->sendCompletionNotification($transaksi);
            } catch (\Exception $e) {
                \Log::warning('Failed to send completion notification: ' . $e->getMessage());
            }

            return redirect()->route('frontend.history.detail', $transaksiId)
                ->with('success', 'Pesanan berhasil dikonfirmasi. Terima kasih telah berbelanja di toko kami!');

        } catch (\Exception $e) {
            \Log::error('Error confirming receipt: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengkonfirmasi pesanan.');
        }
    }

    /**
     * Cancel order by buyer (only for pending status)
     */
    public function cancelOrder(Request $request, $transaksiId)
    {
        try {
            $transaksi = Transaksi::with(['pembayaran', 'pengiriman', 'detailTransaksi.produk'])
                ->where('id', $transaksiId)
                ->where('id_user', Auth::id())
                ->firstOrFail();

            // Validate: only pending orders can be cancelled by buyer
            if ($transaksi->status !== 'pending') {
                return redirect()->back()->with('error', 'Hanya pesanan dengan status menunggu pembayaran yang dapat dibatalkan.');
            }

            DB::beginTransaction();

            // Update transaction status
            $transaksi->update(['status' => 'batal']);

            // Update payment status
            if ($transaksi->pembayaran) {
                $transaksi->pembayaran->update(['status' => 'canceled']);
            }

            // Update shipping status
            if ($transaksi->pengiriman) {
                $transaksi->pengiriman->update(['status' => 'dibatalkan']);
            }

            // Return stock
            foreach ($transaksi->detailTransaksi as $detail) {
                if ($detail->produk) {
                    $detail->produk->increment('stok', $detail->jumlah);
                    
                    \Log::info('Stock restored due to buyer cancellation', [
                        'order_id' => $transaksi->id,
                        'product_id' => $detail->produk->id,
                        'quantity_restored' => $detail->jumlah
                    ]);
                }
            }

            // Add cancellation note
            $cancellationNote = "PEMBATALAN OLEH PEMBELI: " . now()->format('Y-m-d H:i:s');
            $existingNote = $transaksi->catatan ?? '';
            $transaksi->update(['catatan' => trim($existingNote . "\n" . $cancellationNote)]);

            DB::commit();

            // Send cancellation notification
            try {
                $this->notificationService->sendCancellationNotification($transaksi, 'Dibatalkan oleh pembeli', 'pembeli');
            } catch (\Exception $e) {
                \Log::warning('Failed to send cancellation notification: ' . $e->getMessage());
            }

            return redirect()->route('frontend.history.detail', $transaksiId)
                ->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error cancelling order by buyer: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan pesanan.');
        }
    }
}
