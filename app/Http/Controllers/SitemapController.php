<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $routes = [
            ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['route' => 'how-it-works', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'capabilities', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'outbound', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'inbound', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'seo-ai', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'seo-geo-aeo-aio-sxo', 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['route' => 'lead-conversion', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['route' => 'technology-audit', 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['route' => 'about', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'privacy-policy', 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['route' => 'terms-and-conditions', 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        return response()
            ->view('sitemap', ['routes' => $routes])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
