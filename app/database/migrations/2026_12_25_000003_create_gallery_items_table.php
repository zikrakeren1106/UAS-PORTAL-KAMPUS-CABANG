<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Galeri kegiatan kampus (modul khusus Project 33).
     *
     * Tidak memiliki kolom placeholder/contoh karena kontrak frontend
     * galeri tidak mengenal penanda tersebut dan PRD tidak memintanya.
     */
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('title', 150);
            $table->string('category', 50)->index();
            $table->date('event_date')->index();
            $table->text('excerpt');
            $table->text('description');
            $table->string('image', 255);
            $table->string('image_alt', 150)->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
