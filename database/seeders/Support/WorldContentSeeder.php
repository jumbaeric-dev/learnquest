<?php

namespace Database\Seeders\Support;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\Skill;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Shared engine for every world content seeder.
 *
 * A world seeder only describes content. This class validates it against
 * the same rules as PublishedActivityContentValidator, writes it, links
 * skills, and is safe to run repeatedly.
 *
 * XP: a child earns only each activity's xp_reward (see
 * ActivityProgressService). A lesson's xp_reward is therefore the sum of
 * its activities, so the XP shown on screen matches what is awarded.
 */
abstract class WorldContentSeeder extends Seeder
{
    protected const XP_STORY = 3;
    protected const XP_VIDEO = 5;
    protected const XP_QUIZ = 5;
    protected const XP_PROJECT = 10;
    protected const XP_AI_CHAT = 8;
    protected const XP_CODING = 10;

    protected const SKILL_WEIGHT = 1;

    protected const AGE_GROUPS = ['3-5', '6-9', '10-14'];

    protected const ACTIVITY_TYPES = [
        'story',
        'video',
        'quiz',
        'project',
        'ai_chat',
        'coding_challenge',
    ];

    protected const AI_SAFETY_RULES = 'Be kind and encouraging. Never ask for or accept real names, addresses, phone numbers, passwords, bank details, or photos. Stay on the lesson topic. If the child seems upset or unsafe, gently suggest talking to a trusted grown-up.';

    /**
     * Every seeded course, lesson, and activity is published (and re-published
     * on each run) so children can use it. Set to false in a world seeder to
     * let admins control publishing in Filament instead.
     */
    protected bool $publishContent = true;

    abstract protected function worldSlug(): string;

    /**
     * @return array<int, array<string, mixed>>
     */
    abstract protected function courses(): array;

    /**
     * Optional https video links keyed by video activity title.
     * A link set here wins; otherwise a link already saved in the
     * database (for example through Filament) is kept.
     *
     * @return array<string, string>
     */
    protected function videoUrls(): array
    {
        return [];
    }

    public function run(): void
    {
        $courses = $this->courses();
        $videoUrls = $this->videoUrls();

        $this->validate($courses);
        $this->validateVideoUrls($videoUrls);

        $subject = Subject::query()
            ->where('slug', $this->worldSlug())
            ->first();

        if (! $subject) {
            throw new RuntimeException(
                "World '{$this->worldSlug()}' was not found. Run SubjectSeeder first."
            );
        }

        $skills = $this->loadSkills($courses);

        $totals = [
            'courses' => 0,
            'modules' => 0,
            'lessons' => 0,
            'activities' => 0,
            'xp' => 0,
        ];

        DB::transaction(function () use ($courses, $subject, $skills, $videoUrls, &$totals): void {
            foreach ($courses as $courseIndex => $courseDef) {
                $course = $this->persist(
                    Course::class,
                    [
                        'slug' => Str::slug(
                            $this->worldSlug() . '-' . $courseDef['title'] . '-' . $courseDef['age_group']
                        ),
                    ],
                    [
                        'subject_id' => $subject->id,
                        'title' => $courseDef['title'],
                        'description' => $courseDef['description'],
                        'age_group' => $courseDef['age_group'],
                        'position' => $courseDef['position'] ?? ($courseIndex + 1),
                    ],
                    true
                );
                $totals['courses']++;

                foreach ($courseDef['modules'] as $moduleIndex => $moduleDef) {
                    $module = $this->persist(
                        CourseModule::class,
                        [
                            'course_id' => $course->id,
                            'title' => $moduleDef['title'],
                        ],
                        [
                            'description' => $moduleDef['description'],
                            'position' => $moduleIndex + 1,
                        ]
                    );
                    $totals['modules']++;

                    foreach ($moduleDef['lessons'] as $lessonIndex => $lessonDef) {
                        $lesson = $this->persist(
                            Lesson::class,
                            [
                                'learning_module_id' => $module->id,
                                'title' => $lessonDef['title'],
                            ],
                            [
                                'description' => $lessonDef['summary'],
                                'position' => $lessonIndex + 1,
                                'xp_reward' => $lessonDef['xp'],
                                'estimated_minutes' => $lessonDef['minutes'],
                            ],
                            true
                        );
                        $totals['lessons']++;

                        foreach ($lessonDef['activities'] as $activityIndex => $activityDef) {
                            $content = $activityDef['content'];

                            if ($activityDef['type'] === 'video') {
                                $content = $this->withVideoUrl(
                                    $content,
                                    $activityDef['title'],
                                    $lesson,
                                    $videoUrls
                                );
                            }

                            $activity = $this->persist(
                                LessonActivity::class,
                                [
                                    'lesson_id' => $lesson->id,
                                    'title' => $activityDef['title'],
                                ],
                                [
                                    'activity_type' => $activityDef['type'],
                                    'content' => $content,
                                    'position' => $activityIndex + 1,
                                    'xp_reward' => $activityDef['xp'],
                                ],
                                true
                            );
                            $totals['activities']++;
                            $totals['xp'] += $activityDef['xp'];

                            $pivot = [];

                            foreach (($activityDef['skills'] ?? $lessonDef['skills']) as $skillName) {
                                $pivot[$skills->get($skillName)->id] = [
                                    'weight' => self::SKILL_WEIGHT,
                                ];
                            }

                            $activity->skills()->sync($pivot);
                        }
                    }
                }
            }
        });

        $this->command?->info(sprintf(
            '%s: %d course(s), %d modules, %d lessons, %d activities, %d XP earnable.',
            $this->worldSlug(),
            $totals['courses'],
            $totals['modules'],
            $totals['lessons'],
            $totals['activities'],
            $totals['xp']
        ));
    }

