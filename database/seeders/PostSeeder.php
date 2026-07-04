<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authors    = User::whereIn('role', ['admin', 'author'])->pluck('id');
        $categories = Category::pluck('id');
        $tags       = Tag::pluck('id');

        // 20 published posts.
        Post::factory(20)
            ->published()
            ->recycle($authors->map(fn ($id) => User::find($id))->all())
            ->create(['category_id' => $categories->random()])
            ->each(fn (Post $post) => $post->tags()->attach($tags->random(rand(1, 3))));

        // 5 draft posts.
        Post::factory(5)
            ->create([
                'user_id'     => $authors->random(),
                'category_id' => $categories->random(),
            ])
            ->each(fn (Post $post) => $post->tags()->attach($tags->random(rand(1, 2))));
    }
}
