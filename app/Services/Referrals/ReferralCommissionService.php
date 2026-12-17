<?php

namespace App\Services\Referrals;

use App\Models\Payment;
use App\Models\ReferralCommission;
use App\Models\ReferralProgramSetting;
use App\Models\User;

class ReferralCommissionService
{
    public function recordFirstPaidConversion(Payment $payment, User $parent): void
    {
        if (! $parent->referral_marketer_id || $parent->referral_converted_at !== null) {
            return;
        }

        $parent->forceFill(['referral_converted_at' => $payment->paid_at ?? now()])->save();

        $settings = ReferralProgramSetting::current();
        if (! $settings->is_active) {
            return;
        }

        $amountMinor = $settings->commission_mode === 'fixed'
            ? $settings->fixed_amount_minor
            : $this->percentageAmount($payment->amount_minor, $settings->percentage_basis_points);

        if ($amountMinor < 1) {
            return;
        }

        ReferralCommission::query()->create([
            'marketer_id' => $parent->referral_marketer_id,
            'referred_user_id' => $parent->id,
            'payment_id' => $payment->id,
            'commission_mode' => $settings->commission_mode,
            'commission_amount_minor' => $amountMinor,
            'currency' => $settings->commission_mode === 'fixed'
                ? $settings->fixed_currency
                : $payment->currency,
            'percentage_basis_points' => $settings->commission_mode === 'percentage'
                ? $settings->percentage_basis_points
                : null,
            'fixed_amount_minor' => $settings->commission_mode === 'fixed'
                ? $settings->fixed_amount_minor
                : null,
            'status' => ReferralCommission::STATUS_PENDING,
        ]);
    }

    private function percentageAmount(int $amountMinor, int $basisPoints): int
    {
        return intdiv($amountMinor, 10_000) * $basisPoints
            + intdiv(($amountMinor % 10_000) * $basisPoints, 10_000);
    }
}
