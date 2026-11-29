<?php

namespace Tests\Unit;

use App\Models\Announcement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AnnouncementSocialLinkTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function platformUrls(): array
    {
        return [
            'instagram post' => ['https://www.instagram.com/p/Cabc123/', 'instagram'],
            'facebook mobile' => ['https://m.facebook.com/ppg/posts/123', 'facebook'],
            'facebook watch' => ['https://fb.watch/abc123/', 'facebook'],
            'youtube watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'youtube'],
            'youtube short link' => ['https://youtu.be/dQw4w9WgXcQ', 'youtube'],
            'tiktok video' => ['https://www.tiktok.com/@ppg/video/123', 'tiktok'],
            'tiktok short link' => ['https://vt.tiktok.com/ZSabc/', 'tiktok'],
            'other site' => ['https://example.org/berita', 'link'],
            'lookalike host' => ['https://instagram.com.evil.test/p/1', 'link'],
        ];
    }

    #[DataProvider('platformUrls')]
    public function test_platform_is_detected_from_the_link_host(string $url, string $expectedPlatform): void
    {
        $announcement = new Announcement(['social_url' => $url]);

        $this->assertSame($expectedPlatform, $announcement->socialPlatform()['key']);
    }

    public function test_announcement_without_a_link_has_no_platform(): void
    {
        $this->assertNull((new Announcement)->socialPlatform());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function youtubeUrls(): array
    {
        return [
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10s'],
            'short link' => ['https://youtu.be/dQw4w9WgXcQ'],
            'shorts' => ['https://www.youtube.com/shorts/dQw4w9WgXcQ'],
            'live' => ['https://www.youtube.com/live/dQw4w9WgXcQ'],
        ];
    }

    #[DataProvider('youtubeUrls')]
    public function test_youtube_thumbnail_is_derived_from_the_video_id(string $url): void
    {
        $announcement = new Announcement(['social_url' => $url]);

        $this->assertSame('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $announcement->youtubeThumbnailUrl());
    }

    public function test_non_youtube_links_have_no_thumbnail(): void
    {
        $announcement = new Announcement(['social_url' => 'https://www.instagram.com/p/dQw4w9WgXcQ/']);

        $this->assertNull($announcement->youtubeThumbnailUrl());
    }
}
