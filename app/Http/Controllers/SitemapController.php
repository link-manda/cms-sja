<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Return a dynamic XML sitemap containing every public page in every locale.
     */
    public function index(): Response
    {
        $locales = array_keys(config('locales.supported'));

        $pages = [
            ['name' => 'home', 'params' => [], 'locales' => $locales, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['name' => 'public.projects.index', 'params' => [], 'locales' => $locales, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['name' => 'public.calculator.index', 'params' => [], 'locales' => $locales, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        Project::query()
            ->select(['id', 'slug', 'updated_at'])
            ->with('translations')
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Project $project) use (&$pages) {
                $pages[] = [
                    'name' => 'public.projects.show',
                    'params' => ['slug' => $project->slug],
                    'locales' => $project->availableLocales(),
                    'lastmod' => $project->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            });

        $urls = [];

        foreach ($pages as $page) {
            $alternates = [];

            foreach ($page['locales'] as $locale) {
                $alternates[$locale] = localized_route($page['name'], $page['params'], true, $locale);
            }

            if (isset($alternates['en'])) {
                $alternates['x-default'] = $alternates['en'];
            }

            foreach ($page['locales'] as $locale) {
                $urls[] = [
                    'loc' => $alternates[$locale],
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
