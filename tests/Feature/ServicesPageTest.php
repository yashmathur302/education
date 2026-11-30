<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    public function test_services_page_shows_the_hero_and_every_service(): void
    {
        $response = $this->get(route('services'))
            ->assertOk()
            ->assertSee('<title>Services |', false);

        foreach (config('tutoring.services') as $service) {
            $response->assertSee('id="' . $service['slug'] . '"', false)
                ->assertSee($service['title'])
                ->assertSee($service['description']);
        }
    }

    public function test_second_service_has_its_photo_on_the_right(): void
    {
        $html = $this->get(route('services'))->getContent();

        [$first, $second] = config('tutoring.services');

        $this->assertMatchesRegularExpression(
            '/id="' . $second['slug'] . '"[^>]*>\s*<picture class="lg:order-last">/s',
            $html,
        );
        $this->assertMatchesRegularExpression(
            '/id="' . $first['slug'] . '"[^>]*>\s*<picture>/s',
            $html,
        );
    }

    public function test_homepage_cards_use_the_same_service_details(): void
    {
        $response = $this->get(route('home'));

        foreach (config('tutoring.services') as $service) {
            $response->assertSee($service['title'])->assertSee($service['description']);
        }
    }

    public function test_services_use_the_real_photos_on_home_and_services_pages(): void
    {
        $home = $this->get(route('home'));
        $services = $this->get(route('services'));

        foreach (config('tutoring.services') as $service) {
            $this->assertFileExists(public_path($service['image']));

            $webp = '<source srcset="' . asset(str_replace('.jpg', '.webp', $service['image'])) . '" type="image/webp">';

            foreach ([$home, $services] as $response) {
                $response
                    ->assertSee($webp, false)
                    ->assertSee('alt="' . e($service['image_alt']) . '"', false);
            }
        }
    }
}
