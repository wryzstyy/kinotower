<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::all();
        $users = User::all();

        if ($films->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Сначала добавьте хотя бы один фильм и пользователей.');

            return;
        }

        foreach ($films as $film) {
            foreach ($users->random(min(12, $users->count())) as $user) {
                Rating::firstOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    ['ball' => random_int(1, 10)],
                );
            }
        }
    }
}