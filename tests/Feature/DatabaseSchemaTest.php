<?php

use App\Models\Category;
use App\Models\User;
use App\Models\UserWordInteraction;
use App\Models\Word;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('users table applies default notification preferences and casts them properly', function () {
    $user = User::factory()->create()->refresh();

    expect($user->timezone)->toBe('America/Argentina/Buenos_Aires')
        ->and($user->notification_enabled)->toBeFalse()
        ->and($user->daily_notifications)->toBe(3);

    $user->update([
        'timezone' => 'UTC',
        'notification_enabled' => true,
        'daily_notifications' => 5,
    ]);

    $user->refresh();

    expect($user->timezone)->toBe('UTC')
        ->and($user->notification_enabled)->toBeTrue()
        ->and($user->daily_notifications)->toBe(5);
});

test('categories and words relate properly with nullable fields, default accent, and json metadata', function () {
    $category = Category::factory()->dialect()->create([
        'name' => 'Australian Slang',
        'slug' => 'australian-slang',
        'icon' => '🇦🇺',
    ]);

    $minimalWord = Word::create([
        'category_id' => $category->id,
        'term_en' => 'Arvo',
        'translation_es' => 'Tarde',
    ])->refresh();

    expect($minimalWord->accent_code)->toBe('en-US')
        ->and($minimalWord->phonetic)->toBeNull()
        ->and($minimalWord->cefr_level)->toBeNull()
        ->and($minimalWord->country_code)->toBeNull()
        ->and($minimalWord->metadata)->toBeNull();

    $richWord = Word::factory()->for($category)->create([
        'term_en' => 'Brekkie',
        'translation_es' => 'Desayuno',
        'country_code' => 'AU',
        'accent_code' => 'en-AU',
        'metadata' => [
            'us_equivalent' => 'Breakfast',
            'fun_fact' => 'Muy usado en Australia y Nueva Zelanda.',
        ],
    ])->refresh();

    expect($category->words)->toHaveCount(2)
        ->and($richWord->category->is($category))->toBeTrue()
        ->and($richWord->metadata)->toEqual([
            'us_equivalent' => 'Breakfast',
            'fun_fact' => 'Muy usado en Australia y Nueva Zelanda.',
        ]);
});

test('categories enforce unique slugs', function () {
    Category::factory()->create(['slug' => 'travel']);

    expect(fn () => Category::factory()->create(['slug' => 'travel']))
        ->toThrow(QueryException::class);
});

test('user word interactions relate users and words and isolate favorites per user', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    $favoriteWord = Word::factory()->create();
    $seenWord = Word::factory()->create();

    $interaction = UserWordInteraction::factory()
        ->for($firstUser)
        ->for($favoriteWord)
        ->favorite()
        ->create();

    UserWordInteraction::factory()
        ->for($firstUser)
        ->for($seenWord)
        ->create(['is_favorite' => false]);

    UserWordInteraction::factory()
        ->for($secondUser)
        ->for($seenWord)
        ->favorite()
        ->create();

    expect($interaction->user->is($firstUser))->toBeTrue()
        ->and($interaction->word->is($favoriteWord))->toBeTrue()
        ->and($firstUser->wordInteractions)->toHaveCount(2)
        ->and($firstUser->favoriteWords->pluck('id')->all())->toBe([$favoriteWord->id])
        ->and($secondUser->favoriteWords->pluck('id')->all())->toBe([$seenWord->id])
        ->and($favoriteWord->users->pluck('id')->all())->toBe([$firstUser->id]);
});

test('user word interactions enforce a unique composite constraint on user_id and word_id', function () {
    $user = User::factory()->create();
    $word = Word::factory()->create();

    UserWordInteraction::factory()->for($user)->for($word)->create();

    expect(fn () => UserWordInteraction::factory()->for($user)->for($word)->create())
        ->toThrow(QueryException::class);
});

test('deleting categories or users cascades to words and interactions', function () {
    $category = Category::factory()->create();
    $word = Word::factory()->for($category)->create();
    $user = User::factory()->create();

    UserWordInteraction::factory()->for($user)->for($word)->favorite()->create();

    $category->delete();

    expect(Word::query()->whereKey($word->id)->exists())->toBeFalse()
        ->and(UserWordInteraction::query()->count())->toBe(0);

    $otherWord = Word::factory()->create();
    UserWordInteraction::factory()->for($user)->for($otherWord)->create();

    $user->delete();

    expect(UserWordInteraction::query()->count())->toBe(0)
        ->and(Word::query()->whereKey($otherWord->id)->exists())->toBeTrue();
});
