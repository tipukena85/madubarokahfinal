<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Services\TripayService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TripayCallbackController extends Controller
{
    private TripayService $tripayService;
    private NotificationService $notificationService;

    public function __construct(TripayService $tripayService, NotificationService $notificationService)
    {
        $this->tripayService = $tripayService;
        $this->notificationService = $notificationService;
    }

    /**
     * Handle callback from Tripay
     */
    public function callback(Request $request): JsonResponse
    {
        Log::info('Tripay Callback: Received', [
            'ip' => $request->ip(),
            'method' => $request->method()
        ]);

        try {
            // Validate signature
            $signature = $request->header('X-Callback-Signature');
            if (!$signature) {
                Log::warning('Tripay Callback: Missing signature');
                return $this->errorResponse('Missing signature', 400);
            }

            $jsonBody = $request->getContent();
            
            if (!$this->tripayService->verifyCallbackSignature($jsonBody, $signature)) {
                Log::warning('Tripay Callback: Invalid signature');
                return $this->errorResponse('Invalid signature', 400);
            }

            // Parse callback data
            $data = json_decode($jsonBody, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Tripay Callback: Invalid JSON');
                return $this->errorResponse('Invalid JSON', 400);
            }

            $reference = $data['reference'] ?? null;
            $merchantRef = $data['merchant_ref'] ?? null;
            $status = $data['status'] ?? null;

            Log::info('Tripay Callback: Processing', [
                'reference' => $reference,
                'merchant_ref' => $merchantRef,
                'status' => $status
            ]);

            // Find transaction
            $transaksi = $this->findTransaction($merchantRef, $reference);

            if (!$transaksi) {
                Log::error('Tripay Callback: Transaction not found', [
                    'merchant_ref' => $merchantRef,
                    'reference' => $reference
                ]);
                return $this->errorResponse('Transaction not found', 404);
            }

            // Process the callback
            $this->processCallback($transaksi, $data, $status);

            Log::info('Tripay Callback: Success', [
                'merchant_ref' => $transaksi->merchant_ref,
                'status' => $status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Callback processed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Tripay Callback: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse('Internal server error', 500);
        }
    }

    /**
     * Handle return redirect from Tripay
     */
    public function return(Request $request)
    {
        $merchantRef = $request->get('merchant_ref');
        
        if ($merchantRef) {
            $transaksi = Transaksi::where('merchant_ref', $merchantRef)->first();
            
            if ($transaksi) {
                return redirect()->route('frontend.history.detail', $transaksi->id);
            }
        }

        return redirect()->route('frontend.history.index');
    }

    /**
     * Find transaction by merchant_ref or reference
     */
    private function findTransaction(?string $merchantRef, ?string $reference): ?Transaksi
    {
        if ($merchantRef) {
            $transaksi = Transaksi::where('merchant_ref', $merchantRef)->first();
            if ($transaksi) {
                return $transaksi;
            }
        }

        if ($reference) {
            $pembayaran = Pembayaran::where('reference', $reference)->first();
            if ($pembayaran) {
                return Transaksi::find($pembayaran->id_transaksi);
            }
        }

        return null;
    }

    /**
     * Process the callback and update records
     */
    private function processCallback(Transaksi $transaksi, array $data, string $status): void
    {
        DB::transaction(function () use ($transaksi, $data, $status) {
            // Update or create payment record
            Pembayaran::updateOrCreate(
                ['id_transaksi' => $transaksi->id],
                [
                    'reference' => $data['reference'] ?? null,
                    'metode' => $data['payment_method'] ?? $data['payment_method_code'] ?? 'UNKNOWN',
                    'total_bayar' => $data['total_amount'] ?? $transaksi->total_harga,
                    'status' => $this->mapStatus($status),
                    'waktu_bayar' => $status === 'PAID' ? now() : null,
                    'payment_type' => 'tripay',
                    'callback_data' => json_encode($data)
                ]
            );

            // Update transaction based on status
            switch ($status) {
                case 'PAID':
                    $transaksi->update(['status' => 'dibayar']);
                    
                    if ($transaksi->pengiriman) {
                        $transaksi->pengiriman->update(['status' => 'diproses']);
                    }
                    
                    // Send notification for successful payment
                    try {
                        $this->notificationService->sendPaymentSuccessNotification($transaksi);
                    } catch (\Exception $e) {
                        Log::warning('Failed to send payment notification via callback: ' . $e->getMessage());
                    }
                    break;

                case 'FAILED':
                case 'EXPIRED':
                    $transaksi->update(['status' => 'batal']);
                    $this->returnStock($transaksi);
                    
                    // Send notification for failed/expired payment
                    try {
                        $reason = $status === 'EXPIRED' ? 'Pembayaran telah kedaluwarsa' : 'Pembayaran gagal';
                        $this->notificationService->sendCancellationNotification($transaksi, $reason, 'system');
                    } catch (\Exception $e) {
                        Log::warning('Failed to send cancellation notification via callback: ' . $e->getMessage());
                    }
                    break;
            }
        });
    }

    /**
     * Return stock for cancelled orders
     */
    private function returnStock(Transaksi $transaksi): void
    {
        foreach ($transaksi->detailTransaksi as $detail) {
            if ($detail->produk) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
        }
    }

    /**
     * Map Tripay status to internal status
     */
    private function mapStatus(string $tripayStatus): string
    {
        return match ($tripayStatus) {
            'PAID' => 'berhasil',
            'FAILED' => 'gagal',
            'EXPIRED' => 'expired',
            'REFUND' => 'refund',
            default => 'pending'
        };
    }

    /**
     * Return error response
     */
    private function errorResponse(string $message, int $status): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $status);
    }
}
