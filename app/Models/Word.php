<?php

namespace App\Models;

use Database\Factories\WordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'term_en',
    'translation_es',
    'phonetic',
    'cefr_level',
    'country_code',
    'accent_code',
    'example_en',
    'example_es',
    'metadata',
])]
class Word extends Model
{
    /** @use HasFactory<WordFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<UserWordInteraction, $this>
     */
    public function userInteractions(): HasMany
    {
        return $this->hasMany(UserWordInteraction::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_word_interactions')
            ->withPivot(['is_favorite', 'seen_at'])
            ->withTimestamps();
    }
}
