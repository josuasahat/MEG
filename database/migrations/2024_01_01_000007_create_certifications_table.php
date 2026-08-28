<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: ISO 27001, Google Cloud Partner, Juara 1 Startup Award
            $table->string('issuer')->nullable(); // penerbit/penyelenggara, contoh: BSI Group
            $table->string('year', 10)->nullable(); // contoh: 2023
            $table->enum('type', ['certification', 'award'])->default('certification'); // sertifikat atau penghargaan
            $table->string('image')->nullable(); // logo/badge sertifikat, path storage atau URL
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
