<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivitySchedule extends Model
{
    protected $table = 'activity_schedules';

    protected $fillable = [
        'organization_unit_id',
        'title',
        'type',
        'scheduled_at',
        'end_at',
        'location',
        'status',
        'show_on_landing',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'show_on_landing' => 'boolean',
        ];
    }

    public function scopeOnLanding(Builder $query): Builder
    {
        return $query->where('show_on_landing', true);
    }

    public function executions(): HasMany
    {
        return $this->hasMany(ActivityExecution::class);
    }

    public function organizationUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationUnit::class);
    }
}
