<?php

namespace Tests\Feature;

use App\Support\PhotoThumbnail;
use Tests\TestCase;

class PhotoThumbnailTest extends TestCase
{
    public function test_card_size_shrinks_large_photos_keeping_aspect_ratio(): void
    {
        $this->requiresGd();

        $thumbnail = PhotoThumbnail::generate($this->jpeg(1200, 1600), PhotoThumbnail::SIZES['card']);

        $this->assertNotNull($thumbnail);
        $this->assertSame([600, 800], array_slice(getimagesizefromstring($thumbnail), 0, 2));
    }

    public function test_thumb_size_is_a_centred_square_crop(): void
    {
        $this->requiresGd();

        $thumbnail = PhotoThumbnail::generate($this->jpeg(800, 400), PhotoThumbnail::SIZES['thumb']);

        $this->assertNotNull($thumbnail);
        $this->assertSame([160, 160], array_slice(getimagesizefromstring($thumbnail), 0, 2));
    }

    public function test_undecodable_contents_fall_back_to_null(): void
    {
        $this->assertNull(PhotoThumbnail::generate('bukan gambar', PhotoThumbnail::SIZES['card']));
    }

    private function requiresGd(): void
    {
        if (! function_exists('imagecreatefromstring')) {
            $this->markTestSkipped('Ekstensi GD tidak tersedia.');
        }
    }

    private function jpeg(int $width, int $height): string
    {
        $image = imagecreatetruecolor($width, $height);
        ob_start();
        imagejpeg($image);

        return (string) ob_get_clean();
    }
}
