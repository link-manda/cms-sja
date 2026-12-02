<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Get the category that owns the project.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ProjectTranslation::class);
    }

    public function translation(?string $locale = null): ?ProjectTranslation
    {
        $locale ??= app()->getLocale();

        if ($this->relationLoaded('translations')) {
            return $this->translations->firstWhere('locale', $locale);
        }

        return $this->translations()->where('locale', $locale)->first();
    }

    public function translatedTitle(?string $locale = null): string
    {
        return $this->translation($locale)?->title ?: $this->title;
    }

    public function translatedDescription(?string $locale = null): string
    {
        return $this->translation($locale)?->description ?: $this->description;
    }

    public function translatedMetaTitle(?string $locale = null): ?string
    {
        return $this->translation($locale)?->meta_title ?: $this->meta_title;
    }

    public function translatedMetaDescription(?string $locale = null): ?string
    {
        return $this->translation($locale)?->meta_description ?: $this->meta_description;
    }

    /**
     * Locales with a real translation for this project.
     *
     * @return array<int, string>
     */
    public function availableLocales(): array
    {
        $translated = $this->relationLoaded('translations')
            ? $this->translations->pluck('locale')->all()
            : $this->translations()->pluck('locale')->all();

        return array_values(array_filter(
            array_keys(config('locales.supported')),
            fn (string $locale) => $locale === 'en' || in_array($locale, $translated, true)
        ));
    }

    public function nearbyPlaces(): HasMany
    {
        return $this->hasMany(ProjectNearbyPlace::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'location',
        'latitude',
        'longitude',
        'google_maps_url',
        'description',
        'image',
        'status',
        'client',
        'year',
        'building_area',
        'land_area',
        'execution_team',
        'meta_title',
        'meta_description',
        // --- New Columns ---
        'is_for_sale_or_rent',
        'has_facilities',
        'facilities',
        'property_type',
        'price',
        'roi_estimation',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_for_sale_or_rent' => 'boolean',
            'has_facilities' => 'boolean',
            'facilities' => 'array',
            'price' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Resolve the best available hero image for the project detail page.
     *
     * Falls back to the original public asset or legacy storage path when no
     * WebP variant has been generated.
     */
    public function heroImageUrl(): string
    {
        $image = (string) $this->image;

        if (str_starts_with($image, 'http')) {
            return $image;
        }

        $base = preg_replace('/\.[^.]+$/', '', $image);

        if (file_exists(public_path('assets/'.$base.'.webp'))) {
            return asset('assets/'.$base.'.webp');
        }

        if (file_exists(public_path('assets/'.$image))) {
            return asset('assets/'.$image);
        }

        if (str_starts_with($image, 'projects/')) {
            return asset('storage/'.$image);
        }

        return asset('storage/projects/'.$image);
    }

    /**
     * Responsive srcset for the detail-page hero image.
     */
    public function heroSrcset(): ?string
    {
        $image = (string) $this->image;

        if (str_starts_with($image, 'http')) {
            return null;
        }

        $base = preg_replace('/\.[^.]+$/', '', $image);
        $candidates = [];

        foreach ([480 => '-480.webp', 800 => '-card.webp', 1400 => '.webp'] as $width => $suffix) {
            $path = 'assets/'.$base.$suffix;

            if (file_exists(public_path($path))) {
                $candidates[] = asset($path).' '.$width.'w';
            }
        }

        return $candidates === [] ? null : implode(', ', $candidates);
    }

    /**
     * Resolve the best available image for project cards.
     *
     * Uses a pre-generated 800px WebP when present, then falls back to the
     * original public asset or the legacy storage path.
     */
    public function cardImageUrl(): string
    {
        $image = (string) $this->image;

        if (str_starts_with($image, 'http')) {
            return $image;
        }

        $base = preg_replace('/\.[^.]+$/', '', $image);

        if (file_exists(public_path('assets/'.$base.'-card.webp'))) {
            return asset('assets/'.$base.'-card.webp');
        }

        if (file_exists(public_path('assets/'.$image))) {
            return asset('assets/'.$image);
        }

        if (str_starts_with($image, 'projects/')) {
            return asset('storage/'.$image);
        }

        return asset('storage/projects/'.$image);
    }

    /**
     * Build a Google Maps deep link without requiring the Google Maps API.
     *
     * If a custom URL is provided, it wins. Otherwise coordinates are used to
     * open directions (default) or the pin, and finally the location text is
     * used as a search fallback for legacy projects without coordinates.
     */
    public function googleMapsUrl(bool $directions = true): string
    {
        if (filled($this->google_maps_url)) {
            return $this->google_maps_url;
        }

        if ($this->latitude !== null && $this->longitude !== null) {
            $coordinates = $this->latitude.','.$this->longitude;

            return $directions
                ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($coordinates)
                : 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($coordinates);
        }

        $query = trim(($this->location ?? '').' '.($this->title ?? ''));

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }
}
