<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Master list of Jadwal Program types. Schedules store the immutable `code`, so renaming a
 * type here relabels every schedule that uses it.
 */
class ActivityType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Every type (active or not) as code => name, for labelling existing schedules.
     *
     * @return Collection<string, string>
     */
    public static function labels(): Collection
    {
        return static::query()->ordered()->pluck('name', 'code');
    }
}
