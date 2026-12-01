<?php

namespace Database\Factories;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fio' => fake()->name(),
            'birthday' => fake()->date('Y-m-d', '-18 years'),
            'gender_id' => Gender::query()->inRandomOrder()->value('id'),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
        ];
    }
}