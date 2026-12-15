<div>
    @if($adventure)
        <section class="lq-home-card lq-home-go lq-home-pop" aria-labelledby="featured-adventure-title">

            <h2 id="featured-adventure-title" class="lq-home-title">
                <span aria-hidden="true">⭐</span>
                {{ __('localization.featured_adventure') }}
            </h2>

            <div class="lq-kid-feature">
                <span class="lq-home-adventure__icon" aria-hidden="true">
                    <x-lq.world-icon :name="$adventure['icon'] ?? null" fallback="🚀" class="h-9 w-9" />
                </span>

                <div>
                    <p class="lq-home-go__course">{{ $adventure['title'] }}</p>
                    <p class="lq-home-go__lesson">{{ $adventure['description'] }}</p>

                    <div class="lq-home-chips" style="margin-top: 0.6rem">
                        <span class="lq-home-chip"><span aria-hidden="true">⭐</span> +{{ $adventure['xp'] }} XP</span>
                    </div>
                </div>
            </div>

            <button type="button" wire:click="startAdventure" class="lq-home-btn lq-home-btn--block">
                <span aria-hidden="true">🚀</span>
                {{ __('localization.start_adventure') }}
            </button>

        </section>
    @endif
</div>