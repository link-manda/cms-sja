<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Return a dynamic XML sitemap containing every public, indexable page.
     */
    public function index(): Response
    {
        $homeAlternates = [
            'en' => url('/'),
            'id' => url('/id'),
            'x-default' => url('/'),
        ];

        $urls = [
            [
                'loc' => url('/'),
                'alternates' => $homeAlternates,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => url('/id'),
                'alternates' => $homeAlternates,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('public.projects.index'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('public.calculator.index'),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
        ];

        Project::query()
            ->select(['slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Project $project) use (&$urls) {
                $urls[] = [
                    'loc' => route('public.projects.show', $project->slug),
                    'lastmod' => $project->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
