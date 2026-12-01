# LearnQuest curriculum publication

The canonical curriculum seeder deliberately creates new courses, lessons, and activities as unpublished. Do not change that default and do not publish curriculum automatically from `DatabaseSeeder`.

## Safe publication workflow

1. Deploy the application code.
2. Run the read-only validation:

   ```bash
   php artisan learnquest:publish-curriculum
   ```

3. If validation succeeds, publish the canonical age-banded curriculum:

   ```bash
   php artisan learnquest:publish-curriculum --publish
   ```

The command validates all 12 active worlds and exactly one course per supported age band (3-5, 6-9, 10-14). It validates course descriptions, the two-module/four-lesson structure, lesson descriptions and durations, one story plus one quiz per lesson, non-empty story instructions, quiz question/options/answer consistency, and at least one active skill mapping per activity.

All validation is completed before the publication transaction begins. If any canonical course fails validation, the command exits unsuccessfully and does not publish any canonical course, lesson, or activity.

The command publishes only the 36 canonical courses whose titles end with the expected age-band labels. It does not publish the inactive legacy `AI for Kids` course, and it does not alter specialist courses such as `Money Smart Adventures`.

## Verification after publication

```bash
php artisan tinker --execute='
use App\\Models\\Course;
use App\\Models\\Lesson;
use App\\Models\\LessonActivity;

dump([
    "published_canonical_courses" => Course::where("is_published", true)->whereHas("subject", fn ($q) => $q->where("is_active", true))->count(),
    "published_lessons" => Lesson::where("is_published", true)->count(),
    "published_activities" => LessonActivity::where("is_published", true)->count(),
]);
'
```

The canonical curriculum publication command does not run seeders, alter existing learner progress, or require a database migration.

## Important content-review note

The validation is structural and checks the required teaching/quiz fields. It cannot certify pedagogical quality, factual accuracy, or subject-matter safety. Sensitive subject matter still requires the appropriate human content review before publication.
