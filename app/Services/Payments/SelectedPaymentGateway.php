<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SelectedPaymentGateway implements PaymentGatewayInterface
{
    /**
     * Midtrans Snap Checkout API endpoint.
     */
    public function createCheckout(array $paymentData): array
    {
        $config = config('services.midtrans', []);
        $serverKey = $config['server_key'] ?? env('MIDTRANS_SERVER_KEY');
        $isProduction = (bool) ($config['is_production'] ?? env('MIDTRANS_IS_PRODUCTION', false));
        $baseUrl = $isProduction ? ($config['production_url'] ?? env('MIDTRANS_PRODUCTION_URL')) : ($config['sandbox_url'] ?? env('MIDTRANS_SANDBOX_URL'));

        if (! $serverKey) {
            Log::error('Midtrans server key not configured');

            return [
                'success' => false,
                'message' => 'Midtrans server key not configured.',
                'checkout_url' => null,
                'provider_reference' => null,
            ];
        }

        $snapUrl = $baseUrl.'/v2/snap/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $paymentData['order_number'],
                'gross_amount' => (int) $paymentData['amount'],
            ],
            'customer_details' => [
                'first_name' => 'User',
                'email' => 'user@example.com',
            ],
            'item_details' => [
                [
                    'id' => 'membership-plan',
                    'price' => (int) $paymentData['amount'],
                    'quantity' => 1,
                    'name' => 'INS IndoNewsSpecial Membership',
                ],
            ],
            'callbacks' => [
                'finish' => route('payment.finish'),
                'unfinish' => route('payment.unfinish'),
                'error' => route('payment.error'),
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->timeout(30)
                ->post($snapUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'message' => 'Checkout berhasil dibuat.',
                    'checkout_url' => $data['redirect_url'] ?? null,
                    'provider_reference' => $data['token'] ?? $paymentData['order_number'],
                ];
            }

            Log::error('Midtrans create checkout failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal membuat checkout Midtrans.',
                'checkout_url' => null,
                'provider_reference' => null,
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans exception: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghubungi Midtrans.',
                'checkout_url' => null,
                'provider_reference' => null,
            ];
        }
    }

    /**
     * Verifikasi signature webhook Midtrans (SHA-512).
     *
     * Midtrans membuat signature dengan mencantumkan order_id, status_code,
     * gross_amount, dan server_key, kemudian di-hash dengan SHA-512.
     */
    public function verifyWebhook(array $payload, string $signature): array
    {
        $config = config('services.midtrans', []);
        $serverKey = $config['server_key'] ?? env('MIDTRANS_SERVER_KEY');

        if (! $serverKey || ! $signature) {
            return [
                'verified' => false,
                'event' => null,
            ];
        }

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;

        if (! $orderId || ! $statusCode || ! $grossAmount) {
            return [
                'verified' => false,
                'event' => null,
            ];
        }

        // Midtrans signature: SHA512(order_id + status_code + gross_amount + server_key)
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if (! hash_equals($signature, $expectedSignature)) {
            return [
                'verified' => false,
                'event' => null,
            ];
        }

        return [
            'verified' => true,
            'event' => [
                'order_id' => $orderId,
                'status_code' => $statusCode,
                'gross_amount' => $grossAmount,
                'transaction_status' => $payload['transaction_status'] ?? null,
                'fraud_status' => $payload['fraud_status'] ?? null,
                'payment_type' => $payload['payment_type'] ?? null,
            ],
        ];
    }

    /**
     * Query transaksi dari Midtrans API.
     */
    public function queryTransaction(string $providerReference): array
    {
        $config = config('services.midtrans', []);
        $serverKey = $config['server_key'] ?? env('MIDTRANS_SERVER_KEY');
        $isProduction = (bool) ($config['is_production'] ?? env('MIDTRANS_IS_PRODUCTION', false));
        $baseUrl = $isProduction ? ($config['production_url'] ?? env('MIDTRANS_PRODUCTION_URL')) : ($config['sandbox_url'] ?? env('MIDTRANS_SANDBOX_URL'));

        if (! $serverKey) {
            return [
                'success' => false,
                'status' => 'unknown',
            ];
        }

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->timeout(30)
                ->get($baseUrl.'/v2/'.$providerReference.'/status');

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'status' => $data['transaction_status'] ?? 'unknown',
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'status' => 'unknown',
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans query exception: '.$e->getMessage());

            return [
                'success' => false,
                'status' => 'unknown',
            ];
        }
    }
}
