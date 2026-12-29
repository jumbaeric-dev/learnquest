<?php

namespace Tests\Feature\Filament\Parents;

use App\Filament\Resources\Parents\Pages\EditParent;
use App\Filament\Resources\Parents\Pages\ListParents;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ListParentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_list_registered_parents_without_non_parent_accounts(): void
    {
        $parent = User::factory()->create([
            'name' => 'Sample Parent',
            'email' => 'parent@example.test',
        ]);
        $parent->assignRole('parent');

        $nonParent = User::factory()->create([
            'name' => 'Sample Staff',
            'email' => 'staff@example.test',
        ]);
        $nonParent->assignRole('content_creator');

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        Livewire::test(ListParents::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$parent])
            ->assertCanNotSeeTableRecords([$nonParent]);
    }

    public function test_users_without_manage_users_permission_cannot_open_parents_list(): void
    {
        $contentCreator = User::factory()->create();
        $contentCreator->assignRole('content_creator');

        $this->actingAs($contentCreator)
            ->get('/admin/parents')
            ->assertForbidden();
    }

    public function test_admin_can_edit_parent_name_and_email_without_changing_parent_role(): void
    {
        $parent = User::factory()->create([
            'name' => 'Old Parent Name',
            'email' => 'old-parent@example.test',
            'email_verified_at' => now(),
        ]);
        $parent->assignRole('parent');

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get("/admin/parents/{$parent->id}/edit")
            ->assertOk();

        Livewire::test(EditParent::class, ['record' => $parent->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Parent Name',
                'email' => 'updated-parent@example.test',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $parent->refresh();
        $this->assertSame('Updated Parent Name', $parent->name);
        $this->assertSame('updated-parent@example.test', $parent->email);
        $this->assertNull($parent->email_verified_at);
        $this->assertTrue($parent->isParent());
    }

    public function test_non_admin_with_user_management_permission_cannot_edit_parent_accounts(): void
    {
        $parent = User::factory()->create();
        $parent->assignRole('parent');

        $schoolAdmin = User::factory()->create();
        $schoolAdmin->assignRole('school_admin');

        $this->actingAs($schoolAdmin)
            ->get("/admin/parents/{$parent->id}/edit")
            ->assertForbidden();
    }
}
