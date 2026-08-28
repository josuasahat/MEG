<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_values', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // contoh: Inovasi Tanpa Henti
            $table->text('description');
            $table->string('icon')->default('zap'); // nama icon lucide.dev, format kebab-case
            $table->enum('color', ['gold', 'navy', 'teal'])->default('gold'); // warna aksen icon, mengikuti brand color
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_values');
    }
};
