@props(['skills' => []])

@if(count($skills) > 0)
<section class="lq-home-card lq-home-pop lq-home-optional" aria-labelledby="home-skills-title">

    <h2 id="home-skills-title" class="lq-home-title">
        <span aria-hidden="true">💪</span>
        {{ __('localization.home_superpowers') }}
    </h2>

    <div class="lq-home-skills">
        @foreach($skills as $skill)
            @php $percent = max(0, min(100, (int) $skill['progress'])); @endphp

            <div>
                <div class="lq-home-skill__row">
                    <span>{{ $skill['name'] }}</span>
                    <span>{{ $percent }}%</span>
                </div>

                <div
                    class="lq-home-track"
                    role="progressbar"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="{{ $percent }}"
                    aria-label="{{ $skill['name'] }}"
                >
                    <div class="lq-home-fill" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        @endforeach
    </div>

</section>
@endif