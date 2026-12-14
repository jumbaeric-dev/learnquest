<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildHomeRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_the_friendly_layout_and_tab_bar(): void
    {
        $user = User::factory()->create();

        Child::factory()->create([
            'user_id' => $user->id,
            'first_name' => 'Eric',
        ]);

        $this->actingAs($user)
            ->get('/child/my-universe')
            ->assertOk()
            ->assertSee('lq-home-hero', false)
            ->assertSee('lq-tabbar', false)
            ->assertSee('id="home-worlds"', false)
            ->assertSee('id="recent-achievements"', false);
    }

    public function test_home_marks_the_childs_age_band_for_styling(): void
    {
        $user = User::factory()->create();

        Child::factory()->create([
            'user_id' => $user->id,
            'date_of_birth' => now()->subYears(4)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/child/my-universe')
            ->assertOk()
            ->assertSee('data-lq-age="3-5"', false);
    }
}