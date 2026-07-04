<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        $isGuest = fake()->boolean(20); // 20% chance of guest comment

        return [
            'post_id'      => Post::factory(),
            'user_id'      => $isGuest ? null : User::factory(),
            'parent_id'    => null,
            'author_name'  => $isGuest ? fake()->name() : null,
            'author_email' => $isGuest ? fake()->safeEmail() : null,
            'content'      => fake()->paragraph(),
            'status'       => 'pending',
            'likes'        => 0,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => 'approved']);
    }

    public function spam(): static
    {
        return $this->state(fn () => ['status' => 'spam']);
    }

    public function guest(): static
    {
        return $this->state(fn () => [
            'user_id'      => null,
            'author_name'  => fake()->name(),
            'author_email' => fake()->safeEmail(),
        ]);
    }
}
