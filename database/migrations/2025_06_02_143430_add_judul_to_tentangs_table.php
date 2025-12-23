<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tentangs', 'judul')) {
            Schema::table('tentangs', function (Blueprint $table) {
                $table->string('judul')->default('Default Judul'); // Nilai default untuk baris yang ada
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tentangs', 'judul')) {
            Schema::table('tentangs', function (Blueprint $table) {
                $table->dropColumn('judul');
            });
        }
    }
};