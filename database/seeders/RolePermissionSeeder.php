<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view_own_mood_entries',
            'view_public_mood_entries',
            'view_psychologist_mood_entries',
            'create_mood_entries',
            'edit_own_mood_entries',
            'delete_own_mood_entries',

            'view_premium_analytics',
            'view_ads',
            'export_mood_data',
            'access_advanced_filters',

            'comment_on_mood_entries',
            'edit_own_moderator_replies',
            'delete_own_moderator_replies',

            'manage_users',
            'manage_roles',
            'view_system_logs',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $userRole = Role::findOrCreate('user', 'web');
        $userRole->syncPermissions([
            'view_own_mood_entries',
            'view_public_mood_entries',
            'create_mood_entries',
            'edit_own_mood_entries',
            'delete_own_mood_entries',
            'delete_own_moderator_replies',
            'view_ads',
        ]);

        $premiumRole = Role::findOrCreate('premium', 'web');
        $premiumRole->syncPermissions([
            'view_own_mood_entries',
            'view_public_mood_entries',
            'create_mood_entries',
            'edit_own_mood_entries',
            'delete_own_mood_entries',
            'delete_own_moderator_replies',
            'view_premium_analytics',
            'view_ads',
            'export_mood_data',
            'access_advanced_filters',
        ]);

        $moderatorRole = Role::findOrCreate('moderator', 'web');
        $moderatorRole->syncPermissions([
            'view_psychologist_mood_entries',
            'comment_on_mood_entries',
            'edit_own_moderator_replies',
            'delete_own_moderator_replies',
        ]);

        $adminRole = Role::findOrCreate('admin', 'web');
        $adminRole->syncPermissions([
            'view_public_mood_entries',
            'manage_users',
            'manage_roles',
            'view_system_logs',
            'manage_settings',
        ]);
    }
}