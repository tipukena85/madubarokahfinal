<?php

namespace App\Services;

use App\Models\PaymentChannel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class TripayService
{
    private string $apiKey;
    private string $privateKey;
    private string $merchantCode;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('tripay.api_key', '');
        $this->privateKey = config('tripay.private_key', '');
        $this->merchantCode = config('tripay.merchant_code', '');
        $this->baseUrl = config('tripay.base_url', 'https://tripay.co.id/api-sandbox');
    }

    /**
     * Check if Tripay is properly configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey) 
            && !empty($this->privateKey) 
            && !empty($this->merchantCode);
    }

    /**
     * Get payment instructions for specific channel
     */
    public function getPaymentInstructions(string $channelCode): ?array
    {
        if (!$this->isConfigured()) {
            Log::warning('Tripay: Attempted to get instructions but not configured');
            return null;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])
                ->get($this->baseUrl . '/payment/instruction', [
                    'code' => $channelCode
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success'] ?? false) {
                    return $data['data'] ?? null;
                }
            }

            Log::debug('Tripay: Failed to get instructions', [
                'channel' => $channelCode,
                'status' => $response->status()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Tripay: Exception getting instructions', [
                'channel' => $channelCode,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get payment channels from Tripay API
     */
    public function getPaymentChannels(): array
    {
        if (!$this->isConfigured()) {
            Log::warning('Tripay: Attempted to get channels but not configured');
            return [];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])
                ->get($this->baseUrl . '/merchant/payment-channel');

            if ($response->successful()) {
                $data = $response->json();

                if ($data['success'] ?? false) {
                    return $data['data'] ?? [];
                }
            }

            Log::error('Tripay: Failed to get payment channels', [
                'status' => $response->status()
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('Tripay: Exception getting channels', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Sync payment channels with database
     */
    public function syncPaymentChannels(): int
    {
        if (!$this->isConfigured()) {
            Log::warning('Tripay: Cannot sync - not configured');
            return 0;
        }

        $channels = $this->getPaymentChannels();
        $synced = 0;

        if (empty($channels)) {
            return 0;
        }

        foreach ($channels as $channel) {
            if (!isset($channel['code'])) {
                continue;
            }

            try {
                // Extract fee data
                $feeFlat = 0;
                $feePercent = 0;

                if (isset($channel['fee_customer'])) {
                    $feeFlat = $channel['fee_customer']['flat'] ?? 0;
                    $feePercent = $channel['fee_customer']['percent'] ?? 0;
                }

                // Get instructions
                $instructions = $this->getPaymentInstructions($channel['code']);

                PaymentChannel::updateOrCreate(
                    ['code' => $channel['code']],
                    [
                        'name' => $channel['name'] ?? 'Unknown',
                        'icon_url' => $channel['icon_url'] ?? null,
                        'group' => $channel['group'] ?? 'other',
                        'is_active' => $channel['active'] ?? true,
                        'fee_flat' => $feeFlat,
                        'fee_percent' => $feePercent,
                        'minimum_fee' => $channel['minimum_fee'] ?? 0,
                        'maximum_fee' => $channel['maximum_fee'] ?? 0,
                        'instructions' => $instructions,
                        'is_synced' => true,
                        'last_synced_at' => now()
                    ]
                );

                $synced++;
            } catch (\Exception $e) {
                Log::error('Tripay: Failed to sync channel', [
                    'channel' => $channel['code'],
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Tripay: Channels synced', ['count' => $synced]);

        return $synced;
    }

    /**
     * Create a transaction
     */
    public function createTransaction(array $data): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Tripay tidak dikonfigurasi dengan benar'
            ];
        }

        try {
            // Validate required fields
            $required = ['method', 'merchant_ref', 'amount', 'customer_name', 'customer_email', 'customer_phone', 'order_items'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return [
                        'success' => false,
                        'message' => "Field {$field} wajib diisi"
                    ];
                }
            }

            // Build clean request data
            $requestData = [
                'method' => $data['method'],
                'merchant_ref' => $data['merchant_ref'],
                'amount' => (int) $data['amount'],
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'order_items' => $this->formatOrderItems($data['order_items']),
                'expired_time' => (int) ($data['expired_time'] ?? strtotime('+24 hours')),
                'callback_url' => $this->getCallbackUrl(),
                'return_url' => $data['return_url'] ?? $this->getReturnUrl(),
            ];

            // Generate signature
            $requestData['signature'] = $this->generateSignature(
                $requestData['merchant_ref'],
                $requestData['amount']
            );

            Log::info('Tripay: Creating transaction', [
                'merchant_ref' => $requestData['merchant_ref'],
                'amount' => $requestData['amount'],
                'method' => $requestData['method']
            ]);

            // Send request
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->post($this->baseUrl . '/transaction/create', $requestData);

            $responseData = $response->json();

            Log::info('Tripay: Transaction response', [
                'status' => $response->status(),
                'success' => $responseData['success'] ?? false
            ]);

            if ($response->successful() && ($responseData['success'] ?? false)) {
                return $responseData;
            }

            return [
                'success' => false,
                'message' => $responseData['message'] ?? 'Gagal membuat transaksi',
                'error_details' => $responseData
            ];

        } catch (\Exception $e) {
            Log::error('Tripay: Exception creating transaction', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get transaction detail from Tripay
     */
    public function getTransaction(string $reference): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])
                ->get($this->baseUrl . '/transaction/detail', [
                    'reference' => $reference
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? null;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Tripay: Exception getting transaction', [
                'reference' => $reference,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Verify callback signature from Tripay
     */
    public function verifyCallbackSignature(string $jsonBody, string $signature): bool
    {
        $calculatedSignature = hash_hmac('sha256', $jsonBody, $this->privateKey);
        return hash_equals($calculatedSignature, $signature);
    }

    /**
     * Generate signature for transaction
     */
    private function generateSignature(string $merchantRef, int $amount): string
    {
        $signatureString = $this->merchantCode . $merchantRef . $amount;
        return hash_hmac('sha256', $signatureString, $this->privateKey);
    }

    /**
     * Format order items for API
     */
    private function formatOrderItems(array $items): array
    {
        return array_map(function ($item) {
            return [
                'sku' => $item['sku'] ?? '',
                'name' => $item['name'] ?? 'Product',
                'price' => (int) ($item['price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'product_url' => $item['product_url'] ?? '',
                'image_url' => $item['image_url'] ?? ''
            ];
        }, $items);
    }

    /**
     * Get callback URL
     */
    private function getCallbackUrl(): string
    {
        $configUrl = config('tripay.callback_url');
        
        if (!empty($configUrl)) {
            return $configUrl;
        }

        return rtrim(config('app.url'), '/') . '/api/tripay/callback';
    }

    /**
     * Get return URL
     */
    private function getReturnUrl(): string
    {
        $configUrl = config('tripay.return_url');
        
        if (!empty($configUrl)) {
            return $configUrl;
        }

        return rtrim(config('app.url'), '/') . '/';
    }
}
