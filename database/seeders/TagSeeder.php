<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Laravel',    'slug' => 'laravel',    'color' => '#f05340'],
            ['name' => 'PHP',        'slug' => 'php',        'color' => '#8993be'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'color' => '#f7df1e'],
            ['name' => 'Vue.js',     'slug' => 'vuejs',      'color' => '#42b883'],
            ['name' => 'MySQL',      'slug' => 'mysql',      'color' => '#00758f'],
            ['name' => 'Redis',      'slug' => 'redis',      'color' => '#dc382d'],
            ['name' => 'Docker',     'slug' => 'docker',     'color' => '#2496ed'],
            ['name' => 'Tutorial',   'slug' => 'tutorial',   'color' => '#3b82f6'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
