<?php

namespace Cviebrock\EloquentSluggable\Tests;

use Cviebrock\EloquentSluggable\Tests\Models\Author;
use Cviebrock\EloquentSluggable\Tests\Models\Post;
use Cviebrock\EloquentSluggable\Tests\Models\PostWithFirstUniqueSuffix;
use Cviebrock\EloquentSluggable\Tests\Models\PostWithUniqueSlugConstraints;

/**
 * Class UniqueTests.
 *
 * @internal
 */
class UniqueTests extends TestCase
{
    /**
     * Test uniqueness of generated slugs.
     */
    public function testUnique(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $post = Post::create([
                'title' => 'A post title',
            ]);
            if ($i === 1) {
                self::assertEquals('a-post-title', $post->slug);
            } else {
                self::assertEquals('a-post-title-' . $i, $post->slug);
            }
        }
    }

    /**
     * Test uniqueness after deletion.
     */
    public function testUniqueAfterDelete(): void
    {
        $post1 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title', $post1->slug);

        $post2 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title-2', $post2->slug);

        $post1->delete();

        $post3 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title', $post3->slug);
    }

    /**
     * Test that similar slugs that only start with a number don't affect the suffix.
     */
    public function testUniqueIgnoresSlugsThatStartWithANumber(): void
    {
        Post::create([
            'title' => 'A post title',
        ]);
        $post2 = Post::create([
            'title' => 'A post title 2024 recap',
        ]);
        self::assertEquals('a-post-title-2024-recap', $post2->slug);

        $post3 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title-2', $post3->slug);

        $post4 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title-3', $post4->slug);
    }

    /**
     * Test custom unique query scopes.
     */
    public function testCustomUniqueQueryScope(): void
    {
        $authorBob = Author::create(['name' => 'Bob']);
        $authorPam = Author::create(['name' => 'Pam']);

        // Bob's first post
        $post = new PostWithUniqueSlugConstraints(['title' => 'My first post']);
        $post->author()->associate($authorBob);
        $post->save();

        self::assertEquals('my-first-post', $post->slug);

        // Bob's second post with same title is made unique
        $post = new PostWithUniqueSlugConstraints(['title' => 'My first post']);
        $post->author()->associate($authorBob);
        $post->save();

        self::assertEquals('my-first-post-2', $post->slug);

        // Pam's first post with same title is scoped to her
        $post = new PostWithUniqueSlugConstraints(['title' => 'My first post']);
        $post->author()->associate($authorPam);
        $post->save();

        self::assertEquals('my-first-post', $post->slug);

        // Pam's second post with same title is scoped to her and made unique
        $post = new PostWithUniqueSlugConstraints(['title' => 'My first post']);
        $post->author()->associate($authorPam);
        $post->save();

        self::assertEquals('my-first-post-2', $post->slug);
    }

    public function testIssue431(): void
    {
        $post1 = Post::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title', $post1->slug);

        $post2 = new Post();
        $post2->title = 'A post title';
        $post2->save();
        self::assertEquals('a-post-title-2', $post2->slug);
    }

    /**
     * Test custom firstUniqueSuffix configuration.
     */
    public function testFirstUniqueSuffix(): void
    {
        $post1 = PostWithFirstUniqueSuffix::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title', $post1->slug);

        $post2 = PostWithFirstUniqueSuffix::create([
            'title' => 'A post title',
        ]);
        self::assertEquals('a-post-title-42', $post2->slug);
    }
}
