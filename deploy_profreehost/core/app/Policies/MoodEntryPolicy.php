<?php

namespace App\Policies;

use App\Models\MoodEntry;
use App\Models\User;

class MoodEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_own_mood_entries')
            || $user->can('view_public_mood_entries')
            || $user->can('view_psychologist_mood_entries');
    }

    public function view(User $user, MoodEntry $moodEntry): bool
    {
        if ($user->can('view_all_mood_entries')) {
            return true;
        }

        if ($user->can('view_psychologist_mood_entries') && $moodEntry->visibility === 'psychologist') {
            return true;
        }

        if ($user->can('view_public_mood_entries') && $moodEntry->visibility === 'public') {
            return true;
        }

        return $user->can('view_own_mood_entries') && (int) $moodEntry->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('create_mood_entries');
    }

    public function update(User $user, MoodEntry $moodEntry): bool
    {
        return $user->can('edit_own_mood_entries') && (int) $moodEntry->user_id === (int) $user->id;
    }

    public function delete(User $user, MoodEntry $moodEntry): bool
    {
        return $user->can('delete_own_mood_entries') && (int) $moodEntry->user_id === (int) $user->id;
    }
}
