<?php

namespace Tests\Feature\Api\V1;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ParentMobileApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('parent', 'web');
        Role::findOrCreate('child', 'web');
        Notification::fake();
    }

    private function parent(string $email = 'parent@example.com'): User
    {
        $parent = User::factory()->create(['email' => $email]);
        $parent->assignRole('parent');

        return $parent;
    }

    private function token(User $parent): string
    {
        return $parent->createToken('test-device', ['parent'])->plainTextToken;
    }

    public function test_registration_creates_parent_and_returns_a_bearer_session(): void
    {
        $response = $this->postJson('/api/v1/auth/parent/register', [
            'name' => 'New Parent',
            'email' => 'NEW@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'device_name' => 'ios:test-install',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.account_type', 'parent')
            ->assertJsonPath('data.user.email', 'new@example.com')
            ->assertJsonStructure(['data' => ['token', 'token_type', 'expires_at']]);

        $this->assertDatabaseHas('users', ['email' => 'new@example.com']);
        $this->assertTrue(User::where('email', 'new@example.com')->firstOrFail()->isParent());
    }

    public function test_registration_rejects_case_insensitive_duplicate_email(): void
    {
        $this->parent('parent@example.com');

        $this->postJson('/api/v1/auth/parent/register', [
            'name' => 'Another Parent',
            'email' => 'PARENT@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'device_name' => 'android:test-install',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_parent_cannot_create_case_insensitive_duplicate_child_username(): void
    {
        $parent = $this->parent();
        $existingUser = User::factory()->create();
        $existingUser->assignRole('child');
        Child::factory()->create([
            'parent_id' => $parent->id,
            'user_id' => $existingUser->id,
            'username' => 'AminaMobile',
        ]);

        $this->withToken($this->token($parent))
            ->postJson('/api/v1/parent/children', [
                'first_name' => 'Amina',
                'username' => 'aminamobile',
                'avatar' => '🚀',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('username');
    }

    public function test_parent_can_create_list_update_pause_reset_and_remove_a_child(): void
    {
        $parent = $this->parent();
        $token = $this->token($parent);

        $created = $this->withToken($token)->postJson('/api/v1/parent/children', [
            'first_name' => 'Amina',
            'last_name' => 'Otieno',
            'username' => 'amina-mobile',
            'avatar' => '🦊',
            'date_of_birth' => '2017-05-01',
        ])->assertCreated()
            ->assertJsonPath('data.child.username', 'amina-mobile')
            ->assertJsonPath('data.child.is_active', true)
            ->assertJsonStructure(['data' => ['credentials' => ['username', 'pin']]]);

        $childId = (int) $created->json('data.child.id');
        $initialPin = $created->json('data.credentials.pin');
        $child = Child::findOrFail($childId);
        $this->assertTrue(Hash::check($initialPin, $child->pin));

        $this->withToken($token)->getJson('/api/v1/parent/children')
            ->assertOk()
            ->assertJsonPath('data.0.id', $childId);

        $this->withToken($token)->patchJson("/api/v1/parent/children/{$childId}", [
            'first_name' => 'Amara',
            'last_name' => 'Otieno',
            'avatar' => '🐼',
            'date_of_birth' => '2017-05-01',
        ])->assertOk()->assertJsonPath('data.first_name', 'Amara');

        $this->withToken($token)->patchJson("/api/v1/parent/children/{$childId}/status", [
            'is_active' => false,
        ])->assertOk()->assertJsonPath('data.is_active', false);

        $reset = $this->withToken($token)->postJson("/api/v1/parent/children/{$childId}/pin")
            ->assertOk();
        $this->assertTrue(Hash::check($reset->json('data.pin'), $child->fresh()->pin));

        $this->withToken($token)->deleteJson("/api/v1/parent/children/{$childId}")
            ->assertOk()->assertJsonPath('data.deleted', true);

        $this->assertDatabaseMissing('children', ['id' => $childId]);
    }

    public function test_child_token_cannot_manage_parent_children(): void
    {
        $parent = $this->parent();
        $childUser = User::factory()->create();
        $childUser->assignRole('child');
        $child = Child::factory()->create([
            'parent_id' => $parent->id,
            'user_id' => $childUser->id,
            'pin' => Hash::make('1234'),
        ]);
        $token = $childUser->createToken('child-device', ['child'])->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/parent/children')
            ->assertForbidden()
            ->assertJsonPath('code', 'parent_required');

        $this->assertModelExists($child);
    }

    public function test_parent_cannot_manage_another_familys_child(): void
    {
        $parent = $this->parent();
        $otherParent = $this->parent('other@example.com');
        $otherChildUser = User::factory()->create();
        $otherChildUser->assignRole('child');
        $otherChild = Child::factory()->create([
            'parent_id' => $otherParent->id,
            'user_id' => $otherChildUser->id,
        ]);

        $this->withToken($this->token($parent))
            ->patchJson("/api/v1/parent/children/{$otherChild->id}", [
                'first_name' => 'Intruder',
                'avatar' => '🚀',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('child');

        $this->assertSame($otherChild->first_name, $otherChild->fresh()->first_name);
    }
}
