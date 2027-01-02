<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class TopicCategoriesSeeder extends Seeder
{
    /**
     * Carga las categorías temáticas nuevas correspondientes a las tarjetas de la sección Temas.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cuerpo humano',
                'slug' => 'human-body',
                'type' => 'topic',
                'icon' => '🧍',
            ],
            [
                'name' => 'Emociones',
                'slug' => 'emotions',
                'type' => 'topic',
                'icon' => '😊',
            ],
            [
                'name' => 'Personas',
                'slug' => 'people',
                'type' => 'topic',
                'icon' => '👥',
            ],
            [
                'name' => 'Cultura general',
                'slug' => 'general-culture',
                'type' => 'topic',
                'icon' => '📖',
            ],
            [
                'name' => 'Animales',
                'slug' => 'animals',
                'type' => 'topic',
                'icon' => '🐾',
            ],
            [
                'name' => 'Objetos',
                'slug' => 'objects',
                'type' => 'topic',
                'icon' => '📦',
            ],
            [
                'name' => 'Clima',
                'slug' => 'weather',
                'type' => 'topic',
                'icon' => '⛅',
            ],
            [
                'name' => 'Lugares',
                'slug' => 'places',
                'type' => 'topic',
                'icon' => '📍',
            ],
            [
                'name' => 'Expresiones',
                'slug' => 'expressions',
                'type' => 'topic',
                'icon' => '💬',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'type' => $category['type'],
                    'icon' => $category['icon'],
                ]
            );
        }
    }
}
