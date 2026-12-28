<?php

namespace Tests\Feature\Filament\Parents;

use App\Filament\Resources\Parents\Pages\ListParents;
use App\Filament\Resources\Parents\ParentResource;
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

    public function test_parents_list_does_not_allow_creating_or_modifying_parent_accounts(): void
    {
        $this->assertFalse(ParentResource::canCreate());
        $this->assertFalse(ParentResource::canDeleteAny());
    }
}
