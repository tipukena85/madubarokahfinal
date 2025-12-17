<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private string $driver;
    private bool $enabled;

    // Fonnte config
    private ?string $fontteToken;
    private string $fontteBaseUrl = 'https://api.fonnte.com';

    // Telegram config
    private ?string $telegramBotToken;
    private ?string $telegramChatId;
    private string $telegramBaseUrl = 'https://api.telegram.org';

    public function __construct()
    {
        $this->driver = config('services.notification.driver', 'log');
        $this->enabled = config('services.notification.enabled', true);

        // Fonnte
        $this->fontteToken = config('services.fonnte.api_token');

        // Telegram
        $this->telegramBotToken = config('services.telegram.bot_token');
        $this->telegramChatId = config('services.telegram.chat_id');
    }

    /**
     * Check if notification is properly configured
     */
    public function isConfigured(): bool
    {
        if (!$this->enabled) {
            return false;
        }

        return match ($this->driver) {
            'fonnte' => !empty($this->fontteToken),
            'telegram' => !empty($this->telegramBotToken) && !empty($this->telegramChatId),
            'log' => true,
            default => false
        };
    }

    /**
     * Get current driver
     */
    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * Send message based on configured driver
     */
    public function sendMessage(string $phone, string $message): array
    {
        if (!$this->enabled) {
            Log::info('Notification disabled, skipping message', ['phone' => $phone]);
            return ['success' => true, 'message' => 'Notification disabled'];
        }

        return match ($this->driver) {
            'fonnte' => $this->sendViaFonnte($phone, $message),
            'telegram' => $this->sendViaTelegram($phone, $message),
            'log' => $this->sendViaLog($phone, $message),
            default => $this->sendViaLog($phone, $message)
        };
    }

    /**
     * Send via Fonnte WhatsApp API
     */
    private function sendViaFonnte(string $phone, string $message): array
    {
        if (empty($this->fontteToken)) {
            Log::warning('Fonnte: Not configured, falling back to log');
            return $this->sendViaLog($phone, $message);
        }

        try {
            $phone = $this->formatPhoneNumber($phone);

            $response = Http::timeout(30)
                ->withHeaders(['Authorization' => $this->fontteToken])
                ->asForm()
                ->post($this->fontteBaseUrl . '/send', [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            $data = $response->json();

            Log::info('Fonnte: Message sent', [
                'phone' => $phone,
                'status' => $response->status(),
                'response' => $data
            ]);

            if ($response->successful() && isset($data['status']) && $data['status'] === true) {
                return ['success' => true, 'message' => 'Pesan WhatsApp berhasil dikirim', 'data' => $data];
            }

            return ['success' => false, 'message' => $data['reason'] ?? 'Gagal mengirim WhatsApp', 'data' => $data];

        } catch (\Exception $e) {
            Log::error('Fonnte: Exception', ['phone' => $phone, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send via Telegram Bot API
     */
    private function sendViaTelegram(string $phone, string $message): array
    {
        if (empty($this->telegramBotToken) || empty($this->telegramChatId)) {
            Log::warning('Telegram: Not configured, falling back to log');
            return $this->sendViaLog($phone, $message);
        }

        try {
            // Format message for Telegram with phone info
            $telegramMessage = "📱 *Notifikasi untuk:* `{$phone}`\n\n{$message}";

            $response = Http::timeout(30)
                ->post("{$this->telegramBaseUrl}/bot{$this->telegramBotToken}/sendMessage", [
                    'chat_id' => $this->telegramChatId,
                    'text' => $telegramMessage,
                    'parse_mode' => 'Markdown',
                ]);

            $data = $response->json();

            Log::info('Telegram: Message sent', [
                'phone' => $phone,
                'chat_id' => $this->telegramChatId,
                'ok' => $data['ok'] ?? false
            ]);

            if ($response->successful() && ($data['ok'] ?? false)) {
                return ['success' => true, 'message' => 'Pesan Telegram berhasil dikirim', 'data' => $data];
            }

            return ['success' => false, 'message' => $data['description'] ?? 'Gagal mengirim Telegram', 'data' => $data];

        } catch (\Exception $e) {
            Log::error('Telegram: Exception', ['phone' => $phone, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send via Log (for development/testing)
     */
    private function sendViaLog(string $phone, string $message): array
    {
        Log::info('📱 NOTIFICATION [LOG MODE]', [
            'driver' => 'log',
            'to' => $phone,
            'message' => $message
        ]);

        return [
            'success' => true,
            'message' => 'Pesan dicatat di log (mode development)',
            'data' => ['driver' => 'log', 'phone' => $phone]
        ];
    }

    /**
     * Format phone number to Indonesian format
     */
    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }

    // ========================================================================
    // NOTIFICATION TEMPLATES
    // ========================================================================

    /**
     * Send checkout notification
     */
    public function sendCheckoutNotification($transaksi): array
    {
        $message = $this->buildCheckoutMessage($transaksi);
        return $this->sendMessage($transaksi->telepon_penerima, $message);
    }

    /**
     * Send payment success notification
     */
    public function sendPaymentSuccessNotification($transaksi): array
    {
        $message = $this->buildPaymentSuccessMessage($transaksi);
        return $this->sendMessage($transaksi->telepon_penerima, $message);
    }

    /**
     * Send shipping notification
     */
    public function sendShippingNotification($transaksi): array
    {
        $message = $this->buildShippingMessage($transaksi);
        return $this->sendMessage($transaksi->telepon_penerima, $message);
    }

    /**
     * Send order cancellation notification
     */
    public function sendCancellationNotification($transaksi, string $reason = '', string $cancelledBy = 'admin'): array
    {
        $message = $this->buildCancellationMessage($transaksi, $reason, $cancelledBy);
        return $this->sendMessage($transaksi->telepon_penerima, $message);
    }

    /**
     * Send order completion notification
     */
    public function sendCompletionNotification($transaksi): array
    {
        $message = $this->buildCompletionMessage($transaksi);
        return $this->sendMessage($transaksi->telepon_penerima, $message);
    }

    // ========================================================================
    // MESSAGE BUILDERS
    // ========================================================================

    private function buildCheckoutMessage($transaksi): string
    {
        $shopName = config('shop.name', 'Madu Barokah');
        $items = $transaksi->detailTransaksi->map(function ($detail) {
            return "- {$detail->produk->nama_produk} x{$detail->jumlah}";
        })->implode("\n");

        return "Halo {$transaksi->nama_penerima},

Terima kasih telah berbelanja di *{$shopName}*!

*Detail Pesanan:*
No. Pesanan: {$transaksi->merchant_ref}
{$items}

*Total: Rp " . number_format($transaksi->total_harga, 0, ',', '.') . "*

Silakan segera lakukan pembayaran sebelum pesanan kedaluwarsa.

Terima kasih!";
    }

    private function buildPaymentSuccessMessage($transaksi): string
    {
        $shopName = config('shop.name', 'Madu Barokah');

        return "Halo {$transaksi->nama_penerima},

Pembayaran Anda untuk pesanan *{$transaksi->merchant_ref}* telah *BERHASIL* diterima!

*Total: Rp " . number_format($transaksi->total_harga, 0, ',', '.') . "*

Pesanan Anda sedang diproses dan akan segera dikirim.

Terima kasih telah berbelanja di *{$shopName}*!";
    }

    private function buildShippingMessage($transaksi): string
    {
        $shopName = config('shop.name', 'Madu Barokah');
        $pengiriman = $transaksi->pengiriman;
        $resi = $pengiriman->resi ?? '-';
        $kurir = $pengiriman->kurir ?? '-';

        return "Halo {$transaksi->nama_penerima},

Pesanan Anda *{$transaksi->merchant_ref}* telah *DIKIRIM*!

*Detail Pengiriman:*
Kurir: {$kurir}
No. Resi: {$resi}

*Alamat Tujuan:*
{$transaksi->alamat_pengiriman}

Anda dapat melacak pengiriman melalui website kurir.

Terima kasih telah berbelanja di *{$shopName}*!";
    }

    private function buildCancellationMessage($transaksi, string $reason, string $cancelledBy): string
    {
        $shopName = config('shop.name', 'Madu Barokah');
        $whatsappNumber = config('shop.whatsapp', '');

        $cancelText = $cancelledBy === 'pembeli' ? 'Anda telah membatalkan' : 'Pesanan Anda telah dibatalkan';
        $reasonText = !empty($reason) ? "\n*Alasan:* {$reason}" : '';

        $refundText = '';
        $pembayaran = $transaksi->pembayaran;
        if ($pembayaran && in_array($pembayaran->status, ['berhasil', 'dibayar'])) {
            $refundText = "\n\n*Informasi Refund:*\nDana akan dikembalikan dalam 3-7 hari kerja.";
        }

        $contactText = !empty($whatsappNumber) ? "\n\nHubungi kami: wa.me/{$whatsappNumber}" : '';

        return "Halo {$transaksi->nama_penerima},

{$cancelText} pesanan *{$transaksi->merchant_ref}*.{$reasonText}

*Total Pesanan: Rp " . number_format($transaksi->total_harga, 0, ',', '.') . "*{$refundText}

Terima kasih telah berbelanja di *{$shopName}*.{$contactText}";
    }

    private function buildCompletionMessage($transaksi): string
    {
        $shopName = config('shop.name', 'Madu Barokah');

        return "Halo {$transaksi->nama_penerima},

Pesanan *{$transaksi->merchant_ref}* telah *SELESAI*!

Terima kasih telah berbelanja di *{$shopName}*!

Kami sangat menghargai kepercayaan Anda. Jangan lupa berikan ulasan untuk produk yang Anda beli.

Sampai jumpa di pesanan berikutnya!";
    }

    /**
     * Get device/bot status
     */
    public function getStatus(): array
    {
        return match ($this->driver) {
            'fonnte' => $this->getFontteStatus(),
            'telegram' => $this->getTelegramStatus(),
            'log' => ['success' => true, 'driver' => 'log', 'message' => 'Log mode aktif'],
            default => ['success' => false, 'message' => 'Driver tidak dikenal']
        };
    }

    private function getFontteStatus(): array
    {
        if (empty($this->fontteToken)) {
            return ['success' => false, 'driver' => 'fonnte', 'message' => 'Token tidak dikonfigurasi'];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => $this->fontteToken])
                ->post($this->fontteBaseUrl . '/device');

            return [
                'success' => $response->successful(),
                'driver' => 'fonnte',
                'data' => $response->json()
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'driver' => 'fonnte', 'message' => $e->getMessage()];
        }
    }

    private function getTelegramStatus(): array
    {
        if (empty($this->telegramBotToken)) {
            return ['success' => false, 'driver' => 'telegram', 'message' => 'Bot token tidak dikonfigurasi'];
        }

        try {
            $response = Http::timeout(15)
                ->get("{$this->telegramBaseUrl}/bot{$this->telegramBotToken}/getMe");

            $data = $response->json();

            return [
                'success' => $data['ok'] ?? false,
                'driver' => 'telegram',
                'data' => $data
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'driver' => 'telegram', 'message' => $e->getMessage()];
        }
    }
}
