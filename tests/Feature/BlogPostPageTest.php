<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlogPostPageTest extends TestCase
{
    public function test_every_post_has_its_own_page_with_its_article(): void
    {
        foreach (config('blog.posts') as $post) {
            $this->get(route('blog.show', $post['slug']))
                ->assertOk()
                ->assertSee('<h1', false)
                ->assertSee($post['title'])
                ->assertSee('<title>' . e($post['meta_title'] ?? $post['title']), false)
                ->assertSee('<meta property="og:type" content="article">', false)
                ->assertSee('class="article-content', false);
        }
    }

    public function test_blog_menu_item_is_highlighted_on_a_post_page(): void
    {
        $this->get(route('blog.show', config('blog.posts')[0]['slug']))
            ->assertSee('href="' . route('blog') . '"', false)
            ->assertSeeInOrder(['href="' . route('blog') . '"', 'aria-current="page"'], false);
    }

    public function test_unknown_post_returns_not_found(): void
    {
        $this->get('/blog/this-post-does-not-exist')->assertNotFound();
    }

    public function test_cards_on_home_and_blog_pages_link_to_the_same_post_pages(): void
    {
        $firstPostUrl = route('blog.show', config('blog.posts')[0]['slug']);

        $this->get(route('home'))->assertSee('href="' . $firstPostUrl . '"', false);
        $this->get(route('blog'))->assertSee('href="' . $firstPostUrl . '"', false);
    }

    public function test_first_post_has_next_but_no_previous_link(): void
    {
        [$first, $second] = config('blog.posts');

        $this->get(route('blog.show', $first['slug']))
            ->assertDontSee('rel="prev"', false)
            ->assertSee('rel="next"', false)
            ->assertSee(route('blog.show', $second['slug']), false);
    }

    public function test_last_post_has_previous_but_no_next_link(): void
    {
        $posts = config('blog.posts');
        $last = end($posts);
        $secondLast = prev($posts);

        $this->get(route('blog.show', $last['slug']))
            ->assertSee('rel="prev"', false)
            ->assertSee(route('blog.show', $secondLast['slug']), false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_middle_post_has_both_links(): void
    {
        $this->get(route('blog.show', config('blog.posts')[1]['slug']))
            ->assertSee('rel="prev"', false)
            ->assertSee('rel="next"', false);
    }

    public function test_article_has_no_recent_posts_box_and_suggestions_leave_out_the_current_post(): void
    {
        [$first, $second, $third] = config('blog.posts');

        $this->get(route('blog.show', $first['slug']))
            ->assertDontSee('Recent Posts')
            ->assertSee('aria-label="More blog posts"', false)
            ->assertDontSee('More Blogs</h2>', false)
            ->assertSee($second['title'])
            ->assertSee($third['title'])
            ->assertDontSee('[recent-posts]');
    }

    public function test_each_post_uses_its_own_photo_on_the_card_and_post_page(): void
    {
        foreach (config('blog.posts') as $post) {
            $this->assertFileExists(public_path($post['image']));

            $webp = asset(preg_replace('/\.jpg$/', '.webp', $post['image']));

            $this->get(route('blog.show', $post['slug']))
                ->assertSee('<source srcset="' . $webp . '" type="image/webp">', false)
                ->assertSee('src="' . asset($post['image']) . '"', false)
                ->assertSee('alt="' . e($post['image_alt']) . '"', false)
                ->assertSee('<meta property="og:image" content="' . asset($post['image']) . '">', false);

            $this->get(route('blog'))->assertSee($webp, false);
        }
    }

    public function test_post_can_be_shared_on_five_networks(): void
    {
        $post = config('blog.posts')[0];
        $encodedUrl = rawurlencode(route('blog.show', $post['slug']));

        $this->get(route('blog.show', $post['slug']))
            ->assertSeeInOrder([
                'aria-label="Share on Facebook"',
                'aria-label="Share on X (Twitter)"',
                'aria-label="Share on Instagram"',
                'aria-label="Share on WhatsApp"',
                'aria-label="Share on Pinterest"',
            ], false)
            ->assertSee('facebook.com/sharer/sharer.php?u=' . $encodedUrl, false)
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee('pinterest.com/pin/create/button/?url=' . $encodedUrl, false)
            ->assertSee('data-share-instagram', false)
            ->assertDontSee('Share by email');
    }

    public function test_article_has_no_video_or_comments(): void
    {
        $this->get(route('blog.show', config('blog.posts')[0]['slug']))
            ->assertDontSee('<iframe', false)
            ->assertDontSee('<video', false)
            ->assertDontSee('Leave a Reply')
            ->assertDontSee('Comment');
    }
}
