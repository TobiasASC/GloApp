<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'timezone',
    'notification_enabled',
    'daily_notifications',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notification_enabled' => 'boolean',
            'daily_notifications' => 'integer',
        ];
    }

    /**
     * @return HasMany<UserWordInteraction, $this>
     */
    public function wordInteractions(): HasMany
    {
        return $this->hasMany(UserWordInteraction::class);
    }

    /**
     * @return BelongsToMany<Word, $this>
     */
    public function words(): BelongsToMany
    {
        return $this->belongsToMany(Word::class, 'user_word_interactions')
            ->withPivot(['is_favorite', 'seen_at'])
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Word, $this>
     */
    public function favoriteWords(): BelongsToMany
    {
        return $this->words()->wherePivot('is_favorite', true);
    }
}
