
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_activity_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                ->constrained('gurus')
                ->cascadeOnDelete();

            // Jenis aktivitas
            $table->string('aktivitas', 100);

            // Deskripsi aktivitas
            $table->text('deskripsi')->nullable();

            // Data tambahan aktivitas
            $table->json('metadata')->nullable();

            // Informasi perangkat
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Referensi data terkait (opsional)
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            // Waktu aktivitas
            $table->timestamp('created_at')->useCurrent();

            // Index untuk monitoring
            $table->index(['guru_id', 'created_at']);
            $table->index(['aktivitas', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_activity_logs');
    }
};