    /**
     * Apply the seeder's video link, or keep one already saved in the database.
     *
     * @param  array<string, mixed>  $content
     * @param  array<string, string>  $videoUrls
     * @return array<string, mixed>
     */
    private function withVideoUrl(array $content, string $title, Lesson $lesson, array $videoUrls): array
    {
        if (filled($videoUrls[$title] ?? null)) {
            $content['video_url'] = $videoUrls[$title];

            return $content;
        }

        if (empty($content['video_url'])) {
            $existing = LessonActivity::query()
                ->where('lesson_id', $lesson->id)
                ->where('title', $title)
                ->first();

            $kept = data_get($existing?->content, 'video_url');

            if (filled($kept)) {
                $content['video_url'] = $kept;
            }
        }

        return $content;
    }

    /**
     * Create or update a record. On first create, optionally publish it.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $identity
     * @param  array<string, mixed>  $attributes
     */
    private function persist(
        string $modelClass,
        array $identity,
        array $attributes,
        bool $publishable = false
    ): Model {
        if ($publishable) {
            $attributes['is_published'] = $this->publishContent;
        }

        $record = $modelClass::query()->where($identity)->first();

        if ($record) {
            $record->fill($attributes)->save();

            return $record;
        }

        return $modelClass::query()->create(array_merge($identity, $attributes));
    }

    /**
     * @param  array<int, array<string, mixed>>  $courses
     */
    private function loadSkills(array $courses): Collection
    {
        $names = [];

        foreach ($courses as $course) {
            foreach ($course['modules'] as $module) {
                foreach ($module['lessons'] as $lesson) {
                    foreach ($lesson['skills'] as $name) {
                        $names[$name] = true;
                    }

                    foreach ($lesson['activities'] as $activity) {
                        foreach (($activity['skills'] ?? []) as $name) {
                            $names[$name] = true;
                        }
                    }
                }
            }
        }

        $names = array_keys($names);

        $skills = Skill::query()
            ->where('is_active', true)
            ->whereIn('name', $names)
            ->get()
            ->keyBy('name');

        $missing = array_values(array_diff($names, $skills->keys()->all()));

        if ($missing !== []) {
            throw new RuntimeException(
                'Missing or inactive skills: ' . implode(', ', $missing)
                    . '. Run SkillSeeder and WorldSkillsSeeder first.'
            );
        }

        return $skills;
    }

