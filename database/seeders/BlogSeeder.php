<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology',  'slug' => 'technology',  'color' => '#7c3aed', 'description' => 'Tech news and tutorials',   'sort_order' => 1, 'is_active' => true],
            ['name' => 'Design',      'slug' => 'design',      'color' => '#0ea5e9', 'description' => 'UI/UX design articles',      'sort_order' => 2, 'is_active' => true],
            ['name' => 'Business',    'slug' => 'business',    'color' => '#10b981', 'description' => 'Business strategy & growth', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Lifestyle',   'slug' => 'lifestyle',   'color' => '#f59e0b', 'description' => 'Life tips and inspiration',  'sort_order' => 4, 'is_active' => true],
            ['name' => 'Archived',    'slug' => 'archived',    'color' => '#6b7280', 'description' => 'Old content',               'sort_order' => 5, 'is_active' => false],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $statuses = PostStatus::cases();
        $allCats  = Category::pluck('id')->toArray();
        $tagPool  = ['laravel', 'php', 'react', 'css', 'ux', 'api', 'cloud', 'security', 'tutorial', 'news'];

        for ($i = 1; $i <= 40; $i++) {
            $status = $statuses[array_rand($statuses)];
            $post = Post::create([
                'title'          => "Blog Post #{$i}: " . fake()->sentence(4),
                'slug'           => "post-{$i}-" . fake()->slug(3),
                'excerpt'        => fake()->paragraph(2),
                'content'        => '<p>' . implode('</p><p>', fake()->paragraphs(4)) . '</p>',
                'body'           => "## Introduction\n\n" . fake()->paragraph(3) . "\n\n## Details\n\n" . fake()->paragraph(4),
                'status'         => $status,
                'category_id'    => $allCats[array_rand($allCats)],
                'tags'           => array_slice($tagPool, rand(0, 5), rand(2, 4)),
                'meta'           => ['og:title' => fake()->sentence(3), 'og:description' => fake()->sentence(8)],
                'view_count'     => rand(0, 5000),
                'rating'         => rand(3, 10),
                'is_featured'    => rand(0, 4) === 0,
                'is_pinned'      => rand(0, 6) === 0,
                'brand_color'    => '#' . substr(md5(rand()), 0, 6),
                'published_at'   => $status === 'published' ? now()->subDays(rand(1, 365)) : null,
                'created_at'     => now()->subDays(rand(1, 400)),
            ]);

            $commentCount = rand(0, 5);
            for ($j = 0; $j < $commentCount; $j++) {
                Comment::create([
                    'post_id'      => $post->id,
                    'author_name'  => fake()->name(),
                    'author_email' => fake()->safeEmail(),
                    'body'         => fake()->paragraph(rand(1, 3)),
                    'status'       => ['pending', 'approved', 'spam'][rand(0, 2)],
                    'is_pinned'    => rand(0, 5) === 0,
                ]);
            }
        }
    }
}
