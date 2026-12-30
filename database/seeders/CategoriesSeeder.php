<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Carga las categorías temáticas (Temas) y geográficas/dialectales (Mundo).
     */
    public function run(): void
    {
        $categories = [
            // Sección Temas (type: topic)
            [
                'name' => 'Viajes y Aeropuerto',
                'slug' => 'travel',
                'type' => 'topic',
                'icon' => '✈️',
            ],
            [
                'name' => 'Trabajo y Tech',
                'slug' => 'work-tech',
                'type' => 'topic',
                'icon' => '💻',
            ],
            [
                'name' => 'Vida Cotidiana',
                'slug' => 'daily-life',
                'type' => 'topic',
                'icon' => '☕',
            ],
            [
                'name' => 'Emociones y Personalidad',
                'slug' => 'emotions-personality',
                'type' => 'topic',
                'icon' => '🧠',
            ],
            [
                'name' => 'Expresiones y Phrasal Verbs',
                'slug' => 'phrasal-verbs',
                'type' => 'topic',
                'icon' => '🗣️',
            ],

            // Sección Mundo: inglés por país (type: dialect)
            [
                'name' => 'Inglés de Estados Unidos',
                'slug' => 'english-us',
                'type' => 'dialect',
                'icon' => '🇺🇸',
            ],
            [
                'name' => 'Inglés del Reino Unido',
                'slug' => 'english-gb',
                'type' => 'dialect',
                'icon' => '🇬🇧',
            ],
            [
                'name' => 'Inglés de Australia',
                'slug' => 'english-au',
                'type' => 'dialect',
                'icon' => '🇦🇺',
            ],
            [
                'name' => 'Inglés de Irlanda',
                'slug' => 'english-ie',
                'type' => 'dialect',
                'icon' => '🇮🇪',
            ],
            [
                'name' => 'Inglés de Canadá',
                'slug' => 'english-ca',
                'type' => 'dialect',
                'icon' => '🇨🇦',
            ],

            // Sección Mundo: países y gentilicios (type: country)
            [
                'name' => 'Países y Gentilicios',
                'slug' => 'countries-demonyms',
                'type' => 'country',
                'icon' => '🌍',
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
