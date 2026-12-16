<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PerformanceOptimizer;
use Illuminate\Http\RedirectResponse;

class OptimizationController extends Controller
{
    public function __construct(public PerformanceOptimizer $optimizer) {}

    public function compressImages(): RedirectResponse
    {
        $result = $this->optimizer->compressAllUploadedImages();
        $savedKb = round($result['saved_bytes'] / 1024, 1);
        $savedMb = round($result['saved_bytes'] / 1048576, 2);
        $pct = $result['before_bytes'] > 0
            ? round(($result['saved_bytes'] / $result['before_bytes']) * 100, 1)
            : 0;

        $savedLabel = $savedMb >= 1 ? "{$savedMb} MB" : "{$savedKb} KB";

        return back()->with(
            'success',
            "Images optimized: {$result['compressed']} of {$result['scanned']} images compressed — saved {$savedLabel} ({$pct}%)."
        );
    }

    public function minifyAssets(): RedirectResponse
    {
        $result = $this->optimizer->minifyFrontendAssets();

        if ($result['files'] === 0 && ($result['skipped'] ?? 0) > 0) {
            return back()->with(
                'success',
                "Cache version refreshed ({$result['version']}). Note: {$result['skipped']} pre-minified files in public/assets are owned by root — run 'chown -R www:www public/assets public/uploads' on server to allow live re-writing."
            );
        }

        $beforeKb = round($result['before_bytes'] / 1024, 1);
        $afterKb = round($result['after_bytes'] / 1024, 1);
        $pct = $result['before_bytes'] > 0
            ? round(($result['saved_bytes'] / $result['before_bytes']) * 100, 1)
            : 0;

        return back()->with(
            'success',
            "Styles & JS compressed ({$result['files']} files): {$beforeKb} KB → {$afterKb} KB (-{$pct}%). Asset version: {$result['version']}."
        );
    }

    public function clearCache(): RedirectResponse
    {
        $this->optimizer->clearFrontendCache();

        return back()->with('success', 'Site API & page cache cleared successfully.');
    }
}
