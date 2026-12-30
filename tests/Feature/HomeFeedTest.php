<?php

use App\Models\Category;
use App\Models\User;
use App\Models\UserWordInteraction;
use App\Models\Word;

test('guests can browse the home feed with flashcards and the four bottom navigation tabs', function () {
    $category = Category::factory()->dialect()->create([
        'name' => 'Inglés de Australia',
        'slug' => 'english-au',
        'icon' => '🇦🇺',
    ]);

    Word::factory()->for($category)->create([
        'term_en' => 'Brekkie',
        'translation_es' => 'Desayuno',
        'phonetic' => '/ˈbreki/',
        'cefr_level' => 'A2',
        'country_code' => 'AU',
        'accent_code' => 'en-AU',
        'example_en' => 'Let\'s grab some brekkie.',
        'example_es' => 'Desayunemos algo.',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Brekkie')
        ->assertSee('Desayuno')
        ->assertSee('/ˈbreki/')
        ->assertSee('en-AU')
        ->assertSee('Inglés de Australia')
        ->assertSee('Inicio')
        ->assertSee('Temas')
        ->assertSee('Mundo')
        ->assertSee('Perfil');
});

test('home renders a clean empty state when no words are seeded', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Todavía no hay palabras cargadas')
        ->assertSee('Inicio')
        ->assertSee('Temas')
        ->assertSee('Mundo')
        ->assertSee('Perfil');
});

test('all four bottom navigation routes respond successfully for guests', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee('Navegación principal');
})->with([
    'home' => 'home',
    'topics' => 'topics.index',
    'world' => 'world.index',
    'profile' => 'profile.index',
]);

test('guests cannot toggle favorites via json endpoint', function () {
    $word = Word::factory()->create();

    $this->postJson(route('words.favorite', $word))
        ->assertUnauthorized();

    expect(UserWordInteraction::query()->count())->toBe(0);
});

test('authenticated users can toggle favorites and favorites stay isolated between users', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();
    $word = Word::factory()->create();

    $this->actingAs($firstUser)
        ->postJson(route('words.favorite', $word))
        ->assertOk()
        ->assertExactJson([
            'word_id' => $word->id,
            'is_favorite' => true,
        ]);

    $this->actingAs($firstUser)
        ->get(route('home'))
        ->assertOk()
        ->assertViewHas('favoriteWordIds', [$word->id]);

    $this->actingAs($secondUser)
        ->get(route('home'))
        ->assertOk()
        ->assertViewHas('favoriteWordIds', []);

    $this->actingAs($firstUser)
        ->postJson(route('words.favorite', $word))
        ->assertOk()
        ->assertExactJson([
            'word_id' => $word->id,
            'is_favorite' => false,
        ]);

    expect($firstUser->favoriteWords()->count())->toBe(0)
        ->and($secondUser->favoriteWords()->count())->toBe(0);
});
