<x-child.layout.app-shell
    theme="sky"
    :explorer="$dashboard['explorer']"
    active="dashboard"
>
    <div class="child-dashboard">
        <div class="child-dashboard__welcome">
            <x-child.dashboard.welcome-section
                :welcome="$dashboard['welcome']"
                :mission="$dashboard['mission']"
            />
        </div>

        <div class="child-dashboard__nova">
            <x-child.dashboard.nova-widget :nova="$dashboard['nova']" />
        </div>

        <div class="child-dashboard__mission">
            <x-child.dashboard.current-mission :mission="$dashboard['mission']" />
        </div>

        <div class="child-dashboard__continue">
            <x-child.dashboard.continue-learning :learning="$dashboard['learning']" />
        </div>

        <div class="child-dashboard__skills">
            <x-child.dashboard.skills-preview :skills="$dashboard['skills']" />
        </div>

        <div class="child-dashboard__achievements">
            <x-child.dashboard.recent-achievements :achievements="$dashboard['achievements']" />
        </div>

        <div class="child-dashboard__worlds">
            <x-child.dashboard.learning-worlds :worlds="$dashboard['worlds']" />
        </div>

        <div class="child-dashboard__recommendations">
            <x-child.dashboard.recommended-adventures :adventures="$dashboard['recommendations']" />
        </div>

        <div class="child-dashboard__challenge">
            <x-child.dashboard.daily-challenge :challenge="$dashboard['dailyChallenge']" />
        </div>

        <div class="child-dashboard__community">
            <x-child.dashboard.community-preview :community="$dashboard['community']" />
        </div>
    </div>
</x-child.layout.app-shell>
