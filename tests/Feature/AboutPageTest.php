<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    public function test_about_page_shows_its_sections_in_order(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<title>About Us |', false)
            ->assertSeeInOrder([
                'About Us',
                'id="about-heading"',
                'id="our-mission"',
                'Our Mission',
                'id="our-vision"',
                'Our Vision',
                'id="why-choose-us-heading"',
            ], false);
    }

    public function test_about_section_on_the_about_page_has_no_learn_more_button(): void
    {
        $this->get(route('about'))->assertDontSee('Learn more');
    }

    public function test_homepage_learn_more_button_opens_the_about_page(): void
    {
        $this->get(route('home'))
            ->assertSeeInOrder(['id="about-heading"', 'href="' . route('about') . '"', 'Learn more'], false);
    }

    public function test_why_choose_us_is_white_on_about_page_and_blue_on_homepage(): void
    {
        $sectionTag = '/<section[^>]*class="([^"]*)"[^>]*aria-labelledby="why-choose-us-heading"/';

        preg_match($sectionTag, $this->get(route('about'))->getContent(), $about);
        preg_match($sectionTag, $this->get(route('home'))->getContent(), $home);

        $this->assertStringContainsString('bg-white', $about[1]);
        $this->assertStringContainsString('bg-sky', $home[1]);
    }

    public function test_mission_has_its_photo_on_the_right_and_vision_on_the_left(): void
    {
        $html = $this->get(route('about'))->getContent();

        $this->assertMatchesRegularExpression('/id="our-mission"[^>]*>\s*<picture class="lg:order-last">/s', $html);
        $this->assertMatchesRegularExpression('/id="our-vision"[^>]*>\s*<picture\s*>/s', $html);
    }

    public function test_about_mission_and_vision_use_the_real_photos(): void
    {
        $about = $this->get(route('about'))->getContent();
        $home = $this->get(route('home'))->getContent();

        foreach (['images/home/about', 'images/about/mission', 'images/about/vision'] as $image) {
            $this->assertFileExists(public_path($image . '.jpg'));
            $this->assertStringContainsString('<source srcset="' . asset($image . '.webp') . '" type="image/webp">', $about);
        }

        $this->assertStringContainsString(asset('images/home/about.webp'), $home);
        $this->assertStringNotContainsString('.svg"', \Illuminate\Support\Str::betweenFirst($about, '<main', '</main>'));
    }
}
