<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Return a dynamic XML sitemap containing every public page in both locales.
     */
    public function index(): Response
    {
        $pages = [
            ['name' => 'home', 'params' => [], 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['name' => 'public.projects.index', 'params' => [], 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['name' => 'public.calculator.index', 'params' => [], 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        Project::query()
            ->select(['slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Project $project) use (&$pages) {
                $pages[] = [
                    'name' => 'public.projects.show',
                    'params' => ['slug' => $project->slug],
                    'lastmod' => $project->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            });

        $urls = [];

        foreach ($pages as $page) {
            $english = route($page['name'], $page['params']);
            $indonesian = route('id.'.$page['name'], $page['params']);
            $alternates = [
                'en' => $english,
                'id' => $indonesian,
                'x-default' => $english,
            ];

            foreach ([$english, $indonesian] as $loc) {
                $urls[] = [
                    'loc' => $loc,
                    'alternates' => $alternates,
                    'lastmod' => $page['lastmod'] ?? null,
                    'changefreq' => $page['changefreq'],
                    'priority' => $page['priority'],
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
