<?php

namespace App\Services;

use App\Models\MediaItem;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PerformanceOptimizer
{
    public const MAX_IMAGE_WIDTH = 1400;

    public const JPEG_QUALITY = 72;

    public const WEBP_QUALITY = 76;

    /**
     * Compress a single image file in place (resize if wider than maxWidth, re-encode progressively,
     * and only keep the compressed output when it actually saves bytes).
     *
     * @return array{compressed: bool, before: int, after: int, saved: int}
     */
    public function compressImageFile(string $absolutePath, int $maxWidth = self::MAX_IMAGE_WIDTH, int $quality = self::JPEG_QUALITY): array
    {
        if (! is_file($absolutePath) || ! extension_loaded('gd')) {
            return ['compressed' => false, 'before' => 0, 'after' => 0, 'saved' => 0];
        }

        if (! is_writable($absolutePath) && ! is_writable(dirname($absolutePath))) {
            $sz = filesize($absolutePath) ?: 0;

            return ['compressed' => false, 'before' => $sz, 'after' => $sz, 'saved' => 0];
        }

        $before = filesize($absolutePath) ?: 0;
        if ($before < 8192) {
            return ['compressed' => false, 'before' => $before, 'after' => $before, 'saved' => 0];
        }

        $info = @getimagesize($absolutePath);
        if (! $info || empty($info[0]) || empty($info[1])) {
            return ['compressed' => false, 'before' => $before, 'after' => $before, 'saved' => 0];
        }

        [$width, $height, $type] = $info;
        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($absolutePath),
            IMAGETYPE_PNG => @imagecreatefrompng($absolutePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absolutePath) : false,
            default => false,
        };

        if (! $source) {
            return ['compressed' => false, 'before' => $before, 'after' => $before, 'saved' => 0];
        }

        // Handle EXIF orientation for JPEG camera/WhatsApp photos
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($absolutePath);
            $orientation = (int) ($exif['Orientation'] ?? 1);
            if ($orientation === 3) {
                $source = imagerotate($source, 180, 0);
            } elseif ($orientation === 6) {
                $source = imagerotate($source, -90, 0);
                [$width, $height] = [$height, $width];
            } elseif ($orientation === 8) {
                $source = imagerotate($source, 90, 0);
                [$width, $height] = [$height, $width];
            }
        }

        $target = $source;
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($source);
            $target = $resized;
        }

        $tmpPath = $absolutePath.'.opt.tmp';
        $written = false;

        if ($type === IMAGETYPE_JPEG) {
            imageinterlace($target, true);
            $written = @imagejpeg($target, $tmpPath, $quality);
        } elseif ($type === IMAGETYPE_PNG) {
            imagesavealpha($target, true);
            $written = @imagepng($target, $tmpPath, 8);
        } elseif ($type === IMAGETYPE_WEBP && function_exists('imagewebp')) {
            $written = @imagewebp($target, $tmpPath, self::WEBP_QUALITY);
        }

        imagedestroy($target);

        if (! $written || ! is_file($tmpPath)) {
            @unlink($tmpPath);

            return ['compressed' => false, 'before' => $before, 'after' => $before, 'saved' => 0];
        }

        $after = filesize($tmpPath) ?: $before;

        // Only replace original if we saved at least 3% (prevents re-compression quality loss for tiny gains)
        if ($after < $before * 0.97) {
            @rename($tmpPath, $absolutePath);

            return [
                'compressed' => true,
                'before' => $before,
                'after' => $after,
                'saved' => $before - $after,
            ];
        }

        @unlink($tmpPath);

        return ['compressed' => false, 'before' => $before, 'after' => $before, 'saved' => 0];
    }

    /**
     * Compress all uploaded images across public/uploads and storage/app/public and sync MediaItem sizes.
     *
     * @return array{scanned: int, compressed: int, before_bytes: int, after_bytes: int, saved_bytes: int}
     */
    public function compressAllUploadedImages(): array
    {
        $roots = array_filter([
            public_path('uploads'),
            storage_path('app/public'),
        ], fn (string $dir) => is_dir($dir));

        $scanned = 0;
        $compressed = 0;
        $beforeTotal = 0;
        $afterTotal = 0;
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($roots as $root) {
            foreach (File::allFiles($root) as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, $extensions, true)) {
                    continue;
                }

                $scanned++;
                $result = $this->compressImageFile($file->getPathname());
                $beforeTotal += $result['before'];
                $afterTotal += $result['after'];
                if ($result['compressed']) {
                    $compressed++;
                }
            }
        }

        // Update MediaItem file sizes in DB
        MediaItem::query()->where('type', 'image')->chunkById(100, function ($items): void {
            foreach ($items as $item) {
                $absPath = Str::startsWith($item->path, '/')
                    ? public_path(ltrim($item->path, '/'))
                    : storage_path('app/public/'.ltrim($item->path, '/'));

                if (is_file($absPath)) {
                    $size = filesize($absPath) ?: $item->size_bytes;
                    if ($size !== $item->size_bytes) {
                        $item->update(['size_bytes' => $size]);
                    }
                }
            }
        });

        $this->clearFrontendCache();

        return [
            'scanned' => $scanned,
            'compressed' => $compressed,
            'before_bytes' => $beforeTotal,
            'after_bytes' => $afterTotal,
            'saved_bytes' => max(0, $beforeTotal - $afterTotal),
        ];
    }

    /**
     * Minify frontend CSS & JS from resources/front/assets into public/assets and copy static images.
     *
     * @return array{files: int, before_bytes: int, after_bytes: int, saved_bytes: int, version: string}
     */
    public function minifyFrontendAssets(): array
    {
        $sourceRoot = resource_path('front/assets');
        $publicRoot = public_path('assets');

        $filesProcessed = 0;
        $skippedReadonly = 0;
        $beforeTotal = 0;
        $afterTotal = 0;

        if (! is_dir($sourceRoot)) {
            return ['files' => 0, 'skipped' => 0, 'before_bytes' => 0, 'after_bytes' => 0, 'saved_bytes' => 0, 'version' => (string) time()];
        }

        foreach (File::allFiles($sourceRoot) as $file) {
            $relPath = str_replace('\\', '/', $file->getRelativePathname());
            $destPath = $publicRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relPath);
            $destDir = dirname($destPath);

            try {
                File::ensureDirectoryExists($destDir);
            } catch (\Throwable) {
                $skippedReadonly++;

                continue;
            }

            $raw = File::get($file->getPathname());
            $before = strlen($raw);
            $ext = strtolower($file->getExtension());

            if ($ext === 'css') {
                $out = $this->minifyCss($raw);
            } elseif ($ext === 'js') {
                $out = $this->minifyJs($raw);
            } else {
                $out = $raw;
            }

            // On Linux, if a file is root-owned after `git pull` as root, unlinking when parent dir is writable allows recreating it cleanly
            if (is_file($destPath) && ! is_writable($destPath) && is_writable($destDir)) {
                @unlink($destPath);
            }

            if ((is_file($destPath) && ! is_writable($destPath)) || (! is_file($destPath) && ! is_writable($destDir))) {
                $skippedReadonly++;

                continue;
            }

            $written = @file_put_contents($destPath, $out);
            if ($written === false) {
                $skippedReadonly++;

                continue;
            }

            @chmod($destPath, 0664);
            $after = strlen($out);

            $filesProcessed++;
            $beforeTotal += $before;
            $afterTotal += $after;
        }

        $version = substr(md5($afterTotal.'-'.time()), 0, 10);
        try {
            SiteSetting::setValue('assets_version', $version, 'performance');
            $this->clearFrontendCache();
        } catch (\Throwable) {
            // Allow asset minification during offline builds when DB is not running
        }

        return [
            'files' => $filesProcessed,
            'skipped' => $skippedReadonly,
            'before_bytes' => $beforeTotal,
            'after_bytes' => $afterTotal,
            'saved_bytes' => max(0, $beforeTotal - $afterTotal),
            'version' => $version,
        ];
    }

    public function minifyCss(string $css): string
    {
        $css = preg_replace('/\/\*[\s\S]*?\*\//', '', $css) ?? $css;
        $css = preg_replace('/\s+/', ' ', $css) ?? $css;
        $css = preg_replace('/\s*([{}:;,>~+])\s*/', '$1', $css) ?? $css;
        $css = str_replace(';}', '}', $css);

        return trim($css);
    }

    /**
     * Conservative JS minifier: strips block comments, standalone line comments, and redundant indentation/blank lines
     * while preserving string literals, URLs (https://), and regex literals safely.
     */
    public function minifyJs(string $js): string
    {
        $lines = preg_split('/\r\n|\r|\n/', $js) ?: [];
        $out = [];
        $inBlockComment = false;

        foreach ($lines as $line) {
            $trimmed = trim($line);

            if ($inBlockComment) {
                $endPos = strpos($trimmed, '*/');
                if ($endPos !== false) {
                    $inBlockComment = false;
                    $trimmed = trim(substr($trimmed, $endPos + 2));
                } else {
                    continue;
                }
            }

            // Strip full-line block comments /* ... */
            while (str_starts_with($trimmed, '/*')) {
                $endPos = strpos($trimmed, '*/', 2);
                if ($endPos !== false) {
                    $trimmed = trim(substr($trimmed, $endPos + 2));
                } else {
                    $inBlockComment = true;
                    $trimmed = '';
                    break;
                }
            }

            // Skip empty lines and standalone // comment lines
            if ($trimmed === '' || str_starts_with($trimmed, '//')) {
                continue;
            }

            $out[] = $trimmed;
        }

        return implode("\n", $out)."\n";
    }

    public function clearFrontendCache(): void
    {
        Cache::forget('sitekit.api.config');
        Cache::forget('sitekit.api.projects.all');
        Cache::forget('sitekit.api.projects.featured');
    }

    /**
     * Summary stats for the admin performance card.
     *
     * @return array{gd_enabled: bool, webp_enabled: bool, assets_minified: bool, assets_version: string, css_kb: float, js_kb: float, images_count: int, images_mb: float}
     */
    public function getStatus(): array
    {
        $gdInfo = extension_loaded('gd') ? gd_info() : [];
        $cssFile = public_path('assets/css/style.css');
        $jsDir = public_path('assets/js');
        $jsBytes = 0;

        if (is_dir($jsDir)) {
            foreach (File::files($jsDir) as $f) {
                $jsBytes += $f->getSize();
            }
        }

        return [
            'gd_enabled' => extension_loaded('gd'),
            'webp_enabled' => (bool) ($gdInfo['WebP Support'] ?? false),
            'assets_minified' => is_file($cssFile),
            'assets_version' => (string) SiteSetting::getValue('assets_version', '1'),
            'css_kb' => is_file($cssFile) ? round((filesize($cssFile) ?: 0) / 1024, 1) : 0.0,
            'js_kb' => round($jsBytes / 1024, 1),
            'images_count' => MediaItem::query()->where('type', 'image')->count(),
            'images_mb' => round(MediaItem::query()->where('type', 'image')->sum('size_bytes') / 1048576, 2),
        ];
    }
}
