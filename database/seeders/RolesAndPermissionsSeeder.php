<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates the admin permissions and the default roles. Safe to run again.
 * Run with: php artisan db:seed --class=RolesAndPermissionsSeeder
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',
        'volunteers.view', 'volunteers.create', 'volunteers.update', 'volunteers.delete',
        'attendance.view', 'attendance.create', 'attendance.update', 'attendance.delete', 'attendance.export',
        'documents.view', 'documents.create', 'documents.update', 'documents.delete',
        'reports.view', 'reports.export',
        'system.monitoring.view',
        'system.telescope.view', // local development only
        'users.manage', 'roles.manage', 'permissions.manage',
    ];

    /** '*' means every permission. */
    public const ROLES = [
        // Super Admin also gets the Pulse dashboard (system.monitoring.view) by default.
        'Super Admin' => '*',
        'Administrator' => [
            'dashboard.view',
            'volunteers.view', 'volunteers.create', 'volunteers.update', 'volunteers.delete',
            'attendance.view', 'attendance.create', 'attendance.update', 'attendance.delete', 'attendance.export',
            'documents.view', 'documents.create', 'documents.update', 'documents.delete',
            'reports.view', 'reports.export',
            'users.manage',
        ],
        'Volunteer Manager' => [
            'dashboard.view',
            'volunteers.view', 'volunteers.create', 'volunteers.update', 'volunteers.delete',
            'reports.view',
        ],
        'Attendance Manager' => [
            'dashboard.view',
            'volunteers.view',
            'attendance.view', 'attendance.create', 'attendance.update', 'attendance.delete', 'attendance.export',
            'reports.view',
        ],
        'Document Manager' => [
            'dashboard.view',
            'documents.view', 'documents.create', 'documents.update', 'documents.delete',
        ],
        'Viewer' => [
            'dashboard.view',
            'volunteers.view', 'attendance.view', 'documents.view', 'reports.view',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (self::ROLES as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');
            $role->syncPermissions($permissions === '*' ? self::PERMISSIONS : $permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
