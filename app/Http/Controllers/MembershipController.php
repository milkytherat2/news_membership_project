<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\MembershipService;
use App\Services\Payments\SelectedPaymentGateway;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::where('is_active', true)->get();

        $hasActiveMembership = false;
        if (auth()->check()) {
            $hasActiveMembership = app(MembershipService::class)->hasActiveMembership(auth()->user());
        }

        return view('membership', [
            'plans' => $plans,
            'hasActiveMembership' => $hasActiveMembership,
        ]);
    }

    public function checkout(Request $request, $planId)
    {
        $plan = MembershipPlan::where('id', $planId)
            ->where('is_active', true)
            ->firstOrFail();

        return view('checkout', [
            'plan' => $plan,
        ]);
    }

    public function createOrder(Request $request, $planId, SelectedPaymentGateway $paymentGateway)
    {
        $plan = MembershipPlan::where('id', $planId)
            ->where('is_active', true)
            ->firstOrFail();

        $user = auth()->user();

        // Buat subscription pending
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'membership_plan_id' => $plan->id,
            'status' => 'pending',
            'starts_at' => null,
            'ends_at' => null,
            'auto_renew' => false,
        ]);

        // Buat payment pending
        $orderNumber = 'ORD-'.strtoupper(uniqid());
        $payment = Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'provider' => 'midtrans',
            'provider_reference' => null,
            'order_number' => $orderNumber,
            'amount' => $plan->price,
            'currency' => 'IDR',
            'status' => 'pending',
            'paid_at' => null,
            'provider_payload' => null,
        ]);

        // Minta provider membuat checkout/session (Poin 7.C poin 7)
        $checkoutResult = $paymentGateway->createCheckout([
            'order_number' => $orderNumber,
            'amount' => $plan->price,
            'currency' => $plan->currency,
            'user_id' => $user->id,
        ]);

        // Simpan provider reference jika provider mengembalikannya
        if (! empty($checkoutResult['provider_reference'])) {
            $payment->update(['provider_reference' => $checkoutResult['provider_reference']]);
        }

        // Redirect ke halaman pembayaran resmi provider (Poin 7.C poin 9)
        if (! empty($checkoutResult['checkout_url'])) {
            return redirect()->away($checkoutResult['checkout_url']);
        }

        return redirect()->route('payment-status', ['payment' => $payment->id])
            ->with('success', 'Order berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function paymentStatus(Request $request, $paymentId)
    {
        $payment = Payment::where('id', $paymentId)
            ->where('user_id', auth()->id())
            ->with('subscription.membershipPlan')
            ->firstOrFail();

        return view('payment-status', [
            'payment' => $payment,
        ]);
    }
}
