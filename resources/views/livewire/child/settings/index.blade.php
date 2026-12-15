<x-child.layout.app-shell theme="sky">
    <div class="lq-home lq-kid">

        <a href="{{ route('child.dashboard') }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_my_universe') }}
        </a>

        <section class="lq-kid-header lq-home-pop" style="--hdr-a:#3b73f0;--hdr-b:#7c52f0;--hdr-deep:#2552c4">
            <span class="lq-kid-header__emoji" aria-hidden="true">⚙️</span>

            <div>
                <h1>{{ __('localization.settings') }}</h1>
                <p>{{ __('localization.make_learning_yours') }}</p>
            </div>
        </section>

        @if (session()->has('settings_saved'))
            <div role="status" class="lq-kid-toast">✅ {{ session('settings_saved') }}</div>
        @endif

        <form wire:submit="save" class="lq-home" style="gap: 1.25rem">

            <section class="lq-home-card">
                <h2 class="lq-home-title">
                    <span aria-hidden="true">🎮</span>
                    {{ __('localization.learning_experience') }}
                </h2>
                <p class="lq-home-hint">{{ __('localization.learning_preferences_description') }}</p>

                <div class="lq-kid-setting" style="margin-top: 1rem">
                    <div>
                        <label for="soundEffects">🔊 {{ __('localization.sound_effects') }}</label>
                        <p class="lq-home-hint">{{ __('localization.sound_effects_description') }}</p>
                    </div>

                    <input id="soundEffects" type="checkbox" wire:model="soundEffects" role="switch" class="lq-kid-switch">
                </div>

                <div class="lq-kid-setting">
                    <div>
                        <label for="reducedAnimations">🐢 {{ __('localization.reduce_animations') }}</label>
                        <p class="lq-home-hint">{{ __('localization.reduced_animations_description') }}</p>
                    </div>

                    <input id="reducedAnimations" type="checkbox" wire:model="reducedAnimations" role="switch" class="lq-kid-switch">
                </div>
            </section>

            <section class="lq-home-card">
                <h2 class="lq-home-title">
                    <span aria-hidden="true">🛡️</span>
                    {{ __('localization.account_privacy') }}
                </h2>

                <p class="lq-home-hint">
                    {{ __('localization.parent_caregiver_help') }}
                    {{ __('localization.account_security_notice') }}
                </p>

                <a href="{{ route('child.profile') }}" class="lq-kid-back" style="margin-top: 0.9rem">
                    {{ __('localization.view_my_profile') }} <span aria-hidden="true">→</span>
                </a>
            </section>

            <div class="lq-kid-actions">
                <a href="{{ route('child.dashboard') }}" class="lq-home-btn lq-home-btn--ghost">
                    {{ __('localization.cancel') }}
                </a>

                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="lq-home-btn lq-home-btn--mint">
                    <span wire:loading.remove wire:target="save">{{ __('localization.save_settings') }}</span>
                    <span wire:loading wire:target="save">{{ __('localization.saving') }}</span>
                </button>
            </div>

        </form>

    </div>
</x-child.layout.app-shell>