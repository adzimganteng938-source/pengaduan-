<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengaduans') && ! Schema::hasColumn('pengaduans', 'alasan_reject')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->text('alasan_reject')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduans') && Schema::hasColumn('pengaduans', 'alasan_reject')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->dropColumn('alasan_reject');
            });
        }
    }
};
