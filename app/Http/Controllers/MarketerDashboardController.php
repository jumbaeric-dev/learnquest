<?php

namespace App\Http\Controllers;

use App\Models\Marketer;
use App\Models\ReferralCommission;
use App\Models\ReferralProgramSetting;
use App\Support\Money;
use Illuminate\Contracts\View\View;

class MarketerDashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var Marketer $marketer */
        $marketer = auth()->user()->marketer;
        $referredUsers = $marketer->referredUsers();
        $earnings = fn (string $status) => $marketer->commissions()
            ->where('status', $status)
            ->selectRaw('currency, SUM(commission_amount_minor) AS total_minor')
            ->groupBy('currency')
            ->get()
            ->map(fn ($total) => Money::format((int) $total->total_minor, $total->currency));

        return view('marketer.dashboard', [
            'marketer' => $marketer,
            'settings' => ReferralProgramSetting::current(),
            'referralUrl' => $marketer->status === Marketer::STATUS_APPROVED
                ? route('referral.visit', $marketer->referral_code)
                : null,
            'clicks' => $marketer->clicks()->count(),
            'registrations' => (clone $referredUsers)->count(),
            'conversions' => (clone $referredUsers)->whereNotNull('referral_converted_at')->count(),
            'payableEarnings' => $earnings(ReferralCommission::STATUS_PENDING),
            'paidEarnings' => $earnings(ReferralCommission::STATUS_PAID),
            'recentReferrals' => $referredUsers->latest()->limit(10)->get([
                'id',
                'name',
                'created_at',
                'referral_converted_at',
            ]),
            'commissions' => $marketer->commissions()
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }
}
