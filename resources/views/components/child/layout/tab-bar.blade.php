@props(['active' => null])

@php
    $onProfile = request()->routeIs('child.profile', 'child.profile.edit', 'child.settings');

    $tabs = [
        ['key' => 'dashboard', 'icon' => '🏠', 'label' => __('localization.tab_home'), 'href' => route('child.dashboard')],
        ['key' => 'worlds', 'icon' => '🌍', 'label' => __('localization.worlds'), 'href' => route('child.explore', ['section' => 'worlds']) . '#learning-worlds'],
        ['key' => 'courses', 'icon' => '📚', 'label' => __('localization.courses'), 'href' => route('child.missions')],
    ];
@endphp

<div class="lq-tabbar-spacer" aria-hidden="true"></div>

<nav class="lq-tabbar" aria-label="{{ __('localization.tab_navigation_label') }}">

    @foreach($tabs as $tab)
        <a
            href="{{ $tab['href'] }}"
            class="lq-tabbar__item {{ $active === $tab['key'] ? 'is-active' : '' }}"
            @if($active === $tab['key']) aria-current="page" @endif
        >
            <span class="lq-tabbar__icon" aria-hidden="true">{{ $tab['icon'] }}</span>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach

    <button type="button" class="lq-tabbar__item" @click="$dispatch('open-nova-chat')">
        <span class="lq-tabbar__icon" aria-hidden="true">🤖</span>
        <span>{{ __('localization.tab_nova') }}</span>
    </button>

    <a
        href="{{ route('child.profile') }}"
        class="lq-tabbar__item {{ $onProfile ? 'is-active' : '' }}"
        @if($onProfile) aria-current="page" @endif
    >
        <span class="lq-tabbar__icon" aria-hidden="true">🙂</span>
        <span>{{ __('localization.tab_me') }}</span>
    </a>

</nav>