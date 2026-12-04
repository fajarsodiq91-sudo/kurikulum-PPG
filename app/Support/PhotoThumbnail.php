<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Serves a stored member photo at a reduced size for list views, generating the JPEG with GD on
 * first request and caching it on the same disk. Falls back to the original photo when GD is
 * unavailable or the image can't be decoded, so a missing extension never breaks the page.
 */
class PhotoThumbnail
{
    /**
     * `card` fits the carousel/grid cards; `thumb` is a small square crop for avatars.
     *
     * @var array<string, array{width: int, height: int, crop: bool}>
     */
    public const SIZES = [
        'card' => ['width' => 600, 'height' => 900, 'crop' => false],
        'thumb' => ['width' => 160, 'height' => 160, 'crop' => true],
    ];

    private const CACHE_DIRECTORY = 'photo-thumbnails';

    private const CACHE_HEADERS = ['Cache-Control' => 'private, max-age=86400'];

    public static function response(string $path, ?string $size): StreamedResponse
    {
        abort_if(blank($path) || ! Storage::exists($path), 404);

        if ($size === null || ! isset(self::SIZES[$size])) {
            return Storage::response($path, null, self::CACHE_HEADERS);
        }

        $cachedPath = self::CACHE_DIRECTORY.'/'.$size.'/'.sha1($path).'.jpg';

        if (! Storage::exists($cachedPath)) {
            $thumbnail = self::generate(Storage::get($path), self::SIZES[$size]);

            if ($thumbnail === null) {
                return Storage::response($path, null, self::CACHE_HEADERS);
            }

            Storage::put($cachedPath, $thumbnail);
        }

        return Storage::response($cachedPath, null, [...self::CACHE_HEADERS, 'Content-Type' => 'image/jpeg']);
    }

    /**
     * @param  array{width: int, height: int, crop: bool}  $size
     */
    public static function generate(string $contents, array $size): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        try {
            $source = @imagecreatefromstring($contents);

            if (! $source instanceof GdImage) {
                return null;
            }

            $source = self::applyExifOrientation($source, $contents);
            $sourceWidth = imagesx($source);
            $sourceHeight = imagesy($source);

            if ($size['crop']) {
                $side = min($sourceWidth, $sourceHeight);
                $sourceX = intdiv($sourceWidth - $side, 2);
                $sourceY = intdiv($sourceHeight - $side, 2);
                $sourceWidth = $sourceHeight = $side;
                $targetWidth = $size['width'];
                $targetHeight = $size['height'];
            } else {
                $sourceX = $sourceY = 0;
                $scale = min(1, $size['width'] / $sourceWidth, $size['height'] / $sourceHeight);
                $targetWidth = max(1, (int) round($sourceWidth * $scale));
                $targetHeight = max(1, (int) round($sourceHeight * $scale));
            }

            $target = imagecreatetruecolor($targetWidth, $targetHeight);
            imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
            imagecopyresampled($target, $source, 0, 0, $sourceX, $sourceY, $targetWidth, $targetHeight, $sourceWidth, $sourceHeight);

            ob_start();
            imagejpeg($target, null, 82);

            return (string) ob_get_clean();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Phone cameras store rotation in EXIF rather than in the pixels; browsers honour it on the
     * original, so the thumbnail must bake it in or it would appear sideways.
     */
    private static function applyExifOrientation(GdImage $image, string $contents): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($contents));
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        return $rotated instanceof GdImage ? $rotated : $image;
    }
}
