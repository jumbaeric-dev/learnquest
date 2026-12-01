<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonActivity;
use Database\Seeders\LearnQuestCurriculumSeeder;
use Database\Seeders\SkillSeeder;
use Database\Seeders\SubjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumPublicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubjectSeeder::class);
        $this->seed(SkillSeeder::class);
        $this->seed(LearnQuestCurriculumSeeder::class);
    }

    public function test_publication_command_dry_run_validates_without_publishing_anything(): void
    {
        $this->artisan('learnquest:publish-curriculum')
            ->expectsOutput('Validation passed for 36 canonical courses.')
            ->assertSuccessful();

        $this->assertSame(0, Course::query()->where('is_published', true)->count());
        $this->assertSame(0, Lesson::query()->where('is_published', true)->count());
        $this->assertSame(0, LessonActivity::query()->where('is_published', true)->count());
    }

    public function test_publication_command_publishes_all_valid_canonical_courses_and_nested_content(): void
    {
        $this->artisan('learnquest:publish-curriculum --publish')
            ->expectsOutput('Published 36 courses, 72 modules, 144 lessons, and 288 activities.')
            ->assertSuccessful();

        $this->assertSame(36, Course::query()->where('is_published', true)->count());
        $this->assertSame(144, Lesson::query()->where('is_published', true)->count());
        $this->assertSame(288, LessonActivity::query()->where('is_published', true)->count());
    }

    public function test_invalid_quiz_prevents_every_course_from_being_published(): void
    {
        $quiz = LessonActivity::query()
            ->where('activity_type', 'quiz')
            ->firstOrFail();

        $content = $quiz->content;
        $content['answer'] = 99;
        $quiz->content = $content;
        $quiz->save();

        $this->artisan('learnquest:publish-curriculum --publish')
            ->expectsOutputToContain("quiz '{$quiz->title}' has an invalid question, options, or answer")
            ->assertFailed();

        $this->assertSame(0, Course::query()->where('is_published', true)->count());
        $this->assertSame(0, Lesson::query()->where('is_published', true)->count());
        $this->assertSame(0, LessonActivity::query()->where('is_published', true)->count());
    }
}
