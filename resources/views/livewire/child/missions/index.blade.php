<x-child.layout.app-shell theme="sky">
    <div class="lq-home lq-kid">

        <livewire:child.missions.components.mission-header />

        <livewire:child.missions.components.featured-mission />

        <livewire:child.missions.components.mission-categories
            :selected-category="$selectedCategory" />

        <div class="lq-kid-courses">
            @foreach($missions as $mission)
                <livewire:child.missions.components.mission-card
                    :mission="$mission"
                    :key="$mission['title']" />
            @endforeach
        </div>

        <livewire:child.missions.components.daily-challenges />

    </div>
</x-child.layout.app-shell>