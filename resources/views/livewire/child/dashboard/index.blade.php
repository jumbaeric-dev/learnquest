<x-child.layout.app-shell
    theme="sky"
    :explorer="$dashboard['explorer']"
    active="dashboard"
>
    <div class="lq-home" data-lq-age="{{ $ageGroup }}">

        <x-child.home.hero :welcome="$dashboard['welcome']" />

        <x-child.home.keep-going
            :mission="$dashboard['mission']"
            :learning="$dashboard['learning']"
        />

        <x-child.home.stats :explorer="$dashboard['explorer']" />

        <x-child.home.quest :challenge="$dashboard['dailyChallenge']" />

        <x-child.home.worlds :worlds="$dashboard['worlds']" />

        <x-child.home.stickers :achievements="$dashboard['achievements']" />

        <x-child.home.try-new :adventures="$dashboard['recommendations']" />

        <x-child.home.superpowers :skills="$dashboard['skills']" />

    </div>
</x-child.layout.app-shell>