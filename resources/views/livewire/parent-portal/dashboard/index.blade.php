<x-parent-portal.layout.app-shell active="overview">
    <div class="parent-portal-dashboard space-y-7">
        @php
            $dailyActivity = $overview['daily_activity'] ?? [];
            $peakActivity = max(1, collect($dailyActivity)->max('activities') ?? 0);
        @endphp

        <section class="parent-dashboard-hero">
            <div class="parent-dashboard-hero__copy">
                <span class="parent-dashboard-kicker">{{ __('parent_dashboard.activity_summary', ['days' => $overview['window_days']]) }}</span>
                <h1>{{ __('parent_dashboard.welcome_back', ['name' => Str::before(auth()->user()->name, ' ')]) }}</h1>
                <p>Every little step adds up. Here's how your family is growing this week.</p>
            </div>
            <div class="parent-dashboard-hero__art" aria-hidden="true">🚀</div>
        </section>

        @if (empty($overview['children']))
            <x-lq.empty-state
                icon="🧑‍🚀"
                title="{{ __('parent_dashboard.no_explorers_title') }}"
                message="{{ __('parent_dashboard.no_explorers_message') }}" />
        @else
            <section class="parent-dashboard-summary" aria-label="Family learning summary">
                <div class="parent-dashboard-summary__heading">
                    <div>
                        <span class="parent-dashboard-kicker">YOUR FAMILY AT A GLANCE</span>
                        <h2>This week's progress</h2>
                    </div>
                    <span class="parent-dashboard-period">Last {{ $overview['window_days'] }} days</span>
                </div>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
                    <x-lq.stat-chip icon="🧑‍🚀" label="{{ __('parent_dashboard.explorers') }}" :value="$overview['family']['children']" />
                    <x-lq.stat-chip icon="⚡" label="{{ __('parent_dashboard.active_this_week') }}" :value="$overview['family']['active_children']" variant="success" />
                    <x-lq.stat-chip icon="✅" label="{{ __('parent_dashboard.activities_done') }}" :value="$overview['family']['activities']" variant="primary" />
                    <x-lq.stat-chip icon="📘" label="{{ __('parent_dashboard.lessons_done') }}" :value="$overview['family']['lessons']" variant="primary" />
                    <x-lq.stat-chip icon="🌟" label="{{ __('parent_dashboard.family_xp') }}" :value="number_format($overview['family']['xp'])" variant="reward" />
                    <x-lq.stat-chip icon="📅" label="{{ __('parent_dashboard.family_active_days') }}" :value="$overview['family']['active_days'] . '/' . $overview['window_days']" />
                    <x-lq.stat-chip icon="🏅" label="{{ __('parent_dashboard.badges_earned') }}" :value="$overview['family']['badges']" variant="reward" />
                </div>
            </section>

            <section class="parent-weekly-report lq-card" aria-labelledby="weekly-report-title">
                <div class="parent-weekly-report__header">
                    <div>
                        <span class="parent-dashboard-kicker">FAMILY ACTIVITY</span>
                        <h2 id="weekly-report-title">A week of learning</h2>
                        <p>Completed activities across all your children's profiles.</p>
                    </div>
                    <div class="parent-weekly-report__total">
                        <strong>{{ number_format($overview['family']['activities']) }}</strong>
                        <span>activities</span>
                    </div>
                </div>
                <div class="parent-weekly-chart" role="img" aria-label="Daily completed activities for the last seven days">
                    @foreach ($dailyActivity as $day)
                        @php $height = $day['activities'] > 0 ? max(8, ($day['activities'] / $peakActivity) * 100) : 3; @endphp
                        <div class="parent-weekly-chart__day" title="{{ $day['label'] }}: {{ $day['activities'] }} activities">
                            <span class="parent-weekly-chart__value">{{ $day['activities'] }}</span>
                            <div class="parent-weekly-chart__track">
                                <div class="parent-weekly-chart__bar" style="height: {{ $height }}%"></div>
                            </div>
                            <span class="parent-weekly-chart__label">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="space-y-4">
                <div class="parent-dashboard-section-heading">
                    <div>
                        <span class="parent-dashboard-kicker">YOUR EXPLORERS</span>
                        <h2>Growing every day</h2>
                    </div>
                    <span class="parent-dashboard-count">{{ count($overview['children']) }} {{ Str::plural('child', count($overview['children'])) }}</span>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach ($overview['children'] as $child)
                        <x-lq.glass-card class="parent-child-card space-y-5" wire:key="child-{{ $child['id'] }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="parent-child-avatar">{{ Str::upper(Str::substr($child['name'], 0, 1)) }}</div>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-xl font-extrabold">{{ $child['name'] }}</h3>
                                        <p class="text-sm font-semibold">Level {{ $child['level'] }} <span aria-hidden="true">·</span> {{ number_format($child['xp']) }} XP</p>
                                    </div>
                                </div>
                                @if (! $child['is_active'])
                                    <x-lq.badge variant="locked">{{ __('parent_dashboard.paused') }}</x-lq.badge>
                                @elseif ($child['week']['activities'] > 0)
                                    <x-lq.badge variant="success">{{ __('parent_dashboard.active_this_week') }}</x-lq.badge>
                                @else
                                    <x-lq.badge variant="neutral">{{ __('parent_dashboard.quiet_week') }}</x-lq.badge>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <x-lq.stat-chip icon="🔥" label="{{ __('parent_dashboard.day_streak') }}" :value="$child['streak']['current']" size="sm" />
                                <x-lq.stat-chip icon="✅" label="{{ __('parent_dashboard.activities') }}" :value="$child['week']['activities']" size="sm" />
                                <x-lq.stat-chip icon="📘" label="{{ __('parent_dashboard.lessons') }}" :value="$child['week']['lessons']" size="sm" />
                                <x-lq.stat-chip icon="📅" label="{{ __('parent_dashboard.active_days') }}" :value="$child['week']['active_days'] . '/' . $overview['window_days']" size="sm" />
                            </div>

                            <div class="space-y-3">
                                <h4 class="parent-child-card__label">{{ __('parent_dashboard.currently_learning') }}</h4>
                                @forelse ($child['courses'] as $course)
                                    <div>
                                        <div class="mb-1.5 flex items-baseline justify-between gap-2 text-sm">
                                            <span class="truncate font-bold">{{ $course['title'] }}@if ($course['subject']) <span class="font-medium">· {{ $course['subject'] }}</span>@endif</span>
                                            <span class="shrink-0 font-extrabold">{{ round($course['percentage']) }}%</span>
                                        </div>
                                        <x-lq.progress-bar :value="$course['percentage']" :max="100" color="cyan" :show-label="false" />
                                    </div>
                                @empty
                                    <p class="text-sm">{{ __('parent_dashboard.no_courses') }}</p>
                                @endforelse
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-violet-100 pt-4">
                                <p class="text-xs font-semibold">{{ __('parent_dashboard.last_active', ['date' => $child['last_active_label']]) }}</p>
                                <a href="{{ route('parent.children.show', $child['id']) }}" class="parent-dashboard-link">
                                    View learning report <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </x-lq.glass-card>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-parent-portal.layout.app-shell>
