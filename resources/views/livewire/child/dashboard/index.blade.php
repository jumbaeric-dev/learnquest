<x-child.layout.app-shell
    theme="sky"
    :explorer="$dashboard['explorer']"
    active="dashboard"
>
    <div class="lq-child-dashboard">
        <section class="child-dashboard__welcome">
            <x-child.dashboard.welcome-section
                :welcome="$dashboard['welcome']"
                :mission="$dashboard['mission']"
            />
        </section>

        <section class="child-dashboard__worlds">
            <x-child.dashboard.learning-worlds :worlds="$dashboard['worlds']" />
        </section>

        <div class="child-dashboard__feature-grid">
            <section class="child-dashboard__mission">
                <x-child.dashboard.current-mission :mission="$dashboard['mission']" />
            </section>
            <section class="child-dashboard__nova">
                <x-child.dashboard.nova-widget :nova="$dashboard['nova']" />
            </section>
            <section class="child-dashboard__continue">
                <x-child.dashboard.continue-learning :learning="$dashboard['learning']" />
            </section>
            <section class="child-dashboard__challenge">
                <x-child.dashboard.daily-challenge :challenge="$dashboard['dailyChallenge']" />
            </section>
            <section class="child-dashboard__skills">
                <x-child.dashboard.skills-preview :skills="$dashboard['skills']" />
            </section>
            <section class="child-dashboard__achievements">
                <x-child.dashboard.recent-achievements :achievements="$dashboard['achievements']" />
            </section>
        </div>

        <section class="child-dashboard__adventures">
            <x-child.dashboard.recommended-adventures :adventures="$dashboard['recommendations']" />
        </section>

        <section class="child-dashboard__community">
            <x-child.dashboard.community-preview :community="$dashboard['community']" />
        </section>
    </div>
</x-child.layout.app-shell>
