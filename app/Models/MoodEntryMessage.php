<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodEntryMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'mood_entry_id',
        'user_id',
        'message',
    ];

    public function moodEntry(): BelongsTo
    {
        return $this->belongsTo(MoodEntry::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
