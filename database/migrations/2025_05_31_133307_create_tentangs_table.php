<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentangs', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('judul');
            $table->text('text_bold');
            $table->text('text');
            $table->string('image1');
            $table->string('image2');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentangs');
    }
};