<x-child.layout.app-shell
    :theme="$theme"
    :explorer="$explorer"
    active="courses">

    @php
        $content = $activity->localizedContent();
        $options = is_array($content['options'] ?? null) ? $content['options'] : [];
        $hasQuestion = ! empty($content['question']);
        $passScore = config('learnquest.activity_pass_score', 70);
        $completed = (bool) $progress?->completed;
        $correctIndex = isset($content['answer']) ? (int) $content['answer'] : null;

        [$typeIcon, $typeLabel] = match ($activity->activity_type) {
            'quiz' => ['❓', __('localization.quiz')],
            'story' => ['📖', __('localization.story')],
            'project' => ['🛠️', __('localization.project')],
            'ai_chat' => ['🤖', __('localization.chat_with_ai')],
            'coding_challenge' => ['💻', __('localization.coding_challenge')],
            'video' => ['🎬', __('localization.video')],
            default => ['🎯', ucfirst(str_replace('_', ' ', (string) $activity->activity_type))],
        };

        $body = $content['instructions']
            ?? $content['story_text']
            ?? $content['project_description']
            ?? $content['challenge']
            ?? $content['goal']
            ?? null;

        $heroColor = $activity->lesson->module->course->subject?->theme_color ?? '#6d5efc';
    @endphp

    <div class="lq-home lq-kid">

        <a href="{{ route('learn.lesson', $activity->lesson) }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_lesson') }}
        </a>

        <section class="lq-kid-hero lq-home-pop" style="--hero-a: {{ $heroColor }}" aria-labelledby="activity-title">
            <div class="lq-kid-hero__top">
                <span class="lq-kid-hero__icon" aria-hidden="true">{{ $typeIcon }}</span>

                <div>
                    <div class="lq-kid-hero__tags">
                        <span class="lq-kid-tag">📘 {{ $activity->lesson->localized('title') }}</span>
                        <span class="lq-kid-tag">{{ $typeIcon }} {{ $typeLabel }}</span>
                    </div>

                    <h1 id="activity-title">{{ $activity->localized('title') }}</h1>
                </div>
            </div>

            <div class="lq-home-chips">
                <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ $activity->xp_reward }} XP</span>

                <span class="lq-home-chip">
                    @if ($completed)
                        {{ __('localization.completed_great_job') }}
                    @elseif ($hasQuestion)
                        {{ __('localization.score_threshold', ['score' => $passScore]) }}
                    @else
                        {{ __('localization.finish_activity_reward') }}
                    @endif
                </span>
            </div>
        </section>

        @if ($hasQuestion)

            <section class="lq-home-card lq-home-pop" aria-labelledby="quiz-question">

                <span class="lq-kid-pill">❓ {{ __('localization.question') }}</span>

                <h2 id="quiz-question" class="lq-kid-question" style="margin-top: 0.6rem">
                    {{ $content['question'] }}
                </h2>

                @if (! $submitted || $completed)
                    <div class="lq-kid-options">
                        @foreach ($options as $index => $option)
                            @php
                                $label = is_array($option)
                                    ? ($option['option'] ?? $option['label'] ?? $option['text'] ?? '')
                                    : $option;
                                $isCorrect = $submitted && $correctIndex === $index;
                            @endphp

                            <button
                                type="button"
                                wire:key="option-{{ $index }}"
                                wire:click="submitOption({{ $index }})"
                                wire:loading.attr="disabled"
                                wire:target="submitOption"
                                @disabled($submitted)
                                @class(['lq-kid-option', 'is-correct' => $isCorrect, 'is-dim' => $submitted && ! $isCorrect])
                            >
                                <span class="lq-kid-option__letter" aria-hidden="true">
                                    @if ($isCorrect) ✓ @else {{ chr(65 + $loop->index) }} @endif
                                </span>

                                <span>{{ $label }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

            </section>

        @else

            <section class="lq-home-card lq-home-pop">

                <span class="lq-kid-pill">{{ $typeIcon }} {{ $typeLabel }}</span>

                @if ($activity->activity_type === 'video')
                    @php($video = \App\Support\VideoEmbed::resolve($content['video_url'] ?? null))

                    @if ($video && $video['type'] === 'iframe')
                        <div class="aspect-video w-full overflow-hidden rounded-3xl bg-slate-900" style="margin-top: 1rem">
                            <iframe
                                src="{{ $video['src'] }}"
                                title="{{ $activity->localized('title') }}"
                                class="h-full w-full"
                                loading="lazy"
                                allow="encrypted-media; picture-in-picture"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen></iframe>
                        </div>
                    @elseif ($video && $video['type'] === 'file')
                        <video
                            class="aspect-video w-full rounded-3xl bg-slate-900"
                            style="margin-top: 1rem"
                            controls
                            playsinline
                            preload="metadata">
                            <source src="{{ $video['src'] }}">
                        </video>
                    @endif

                    @if (! empty($content['transcript']))
                        <details class="lq-kid-pill" style="display:block;margin-top:1rem;padding:1rem;border-radius:1.4rem" @if (! $video) open @endif>
                            <summary style="cursor:pointer;font-size:1.15rem;font-weight:800">
                                📖 {{ __('localization.story') }}
                            </summary>

                            <p class="lq-kid-text" style="margin-top:0.75rem;color:var(--home-ink)">{{ $content['transcript'] }}</p>
                        </details>
                    @endif
                @else
                    <p class="lq-kid-text" style="margin-top: 1rem">
                        {{ $body ?? __('localization.complete_activity_prompt') }}
                    </p>
                @endif

                @if (! empty($content['difficulty']))
                    <span class="lq-kid-pill lq-kid-pill--next" style="margin-top: 1rem">
                        {{ __('localization.difficulty') }}: {{ ucfirst($content['difficulty']) }}
                    </span>
                @endif

                @if (! $submitted)
                    <div style="margin-top: 1.25rem">
                        <button
                            type="button"
                            wire:click="complete"
                            wire:loading.attr="disabled"
                            wire:target="complete"
                            class="lq-home-btn lq-home-btn--block"
                        >
                            <span aria-hidden="true">✅</span>
                            {{ __('localization.complete_activity') }}
                        </button>
                    </div>
                @endif

            </section>

        @endif

        @if ($submitted)
            <section class="lq-home-card lq-kid-celebrate lq-home-pop">

                @if ($completed)
                    <div class="lq-kid-confetti" aria-hidden="true">
                        <span style="--x:8%;--d:0s">🎉</span>
                        <span style="--x:28%;--d:.3s">⭐</span>
                        <span style="--x:52%;--d:.1s">🎊</span>
                        <span style="--x:72%;--d:.4s">✨</span>
                        <span style="--x:90%;--d:.2s">🌟</span>
                    </div>

                    <span class="lq-kid-celebrate__emoji" aria-hidden="true">🎉</span>
                    <h2>{{ __('localization.activity_complete') }}</h2>

                    <div class="lq-kid-celebrate__stats">
                        <div class="lq-home-stat" style="--stat-bg:#d9f7ec">
                            <span class="lq-home-stat__emoji" aria-hidden="true">🎯</span>
                            <strong>{{ ($progress->score ?? 0) . '%' }}</strong>
                            <span class="lq-home-stat__label">{{ __('localization.score') }}</span>
                        </div>

                        <div class="lq-home-stat" style="--stat-bg:#fff3c4">
                            <span class="lq-home-stat__emoji" aria-hidden="true">⭐</span>
                            <strong>{{ ($progress->xp_earned ?? 0) . ' XP' }}</strong>
                            <span class="lq-home-stat__label">{{ __('localization.xp_earned') }}</span>
                        </div>
                    </div>

                    <a href="{{ route('learn.lesson', $activity->lesson) }}" class="lq-home-btn">
                        ← {{ __('localization.back_to_lesson') }}
                    </a>
                @else
                    <span class="lq-kid-celebrate__emoji" aria-hidden="true">🚀</span>
                    <h2>{{ __('localization.keep_exploring') }}</h2>

                    <div class="lq-kid-celebrate__stats" style="grid-template-columns: 1fr">
                        <div class="lq-home-stat" style="--stat-bg:#ffe3b3">
                            <span class="lq-home-stat__emoji" aria-hidden="true">🎯</span>
                            <strong>{{ ($progress?->score ?? $score ?? 0) . '%' }}</strong>
                            <span class="lq-home-stat__label">{{ __('localization.your_score') }}</span>
                        </div>
                    </div>

                    <p class="lq-home-hint">{{ __('localization.need_score_retry', ['score' => $passScore]) }}</p>

                    <button type="button" wire:click="retry" class="lq-home-btn">
                        {{ __('localization.try_again') }}
                    </button>
                @endif

            </section>
        @endif

    </div>

</x-child.layout.app-shell>