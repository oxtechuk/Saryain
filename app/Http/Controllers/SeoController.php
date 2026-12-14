<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $baseUrl = rtrim(url('/'), '/');
        $staticPages = [
            ['loc' => $baseUrl.'/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/about', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $projects = Project::query()
            ->where('is_published', true)
            ->orderByDesc('updated_at')
            ->get(['slug', 'id', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        $appendBilingualEntry = static function (string $enUrl, string $changefreq, string $priority, ?string $lastmod = null) use (&$xml): void {
            $arUrl = $enUrl.(str_contains($enUrl, '?') ? '&lang=ar' : '?lang=ar');

            foreach ([$enUrl, $arUrl] as $loc) {
                $xml .= "  <url>\n";
                $xml .= '    <loc>'.e($loc)."</loc>\n";
                if ($lastmod) {
                    $xml .= '    <lastmod>'.$lastmod."</lastmod>\n";
                }
                $xml .= '    <xhtml:link rel="alternate" hreflang="en" href="'.e($enUrl).'"/>'."\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="ar" href="'.e($arUrl).'"/>'."\n";
                $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($enUrl).'"/>'."\n";
                $xml .= '    <changefreq>'.$changefreq."</changefreq>\n";
                $xml .= '    <priority>'.$priority."</priority>\n";
                $xml .= "  </url>\n";
            }
        };

        foreach ($staticPages as $p) {
            $appendBilingualEntry($p['loc'], $p['changefreq'], $p['priority']);
        }

        foreach ($projects as $project) {
            $loc = $baseUrl.'/projects/'.urlencode($project->slug ?: (string) $project->id);
            $lastmod = ($project->updated_at ?? now())->toAtomString();
            $appendBilingualEntry($loc, 'monthly', '0.8', $lastmod);
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $adminPath = trim((string) config('app.admin_path', 'lunchlab'), '/');
        $sitemapUrl = rtrim(url('/'), '/').'/sitemap.xml';

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            "Disallow: /{$adminPath}",
            "Disallow: /{$adminPath}/",
            'Disallow: /api/',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
