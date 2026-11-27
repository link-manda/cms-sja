<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'type', 'storage_disk', 'image_path', 'alt_text', 'video_url', 'file_size', 'mime_type'])]
class ProjectImage extends Model
{
    use HasFactory;

    /**
     * The accessors to append to the model's array and JSON form.
     *
     * @var array<int, string>
     */
    protected $appends = ['embed_url', 'thumbnail_url', 'video_stream_url'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Extract 11-character YouTube video ID from various URL formats.
     */
    public static function extractYouTubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $parts = parse_url($url);
        if (! isset($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';

        // youtu.be/{id}
        if (str_contains($host, 'youtu.be')) {
            $segments = explode('/', trim($path, '/'));
            $id = $segments[0] ?? null;
            if ($id && preg_match('/^[a-zA-Z0-9_-]{11}$/', $id)) {
                return $id;
            }
        }

        // youtube.com (standard, shorts, embed, mobile, live)
        if (str_contains($host, 'youtube.com')) {
            if (preg_match('#^/(?:shorts|embed|v|live)/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
                return $matches[1];
            }

            if (isset($parts['query'])) {
                parse_str($parts['query'], $query);
                if (isset($query['v']) && preg_match('/^[a-zA-Z0-9_-]{11}$/', $query['v'])) {
                    return $query['v'];
                }
            }
        }

        return null;
    }

    /**
     * Resolve a gallery image from public assets first, then storage.
     */
    public function getPublicUrlAttribute(): ?string
    {
        if ($this->type === 'video') {
            return $this->video_stream_url;
        }

        if (empty($this->image_path)) {
            return null;
        }

        if (file_exists(public_path('assets/'.$this->image_path))) {
            return asset('assets/'.$this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }

    /**
     * Resolve a small gallery thumbnail when one has been generated.
     */
    public function getThumbUrlAttribute(): ?string
    {
        if ($this->type === 'video') {
            return $this->thumbnail_url;
        }

        if (empty($this->image_path)) {
            return null;
        }

        $thumb = preg_replace('/\.(webp|jpe?g|png)$/i', '-thumb.$1', $this->image_path);

        if (file_exists(public_path('assets/'.$thumb))) {
            return asset('assets/'.$thumb);
        }

        return $this->public_url;
    }

    /**
     * Accessor for privacy-enhanced YouTube embed URL.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->type !== 'video' || empty($this->video_url)) {
            return null;
        }

        $id = self::extractYouTubeId($this->video_url);

        return $id ? "https://www.youtube-nocookie.com/embed/{$id}?rel=0" : null;
    }

    /**
     * Accessor for thumbnail URL.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->type === 'video') {
            $id = self::extractYouTubeId($this->video_url);
            if ($id) {
                return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
            }

            return null;
        }

        return ! empty($this->image_path) ? $this->public_url : null;
    }

    /**
     * Accessor for direct video streaming URL (Cloudflare R2 or direct video file).
     */
    public function getVideoStreamUrlAttribute(): ?string
    {
        if ($this->type !== 'video' || empty($this->video_url)) {
            return null;
        }

        return $this->video_url;
    }
}
