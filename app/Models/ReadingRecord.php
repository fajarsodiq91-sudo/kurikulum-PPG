<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris buku Kontrol Bacaan Santri (Iqro / Tilawati / Al-Qur'an).
 */
class ReadingRecord extends Model
{
    /**
     * @var array<string, string>
     */
    public const RESULTS = ['lancar' => 'Lancar', 'ulang' => 'Ulang'];

    protected $fillable = [
        'generus_id',
        'recorded_on',
        'material',
        'page_or_verse',
        'result',
        'teacher_name',
        'notes',
    ];

    protected function casts(): array
    {
        return ['recorded_on' => 'date'];
    }

    public function generus(): BelongsTo
    {
        return $this->belongsTo(Generus::class);
    }
}
