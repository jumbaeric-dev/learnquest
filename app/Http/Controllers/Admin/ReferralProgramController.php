<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marketer;
use App\Models\ReferralCommission;
use App\Models\ReferralProgramSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReferralProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.referrals.index', [
            'settings' => ReferralProgramSetting::current(),
            'marketers' => Marketer::query()->with('user')->latest()->paginate(20, ['*'], 'marketers_page'),
            'commissions' => ReferralCommission::query()
                ->with(['marketer.user', 'referredUser', 'paidBy'])
                ->latest()
                ->paginate(20, ['*'], 'commissions_page'),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
            'commission_mode' => ['required', Rule::in(['fixed', 'percentage'])],
            'fixed_amount' => [
                'nullable',
                'required_if:commission_mode,fixed',
                'regex:/^\d{1,8}(?:\.\d{1,2})?$/',
            ],
            'fixed_currency' => [
                'required_if:commission_mode,fixed',
                Rule::in(config('learnquest.billing.currencies', ['KES'])),
            ],
            'percentage' => [
                'nullable',
                'required_if:commission_mode,percentage',
                'regex:/^(?:\d{1,2}(?:\.\d{1,2})?|100(?:\.0{1,2})?)$/',
            ],
        ]);

        $fixedAmountMinor = $data['commission_mode'] === 'fixed'
            ? $this->decimalToMinorUnits($data['fixed_amount'])
            : 0;
        $percentageBasisPoints = $data['commission_mode'] === 'percentage'
            ? $this->decimalToMinorUnits($data['percentage'])
            : 0;

        if ($data['is_active'] && ($fixedAmountMinor < 1 && $percentageBasisPoints < 1)) {
            throw ValidationException::withMessages([
                $data['commission_mode'] === 'fixed' ? 'fixed_amount' : 'percentage'
                    => 'An active referral program needs a commission greater than zero.',
            ]);
        }

        ReferralProgramSetting::current()->update([
            'is_active' => $data['is_active'],
            'commission_mode' => $data['commission_mode'],
            'fixed_amount_minor' => $fixedAmountMinor,
            'fixed_currency' => $data['fixed_currency'] ?? 'KES',
            'percentage_basis_points' => $percentageBasisPoints,
            'updated_by_user_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Referral program settings saved.');
    }

    public function approve(Marketer $marketer): RedirectResponse
    {
        $marketer->update(['status' => Marketer::STATUS_APPROVED]);

        return back()->with('status', "{$marketer->user->name} can now use their referral link.");
    }

    public function suspend(Marketer $marketer): RedirectResponse
    {
        $marketer->update(['status' => Marketer::STATUS_SUSPENDED]);

        return back()->with('status', "{$marketer->user->name}'s referral access has been suspended.");
    }

    public function markPaid(Request $request, ReferralCommission $commission): RedirectResponse
    {
        $data = $request->validate([
            'payout_reference' => ['nullable', 'string', 'max:120'],
            'payout_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $commission, $data): void {
            $lockedCommission = ReferralCommission::query()
                ->lockForUpdate()
                ->findOrFail($commission->id);

            if ($lockedCommission->status !== ReferralCommission::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'commission' => 'This commission has already been paid.',
                ]);
            }

            $lockedCommission->update([
                'status' => ReferralCommission::STATUS_PAID,
                'paid_by_user_id' => $request->user()->id,
                'paid_at' => now(),
                'payout_reference' => $data['payout_reference'] ?? null,
                'payout_note' => $data['payout_note'] ?? null,
            ]);
        });

        return back()->with('status', 'Commission payout recorded.');
    }

    private function decimalToMinorUnits(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }
}
