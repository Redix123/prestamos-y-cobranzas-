<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MakeSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    public function test_command_validates_data(): void
    {
        $this->artisan('app:make-superadmin')
            ->expectsQuestion('Name', '')
            ->expectsQuestion('Email', 'not-an-email')
            ->expectsQuestion('Password', 'short')
            ->expectsQuestion('Confirm password', 'short')
            ->assertFailed();
    }

    public function test_command_creates_superadmin(): void
    {
        $this->artisan('app:make-superadmin')
            ->expectsQuestion('Name', 'Admin Test')
            ->expectsQuestion('Email', 'admin@test.com')
            ->expectsQuestion('Password', 'password123')
            ->expectsQuestion('Confirm password', 'password123')
            ->assertSuccessful();

        $user = User::where('email', 'admin@test.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('superadmin'));
    }
}