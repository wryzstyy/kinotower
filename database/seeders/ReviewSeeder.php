<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::all();
        $users = User::all();

        if ($films->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Сначала добавьте хотя бы один фильм и пользователей.');

            return;
        }

        $messages = [
            'Отличный фильм, посмотрел с удовольствием.',
            'Сюжет средний, но актёры играют хорошо.',
            'Не понравилось, ожидал большего.',
            'Посоветую друзьям.',
        ];

        for ($i = 0; $i < 12; $i++) {
            Review::create([
                'film_id' => $films->random()->id,
                'user_id' => $users->random()->id,
                'message' => $messages[array_rand($messages)],
            ]);
        }
    }
}