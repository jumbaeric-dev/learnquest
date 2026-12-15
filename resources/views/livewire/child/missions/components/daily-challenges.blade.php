<div>
    @php
        $claimedCount = collect($challenges)->where('claimed', true)->count();
    @endphp

    <section class="lq-home-card lq-home-pop" aria-labelledby="daily-challenges-title">

        <h2 id="daily-challenges-title" class="lq-home-title">
            <span aria-hidden="true">🎯</span>
            {{ __('localization.daily_challenges') }}
        </h2>

        <p class="lq-home-hint">{{ __('localization.daily_challenges_description') }}</p>

        @if (! empty($challenges))
            <p class="lq-home-hint">
                {{ __('localization.claimed_today', ['claimed' => $claimedCount, 'total' => count($challenges)]) }}
            </p>

            <div class="lq-kid-rows" style="margin-top: 0.9rem">
                @foreach ($challenges as $challenge)
                    <div
                        wire:key="challenge-{{ $challenge['key'] }}"
                        class="lq-kid-row {{ $challenge['claimed'] ? 'is-done' : ($challenge['completed'] ? 'is-next' : '') }}"
                    >
                        <span class="lq-kid-dot" aria-hidden="true">
                            <x-lq.world-icon :name="$challenge['icon'] ?? null" class="h-7 w-7" fallback="🎯" />
                        </span>

                        <div class="lq-kid-row__body">
                            <p class="lq-kid-row__title">{{ $challenge['title'] }}</p>

                            @if ($challenge['description'])
                                <p class="lq-kid-row__desc">{{ $challenge['description'] }}</p>
                            @endif

                            <p class="lq-kid-row__meta">⭐ +{{ $challenge['xp'] }} XP</p>
                        </div>

                        <div class="lq-kid-row__action">
                            @if ($challenge['claimed'])
                                <span class="lq-kid-pill lq-kid-pill--done">✓ {{ __('localization.claimed') }}</span>
                            @elseif ($challenge['completed'])
                                <button
                                    type="button"
                                    wire:click="claim('{{ $challenge['key'] }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="claim"
                                    class="lq-home-btn lq-home-btn--sm"
                                >
                                    {{ __('localization.claim_xp', ['xp' => $challenge['xp']]) }}
                                </button>
                            @elseif ($challenge['key'] === 'ask_nova')
                                <button
                                    type="button"
                                    wire:click="$dispatch('open-nova-chat')"
                                    class="lq-home-btn lq-home-btn--mint lq-home-btn--sm"
                                >
                                    {{ __('localization.ask_nova') }}
                                </button>
                            @else
                                <a href="{{ route('child.explore') }}" class="lq-home-btn lq-home-btn--mint lq-home-btn--sm">
                                    {{ __('localization.lets_go') }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </section>
</div>