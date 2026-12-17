<?php

namespace App\Http\Controllers;

use App\Models\Marketer;
use App\Models\ReferralClick;
use App\Services\Referrals\ReferralAttributionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function visit(
        Request $request,
        string $code,
    ): RedirectResponse {
        $marketer = Marketer::query()
            ->approved()
            ->where('referral_code', $code)
            ->first();

        if (!$marketer) {
            return redirect()->route('parent.register');
        }

        ReferralClick::query()->create([
            'marketer_id' => $marketer->id,
            'created_at' => now(),
        ]);

        if ($request->user()?->isParent()) {
            return redirect()->route('parent.dashboard');
        }

        $cookieValue = $marketer->referral_code . '|' . now()->timestamp;

        return redirect()
            ->route('parent.register')
            ->withCookie(cookie(
                ReferralAttributionService::COOKIE_NAME,
                $cookieValue,
                ReferralAttributionService::ATTRIBUTION_DAYS * 24 * 60,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax',
            ));
    }
}
