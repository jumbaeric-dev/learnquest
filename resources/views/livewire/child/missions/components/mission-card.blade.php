<div class="contents">
    <article class="lq-kid-course">

        <span class="lq-home-adventure__icon" aria-hidden="true">
            <x-lq.world-icon :name="$mission['icon'] ?? null" class="h-8 w-8" fallback="🚀" />
        </span>

        <div>
            <h3>{{ $mission['title'] }}</h3>
            <span class="lq-kid-pill">{{ $mission['category'] }}</span>
        </div>

        <p class="lq-kid-clamp">{{ $mission['description'] }}</p>

        <div class="lq-home-chips">
            <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ $mission['xp'] }} {{ __('localization.xp') }}</span>
            <span class="lq-home-chip"><span aria-hidden="true">⏱️</span> {{ $mission['time'] }}</span>
        </div>

        <button type="button" wire:click="startMission" class="lq-home-btn lq-home-btn--mint lq-home-btn--block">
            {{ __('localization.mission_start') }}
        </button>

    </article>
</div>