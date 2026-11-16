<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    public function test_user_without_permission_gets_403(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/users')->assertStatus(403);
    }

    public function test_superadmin_role_has_permissions(): void
    {
        $role = Role::findByName('superadmin');
        $this->assertTrue($role->hasPermissionTo('dashboard.view'));
        $this->assertTrue($role->hasPermissionTo('users.view'));
    }

    public function test_roles_created_without_duplicates(): void
    {
        $countBefore = Role::count();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
        $this->assertEquals($countBefore, Role::count());
    }
}