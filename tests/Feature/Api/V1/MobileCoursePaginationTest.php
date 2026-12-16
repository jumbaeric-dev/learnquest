<?php

namespace Tests\Feature\Api\V1;

use App\Models\Child;
use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MobileCoursePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_are_paginated_and_return_stable_metadata(): void
    {
        Role::findOrCreate('parent', 'web');
        Role::findOrCreate('child', 'web');
        $parent = User::factory()->create();
        $parent->assignRole('parent');
        $childUser = User::factory()->create();
        $childUser->assignRole('child');
        Child::factory()->create([
            'parent_id' => $parent->id,
            'user_id' => $childUser->id,
            'pin' => Hash::make('1234'),
            'date_of_birth' => null,
        ]);
        $subject = Subject::factory()->create(['slug' => 'family-test-world']);

        Course::factory()->count(3)->create([
            'subject_id' => $subject->id,
            'age_group' => '6-9',
        ]);

        $token = $childUser->createToken('test-device', ['child'])->plainTextToken;
        $this->withToken($token)
            ->getJson('/api/v1/child/courses?page=2&per_page=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('meta.has_more', true);
    }

    public function test_course_page_size_is_capped_by_validation(): void
    {
        Role::findOrCreate('child', 'web');
        $childUser = User::factory()->create();
        $childUser->assignRole('child');
        Child::factory()->create([
            'user_id' => $childUser->id,
            'pin' => Hash::make('1234'),
        ]);
        $token = $childUser->createToken('test-device', ['child'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/child/courses?per_page=51')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }
}
