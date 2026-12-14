@props(['challenge' => null])

@php
    $target = max(1, (int) ($challenge['target'] ?? 1));
    $current = max(0, (int) ($challenge['current'] ?? 0));
    $pips = min($target, 5);
    $filled = min($current, $pips);
    $done = $challenge && $current >= $target;
@endphp

@if($challenge)
<section class="lq-home-card lq-home-pop" aria-labelledby="home-quest-title">

    <h2 id="home-quest-title" class="lq-home-title">
        <span aria-hidden="true">🎯</span>
        {{ __('localization.home_todays_quest') }}
    </h2>

    <p class="lq-home-go__course" style="margin-top: 0.75rem">{{ $challenge['title'] }}</p>
    <p class="lq-home-go__lesson">{{ $challenge['description'] }}</p>

    <div
        class="lq-home-pips"
        role="img"
        aria-label="{{ __('localization.home_quest_progress', ['current' => $current, 'target' => $target]) }}"
    >
        @for($i = 1; $i <= $pips; $i++)
            <span class="lq-home-pip {{ $i <= $filled ? 'is-filled' : '' }}" aria-hidden="true">★</span>
        @endfor
    </div>

    <div class="lq-home-quest-foot">

        <span class="lq-home-chip"><span aria-hidden="true">⭐</span> +{{ $challenge['xpReward'] }} XP</span>

        @if($done)
            <span class="lq-home-chip" style="background:#d9f7ec">
                <span aria-hidden="true">🎉</span>
                {{ __('localization.home_quest_done') }}
            </span>
        @else
            <button type="button" wire:click="startMission" class="lq-home-btn lq-home-btn--mint">
                {{ $challenge['buttonText'] }}
            </button>
        @endif

    </div>

</section>
@endif