    /**
     * @param  array<string, string>  $videoUrls
     */
    private function validateVideoUrls(array $videoUrls): void
    {
        foreach ($videoUrls as $title => $url) {
            $this->check(
                str_starts_with((string) $url, 'https://'),
                "videoUrls() entry '{$title}' must be an https link."
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $courses
     */
    private function validate(array $courses): void
    {
        $this->check($courses !== [], 'courses() must return at least one course.');

        foreach ($courses as $c => $course) {
            $cp = "Course #{$c}";

            $this->check(
                filled($course['title'] ?? null) && filled($course['description'] ?? null),
                "{$cp}: title and description are required."
            );
            $this->check(
                in_array($course['age_group'] ?? null, self::AGE_GROUPS, true),
                "{$cp}: age_group must be 3-5, 6-9 or 10-14."
            );
            $this->check(! empty($course['modules']), "{$cp}: needs modules.");

            foreach ($course['modules'] as $m => $module) {
                $mp = "{$cp} / module #{$m}";

                $this->check(
                    filled($module['title'] ?? null) && ! empty($module['lessons']),
                    "{$mp}: needs a title and lessons."
                );

                $lessonTitles = [];

                foreach ($module['lessons'] as $l => $lesson) {
                    $lp = "{$mp} / lesson #{$l}";

                    $this->check(
                        filled($lesson['title'] ?? null) && filled($lesson['summary'] ?? null),
                        "{$lp}: title and summary are required (found keys: " . implode(', ', array_keys($lesson)) . ').'
                    );
                    $this->check(
                        ! in_array($lesson['title'], $lessonTitles, true),
                        "{$lp}: duplicate lesson title '{$lesson['title']}' in this module."
                    );
                    $lessonTitles[] = $lesson['title'];

                    $this->check(
                        ! empty($lesson['skills']) && ! empty($lesson['activities']),
                        "{$lp}: needs skills and activities."
                    );

                    $activityTitles = [];

                    foreach ($lesson['activities'] as $a => $activity) {
                        $ap = "{$lp} / activity #{$a}";

                        $this->check(
                            in_array($activity['type'] ?? null, self::ACTIVITY_TYPES, true),
                            "{$ap}: unknown activity type."
                        );
                        $this->check(filled($activity['title'] ?? null), "{$ap}: title is required.");
                        $this->check(
                            ! in_array($activity['title'], $activityTitles, true),
                            "{$ap}: duplicate activity title '{$activity['title']}' in this lesson."
                        );
                        $activityTitles[] = $activity['title'];

                        $this->validateActivityContent($activity, $ap);
                    }
                }
            }
        }
    }

    /**
     * Mirror the publish rules in PublishedActivityContentValidator and
     * PublishedQuizValidator so seeded content can also be re-saved in Filament.
     *
     * @param  array<string, mixed>  $activity
     */
    private function validateActivityContent(array $activity, string $path): void
    {
        $content = $activity['content'] ?? [];

        match ($activity['type']) {
            'quiz' => $this->validateQuiz($content, $path),
            'story' => $this->check(
                mb_strlen((string) ($content['story_text'] ?? '')) >= 10,
                "{$path}: story_text must be at least 10 characters."
            ),
            'video' => $this->check(
                mb_strlen((string) ($content['transcript'] ?? '')) >= 10
                    && (empty($content['video_url']) || str_starts_with((string) $content['video_url'], 'https://')),
                "{$path}: video needs a transcript (10+ characters) and, if set, an https video_url."
            ),
            'project' => $this->check(
                mb_strlen((string) ($content['project_description'] ?? '')) >= 10,
                "{$path}: project_description must be at least 10 characters."
            ),
            'coding_challenge' => $this->check(
                mb_strlen((string) ($content['challenge'] ?? '')) >= 10
                    && in_array($content['difficulty'] ?? 'easy', ['easy', 'medium', 'hard'], true),
                "{$path}: challenge needs 10+ characters and difficulty easy, medium or hard."
            ),
            'ai_chat' => $this->check(
                mb_strlen((string) ($content['system_prompt'] ?? '')) >= 10
                    && mb_strlen((string) ($content['system_prompt'] ?? '')) <= 3000
                    && mb_strlen((string) ($content['goal'] ?? '')) >= 10
                    && mb_strlen((string) ($content['goal'] ?? '')) <= 500,
                "{$path}: ai_chat needs a system_prompt (10-3000 chars) and a goal (10-500 chars)."
            ),
        };
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function validateQuiz(array $content, string $path): void
    {
        $options = array_values($content['options'] ?? []);

        $labels = array_map(
            static fn(array $option): string => mb_strtolower(trim((string) ($option['option'] ?? ''))),
            $options
        );

        $this->check(
            filled($content['question'] ?? null) && mb_strlen($content['question']) <= 1000,
            "{$path}: quiz question is required (max 1000 characters)."
        );
        $this->check(
            count($options) >= 2 && count($options) <= 6 && ! in_array('', $labels, true),
            "{$path}: quiz needs 2 to 6 options with text."
        );
        $this->check(
            count($labels) === count(array_unique($labels)),
            "{$path}: quiz options must be distinct."
        );
        $this->check(
            is_int($content['answer'] ?? null)
                && $content['answer'] >= 0
                && $content['answer'] < count($options),
            "{$path}: quiz answer index is out of range."
        );
    }

    private function check(bool $condition, string $message): void
    {
        if (! $condition) {
            throw new RuntimeException(static::class . " invalid world content: {$message}");
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Content builders used by world seeders
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<int, array<string, mixed>>  $modules
     * @return array<string, mixed>
     */
    protected static function course(
        string $title,
        string $description,
        string $ageGroup,
        array $modules,
        int $position = 1
    ): array {
        return [
            'title' => $title,
            'description' => $description,
            'age_group' => $ageGroup,
            'position' => $position,
            'modules' => $modules,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $lessons
     * @return array<string, mixed>
     */
    protected static function module(string $title, string $description, array $lessons): array
    {
        return [
            'title' => $title,
            'description' => $description,
            'lessons' => $lessons,
        ];
    }

    /**
     * Lesson XP is the sum of its activities' XP.
     *
     * @param  array<int, string>  $skills
     * @param  array<int, array<string, mixed>>  $activities
     * @return array<string, mixed>
     */
    protected static function lesson(
        string $title,
        string $summary,
        array $skills,
        array $activities,
        int $minutes = 8
    ): array {
        $quizNumber = 0;

        foreach ($activities as $index => $activity) {
            if ($activity['type'] === 'quiz' && $activity['title'] === null) {
                $quizNumber++;
                $activities[$index]['title'] = "Quick Check {$quizNumber}";
            }
        }

        return [
            'title' => $title,
            'summary' => $summary,
            'skills' => $skills,
            'activities' => $activities,
            'minutes' => $minutes,
            'xp' => array_sum(array_column($activities, 'xp')),
        ];
    }

    /**
     * A lesson made only of quiz questions, used as a module test.
     *
     * @param  array<int, string>  $skills
     * @param  array<int, array<string, mixed>>  $quizzes
     * @return array<string, mixed>
     */
    protected static function checkup(
        string $title,
        string $summary,
        array $skills,
        array $quizzes
    ): array {
        return self::lesson($title, $summary, $skills, $quizzes, 6);
    }

    /**
     * @return array<string, mixed>
     */
    protected static function story(string $title, string $text): array
    {
        return [
            'type' => 'story',
            'title' => $title,
            'xp' => self::XP_STORY,
            'content' => [
                'instructions' => $text,
                'story_text' => $text,
            ],
        ];
    }

    /**
     * A video lesson. The narration script doubles as read-along text, so the
     * activity works before a video link is added.
     *
     * @return array<string, mixed>
     */
    protected static function video(
        string $title,
        string $transcript,
        int $duration = 0,
        ?string $url = null
    ): array {
        $content = ['transcript' => $transcript];

        if ($duration > 0) {
            $content['duration'] = $duration;
        }

        if ($url !== null) {
            $content['video_url'] = $url;
        }

        return [
            'type' => 'video',
            'title' => $title,
            'xp' => self::XP_VIDEO,
            'content' => $content,
        ];
    }

    /**
     * @param  array<int, string>  $options
     * @return array<string, mixed>
     */
    protected static function quiz(
        string $question,
        array $options,
        int $answer,
        string $explanation = '',
        ?string $title = null
    ): array {
        $content = [
            'question' => $question,
            'options' => array_map(
                static fn(string $option): array => ['option' => $option],
                $options
            ),
            'answer' => $answer,
        ];

        if ($explanation !== '') {
            $content['explanation'] = $explanation;
        }

        return [
            'type' => 'quiz',
            'title' => $title,
            'xp' => self::XP_QUIZ,
            'content' => $content,
        ];
    }

    /**
     * @param  array<int, string>  $steps
     * @return array<string, mixed>
     */
    protected static function project(string $title, string $description, array $steps): array
    {
        $lines = [];

        foreach (array_values($steps) as $i => $step) {
            $lines[] = ($i + 1) . '. ' . $step;
        }

        return [
            'type' => 'project',
            'title' => $title,
            'xp' => self::XP_PROJECT,
            'content' => [
                'project_description' => $description . "\n\n" . implode("\n", $lines),
                'steps' => array_values($steps),
            ],
        ];
    }

    /**
     * The activity page shows only the instructions text, so the child is
     * pointed to Nova, the app's chat companion, to do the chatting.
     *
     * @return array<string, mixed>
     */
    protected static function aiChat(
        string $title,
        string $goal,
        string $opener,
        string $persona
    ): array {
        return [
            'type' => 'ai_chat',
            'title' => $title,
            'xp' => self::XP_AI_CHAT,
            'content' => [
                'system_prompt' => $persona . ' ' . self::AI_SAFETY_RULES,
                'goal' => $goal,
                'instructions' => 'Open the ✨ menu and tap Ask Nova. ' . $opener,
            ],
        ];
    }

    /**
     * @param  array<int, string>  $hints
     * @return array<string, mixed>
     */
    protected static function challenge(
        string $title,
        string $challenge,
        string $difficulty = 'easy',
        array $hints = []
    ): array {
        return [
            'type' => 'coding_challenge',
            'title' => $title,
            'xp' => self::XP_CODING,
            'content' => [
                'challenge' => $challenge,
                'difficulty' => $difficulty,
                'hints' => $hints,
            ],
        ];
    }
}
