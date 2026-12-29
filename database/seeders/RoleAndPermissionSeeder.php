<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'settings.manage',
            'members.view', 'members.manage', 'members.import', 'members.invite',
            'departments.view', 'departments.manage',
            'leaders.manage',
            'themes.manage',
            'highlights.manage',
            'programs.manage',
            'attendance.manage',
            'sermons.manage',
            'meetings.manage',
            'chat.moderate',
            'prayer.view_confidential', 'prayer.manage',
            'finance.record', 'finance.approve', 'finance.reports',
            'analytics.view',
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'Super Administrator' => $permissions,
            'Ministry Administrator' => array_diff($permissions, ['settings.manage']),
            'Membership Officer' => ['members.view', 'members.manage', 'members.import', 'members.invite', 'departments.view'],
            'Department Head' => ['members.view', 'departments.view', 'attendance.manage', 'meetings.manage'],
            'Content Manager' => ['themes.manage', 'highlights.manage', 'sermons.manage', 'programs.manage'],
            'Program Coordinator' => ['programs.manage', 'attendance.manage'],
            'Finance Officer' => ['finance.record', 'finance.reports'],
            'Finance Approver' => ['finance.approve', 'finance.reports'],
            'Prayer Team Leader' => ['prayer.view_confidential', 'prayer.manage'],
            'Group Moderator' => ['chat.moderate'],
            'Member' => [],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
