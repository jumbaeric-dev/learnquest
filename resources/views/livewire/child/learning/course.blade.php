<x-child.layout.app-shell
    :theme="$theme"
    :explorer="$explorer"
    active="courses">

    <div class="lq-home lq-kid">

        <a href="{{ route('child.explore') }}" class="lq-kid-back">
            <span aria-hidden="true">←</span> {{ __('localization.back_to_explore') }}
        </a>

        <section
            class="lq-kid-hero lq-kid-hero--split lq-home-pop"
            style="--hero-a: {{ $course->subject?->theme_color ?? '#6d5efc' }}"
            aria-labelledby="course-title"
        >
            <div class="lq-kid-hero__top">
                <span class="lq-kid-hero__icon" aria-hidden="true">
                    <x-lq.world-icon :name="$course->subject?->icon" fallback="📘" class="h-10 w-10" />
                </span>

                <div>
                    <div class="lq-kid-hero__tags">
                        @if ($course->subject)
                            <span class="lq-kid-tag">🌍 {{ $course->subject->localized('name') }}</span>
                        @endif

                        @if ($course->age_group)
                            <span class="lq-kid-tag">{{ __('localization.course_age_group', ['ages' => $course->age_group]) }}</span>
                        @endif
                    </div>

                    <h1 id="course-title">{{ $course->localized('title') }}</h1>

                    @if ($course->localized('description'))
                        <p class="lq-kid-hero__text">{{ $course->localized('description') }}</p>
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
                    {{ __('localization.lessons_completed_count', ['completed' => $this->completedLessons, 'total' => $this->totalLessons]) }}
                </p>
            </div>
        </section>

        <div class="lq-kid-statgrid lq-kid-statgrid--4">
            <div class="lq-home-stat" style="--stat-bg:#e9e2ff">
                <span class="lq-home-stat__emoji" aria-hidden="true">📦</span>
                <strong>{{ $course->modules->count() }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.modules') }}</span>
            </div>

            <div class="lq-home-stat" style="--stat-bg:#dcefff">
                <span class="lq-home-stat__emoji" aria-hidden="true">📖</span>
                <strong>{{ $this->totalLessons }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.lessons') }}</span>
            </div>

            <div class="lq-home-stat" style="--stat-bg:#d9f7ec">
                <span class="lq-home-stat__emoji" aria-hidden="true">✅</span>
                <strong>{{ $this->completedLessons }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.completed') }}</span>
            </div>

            <div class="lq-home-stat" style="--stat-bg:#fff3c4">
                <span class="lq-home-stat__emoji" aria-hidden="true">⭐</span>
                <strong>{{ number_format($this->totalXp) }}</strong>
                <span class="lq-home-stat__label">{{ __('localization.total_xp') }}</span>
            </div>
        </div>

        <h2 class="lq-home-title">
            <span aria-hidden="true">🗺️</span>
            {{ __('localization.adventure_map') }}
        </h2>
        <p class="lq-home-hint" style="margin-top:-0.75rem">{{ __('localization.complete_each_lesson') }}</p>

        @php
            $nextLessonFound = false;
        @endphp

        @forelse ($course->modules as $moduleIndex => $module)
            <section class="lq-home-card" aria-labelledby="module-{{ $module->id }}">

                <div class="lq-kid-module__head">
                    <span class="lq-kid-module__num" aria-hidden="true">{{ $moduleIndex + 1 }}</span>

                    <div>
                        <h3 id="module-{{ $module->id }}" class="lq-kid-row__title">{{ $module->localized('title') }}</h3>

                        @if ($module->localized('description'))
                            <p class="lq-kid-row__desc">{{ $module->localized('description') }}</p>
                        @endif
                    </div>
                </div>

                <div class="lq-kid-rows">
                    @forelse ($module->lessons as $lessonIndex => $lesson)
                        @php
                            $completed = $this->isLessonCompleted($lesson->id);
                            $isNext = $this->isCurrentCourse && ! $completed && ! $nextLessonFound;

                            if ($isNext) {
                                $nextLessonFound = true;
                            }
                        @endphp

                        <article
                            wire:key="lesson-{{ $lesson->id }}"
                            @class(['lq-kid-row', 'is-done' => $completed, 'is-next' => $isNext, 'is-locked' => ! $completed && ! $isNext])
                        >
                            <span class="lq-kid-dot" aria-hidden="true">
                                @if ($completed) ✓ @else {{ $lessonIndex + 1 }} @endif
                            </span>

                            <div class="lq-kid-row__body">
                                <h4 class="lq-kid-row__title">
                                    {{ $lesson->localized('title') }}

                                    @if ($isNext)
                                        <span class="lq-kid-pill lq-kid-pill--next">{{ __('localization.up_next') }}</span>
                                    @endif
                                </h4>

                                @if ($lesson->localized('description'))
                                    <p class="lq-kid-row__desc">{{ $lesson->localized('description') }}</p>
                                @endif

                                <p class="lq-kid-row__meta">
                                    ⏱ {{ $lesson->estimated_minutes ?? 5 }} minutes · ⭐ {{ $lesson->xp_reward }} XP
                                </p>
                            </div>

                            <div class="lq-kid-row__action">
                                @if ($completed)
                                    <span class="lq-kid-pill lq-kid-pill--done">✓ {{ __('localization.completed') }}</span>

                                    <a href="{{ route('learn.lesson', $lesson) }}" class="lq-home-btn lq-home-btn--ghost lq-home-btn--sm">
                                        {{ __('localization.review') }}
                                    </a>
                                @elseif ($isNext)
                                    <a href="{{ route('learn.lesson', $lesson) }}" class="lq-home-btn lq-home-btn--sm">
                                        ▶ Continue
                                    </a>
                                @else
                                    <span class="lq-kid-pill lq-kid-pill--lock">
                                        🔒 {{ $this->isCurrentCourse ? 'Complete the previous lesson first' : 'Start this course from the Adventure Path first' }}
                                    </span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <x-lq.empty-state
                            icon="📭"
                            :title="__('localization.no_lessons_yet')"
                            :message="__('localization.module_no_lessons')" />
                    @endforelse
                </div>

            </section>
        @empty
            <x-lq.empty-state
                icon="🚀"
                :title="__('localization.adventure_preparing')"
                :message="__('localization.course_no_lessons')"
                :action="__('localization.back_to_explore')"
                href="{{ route('child.explore') }}" />
        @endforelse

    </div>

</x-child.layout.app-shell>