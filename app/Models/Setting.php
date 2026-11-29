<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const LANDING_HERO_IMAGE_KEY = 'landing_hero_image';

    public const LANDING_IMAGE_DIRECTORY = 'landing';

    /**
     * @var array<string, string>
     */
    public const LANDING_CONTACT_KEYS = [
        'whatsapp' => 'landing_contact_whatsapp',
        'email' => 'landing_contact_email',
        'address' => 'landing_contact_address',
        'hours' => 'landing_contact_hours',
    ];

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

    /**
     * @return array{whatsapp: ?string, email: ?string, address: ?string, hours: ?string}
     */
    public static function landingContact(): array
    {
        $values = static::whereIn('key', self::LANDING_CONTACT_KEYS)->pluck('value', 'key');

        return array_map(fn (string $key) => $values->get($key), self::LANDING_CONTACT_KEYS);
    }

    public static function landingHeroImageUrl(): ?string
    {
        $path = static::valueOf(self::LANDING_HERO_IMAGE_KEY);

        return $path !== null ? asset('storage/'.$path) : null;
    }
}
