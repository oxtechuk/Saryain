<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ServiceItem extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'slug',
        'icon',
        'title',
        'description',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        $flush = static function (): void {
            Cache::forget('sitekit.api.config');
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public function getImageUrlAttribute(): ?string
    {
        return Project::resolveMediaUrl($this->image);
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->slug,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'title' => $this->title ?? ['en' => '', 'ar' => ''],
            'description' => $this->description ?? ['en' => '', 'ar' => ''],
            'image' => $this->image_url,
        ];
    }
}
