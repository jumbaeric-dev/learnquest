<div>
    @if($mission)
        <section class="lq-home-card lq-home-go lq-home-pop" aria-labelledby="featured-mission-title">

            <h2 id="featured-mission-title" class="lq-home-title">
                <span aria-hidden="true">⭐</span>
                {{ __('localization.featured_adventure') }}
            </h2>

            <div class="lq-kid-feature">
                <span class="lq-home-adventure__icon" aria-hidden="true">
                    <x-lq.world-icon :name="$mission['icon'] ?? null" fallback="🚀" class="h-9 w-9" />
                </span>

                <div>
                    <p class="lq-home-go__course">{{ $mission['title'] }}</p>
                    <p class="lq-home-go__lesson">{{ $mission['category'] }}</p>
                </div>
            </div>

            <p>{{ $mission['description'] }}</p>

            <div class="lq-home-chips">
                <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ $mission['xp'] }} XP</span>
                <span class="lq-home-chip"><span aria-hidden="true">⏱️</span> {{ $mission['time'] }}</span>
                <span class="lq-home-chip"><span aria-hidden="true">🏆</span> {{ $mission['difficulty'] }}</span>
            </div>

            <button type="button" wire:click="startMission" class="lq-home-btn lq-home-btn--block">
                <span aria-hidden="true">▶️</span>
                {{ __('localization.start_mission') }}
            </button>

        </section>
    @else
        <section class="lq-home-card lq-home-pop">
            <p class="lq-home-hint" style="text-align:center">{{ __('localization.no_featured_mission') }}</p>
        </section>
    @endif
</div>