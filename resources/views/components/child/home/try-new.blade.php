@props(['adventures' => []])

@if(count($adventures) > 0)
<section class="lq-home-card lq-home-pop lq-home-optional" aria-labelledby="home-new-title">

    <h2 id="home-new-title" class="lq-home-title">
        <span aria-hidden="true">✨</span>
        {{ __('localization.home_try_new') }}
    </h2>

    <div class="lq-home-adventures">
        @foreach($adventures as $adventure)
            <div class="lq-home-adventure">

                <span class="lq-home-adventure__icon" aria-hidden="true">
                    <x-lq.world-icon
                        :name="$adventure['icon'] ?? null"
                        fallback="🚀"
                        class="h-7 w-7"
                    />
                </span>

                <h3>{{ $adventure['title'] }}</h3>

                <button
                    type="button"
                    wire:click="explore({{ $adventure['id'] }})"
                    class="lq-home-btn lq-home-btn--mint lq-home-btn--block"
                >
                    {{ __('localization.home_lets_try') }}
                </button>

            </div>
        @endforeach
    </div>

</section>
@endif