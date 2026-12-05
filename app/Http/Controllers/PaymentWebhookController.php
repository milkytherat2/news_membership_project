<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Services\MembershipService;
use App\Services\Payments\SelectedPaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, SelectedPaymentGateway $paymentGateway)
    {
        // Verifikasi signature webhook Midtrans (SHA-512)
        $signature = $request->input('signature_key');
        $payload = $request->all();

        $verification = $paymentGateway->verifyWebhook($payload, $signature ?? '');

        if (! $verification['verified']) {
            Log::warning('Midtrans webhook signature verification failed');

            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = $verification['event'];
        $orderNumber = $event['order_id'] ?? null;
        $statusCode = $event['status_code'] ?? null;
        $grossAmount = $event['gross_amount'] ?? null;
        $transactionStatus = $event['transaction_status'] ?? null;
        $fraudStatus = $event['fraud_status'] ?? null;
        $paymentType = $event['payment_type'] ?? null;

        // Midtrans mengirim order_id sebagai provider_reference (order number kami)
        $reference = $orderNumber;

        // Idempotent: cek apakah payment sudah diproses
        $payment = Payment::where('order_number', $orderNumber)
            ->where('provider_reference', $reference)
            ->first();

        if (! $payment) {
            Log::warning('Payment not found for Midtrans webhook', ['order_number' => $orderNumber]);

            return response()->json(['error' => 'Payment not found'], 404);
        }

        // Cek apakah sudah diproses (idempotent)
        if ($payment->status === 'paid') {
            Log::info('Payment already processed', ['order_number' => $orderNumber]);

            return response()->json(['status' => 'already_processed']);
        }

        // Verifikasi nominal dan currency
        if ($payment->amount != (int) $grossAmount || $payment->currency !== 'IDR') {
            Log::warning('Amount mismatch', [
                'expected' => $payment->amount.' '.$payment->currency,
                'received' => $grossAmount.' IDR',
            ]);

            return response()->json(['error' => 'Amount mismatch'], 400);
        }

        // Map Midtrans transaction_status ke status pembayaran kami
        $mappedStatus = $this->mapMidtransStatus($transactionStatus, $fraudStatus);

        if ($mappedStatus === 'paid') {
            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->provider_reference = $reference;
            $payment->provider_payload = json_encode(array_except($request->all(), ['signature_key']));
            $payment->save();

            // Aktifkan subscription
            $subscription = $payment->subscription;
            if ($subscription) {
                app(MembershipService::class)->activateSubscription($subscription);
            }

            Log::info('Midtrans payment verified and membership activated', ['order_number' => $orderNumber]);

            return response()->json(['status' => 'success']);
        }

        $payment->status = $mappedStatus;
        $payment->provider_reference = $reference;
        $payment->provider_payload = json_encode(array_except($request->all(), ['signature_key']));
        $payment->save();

        return response()->json(['status' => 'updated']);
    }

    /**
     * Map Midtrans transaction_status ke status internal.
     */
    private function mapMidtransStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        match ($transactionStatus) {
            'capture', 'settlement' => $fraudStatus === 'accept' ? 'paid' : 'pending',
            'pending' => 'pending',
            'deny' => 'failed',
            'cancel' => 'expired',
            'expire' => 'expired',
            'refund' => 'refunded',
            'partial_refund' => 'refunded',
            default => 'pending',
        };
    }
}
