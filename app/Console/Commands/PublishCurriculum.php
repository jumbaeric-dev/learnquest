<?php

namespace App\Console\Commands;

use App\Services\Curriculum\CurriculumPublicationService;
use Illuminate\Console\Command;
use RuntimeException;

class PublishCurriculum extends Command
{
    protected $signature = 'learnquest:publish-curriculum {--publish : Publish only after the complete curriculum passes validation}';

    protected $description = 'Validate the canonical LearnQuest curriculum and optionally publish approved age-band courses.';

    public function handle(CurriculumPublicationService $publication): int
    {
        try {
            if (! $this->option('publish')) {
                $courses = $publication->validate();
                $this->info("Validation passed for {$courses->count()} canonical courses.");
                $this->warn('Dry run only. No database records were changed. Use --publish to publish courses, lessons, and activities.');

                return self::SUCCESS;
            }

            $counts = $publication->publish();
            $this->info(sprintf(
                'Published %d courses, %d modules, %d lessons, and %d activities.',
                $counts['courses'],
                $counts['modules'],
                $counts['lessons'],
                $counts['activities'],
            ));

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
