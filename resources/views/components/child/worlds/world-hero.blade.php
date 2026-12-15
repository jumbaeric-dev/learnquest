<section class="lq-kid-hero lq-home-pop" style="--hero-a: {{ $hero['themeColor'] }}" aria-labelledby="world-title">

    @if($hero['coverImage'])
        <img src="{{ asset('storage/' . $hero['coverImage']) }}" alt="" class="lq-kid-hero__cover">
    @endif

    <div class="lq-kid-hero__top">
        <span class="lq-kid-hero__icon" aria-hidden="true">
            <x-lq.world-icon :name="$hero['icon'] ?? null" fallback="🌍" class="h-10 w-10" />
        </span>

        <div>
            <h1 id="world-title">{{ $hero['name'] }}</h1>

            @if($hero['tagline'])
                <p class="lq-kid-hero__text">{{ $hero['tagline'] }}</p>
            @endif
        </div>
    </div>

    @if($hero['storyIntro'])
        <p class="lq-kid-hero__text">{{ $hero['storyIntro'] }}</p>
    @endif

    <div class="lq-home-chips">
        <span class="lq-home-chip"><span aria-hidden="true">📚</span> {{ $hero['courses'] }} {{ __('localization.world_courses') }}</span>
        <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ $hero['difficulty'] }}</span>

        @if($hero['heroCharacter'])
            <span class="lq-home-chip"><span aria-hidden="true">🧙</span> {{ $hero['heroCharacter'] }}</span>
        @endif
    </div>

    @if($journey)
        <button type="button" wire:click="continueJourney" class="lq-home-btn lq-home-btn--ghost">
            <span aria-hidden="true">▶️</span> {{ __('localization.continue_journey') }}
        </button>
    @endif

</section>