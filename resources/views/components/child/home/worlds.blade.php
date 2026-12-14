@props(['worlds' => []])

@php
    // Playful, readable colours (all pass large-text contrast with white).
    $palette = [
        ['#e8457c', '#b92d5e'],
        ['#f2680c', '#c24f00'],
        ['#0f9f7c', '#07775c'],
        ['#3b73f0', '#2552c4'],
        ['#7c52f0', '#5a35c4'],
    ];

    $emoji = [
        'self-discovery' => '🌟',
        'growth-habits' => '🌱',
        'people-relationships' => '🤝',
        'critical-thinking' => '🧩',
        'digital-life-safety' => '🛡️',
        'money-financial-wisdom' => '💰',
        'entrepreneurship-innovation' => '💡',
        'ai-future-intelligence' => '🤖',
        'coding-robotics-engineering' => '🚀',
        'science-nature-universe' => '🔬',
        'healthy-practical-life' => '🍎',
        'leadership-citizenship-global-futures' => '🌍',
        'math-number-sense' => '🔢',
    ];
@endphp

<section id="home-worlds" class="lq-home-card lq-home-pop" aria-labelledby="home-worlds-title">

    <h2 id="home-worlds-title" class="lq-home-title">
        <span aria-hidden="true">🌍</span>
        {{ __('localization.home_pick_world') }}
    </h2>

    <div class="lq-home-worlds">
        @foreach($worlds as $index => $world)
            @php $colors = $palette[$index % count($palette)]; @endphp

            <a
                href="{{ route('child.world', $world['slug']) }}"
                class="lq-home-world"
                style="--tile: {{ $colors[0] }}; --tile-deep: {{ $colors[1] }}"
            >
                <span class="lq-home-world__emoji" aria-hidden="true">
                    {{ $emoji[$world['slug']] ?? '🌎' }}
                </span>

                <span class="lq-home-world__name">{{ $world['name'] }}</span>

                <span class="lq-home-world__meta">
                    {{ $world['courses'] }} {{ __('localization.world_courses') }}
                </span>
            </a>
        @endforeach
    </div>

</section>