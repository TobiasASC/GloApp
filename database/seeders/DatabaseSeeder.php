<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Ejecuta los seeders iniciales de GloApp.
     */
    public function run(): void
    {
        $demoUser = User::query()->updateOrCreate(
            ['email' => 'demo@gloapp.test'],
            [
                'name' => 'Usuario Demo',
                'password' => 'password',
                'timezone' => 'America/Argentina/Buenos_Aires',
                'notification_enabled' => false,
                'daily_notifications' => 3,
            ]
        );

        if ($demoUser->email_verified_at === null) {
            $demoUser->forceFill(['email_verified_at' => now()])->save();
        }

        $this->call([
            CategoriesSeeder::class,
            TopicCategoriesSeeder::class,
            WordsSeeder::class,
            UkWordsSeeder::class,
            HumanBodyWordsSeeder::class,
            EmotionsWordsSeeder::class,
            PeopleWordsSeeder::class,
        ]);
    }
}
