<?php

namespace Database\Seeders;

use App\Models\MoodEntry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        DB::table('mood_entry_messages')->delete();
        DB::table('mood_entries')->delete();

        $users = [
            ['name' => 'Regular User', 'email' => 'user@example.com', 'role' => 'user'],
            ['name' => 'Premium User', 'email' => 'premium@example.com', 'role' => 'premium'],
            ['name' => 'Moderator User', 'email' => 'moderator@example.com', 'role' => 'moderator'],
            ['name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'admin'],
        ];

        foreach ($users as $seedUser) {
            $user = User::updateOrCreate(
                ['email' => $seedUser['email']],
                [
                    'name' => $seedUser['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$seedUser['role']]);
        }

        $communityUsers = User::factory(3)->create();
        foreach ($communityUsers as $communityUser) {
            MoodEntry::factory(4)->create([
                'user_id' => $communityUser->id,
                'visibility' => 'public',
            ]);
        }
    }
}
