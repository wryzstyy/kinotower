<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = ['Россия', 'Казахстан', 'США', 'Великобритания', 'Франция', 'Германия', 'Япония', 'Южная Корея'];

        foreach ($countries as $name) {
            Country::factory()->create(['name' => $name]);
        }
    }
}