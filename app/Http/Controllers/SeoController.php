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
            ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/about', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $projects = Project::query()
            ->where('is_published', true)
            ->orderByDesc('updated_at')
            ->get(['slug', 'id', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticPages as $p) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($p['loc']) . "</loc>\n";
            $xml .= '    <changefreq>' . $p['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $p['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($projects as $project) {
            $loc = $baseUrl . '/projects/' . urlencode($project->slug ?: (string) $project->id);
            $lastmod = ($project->updated_at ?? now())->toAtomString();
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($loc) . "</loc>\n";
            $xml .= '    <lastmod>' . $lastmod . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $adminPath = trim((string) config('app.admin_path', 'lunchlab'), '/');
        $sitemapUrl = rtrim(url('/'), '/') . '/sitemap.xml';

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
