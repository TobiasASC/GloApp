<?php

use App\Models\Category;
use App\Models\User;
use App\Models\Word;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\EmotionsWordsSeeder;
use Database\Seeders\HumanBodyWordsSeeder;
use Database\Seeders\PeopleWordsSeeder;
use Database\Seeders\TopicCategoriesSeeder;
use Database\Seeders\UkWordsSeeder;
use Illuminate\Support\Facades\Hash;

test('database seeder populates demo user, categories, dialects, CEFR levels, and country demonyms', function () {
    $this->seed(DatabaseSeeder::class);

    $demoUser = User::query()->where('email', 'demo@gloapp.test')->first();

    expect($demoUser)->not->toBeNull()
        ->and($demoUser->email_verified_at)->not->toBeNull()
        ->and(Hash::check('password', $demoUser->password))->toBeTrue();

    expect(Category::query()->where('type', 'topic')->count())->toBe(14)
        ->and(Category::query()->where('type', 'dialect')->count())->toBe(5)
        ->and(Category::query()->where('type', 'country')->count())->toBe(1);

    $cefrLevels = Word::query()->whereNotNull('cefr_level')->distinct()->pluck('cefr_level')->all();
    expect($cefrLevels)->toEqualCanonicalizing(['A1', 'A2', 'B1', 'B2', 'C1', 'C2']);

    $accents = Word::query()->distinct()->pluck('accent_code')->all();
    expect($accents)->toEqualCanonicalizing(['en-US', 'en-GB', 'en-AU', 'en-IE', 'en-CA']);

    $countriesCategory = Category::query()->where('slug', 'countries-demonyms')->firstOrFail();
    $countryWords = $countriesCategory->words;

    expect($countryWords)->toHaveCount(10);

    foreach ($countryWords as $countryWord) {
        expect(strlen((string) $countryWord->country_code))->toBe(2)
            ->and($countryWord->metadata)->toHaveKeys(['demonym', 'demonym_es', 'demonym_phonetic', 'capital']);
    }
});

test('uk words seeder populates british english words idempotently with en-GB accent', function () {
    $this->seed(UkWordsSeeder::class);

    $ukCategory = Category::query()->where('slug', 'english-gb')->firstOrFail();
    $ukWords = $ukCategory->words;

    expect($ukWords)->toHaveCount(20);

    foreach ($ukWords as $word) {
        expect($word->country_code)->toBe('GB')
            ->and($word->accent_code)->toBe('en-GB')
            ->and($word->metadata)->toHaveKeys(['part_of_speech', 'us_equivalent', 'fun_fact']);
    }

    $this->seed(UkWordsSeeder::class);

    expect($ukCategory->words()->count())->toBe(20);
});

test('topic categories seeder populates the 9 new topic categories idempotently', function () {
    $this->seed(TopicCategoriesSeeder::class);

    $expectedSlugs = [
        'human-body',
        'emotions',
        'people',
        'general-culture',
        'animals',
        'objects',
        'weather',
        'places',
        'expressions',
    ];

    $seededCategories = Category::query()
        ->whereIn('slug', $expectedSlugs)
        ->get();

    expect($seededCategories)->toHaveCount(9)
        ->and($seededCategories->pluck('slug')->all())->toEqualCanonicalizing($expectedSlugs);

    foreach ($seededCategories as $category) {
        expect($category->type)->toBe('topic')
            ->and($category->icon)->not->toBeEmpty();
    }

    $this->seed(TopicCategoriesSeeder::class);

    expect(Category::query()->whereIn('slug', $expectedSlugs)->count())->toBe(9);
});

test('human body words seeder populates 50 words across A1-C2 idempotently', function () {
    $this->seed(HumanBodyWordsSeeder::class);

    $humanBodyCategory = Category::query()->where('slug', 'human-body')->firstOrFail();
    $words = $humanBodyCategory->words;

    expect($words)->toHaveCount(50)
        ->and($words->pluck('cefr_level')->unique()->values()->all())
        ->toEqualCanonicalizing(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])
        ->and($words->pluck('term_en')->all())
        ->toContain('Head', 'Eye', 'Nose', 'Eyebrow', 'Mouth', 'Tooth', 'Neck', 'Arm', 'Hand', 'Finger', 'Vein', 'Nail', 'Foot', 'Leg', 'Nape', 'Dexterity');

    foreach ($words as $word) {
        expect($word->accent_code)->toBe('en-US')
            ->and($word->phonetic)->not->toBeEmpty()
            ->and($word->example_en)->not->toBeEmpty()
            ->and($word->example_es)->not->toBeEmpty()
            ->and($word->metadata)->toHaveKeys(['part_of_speech', 'fun_fact']);
    }

    $this->seed(HumanBodyWordsSeeder::class);

    expect($humanBodyCategory->words()->count())->toBe(50);
});

test('emotions words seeder populates 50 words across A1-C2 idempotently', function () {
    $this->seed(EmotionsWordsSeeder::class);

    $emotionsCategory = Category::query()->where('slug', 'emotions')->firstOrFail();
    $words = $emotionsCategory->words;

    expect($words)->toHaveCount(50)
        ->and($words->pluck('cefr_level')->unique()->values()->all())
        ->toEqualCanonicalizing(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])
        ->and($words->pluck('term_en')->all())
        ->toContain('Happy', 'Sad', 'Angry', 'Anxious', 'Embarrassed', 'Furious', 'Bittersweet', 'Wistful', 'Despondent', 'Jubilant');

    foreach ($words as $word) {
        expect($word->accent_code)->toBe('en-US')
            ->and($word->phonetic)->not->toBeEmpty()
            ->and($word->example_en)->not->toBeEmpty()
            ->and($word->example_es)->not->toBeEmpty()
            ->and($word->metadata)->toHaveKeys(['part_of_speech', 'fun_fact']);
    }

    $this->seed(EmotionsWordsSeeder::class);

    expect($emotionsCategory->words()->count())->toBe(50);
});

test('people words seeder populates 50 words across A1-C2 idempotently', function () {
    $this->seed(PeopleWordsSeeder::class);

    $peopleCategory = Category::query()->where('slug', 'people')->firstOrFail();
    $words = $peopleCategory->words;

    expect($words)->toHaveCount(50)
        ->and($words->pluck('cefr_level')->unique()->values()->all())
        ->toEqualCanonicalizing(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])
        ->and($words->pluck('term_en')->all())
        ->toContain('Mother', 'Father', 'Child', 'Parent', 'Sibling', 'Relative', 'Acquaintance', 'Toddler', 'Confidant', 'Kindred spirit', 'Gregarious');

    foreach ($words as $word) {
        expect($word->accent_code)->toBe('en-US')
            ->and($word->phonetic)->not->toBeEmpty()
            ->and($word->example_en)->not->toBeEmpty()
            ->and($word->example_es)->not->toBeEmpty()
            ->and($word->metadata)->toHaveKeys(['part_of_speech', 'fun_fact']);
    }

    $this->seed(PeopleWordsSeeder::class);

    expect($peopleCategory->words()->count())->toBe(50);
});

test('database seeder is idempotent when executed multiple times', function () {
    $this->seed(DatabaseSeeder::class);

    $usersCount = User::query()->count();
    $categoriesCount = Category::query()->count();
    $wordsCount = Word::query()->count();

    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe($usersCount)
        ->and(Category::query()->count())->toBe($categoriesCount)
        ->and(Word::query()->count())->toBe($wordsCount);
});
