@props(['achievements' => []])

@php
    $earned = array_slice($achievements, 0, 6);
    $empty = max(0, 6 - count($earned));
@endphp

<section id="recent-achievements" class="lq-home-card lq-home-pop" aria-labelledby="home-stickers-title">

    <h2 id="home-stickers-title" class="lq-home-title">
        <span aria-hidden="true">🏆</span>
        {{ __('localization.home_my_stickers') }}
    </h2>

    <div class="lq-home-stickers">

        @foreach($earned as $i => $achievement)
            <figure class="lq-home-sticker" style="--tilt: {{ ($i % 2 === 0 ? -4 : 4) }}deg">
                <span class="lq-home-sticker__face" aria-hidden="true">
                    @if(! empty($achievement['icon']) && str_starts_with($achievement['icon'], 'heroicon-'))
                        <x-dynamic-component :component="$achievement['icon']" />
                    @else
                        🏅
                    @endif
                </span>
                <figcaption>{{ $achievement['name'] }}</figcaption>
            </figure>
        @endforeach

        @for($i = 0; $i < $empty; $i++)
            <figure class="lq-home-sticker is-empty">
                <span class="lq-home-sticker__face" aria-hidden="true">?</span>
            </figure>
        @endfor

    </div>

    @if(count($earned) === 0)
        <p class="lq-home-hint">{{ __('localization.home_stickers_hint') }}</p>
    @endif

</section>