<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Фильмы' => ['Боевик', 'Комедия', 'Драма', 'Фантастика'],
            'Мультфильмы' => ['Приключения', 'Семейный'],
        ];

        foreach ($categories as $parentName => $children) {
            $parent = Category::factory()->create(['name' => $parentName]);

            foreach ($children as $childName) {
                Category::factory()->create([
                    'name' => $childName,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}