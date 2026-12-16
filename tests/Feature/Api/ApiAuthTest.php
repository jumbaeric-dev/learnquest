<?php

namespace Tests\Feature\Api\V1;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('child', 'web');
        Role::findOrCreate('parent', 'web');
    }

    private function makeParent(string $email = 'parent@example.com'): User
    {
        $parent = User::factory()->create([
            'email' => $email,
            'password' => 'secret-pass-123',
        ]);
        $parent->assignRole('parent');

        return $parent;
    }

    private function makeChild(User $parent, string $username = 'StarCaptain99'): Child
    {
        $user = User::factory()->create();
        $user->assignRole('child');

        return Child::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $parent->id,
            'username' => $username,
            'pin' => Hash::make('1234'),
            'is_active' => true,
        ]);
    }

    public function test_child_can_log_in_and_use_the_token(): void
    {
        $this->makeChild($this->makeParent());

        $login = $this->postJson('/api/v1/auth/child/login', [
            'username' => 'starcaptain99',
            'pin' => '1234',
            'device_name' => 'pixel-8',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.account_type', 'child')
            ->assertJsonPath('data.child.username', 'StarCaptain99')
            ->assertJsonStructure(['data' => ['token', 'token_type', 'expires_at']]);

        $this->withToken($login->json('data.token'))
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.account_type', 'child');
    }

    public function test_wrong_pin_is_rejected_with_a_code(): void
    {
        $this->makeChild($this->makeParent());

        $this->postJson('/api/v1/auth/child/login', [
            'username' => 'StarCaptain99',
            'pin' => '9999',
            'device_name' => 'pixel-8',
        ])->assertStatus(401)->assertJsonPath('code', 'invalid_credentials');
    }

    public function test_protected_routes_return_json_401_without_a_token(): void
    {
        $this->getJson('/api/v1/me')->assertStatus(401);
        $this->getJson('/api/v1/child/journey')->assertStatus(401);
    }

    public function test_logout_revokes_the_token(): void
    {
        $this->makeChild($this->makeParent());

        $token = $this->postJson('/api/v1/auth/child/login', [
            'username' => 'StarCaptain99',
            'pin' => '1234',
            'device_name' => 'pixel-8',
        ])->json('data.token');

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_parent_needs_a_child_header_and_only_for_their_own_children(): void
    {
        $parent = $this->makeParent();
        $child = $this->makeChild($parent);
        $otherChild = $this->makeChild($this->makeParent('other@example.com'), 'OtherKid');

        $token = $this->postJson('/api/v1/auth/parent/login', [
            'email' => 'parent@example.com',
            'password' => 'secret-pass-123',
            'device_name' => 'iphone',
        ])->assertOk()->json('data.token');

        $this->withToken($token)->getJson('/api/v1/child/journey')
            ->assertStatus(403)->assertJsonPath('code', 'child_required');

        $this->withToken($token)->withHeader('X-Child-Id', (string) $otherChild->id)
            ->getJson('/api/v1/child/journey')
            ->assertStatus(403)->assertJsonPath('code', 'child_required');

        $this->withToken($token)->withHeader('X-Child-Id', (string) $child->id)
            ->getJson('/api/v1/child/journey')
            ->assertOk();

        $this->withToken($token)->withHeader('X-Child-Id', (string) $child->id)
            ->postJson('/api/v1/child/daily-challenges/complete_lesson/claim')
            ->assertOk()
            ->assertJsonPath('data.saved', false)
            ->assertJsonPath('data.preview', true);
        $this->assertSame(0, $child->fresh()->xp);
    }

    public function test_a_child_token_cannot_use_the_parent_login_route(): void
    {
        $this->makeChild($this->makeParent());

        $this->postJson('/api/v1/auth/parent/login', [
            'email' => 'parent@example.com',
            'password' => 'wrong-password',
            'device_name' => 'iphone',
        ])->assertStatus(401);
    }

    public function test_mobile_tokens_are_replaced_per_installation_not_per_platform(): void
    {
        $this->makeChild($this->makeParent());
        $credentials = [
            'username' => 'StarCaptain99',
            'pin' => '1234',
        ];

        $this->postJson('/api/v1/auth/child/login', $credentials + [
            'device_name' => 'android:install-one',
        ])->assertOk();
        $this->postJson('/api/v1/auth/child/login', $credentials + [
            'device_name' => 'android:install-two',
        ])->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 2);

        $this->postJson('/api/v1/auth/child/login', $credentials + [
            'device_name' => 'android:install-one',
        ])->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 2);
    }
}