<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildKidPagesTest extends TestCase
{
    use RefreshDatabase;

    private function childUser(array $overrides = []): User
    {
        $user = User::factory()->create();

        Child::factory()->create(array_merge([
            'user_id' => $user->id,
            'first_name' => 'Eric',
        ], $overrides));

        return $user;
    }

    public function test_main_child_pages_use_the_friendly_layout(): void
    {
        $this->actingAs($this->childUser());

        $this->get(route('child.explore'))
            ->assertOk()
            ->assertSee('lq-kid-header', false)
            ->assertSee('id="learning-worlds"', false);

        $this->get(route('child.missions'))
            ->assertOk()
            ->assertSee('lq-kid-header', false);

        $this->get(route('child.profile'))
            ->assertOk()
            ->assertSee('lq-kid-avatar', false);

        $this->get(route('child.settings'))
            ->assertOk()
            ->assertSee('lq-kid-switch', false);
    }

    public function test_reduce_animations_setting_switches_motion_off(): void
    {
        $this->actingAs($this->childUser([
            'settings' => ['reduced_animations' => true],
        ]));

        $this->get(route('child.dashboard'))
            ->assertOk()
            ->assertSee('lq-reduce-motion', false);
    }

    public function test_motion_stays_on_by_default(): void
    {
        $this->actingAs($this->childUser());

        $this->get(route('child.dashboard'))
            ->assertOk()
            ->assertDontSee('lq-reduce-motion', false);
    }
}