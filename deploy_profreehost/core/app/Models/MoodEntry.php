<?php

namespace App\Models;

use ApiPlatform\Metadata\ApiResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

#[ApiResource]
class MoodEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'mood_type',
        'mood_level',
        'note',
        'attachment_path',
        'entry_date',
        'visibility',
        'user_id',
        'moderator_reply',
        'replied_by_id',
        'replied_at',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'mood_level' => 'integer',
        'replied_at' => 'datetime',
    ];

    public static function rules(): array
    {
        return [
            'mood_type' => 'required|string|in:happy,sad,angry,relaxed,anxious',
            'mood_level' => 'required|integer|min:1|max:5',
            'note' => 'nullable|string',
            'attachment_path' => 'nullable|string',
            'entry_date' => 'required|date',
            'visibility' => 'required|string|in:private,psychologist,public',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(MoodEntryMessage::class)->latest();
    }
}