<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectNearbyPlace extends Model
{
    protected $fillable = [
        'project_id',
        'category',
        'name',
        'distance_meters',
        'travel_time_minutes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'distance_meters' => 'integer',
            'travel_time_minutes' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return config("nearby.categories.{$this->category}.label", 'Nearby');
    }

    public function getCategoryIconAttribute(): string
    {
        return config("nearby.categories.{$this->category}.icon", 'place');
    }

    public function getDistanceLabelAttribute(): ?string
    {
        if ($this->distance_meters === null) {
            return null;
        }

        if ($this->distance_meters < 1000) {
            return $this->distance_meters.' m';
        }

        return rtrim(rtrim(number_format($this->distance_meters / 1000, 1, '.', ','), '0'), '.').' km';
    }
}
