<section class="lq-kid-header lq-home-pop" style="--hdr-a:#f2680c;--hdr-b:#e8457c;--hdr-deep:#b0390a">
    <span class="lq-kid-header__emoji" aria-hidden="true">🚀</span>

    <div>
        <h1>{{ __('localization.missions') }}</h1>
        <p>{{ __('localization.mission_greeting', ['name' => $childName]) }}</p>

        <div class="lq-home-chips">
            <span class="lq-home-chip"><span aria-hidden="true">⭐</span> {{ __('localization.level') }} {{ $level }}</span>
            <span class="lq-home-chip"><span aria-hidden="true">✨</span> {{ $xp }} {{ __('localization.xp') }}</span>
            <span class="lq-home-chip"><span aria-hidden="true">🔥</span> {{ __('localization.days', ['count' => $streak]) }}</span>
        </div>
    </div>
</section>