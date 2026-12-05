<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;

class MembershipService
{
    public function hasActiveMembership(User $user): bool
    {
        return $user->subscriptions()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->exists();
    }

    public function activateSubscription(Subscription $subscription): void
    {
        $plan = $subscription->membershipPlan;

        if (! $plan) {
            return;
        }

        $now = now();

        // Jika masih aktif, perpanjangan dimulai setelah ends_at saat ini
        if ($subscription->status === Subscription::STATUS_ACTIVE && $subscription->ends_at && $subscription->ends_at > $now) {
            $startsAt = $subscription->ends_at->copy();
        } else {
            $startsAt = $now;
        }

        $endsAt = $startsAt->copy()->addDays($plan->duration_days);

        $subscription->update([
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);
    }

    public function expireSubscription(Subscription $subscription): void
    {
        if ($subscription->status === Subscription::STATUS_ACTIVE && $subscription->ends_at && $subscription->ends_at <= now()) {
            $subscription->update([
                'status' => Subscription::STATUS_EXPIRED,
            ]);
        }
    }

    public function getActiveSubscription(User $user): ?Subscription
    {
        return $user->subscriptions()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->with('membershipPlan')
            ->first();
    }
}
