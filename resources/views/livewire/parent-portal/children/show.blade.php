<x-parent-portal.layout.app-shell active="overview">
    <div
        class="space-y-5 sm:space-y-8"
        x-data="{
            tab: 'courses',
            isDesktop: window.matchMedia('(min-width: 1024px)').matches,
            showAllActivities: false,
            showAllBadges: false,
            init() {
                const mq = window.matchMedia('(min-width: 1024px)');
                mq.addEventListener('change', (e) => {
                    this.isDesktop = e.matches;
                });
            }
        }"
    >
        <div class="space-y-3">
            <a href="{{ route('parent.dashboard') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-cyan-300 hover:text-cyan-200">
                <span aria-hidden="true">←</span> Family overview
            </a>

            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="truncate text-2xl font-extrabold text-white sm:text-3xl">{{ $report['child']['name'] }}</h1>
                    <p class="mt-0.5 text-sm text-slate-300">Learning progress and activity summary</p>
                </div>

                <div class="shrink-0 rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2 text-right">
                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-300">Explorer level</p>
                    <p class="text-base font-extrabold text-white sm:text-xl">Level {{ $report['child']['level'] }}</p>
                    <p class="text-xs font-semibold text-cyan-300 sm:text-sm">{{ number_format($report['child']['xp']) }} XP</p>
                </div>
            </div>
        </div>

        <section class="grid grid-cols-2 gap-2.5 sm:grid-cols-4 sm:gap-3" aria-label="Learning summary">
            <x-lq.stat-chip class="w-full min-w-0" size="sm" icon="🔥" label="Current streak" :value="$report['streak']['current']" />
            <x-lq.stat-chip class="w-full min-w-0" size="sm" icon="🏆" label="Longest streak" :value="$report['streak']['longest']" variant="reward" />
            <x-lq.stat-chip class="w-full min-w-0" size="sm" icon="🏅" label="Badges earned" :value="count($report['badges'])" variant="success" />
            <x-lq.stat-chip class="w-full min-w-0" size="sm" icon="🤖" label="Nova prompts this week" :value="$report['nova']['messages_this_week']" variant="primary" />
        </section>

        {{-- Mobile section switcher to keep single-child view compact without long vertical scrolling --}}
        <div class="lg:hidden" role="tablist" aria-label="Child report sections">
            <div class="grid grid-cols-4 gap-1 rounded-2xl border border-white/10 bg-slate-800/90 p-1">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(tab === 'courses').toString()"
                    @click="tab = 'courses'"
                    :class="tab === 'courses'
                        ? 'bg-cyan-400 text-slate-950 shadow-sm'
                        : 'text-slate-200 hover:bg-white/5 hover:text-white'"
                    class="rounded-xl px-2 py-2 text-xs font-bold transition sm:text-sm"
                >
                    Courses
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(tab === 'skills').toString()"
                    @click="tab = 'skills'"
                    :class="tab === 'skills'
                        ? 'bg-cyan-400 text-slate-950 shadow-sm'
                        : 'text-slate-200 hover:bg-white/5 hover:text-white'"
                    class="rounded-xl px-2 py-2 text-xs font-bold transition sm:text-sm"
                >
                    Skills
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(tab === 'activity').toString()"
                    @click="tab = 'activity'"
                    :class="tab === 'activity'
                        ? 'bg-cyan-400 text-slate-950 shadow-sm'
                        : 'text-slate-200 hover:bg-white/5 hover:text-white'"
                    class="rounded-xl px-2 py-2 text-xs font-bold transition sm:text-sm"
                >
                    Activity
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(tab === 'badges').toString()"
                    @click="tab = 'badges'"
                    :class="tab === 'badges'
                        ? 'bg-cyan-400 text-slate-950 shadow-sm'
                        : 'text-slate-200 hover:bg-white/5 hover:text-white'"
                    class="rounded-xl px-2 py-2 text-xs font-bold transition sm:text-sm"
                >
                    Badges
                </button>
            </div>
        </div>

        <section class="space-y-3 sm:space-y-4" x-show="isDesktop || tab === 'courses'">
            <div>
                <h2 class="text-lg font-bold text-white sm:text-xl">Course progress</h2>
                <p class="text-sm text-slate-300">Progress recorded by LearnQuest's course progression system.</p>
            </div>
            <div class="grid gap-3 sm:gap-4 md:grid-cols-2">
                @forelse ($report['courses'] as $course)
                <x-lq.glass-card padding="sm" class="space-y-2.5 text-slate-900 sm:p-5 sm:space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900">{{ $course['title'] }}</h3>
                            <p class="text-xs font-medium text-slate-600">{{ $course['subject'] ?? 'Learning' }}</p>
                        </div>
                        <span class="shrink-0 text-sm font-extrabold text-cyan-700">{{ round($course['percentage']) }}%</span>
                    </div>
                    <x-lq.progress-bar :value="$course['percentage']" :max="100" color="cyan" :show-label="false" />
                    <p class="text-xs font-medium text-slate-600">{{ $course['completed'] ? 'Completed' : 'In progress' }}@if($course['updated_at']) · Updated {{ $course['updated_at'] }}@endif</p>
                </x-lq.glass-card>
                @empty
                <p class="text-sm text-slate-300">No course progress recorded yet.</p>
                @endforelse
            </div>
        </section>

        @if ($canSeeSkillReports)
        <section class="grid gap-4 sm:gap-6 lg:grid-cols-2" x-cloak x-show="isDesktop || tab === 'skills'">
            <x-lq.glass-card class="space-y-3.5 text-slate-900">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Strengths</h2>
                    <p class="text-sm text-slate-600">Skills with the highest recorded progress.</p>
                </div>
                @forelse ($report['skills']['strongest'] as $skill)
                <div class="space-y-1">
                    <div class="flex justify-between gap-3 text-sm font-medium text-slate-900">
                        <span>{{ $skill['name'] }}</span>
                        <span class="font-bold text-slate-700">{{ round($skill['progress']) }}%</span>
                    </div>
                    <x-lq.progress-bar :value="$skill['progress']" :max="100" color="cyan" :show-label="false" />
                </div>
                @empty
                <p class="text-sm text-slate-600">Skill progress will appear as activities are completed.</p>
                @endforelse
            </x-lq.glass-card>

            <x-lq.glass-card class="space-y-3.5 text-slate-900">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Growth opportunities</h2>
                    <p class="text-sm text-slate-600">Skills with the lowest recorded progress, not a judgement of ability.</p>
                </div>
                @forelse ($report['skills']['growth_areas'] as $skill)
                <div class="space-y-1">
                    <div class="flex justify-between gap-3 text-sm font-medium text-slate-900">
                        <span>{{ $skill['name'] }}</span>
                        <span class="font-bold text-slate-700">{{ round($skill['progress']) }}%</span>
                    </div>
                    <x-lq.progress-bar :value="$skill['progress']" :max="100" color="primary" :show-label="false" />
                </div>
                @empty
                <p class="text-sm text-slate-600">No skill gaps to show yet.</p>
                @endforelse
            </x-lq.glass-card>
        </section>
        @else
        <section class="rounded-2xl border border-white/10 bg-white p-6 text-slate-900 shadow-lg" x-cloak x-show="isDesktop || tab === 'skills'">
            <h2 class="text-xl font-bold text-slate-900">Skill reports are part of Premium</h2>
            <p class="mt-1 text-sm text-slate-600">See {{ $report['child']['name'] }}’s strongest skills and where they can grow.</p>
            <a href="{{ route('parent.billing') }}" class="mt-4 inline-flex rounded-lg bg-cyan-700 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-800">See plans</a>
        </section>
        @endif

        <section class="grid gap-4 sm:gap-6 lg:grid-cols-2" x-cloak x-show="isDesktop || tab === 'activity' || tab === 'badges'">
            <x-lq.glass-card class="space-y-3.5 text-slate-900" x-show="isDesktop || tab === 'activity'">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Recent learning activity</h2>
                    @if (count($report['recent_activity']) > 5)
                    <span class="rounded-full bg-slate-200/80 px-2.5 py-0.5 text-xs font-bold text-slate-700 lg:hidden">
                        {{ count($report['recent_activity']) }}
                    </span>
                    @endif
                </div>

                @forelse ($report['recent_activity'] as $activity)
                <div
                    class="flex items-start justify-between gap-3 border-b border-slate-200/80 pb-2.5 last:border-0 last:pb-0"
                    @if ($loop->index >= 5)
                    x-show="isDesktop || showAllActivities"
                    @endif
                >
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900">{{ $activity['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $activity['course'] ?? 'Learning activity' }} · {{ $activity['completed_at'] ?? 'Date unavailable' }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-bold text-cyan-700">+{{ $activity['xp'] }} XP</span>
                </div>
                @empty
                <p class="text-sm text-slate-600">Completed activities will appear here.</p>
                @endforelse

                @if (count($report['recent_activity']) > 5)
                <button
                    type="button"
                    @click="showAllActivities = !showAllActivities"
                    class="w-full rounded-xl border border-slate-300 bg-white/80 px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-white lg:hidden"
                >
                    <span x-show="!showAllActivities">Show all {{ count($report['recent_activity']) }} activities</span>
                    <span x-cloak x-show="showAllActivities">Show fewer activities</span>
                </button>
                @endif
            </x-lq.glass-card>

            <x-lq.glass-card class="space-y-3.5 text-slate-900" x-show="isDesktop || tab === 'badges'">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Achievements</h2>
                    @if (count($report['badges']) > 6)
                    <span class="rounded-full bg-slate-200/80 px-2.5 py-0.5 text-xs font-bold text-slate-700 lg:hidden">
                        {{ count($report['badges']) }}
                    </span>
                    @endif
                </div>

                @forelse ($report['badges'] as $badge)
                <div
                    class="flex items-center gap-3"
                    @if ($loop->index >= 6)
                    x-show="isDesktop || showAllBadges"
                    @endif
                >
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-700">
                        <x-lq.world-icon :name="$badge['icon']" fallback="🏅" class="h-6 w-6 text-amber-700" />
                    </span>
                    <div class="min-w-0">
                        <p class="font-semibold text-slate-900">{{ $badge['name'] }}</p>
                        <p class="text-xs text-slate-600">{{ $badge['description'] }}</p>
                        @if($badge['earned_at'])<p class="text-xs font-medium text-slate-600">Earned {{ $badge['earned_at'] }}</p>@endif
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-600">New badges will appear here when earned.</p>
                @endforelse

                @if (count($report['badges']) > 6)
                <button
                    type="button"
                    @click="showAllBadges = !showAllBadges"
                    class="w-full rounded-xl border border-slate-300 bg-white/80 px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-white lg:hidden"
                >
                    <span x-show="!showAllBadges">Show all {{ count($report['badges']) }} badges</span>
                    <span x-cloak x-show="showAllBadges">Show fewer badges</span>
                </button>
                @endif
            </x-lq.glass-card>
        </section>

        <section class="grid gap-4 sm:gap-6 lg:grid-cols-2" x-show="isDesktop || tab === 'activity' || tab === 'courses'">
            <x-lq.glass-card class="space-y-3 text-slate-900" x-show="isDesktop || tab === 'activity'">
                <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Daily challenge activity</h2>
                @forelse ($report['daily_challenges'] as $challenge)
                <div class="flex items-baseline justify-between gap-3 text-sm">
                    <span class="font-medium text-slate-900">
                        {{ $challenge['name'] }}
                        <span class="font-normal text-slate-600">· {{ $challenge['date'] }}</span>
                    </span>
                    <span class="shrink-0 font-bold text-cyan-700">+{{ $challenge['xp'] }} XP</span>
                </div>
                @empty
                <p class="text-sm text-slate-600">Claimed daily challenges will appear here.</p>
                @endforelse
            </x-lq.glass-card>

            <x-lq.glass-card class="space-y-3 text-slate-900" x-show="isDesktop || tab === 'courses'">
                <h2 class="text-lg font-bold text-slate-900 sm:text-xl">Learning consistency</h2>
                <p class="text-sm text-slate-600">Days with at least one completed activity in the last 14 days.</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($report['streak']['active_dates'] as $date)
                    <span class="rounded-lg border border-cyan-200 bg-cyan-50 px-2.5 py-1 text-xs font-semibold text-cyan-800">{{ \Carbon\Carbon::parse($date)->format('M j') }}</span>
                    @endforeach
                    @if(empty($report['streak']['active_dates']))<span class="text-sm text-slate-600">No recent activity recorded.</span>@endif
                </div>
                @if($report['streak']['last_activity_date'])
                <p class="text-xs font-medium text-slate-600">Last streak activity: {{ $report['streak']['last_activity_date'] }}</p>
                @endif
            </x-lq.glass-card>
        </section>
    </div>
</x-parent-portal.layout.app-shell>