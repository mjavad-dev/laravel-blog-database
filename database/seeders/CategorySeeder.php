<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $roots = [
            ['name' => 'Technology',  'slug' => 'technology'],
            ['name' => 'Programming', 'slug' => 'programming'],
            ['name' => 'Design',      'slug' => 'design'],
            ['name' => 'Business',    'slug' => 'business'],
        ];

        foreach ($roots as $index => $data) {
            $parent = Category::create(array_merge($data, ['order' => $index]));

            // Two sub-categories per root.
            Category::factory(2)->create(['parent_id' => $parent->id]);
        }
    }
}
