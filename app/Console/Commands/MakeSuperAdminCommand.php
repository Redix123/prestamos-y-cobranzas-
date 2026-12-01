<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class MakeSuperAdminCommand extends Command
{
    protected $signature = 'app:make-superadmin {--update : Update existing user if email already exists}';
    protected $description = 'Create or update the superadmin user interactively';

    public function handle(): int
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password');
        $passwordConfirmation = $this->secret('Confirm password');

        $emailRules = ['required', 'email', 'max:255'];
        if (!$this->option('update')) {
            $emailRules[] = 'unique:users,email';
        }

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => $emailRules,
                'password' => ['required', 'string', 'min:8'],
            ]
        );

        // manual confirmation check
        if ($password !== $passwordConfirmation) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        app(\Database\Seeders\RoleAndPermissionSeeder::class)->run();
        $role = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $user->syncRoles([$role]);

        $this->info('Superadmin created/updated successfully.');
        return self::SUCCESS;
    }
}