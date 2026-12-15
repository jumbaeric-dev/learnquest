<section class="lq-home-card lq-home-pop" aria-labelledby="world-progress-title">

    <h2 id="world-progress-title" class="lq-home-title">
        <span aria-hidden="true">🗺️</span>
        {{ __('localization.world_progress') }}
    </h2>

    <p class="lq-home-hint">
        {{ __('localization.courses_count_progress', ['completed' => $progress['completedCourses'], 'total' => $progress['totalCourses']]) }}
    </p>

    <div
        class="lq-home-track"
        style="margin-top: 0.75rem"
        role="progressbar"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="{{ (int) $progress['percentage'] }}"
    >
        <div class="lq-home-fill" style="width: {{ (int) $progress['percentage'] }}%"></div>
    </div>

    <p class="lq-home-hint">{{ __('localization.percent_complete', ['percent' => $progress['percentage']]) }}</p>

</section>