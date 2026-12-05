<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscription = Subscription::where('user_id', $user->id)
            ->with('membershipPlan')
            ->latest()
            ->first();

        return view('account', [
            'subscription' => $subscription,
        ]);
    }

    public function payments()
    {
        $user = Auth::user();
        $payments = Payment::where('user_id', $user->id)
            ->with('subscription.membershipPlan')
            ->latest()
            ->get();

        return view('account-payments', [
            'payments' => $payments,
        ]);
    }
}
