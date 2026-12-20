<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Pages listed for search engines, by route name. */
    private const PAGES = [
        'home', 'about', 'leadership', 'capacity', 'work', 'pricing', 'contact',
        'internship', 'legal', 'privacy', 'terms', 'accessibility', 'sitemap',
    ];

    public function __invoke(): Response
    {
        $urls = array_map(fn (string $name) => route($name), self::PAGES);

        return response()
            ->view('sitemap-xml', ['urls' => $urls, 'updated' => '2026-12-20'])
            ->header('Content-Type', 'application/xml');
    }
}
