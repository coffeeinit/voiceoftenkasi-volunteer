<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class GrantAdminRole extends Command
{
    protected $signature = 'admin:grant {email : Email of an admin account} {role=Viewer : Role name to give}';

    protected $description = 'Give an admin account one of the RBAC roles (run the RBAC seeder first)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No admin account has that email. Create one with php artisan make:filament-user.');

            return self::FAILURE;
        }

        $role = $this->argument('role');

        if (! Role::where('name', $role)->where('guard_name', 'web')->exists()) {
            $this->error("Unknown role \"{$role}\". Run: php artisan db:seed --class=RolesAndPermissionsSeeder");

            return self::FAILURE;
        }

        $user->assignRole($role);
        $this->info("{$user->email} now has the role {$role}.");

        return self::SUCCESS;
    }
}
