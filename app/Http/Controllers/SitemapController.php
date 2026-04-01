<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $pages = [
            ['url' => route('home'),        'priority' => '1.0',  'changefreq' => 'weekly'],
            ['url' => route('chi-siamo'),   'priority' => '0.8',  'changefreq' => 'monthly'],
            ['url' => route('alloggi'),     'priority' => '0.9',  'changefreq' => 'monthly'],
            ['url' => route('ristorante'),  'priority' => '0.9',  'changefreq' => 'monthly'],
            ['url' => route('attivita'),    'priority' => '0.8',  'changefreq' => 'monthly'],
            ['url' => route('galleria'),    'priority' => '0.7',  'changefreq' => 'monthly'],
            ['url' => route('contatti'),    'priority' => '0.8',  'changefreq' => 'yearly'],
        ];

        $content = view('sitemap', ['pages' => $pages])->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
