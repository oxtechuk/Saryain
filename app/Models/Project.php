<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'status',
        'featured',
        'is_published',
        'year',
        'sort_order',
        'title',
        'summary',
        'description',
        'type',
        'city',
        'scope',
        'system',
        'solution',
        'standards',
        'emirate',
        'lat',
        'lng',
        'capacity',
        'client_name',
        'cover',
        'gallery',
        'videos',
        'views_count',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'is_published' => 'boolean',
        'year' => 'integer',
        'sort_order' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
        'views_count' => 'integer',
        'title' => 'array',
        'summary' => 'array',
        'description' => 'array',
        'type' => 'array',
        'city' => 'array',
        'scope' => 'array',
        'system' => 'array',
        'solution' => 'array',
        'standards' => 'array',
        'gallery' => 'array',
        'videos' => 'array',
    ];

    protected static function booted(): void
    {
        $flush = function (): void {
            Cache::forget('sitekit.api.projects.all');
            Cache::forget('sitekit.api.projects.featured');
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(MediaItem::class);
    }

    public function trafficEvents(): HasMany
    {
        return $this->hasMany(TrafficEvent::class);
    }

    public static function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset(Storage::url($path));
    }

    public function getCoverUrlAttribute(): ?string
    {
        return self::resolveMediaUrl($this->cover);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])
            ->map(fn ($item) => self::resolveMediaUrl($item))
            ->filter()
            ->values()
            ->all();
    }

    public function getVideoUrlsAttribute(): array
    {
        return collect($this->videos ?? [])
            ->map(function ($video) {
                if (is_string($video)) {
                    return [
                        'url' => self::resolveMediaUrl($video),
                        'title' => null,
                        'type' => 'upload',
                    ];
                }

                return [
                    'url' => self::resolveMediaUrl($video['url'] ?? null),
                    'title' => $video['title'] ?? null,
                    'type' => $video['type'] ?? 'upload',
                ];
            })
            ->filter(fn ($v) => ! empty($v['url']))
            ->values()
            ->all();
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'category' => $this->category,
            'status' => $this->status,
            'featured' => (bool) $this->featured,
            'year' => $this->year,
            'title' => $this->title ?? ['en' => '', 'ar' => ''],
            'summary' => $this->summary ?? ['en' => '', 'ar' => ''],
            'description' => $this->description ?? ['en' => '', 'ar' => ''],
            'type' => $this->type,
            'city' => $this->city ?? ['en' => '', 'ar' => ''],
            'emirate' => $this->emirate,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'capacity' => $this->capacity,
            'client_name' => $this->client_name,
            'scope' => $this->scope,
            'system' => $this->system,
            'solution' => $this->solution,
            'standards' => $this->standards,
            'cover' => $this->cover_url,
            'gallery' => $this->gallery_urls,
            'videos' => $this->video_urls,
            'views_count' => $this->views_count,
        ];
    }
}
