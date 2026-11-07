<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id', 20)->unique(); // LAP-YYYY-XXXX
            $table->string('type', 30)->default('PENGADUAN'); // PENGADUAN / ASPIRASI / PERMINTAAN INFORMASI
            $table->string('title', 200);
            $table->text('description');
            $table->date('incident_date');
            $table->string('category', 60);
            $table->string('district', 100);
            $table->string('agency', 150);
            $table->string('address', 255);
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lng', 10, 6)->nullable();
            $table->string('status', 30)->default('Menunggu Verifikasi');
            $table->string('reporter_name', 120)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_secret')->default(false);
            $table->text('officer_note')->nullable();
            $table->longText('photo_path')->nullable(); // Mendukung Base64 data URI atau path file
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
