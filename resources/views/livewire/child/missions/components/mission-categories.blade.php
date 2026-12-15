<div>
    <h2 class="lq-home-title" style="margin-bottom: 0.5rem">
        <span aria-hidden="true">🧭</span>
        {{ __('localization.explore_missions') }}
    </h2>

    <div class="lq-kid-chips">
        @foreach($categories as $category)
            <button
                type="button"
                wire:click="selectCategory('{{ $category['name'] }}')"
                class="lq-kid-chip {{ $selectedCategory === $category['name'] ? 'is-selected' : '' }}"
                @if($selectedCategory === $category['name']) aria-pressed="true" @else aria-pressed="false" @endif
            >
                <span aria-hidden="true">
                    <x-lq.world-icon :name="$category['icon'] ?? null" class="h-5 w-5" fallback="🌍" />
                </span>
                <span>{{ $category['label'] ?? $category['name'] }}</span>
            </button>
        @endforeach
    </div>
</div>