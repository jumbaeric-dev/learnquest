@props([
    'mission' => null,
    'learning' => null,
])

@php
    $card = null;

    if ($mission) {
        $card = [
            'course' => $mission['course'],
            'lesson' => $mission['lesson'],
            'progress' => (int) $mission['progress'],
            'xp' => (int) $mission['xpReward'],
            'minutes' => (int) $mission['estimatedMinutes'],
            'button' => $mission['buttonText'],
            'action' => 'startMission',
        ];
    } elseif ($learning) {
        $card = [
            'course' => $learning['course'],
            'lesson' => $learning['lesson'],
            'progress' => (int) $learning['progress'],
            'xp' => 0,
            'minutes' => 0,
            'button' => $learning['buttonText'],
            'action' => 'continueLesson',
        ];
    }
@endphp

<section class="lq-home-card lq-home-go lq-home-pop" aria-labelledby="home-go-title">

    @if($card)

        <h2 id="home-go-title" class="lq-home-title">
            <span aria-hidden="true">🚀</span>
            {{ __('localization.home_keep_going') }}
        </h2>

        <div>
            <p class="lq-home-go__course">{{ $card['course'] }}</p>
            <p class="lq-home-go__lesson">{{ $card['lesson'] }}</p>
        </div>

        <div
            class="lq-home-track"
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="{{ min(100, max(0, $card['progress'])) }}"
        >
            <div class="lq-home-fill" style="width: {{ min(100, max(0, $card['progress'])) }}%"></div>
        </div>

        @if($card['xp'] > 0 || $card['minutes'] > 0)
            <div class="lq-home-chips">
                @if($card['xp'] > 0)
                    <span class="lq-home-chip"><span aria-hidden="true">⭐</span> +{{ $card['xp'] }} XP</span>
                @endif

                @if($card['minutes'] > 0)
                    <span class="lq-home-chip">
                        <span aria-hidden="true">⏱️</span>
                        {{ __('localization.home_minutes', ['count' => $card['minutes']]) }}
                    </span>
                @endif
            </div>
        @endif

        <button
            type="button"
            wire:click="{{ $card['action'] }}"
            class="lq-home-btn lq-home-btn--block"
        >
            <span aria-hidden="true">▶️</span>
            {{ $card['button'] }}
        </button>

    @else

        <h2 id="home-go-title" class="lq-home-title">
            <span aria-hidden="true">🗺️</span>
            {{ __('localization.home_ready_title') }}
        </h2>

        <p class="lq-home-go__lesson">{{ __('localization.home_ready_message') }}</p>

        <a href="{{ route('child.explore') }}" class="lq-home-btn lq-home-btn--block">
            <span aria-hidden="true">🌈</span>
            {{ __('localization.home_pick_adventure') }}
        </a>

    @endif

</section>