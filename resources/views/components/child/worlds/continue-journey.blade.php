<section class="lq-home-card lq-home-go lq-home-pop" aria-label="{{ __('localization.continue_where_left_off') }}">

    <h2 class="lq-home-title">
        <span aria-hidden="true">🚀</span>
        {{ __('localization.continue_where_left_off') }}
    </h2>

    <div>
        <p class="lq-home-go__course">{{ $journey['course'] }}</p>
        <p class="lq-home-go__lesson">{{ $journey['lesson'] }}</p>
    </div>

    <div
        class="lq-home-track"
        role="progressbar"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="{{ (int) $journey['progress'] }}"
    >
        <div class="lq-home-fill" style="width: {{ (int) $journey['progress'] }}%"></div>
    </div>

    <button type="button" wire:click="continueJourney" class="lq-home-btn lq-home-btn--block">
        {{ $journey['buttonText'] }}
    </button>

</section>