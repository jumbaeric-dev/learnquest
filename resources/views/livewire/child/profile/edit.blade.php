<x-child.layout.app-shell
    theme="sky"
    :explorer="[
        'name' => trim($first_name . ' ' . $last_name),
        'level' => app(\App\Services\Child\Context\CurrentChildService::class)->current()?->level ?? 1,
        'xp' => app(\App\Services\Child\Context\CurrentChildService::class)->current()?->xp ?? 0,
        'streak' => app(\App\Services\Child\Context\CurrentChildService::class)->current()?->streak?->current_streak ?? 0,
    ]">

    <div class="lq-home lq-kid">

        <a href="{{ route('child.profile') }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_my_profile') }}
        </a>

        <section class="lq-kid-header lq-home-pop" style="--hdr-a:#0f9f7c;--hdr-b:#3b73f0;--hdr-deep:#07775c">
            <span class="lq-kid-header__emoji" aria-hidden="true">✏️</span>

            <div>
                <h1>{{ __('localization.edit_my_profile') }}</h1>
                <p>{{ __('localization.make_it_yours') }}</p>
            </div>
        </section>

        <form wire:submit="save" class="lq-home" style="gap: 1.25rem">

            <section class="lq-home-card">
                <h2 class="lq-home-title">
                    <span aria-hidden="true">🎭</span>
                    {{ __('localization.choose_explorer_avatar') }}
                </h2>
                <p class="lq-home-hint">{{ __('localization.pick_representative_character') }}</p>

                <div class="lq-kid-avatars">
                    @foreach ($availableAvatars as $option)
                        <button
                            type="button"
                            wire:key="avatar-{{ $loop->index }}"
                            wire:click="$set('avatar', '{{ $option }}')"
                            aria-label="{{ __('localization.choose_avatar', ['avatar' => $option]) }}"
                            aria-pressed="{{ $avatar === $option ? 'true' : 'false' }}"
                        >
                            {{ $option }}
                        </button>
                    @endforeach
                </div>

                @error('avatar')
                    <p class="lq-kid-error">{{ $message }}</p>
                @enderror
            </section>

            <section class="lq-home-card">
                <h2 class="lq-home-title">
                    <span aria-hidden="true">🪪</span>
                    {{ __('localization.my_details') }}
                </h2>

                <div class="lq-kid-fields lq-kid-fields--2">
                    <div>
                        <label for="first_name" class="lq-kid-label">{{ __('localization.first_name') }}</label>
                        <input id="first_name" type="text" wire:model="first_name" maxlength="50" autocomplete="given-name" required class="lq-kid-input">
                        @error('first_name') <p class="lq-kid-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="last_name" class="lq-kid-label">{{ __('localization.last_name') }}</label>
                        <input id="last_name" type="text" wire:model="last_name" maxlength="50" autocomplete="family-name" class="lq-kid-input">
                        @error('last_name') <p class="lq-kid-error">{{ $message }}</p> @enderror
                    </div>

                    <div style="grid-column: 1 / -1">
                        <label for="date_of_birth" class="lq-kid-label">🎂 {{ __('localization.birthday') }}</label>
                        <input
                            id="date_of_birth"
                            type="date"
                            wire:model="date_of_birth"
                            max="{{ now()->subDay()->toDateString() }}"
                            autocomplete="bday"
                            class="lq-kid-input"
                            style="max-width: 24rem">
                        <p class="lq-home-hint">{{ __('localization.birthday_personalise') }}</p>
                        @error('date_of_birth') <p class="lq-kid-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <div class="lq-kid-actions">
                <a href="{{ route('child.profile') }}" class="lq-home-btn lq-home-btn--ghost">
                    {{ __('localization.cancel') }}
                </a>

                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="lq-home-btn lq-home-btn--mint">
                    <span wire:loading.remove wire:target="save">{{ __('localization.save_changes') }}</span>
                    <span wire:loading wire:target="save">{{ __('localization.saving') }}</span>
                </button>
            </div>

        </form>

    </div>

</x-child.layout.app-shell>