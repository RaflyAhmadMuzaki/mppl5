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

        if (Schema::hasTable('report_upvotes')) {
            Schema::table('report_upvotes', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable()->change();
                $table->unique(['report_id', 'user_id'], 'report_upvotes_report_user_unique');
                $table->dropUnique(['report_id', 'ip_address']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('report_upvotes')) {
            Schema::table('report_upvotes', function (Blueprint $table) {
                $table->unique(['report_id', 'ip_address']);
                $table->dropUnique('report_upvotes_report_user_unique');
                $table->string('ip_address', 45)->nullable(false)->change();
            });
        }
    }
};
