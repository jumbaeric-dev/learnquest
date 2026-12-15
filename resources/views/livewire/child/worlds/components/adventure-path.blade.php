<div>
    <section class="lq-home-card lq-home-pop" aria-labelledby="adventure-title">

        <h2 id="adventure-title" class="lq-home-title">
            <span aria-hidden="true">🗺️</span>
            {{ __('localization.your_adventure') }}
        </h2>

        <p class="lq-home-hint">{{ __('localization.unlock_galaxy_prompt') }}</p>

        <div class="lq-kid-path">
            @foreach($nodes as $node)
                @php $locked = $node['status'] === 'locked'; @endphp

                <div wire:key="adventure-node-{{ $node['id'] }}" class="lq-kid-node is-{{ $node['status'] }}">

                    <button
                        type="button"
                        wire:click="startCourse({{ $node['id'] }})"
                        @disabled($locked)
                        class="lq-kid-node__orb"
                        aria-label="{{ $node['title'] }}"
                    >
                        @if($node['status'] === 'completed')
                            ✓
                        @else
                            <x-lq.world-icon :name="$node['icon'] ?? null" fallback="📘" class="h-8 w-8" />
                        @endif
                    </button>

                    <div class="lq-kid-node__card">
                        <h3>{{ $node['title'] }}</h3>
                        <p>{{ $node['description'] }}</p>

                        <div class="lq-home-chips">
                            <span class="lq-home-chip"><span aria-hidden="true">⭐</span> +{{ $node['xp'] }} XP</span>
                        </div>

                        @if($node['status'] === 'completed')
                            <span class="lq-kid-pill lq-kid-pill--done">✓ {{ __('localization.completed_status') }}</span>
                        @elseif($node['status'] === 'current')
                            <button type="button" wire:click="startCourse({{ $node['id'] }})" class="lq-home-btn lq-home-btn--sm">
                                {{ __('localization.start_adventure') }}
                            </button>
                        @elseif($node['status'] === 'locked')
                            <span class="lq-kid-pill lq-kid-pill--lock">🔒 {{ __('localization.complete_previous_adventure') }}</span>
                        @elseif($node['status'] === 'reward')
                            <span class="lq-kid-pill">🎁 {{ __('localization.special_reward') }}</span>
                        @else
                            <button type="button" wire:click="startCourse({{ $node['id'] }})" class="lq-home-btn lq-home-btn--mint lq-home-btn--sm">
                                {{ __('localization.start_adventure') }}
                            </button>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

    </section>
</div>