<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DownloadFile extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_url',
        'sort_order',
        'is_active',
        'show_on_landing',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_landing' => 'boolean',
        ];
    }

    public function scopeOnLanding(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('show_on_landing', true);
    }
}
