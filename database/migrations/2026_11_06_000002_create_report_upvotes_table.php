<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reports', 'upvote_count')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->unsignedInteger('upvote_count')->default(0)->after('photo_path');
            });
        }

        if (! Schema::hasTable('report_upvotes')) {
            Schema::create('report_upvotes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
                $table->string('ip_address', 45);
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['report_id', 'ip_address']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('report_upvotes');

        if (Schema::hasColumn('reports', 'upvote_count')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('upvote_count');
            });
        }
    }
};
