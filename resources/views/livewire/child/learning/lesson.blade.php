<x-child.layout.app-shell
    :theme="$theme"
    :explorer="$explorer"
    active="courses"
>
    @php
        $course = $lesson->module->course;
    @endphp

    <div class="lq-home lq-kid">

        <a href="{{ route('learn.course', $course) }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_course') }}
        </a>

        <section
            class="lq-kid-hero lq-kid-hero--split lq-home-pop"
            style="--hero-a: {{ $course->subject?->theme_color ?? '#6d5efc' }}"
            aria-labelledby="lesson-title"
        >
            <div class="lq-kid-hero__top">
                <span class="lq-kid-hero__icon" aria-hidden="true">
                    <x-lq.world-icon :name="$course->subject?->icon" fallback="📘" class="h-10 w-10" />
                </span>

                <div>
                    <div class="lq-kid-hero__tags">
                        <span class="lq-kid-tag">📚 {{ $course->localized('title') }}</span>

                        @if ($lesson->estimated_minutes)
                            <span class="lq-kid-tag">⏱ {{ $lesson->estimated_minutes }} min</span>
                        @endif
                    </div>

                    <h1 id="lesson-title">{{ $lesson->localized('title') }}</h1>

                    @if ($lesson->localized('description'))
                        <p class="lq-kid-hero__text">{{ $lesson->localized('description') }}</p>
                    @endif
                </div>
            </div>

            <div class="lq-kid-meter">
                <div class="lq-kid-meter__head">
                    <span>{{ __('localization.your_progress') }}</span>
                    <strong>{{ $this->progressPercentage }}%</strong>
                </div>

                <div
                    class="lq-home-track"
                    role="progressbar"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="{{ $this->progressPercentage }}"
                >
                    <div class="lq-home-fill" style="width: {{ $this->progressPercentage }}%"></div>
                </div>

                <p class="lq-kid-meter__meta">
                    @if ($this->isCompleted)
                        {{ __('localization.lesson_completed_amazing') }}
                    @else
                        {{ __('localization.activities_completed_count', ['completed' => $this->completedActivities, 'total' => $this->totalActivities]) }}
                    @endif
                </p>
            </div>
        </section>

        <div class="lq-kid-statgrid lq-kid-statgrid--3">
            <div class="lq-home-stat" style="--stat-bg:#e9e2ff">
                <span class="lq-home-stat__emoji" aria-hidden="true">🎯</span>
                <strong>{{ $this->totalActivities }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.activities') }}</span>
            </div>

            <div class="lq-home-stat" style="--stat-bg:#d9f7ec">
                <span class="lq-home-stat__emoji" aria-hidden="true">✅</span>
                <strong>{{ $this->completedActivities }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.completed') }}</span>
            </div>

            <div class="lq-home-stat" style="--stat-bg:#fff3c4">
                <span class="lq-home-stat__emoji" aria-hidden="true">⭐</span>
                <strong>{{ $lesson->xp_reward ?? 0 }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.lesson_xp') }}</span>
            </div>
        </div>

        <h2 class="lq-home-title">
            <span aria-hidden="true">🧩</span>
            {{ __('localization.activities') }}
        </h2>
        <p class="lq-home-hint" style="margin-top:-0.75rem">{{ __('localization.finish_every_activity') }}</p>

        @php
            $nextActivityFound = false;
        @endphp

        @if ($lesson->activities->isNotEmpty())
            <section class="lq-home-card">
                <div class="lq-kid-rows">
                    @foreach ($lesson->activities as $index => $activity)
                        @php
                            $completed = $this->isActivityCompleted($activity->id);
                            $isNext = ! $this->isCompleted && ! $completed && ! $nextActivityFound;

                            if ($isNext) {
                                $nextActivityFound = true;
                            }

                            [$typeIcon, $typeLabel] = match ($activity->activity_type) {
                                'quiz' => ['❓', __('localization.quiz')],
                                'story' => ['📖', __('localization.story')],
                                'project' => ['🛠️', __('localization.project')],
                                'ai_chat' => ['🤖', __('localization.chat_with_ai')],
                                'coding_challenge' => ['💻', __('localization.coding_challenge')],
                                'video' => ['🎬', __('localization.video')],
                                default => ['🎯', ucfirst(str_replace('_', ' ', (string) $activity->activity_type))],
                            };
                        @endphp

                        <article
                            wire:key="activity-{{ $activity->id }}"
                            @class(['lq-kid-row', 'is-done' => $completed, 'is-next' => $isNext, 'is-locked' => ! $completed && ! $isNext])
                        >
                            <span class="lq-kid-dot" aria-hidden="true">
                                @if ($completed) ✓ @else {{ $typeIcon }} @endif
                            </span>

                            <div class="lq-kid-row__body">
                                <h3 class="lq-kid-row__title">
                                    {{ $activity->localized('title') }}

                                    @if ($isNext)
                                        <span class="lq-kid-pill lq-kid-pill--next">{{ __('localization.up_next') }}</span>
                                    @endif
                                </h3>

                                <p class="lq-kid-row__meta">
                                    {{ $typeIcon }} {{ $typeLabel }} · ⭐ {{ $activity->xp_reward }} XP
                                </p>
                            </div>

                            <div class="lq-kid-row__action">
                                @if ($completed)
                                    <span class="lq-kid-pill lq-kid-pill--done">✓ {{ __('localization.completed') }}</span>

                                    <a href="{{ route('learn.activity', $activity) }}" class="lq-home-btn lq-home-btn--ghost lq-home-btn--sm">
                                        {{ __('localization.review') }}
                                    </a>
                                @elseif ($isNext)
                                    <a href="{{ route('learn.activity', $activity) }}" class="lq-home-btn lq-home-btn--sm">
                                        {{ __('localization.start') }}
                                    </a>
                                @else
                                    <span class="lq-kid-pill lq-kid-pill--lock">
                                        🔒 {{ __('localization.complete_previous_activity') }}
                                    </span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @else
            <x-lq.empty-state
                icon="🚀"
                title="{{ __('localization.activities_on_the_way') }}"
                message="{{ __('localization.no_activities_yet') }}"
                :action="__('localization.back_to_course')"
                href="{{ route('learn.course', $course) }}"
            />
        @endif

        @if ($this->isCompleted)
            <section class="lq-home-card lq-kid-celebrate lq-home-pop">
                <div class="lq-kid-confetti" aria-hidden="true">
                    <span style="--x:10%;--d:0s">🎉</span>
                    <span style="--x:30%;--d:.3s">⭐</span>
                    <span style="--x:55%;--d:.1s">🎊</span>
                    <span style="--x:75%;--d:.4s">✨</span>
                    <span style="--x:90%;--d:.2s">🌟</span>
                </div>

                <span class="lq-kid-celebrate__emoji" aria-hidden="true">🎉</span>
                <h2>{{ __('localization.lesson_complete') }}</h2>
                <p>{{ __('localization.lesson_finish_message') }}</p>

                <a href="{{ route('learn.course', $course) }}" class="lq-home-btn">
                    🗺️ {{ __('localization.back_to_adventure_map') }}
                </a>
            </section>
        @endif

    </div>

</x-child.layout.app-shell>