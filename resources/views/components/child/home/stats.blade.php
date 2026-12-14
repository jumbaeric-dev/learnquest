@props(['explorer'])

@php
    $xp = (int) ($explorer['xp'] ?? 0);
    $next = $explorer['nextLevelXp'] ?? null;
    $toGo = $next ? max(0, (int) $next - $xp) : 0;
    $percent = max(0, min(100, (int) ($explorer['xpPercentage'] ?? 0)));
@endphp

<section class="lq-home-card lq-home-pop" aria-labelledby="home-stats-title">

    <h2 id="home-stats-title" class="lq-home-title">
        <span aria-hidden="true">🎒</span>
        {{ __('localization.home_my_stuff') }}
    </h2>

    <div class="lq-home-stats">

        <div class="lq-home-stat" style="--stat-bg: #fff3c4">
            <span class="lq-home-stat__emoji" aria-hidden="true">⭐</span>
            <strong>{{ $explorer['level'] ?? 1 }}</strong>
            <span class="lq-home-stat__label">{{ __('localization.home_level') }}</span>
        </div>

        <div class="lq-home-stat" style="--stat-bg: #ffe1d2">
            <span class="lq-home-stat__emoji" aria-hidden="true">🔥</span>
            <strong>{{ $explorer['streak'] ?? 0 }}</strong>
            <span class="lq-home-stat__label">{{ __('localization.home_day_streak') }}</span>
        </div>

        <div class="lq-home-stat" style="--stat-bg: #dcefff">
            <span class="lq-home-stat__emoji" aria-hidden="true">⚡</span>
            <strong>{{ number_format($xp) }}</strong>
            <span class="lq-home-stat__label">XP</span>
        </div>

    </div>

    <div class="lq-home-levelbar">

        <div
            class="lq-home-track"
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="{{ $percent }}"
            aria-label="{{ __('localization.home_level') }}"
        >
            <div class="lq-home-fill" style="width: {{ $percent }}%"></div>
        </div>

        <p class="lq-home-hint">
            @if($next)
                {{ __('localization.home_xp_to_go', ['xp' => number_format($toGo)]) }}
            @else
                {{ __('localization.home_max_level') }}
            @endif
        </p>

    </div>

</section>