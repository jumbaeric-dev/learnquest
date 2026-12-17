<?php

namespace App\Services\Referrals;

use App\Models\Marketer;
use Illuminate\Http\Request;

class ReferralAttributionService
{
    public const COOKIE_NAME = 'lq_referral';

    public const ATTRIBUTION_DAYS = 30;

    public function marketerIdFromRequest(Request $request): ?int
    {
        $cookie = $request->cookie(self::COOKIE_NAME);
        if (! is_string($cookie)) {
            return null;
        }

        [$code, $clickedAt] = array_pad(explode('|', $cookie, 2), 2, null);
        if (! is_string($code) || ! is_string($clickedAt) || ! ctype_digit($clickedAt)) {
            return null;
        }

        $timestamp = (int) $clickedAt;
        if ($timestamp > now()->timestamp || $timestamp < now()->subDays(self::ATTRIBUTION_DAYS)->timestamp) {
            return null;
        }

        return Marketer::query()
            ->approved()
            ->where('referral_code', $code)
            ->value('id');
    }
}
