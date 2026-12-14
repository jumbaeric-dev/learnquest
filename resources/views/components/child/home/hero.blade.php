@props(['welcome'])

<section class="lq-home-hero lq-home-pop" aria-labelledby="home-hello">

    <div class="lq-home-nova" aria-hidden="true">🤖</div>

    <div class="lq-home-bubble">

        <h1 id="home-hello" class="lq-home-hello">
            <span class="lq-home-wave" aria-hidden="true">👋</span>
            {{ $welcome['greeting'] }}
        </h1>

        <p class="lq-home-sub">{{ $welcome['headline'] }}</p>

        <p class="lq-home-msg">{{ $welcome['message'] }}</p>

        <button type="button" wire:click="openNova" class="lq-home-pill">
            <span aria-hidden="true">💬</span>
            {{ __('localization.home_ask_nova') }}
        </button>

    </div>

</section>