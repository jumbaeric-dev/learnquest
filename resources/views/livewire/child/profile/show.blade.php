<x-child.layout.app-shell
    theme="sky"
    :explorer="[
        'name' => $profile['name'],
        'level' => $profile['level'],
        'xp' => $profile['xp'],
        'streak' => $profile['streak'],
    ]">

    <div class="lq-home lq-kid">

        @if (session()->has('profile_saved'))
            <div role="status" class="lq-kid-toast">✅ {{ session('profile_saved') }}</div>
        @endif

        <section class="lq-kid-header lq-home-pop" style="--hdr-a:#7c52f0;--hdr-b:#e8457c;--hdr-deep:#5a35c4">
            <span class="lq-kid-header__emoji" aria-hidden="true">🌟</span>

            <div>
                <h1>{{ __('localization.my_explorer_profile') }}</h1>
                <p>{{ __('localization.your_journey_so_far') }}</p>
            </div>
        </section>

        <section class="lq-home-card lq-home-pop">
            <div class="lq-kid-identity">

                <div class="lq-kid-avatar" aria-hidden="true">
                    @if (! empty($profile['avatar']))
                        {{ $profile['avatar'] }}
                    @else
                        {{ strtoupper(substr($profile['name'], 0, 1)) }}
                    @endif
                </div>

                <div style="flex: 1; min-width: 0">
                    <h2>{{ $profile['name'] }}</h2>

                    @if (! empty($profile['username']))
                        <p class="lq-home-hint">{{ '@' . $profile['username'] }}</p>
                    @endif

                    <div class="lq-home-chips" style="margin-top: 0.75rem; justify-content: inherit">
                        <span class="lq-home-chip">⭐ {{ __('localization.level_explorer_profile', ['level' => $profile['level']]) }}</span>

                        @if (! is_null($profile['age']))
                            <span class="lq-home-chip">🎂 {{ __('localization.years_old', ['age' => $profile['age']]) }}</span>
                        @endif
                    </div>
                </div>

                <a href="{{ url('/child/profile/edit') }}" class="lq-home-btn lq-home-btn--sm">
                    <span aria-hidden="true">✏️</span> {{ __('localization.edit_profile') }}
                </a>

            </div>
        </section>

        <section class="lq-home-card lq-home-pop" aria-labelledby="journey-title">

            <h2 id="journey-title" class="lq-home-title">
                <span aria-hidden="true">🎒</span>
                {{ __('localization.my_learning_journey') }}
            </h2>
            <p class="lq-home-hint">{{ __('localization.every_activity_step_forward') }}</p>

            <div class="lq-kid-tiles" style="margin-top: 1rem">

                <div class="lq-kid-tile" style="--tile-bg:#dcefff">
                    <span class="lq-kid-tile__emoji" aria-hidden="true">⚡</span>
                    <strong>{{ number_format($profile['xp']) }}</strong>
                    <span class="lq-kid-tile__label">{{ __('localization.total_experience') }}</span>
                </div>

                <div class="lq-kid-tile" style="--tile-bg:#d9f7ec">
                    <span class="lq-kid-tile__emoji" aria-hidden="true">✅</span>
                    <strong>{{ number_format($profile['completed_activities']) }}</strong>
                    <span class="lq-kid-tile__label">{{ __('localization.activities_completed') }}</span>
                </div>

                <div class="lq-kid-tile" style="--tile-bg:#ffe1d2">
                    <span class="lq-kid-tile__emoji" aria-hidden="true">🔥</span>
                    <strong>{{ number_format($profile['streak']) }}</strong>
                    <span class="lq-kid-tile__label">{{ __('localization.current_streak') }}</span>
                </div>

                <div class="lq-kid-tile" style="--tile-bg:#fff3c4">
                    <span class="lq-kid-tile__emoji" aria-hidden="true">🏆</span>
                    <strong>{{ number_format($profile['badges_count']) }}</strong>
                    <span class="lq-kid-tile__label">{{ __('localization.badges_earned') }}</span>
                </div>

                <div class="lq-kid-tile" style="--tile-bg:#e9e2ff">
                    <span class="lq-kid-tile__emoji" aria-hidden="true">🧠</span>
                    <strong>{{ number_format($profile['skills_count']) }}</strong>
                    <span class="lq-kid-tile__label">{{ __('localization.skills_in_progress') }}</span>
                </div>

            </div>
        </section>

        <section class="lq-home-card lq-home-go lq-home-pop" aria-labelledby="next-adventure-title">

            <h2 id="next-adventure-title" class="lq-home-title">
                <span aria-hidden="true">🌎</span>
                {{ __('localization.ready_next_adventure') }}
            </h2>

            <p class="lq-home-hint">{{ __('localization.discover_worlds_skills_xp') }}</p>

            <a href="{{ route('child.explore') }}" class="lq-home-btn lq-home-btn--block">
                {{ __('localization.explore_learning') }} <span aria-hidden="true">→</span>
            </a>

        </section>

        <a href="{{ route('child.dashboard') }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_my_universe') }}
        </a>

    </div>

</x-child.layout.app-shell>