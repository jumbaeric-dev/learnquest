<x-child.layout.app-shell theme="sky">
    <div class="lq-home lq-kid">

        <a href="{{ route('child.explore', ['section' => 'worlds']) }}#learning-worlds" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.worlds') }}
        </a>

        <x-child.worlds.world-hero
            :hero="$world['hero']"
            :journey="$world['journey']" />

        @if($world['journey'])
            <x-child.worlds.continue-journey :journey="$world['journey']" />
        @endif

        <x-child.worlds.world-progress :progress="$world['progress']" />

        <livewire:child.worlds.components.adventure-path :courses="$world['courses']" />

    </div>
</x-child.layout.app-shell>