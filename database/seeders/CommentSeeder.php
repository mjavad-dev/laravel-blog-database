<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = Post::published()->get();
        $users = User::pluck('id');

        foreach ($posts as $post) {
            // 3–6 root comments per post.
            $rootComments = Comment::factory(rand(3, 6))
                ->approved()
                ->create([
                    'post_id' => $post->id,
                    'user_id' => $users->random(),
                ]);

            // 0–2 replies per root comment.
            foreach ($rootComments as $comment) {
                if (rand(0, 1)) {
                    Comment::factory(rand(1, 2))
                        ->approved()
                        ->create([
                            'post_id'   => $post->id,
                            'user_id'   => $users->random(),
                            'parent_id' => $comment->id,
                        ]);
                }
            }
        }
    }
}
