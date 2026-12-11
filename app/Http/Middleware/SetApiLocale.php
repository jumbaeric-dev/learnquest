<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    /**
     * Use the account locale, then Accept-Language. API requests have no session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('localization.supported', ['en' => 'English']));

        $locale = $this->match($request->user('sanctum')?->locale, $supported)
            ?? $this->match($request->getPreferredLanguage($supported), $supported)
            ?? $this->match(config('localization.default', 'en'), $supported)
            ?? 'en';

        App::setLocale($locale);

        return $next($request);
    }

    /**
     * @param  array<int, string>  $supported
     */
    private function match(mixed $locale, array $supported): ?string
    {
        if (! is_string($locale) || $locale === '') {
            return null;
        }

        $locale = str_replace('_', '-', $locale);
        $base = strtolower(explode('-', $locale)[0]);

        return match (true) {
            in_array($locale, $supported, true) => $locale,
            in_array($base, $supported, true) => $base,
            default => null,
        };
    }
}