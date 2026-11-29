<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    public const IMAGE_DIRECTORY = 'announcement-images';

    /**
     * Template keys available for presenting an announcement on the dashboard.
     *
     * @var array<string, string>
     */
    public const TEMPLATES = [
        'default' => 'Standar',
        'highlight' => 'Sorotan',
        'image-left' => 'Gambar di Kiri',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'image',
        'social_url',
        'template',
        'status',
        'show_on_landing',
        'published_at',
        'event_date',
    ];

    protected function casts(): array
    {
        return [
            'show_on_landing' => 'boolean',
            'published_at' => 'datetime',
            'event_date' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The hierarchy-picked audience for this announcement's email notification. Empty means
     * every active user (the original, un-targeted behaviour).
     */
    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_recipients');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOnLanding(Builder $query): Builder
    {
        return $query->published()->where('show_on_landing', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image !== null ? asset('storage/'.$this->image) : null;
    }

    public function previewImageUrl(): ?string
    {
        return $this->imageUrl() ?? $this->youtubeThumbnailUrl();
    }

    /**
     * @return array{key: string, label: string}|null
     */
    public function socialPlatform(): ?array
    {
        if ($this->social_url === null) {
            return null;
        }

        $host = preg_replace('/^(www\.|m\.)/', '', strtolower((string) parse_url($this->social_url, PHP_URL_HOST)));

        return match (true) {
            in_array($host, ['instagram.com', 'instagr.am'], true) => ['key' => 'instagram', 'label' => 'Instagram'],
            in_array($host, ['facebook.com', 'fb.com', 'fb.watch'], true) => ['key' => 'facebook', 'label' => 'Facebook'],
            in_array($host, ['youtube.com', 'youtu.be'], true) => ['key' => 'youtube', 'label' => 'YouTube'],
            $host === 'tiktok.com' || str_ends_with($host, '.tiktok.com') => ['key' => 'tiktok', 'label' => 'TikTok'],
            default => ['key' => 'link', 'label' => 'Sumber Asli'],
        };
    }

    public function youtubeThumbnailUrl(): ?string
    {
        if (($this->socialPlatform()['key'] ?? null) !== 'youtube') {
            return null;
        }

        preg_match('~(?:youtu\.be/|[?&]v=|/(?:shorts|embed|live)/)([A-Za-z0-9_-]{11})~', $this->social_url, $matches);

        return isset($matches[1]) ? 'https://img.youtube.com/vi/'.$matches[1].'/hqdefault.jpg' : null;
    }
}
