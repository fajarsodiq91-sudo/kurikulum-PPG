<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const LANDING_HERO_IMAGE_KEY = 'landing_hero_image';

    public const LANDING_IMAGE_DIRECTORY = 'landing';

    protected $fillable = [
        'key',
        'value',
        'group_name',
        'description',
        'is_editable',
    ];

    public static function valueOf(string $key): ?string
    {
        return static::where('key', $key)->value('value');
    }

    public static function landingHeroImageUrl(): ?string
    {
        $path = static::valueOf(self::LANDING_HERO_IMAGE_KEY);

        return $path !== null ? asset('storage/'.$path) : null;
    }
}
