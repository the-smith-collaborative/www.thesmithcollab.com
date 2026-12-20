<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function pages(): array
    {
        return array_map(fn ($route) => [$route], [
            'home', 'about', 'leadership', 'capacity', 'work', 'pricing', 'contact',
            'internship', 'legal', 'privacy', 'terms', 'accessibility', 'sitemap',
        ]);
    }

    #[DataProvider('pages')]
    public function test_page_loads(string $route): void
    {
        $this->get(route($route))
            ->assertOk()
            ->assertSee(config('site.name'), false);
    }

    public function test_sitemap_xml_lists_every_page(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        foreach (self::pages() as [$route]) {
            $response->assertSee(route($route), false);
        }
    }
}
