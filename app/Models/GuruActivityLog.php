<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuruActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'guru_id',
        'aktivitas',
        'deskripsi',
        'metadata',
        'ip_address',
        'user_agent',
        'subject_type',
        'subject_id',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }
}