<?php

namespace App\Services;

use App\Models\GuruActivityLog;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Model;

class GuruActivityLogger
{
    public function log(
        Guru $guru,
        string $aktivitas,
        ?string $deskripsi = null,
        ?array $metadata = null,
        ?Model $subject = null
    ): GuruActivityLog {

        return GuruActivityLog::create([
            'guru_id' => $guru->id,
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
            'metadata' => $metadata,

            'ip_address' => request()->ip(),

            'user_agent' => request()->userAgent(),

            'subject_type' => $subject
                ? get_class($subject)
                : null,

            'subject_id' => $subject?->getKey(),

            'created_at' => now(),
        ]);
    }
}