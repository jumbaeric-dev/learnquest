@php
    $palette = [
        ['#e8457c', '#b92d5e'],
        ['#f2680c', '#c24f00'],
        ['#0f9f7c', '#07775c'],
        ['#3b73f0', '#2552c4'],
        ['#7c52f0', '#5a35c4'],
    ];
@endphp

<div id="learning-worlds">
    <section class="lq-home-card lq-home-pop" aria-labelledby="learning-worlds-title">

        <h2 id="learning-worlds-title" class="lq-home-title">
            <span aria-hidden="true">🌍</span>
            {{ __('localization.learning_worlds_title') }}
        </h2>

        <p class="lq-home-hint">{{ __('localization.choose_next_adventure') }}</p>

        <div class="lq-kid-worldcards">
            @foreach($worlds as $index => $world)
                @php
                    $colors = $palette[$index % count($palette)];
                    $percent = max(0, min(100, (int) ($world['progress'] ?? 0)));
                @endphp

                <article
                    wire:key="world-{{ $world['slug'] }}"
                    class="lq-kid-worldcard {{ $world['locked'] ? 'is-locked' : '' }}"
                    style="--tile: {{ $colors[0] }}; --tile-deep: {{ $colors[1] }}"
                >
                    <span class="lq-home-world__emoji" aria-hidden="true">
                        <x-lq.world-icon :name="$world['icon'] ?? null" fallback="🌎" class="h-9 w-9" />
                    </span>

                    <div>
                        <h3>{{ $world['title'] }}</h3>
                        <p>{{ $world['description'] }}</p>
                    </div>

                    <div
                        class="lq-home-track"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $percent }}"
                        aria-label="{{ $world['title'] }}"
                    >
                        <div class="lq-home-fill" style="width: {{ $percent }}%"></div>
                    </div>

                    <div class="lq-home-chips">
                        <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ $world['xp'] }} XP</span>
                    </div>

                    @if($world['locked'])
                        <span class="lq-kid-pill lq-kid-pill--lock" style="align-self:flex-start">🔒</span>
                    @else
                        <a href="{{ route('child.world', $world['slug']) }}" class="lq-home-btn lq-home-btn--ghost lq-home-btn--block">
                            {{ __('localization.enter_world') }}
                        </a>
                    @endif
                </article>
            @endforeach
        </div>

    </section>
</div>