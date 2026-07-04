<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title   = fake()->sentence(rand(4, 10));
        $content = implode("\n\n", fake()->paragraphs(rand(5, 12)));
        $words   = str_word_count(strip_tags($content));

        return [
            'title'          => rtrim($title, '.'),
            'slug'           => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 99999),
            'excerpt'        => fake()->optional()->paragraph(),
            'content'        => $content,
            'featured_image' => null,
            'user_id'        => User::factory(),
            'category_id'    => Category::factory(),
            'status'         => 'draft',
            'views'          => 0,
            'reading_time'   => (int) ceil($words / 200),
            'is_featured'    => false,
            'allow_comments' => true,
            'published_at'   => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status'       => 'published',
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function featured(): static
    {
        return $this->published()->state(fn () => ['is_featured' => true]);
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => 'pending']);
    }
}
