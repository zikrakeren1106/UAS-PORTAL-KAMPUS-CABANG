<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fasilitas kampus. Gambar bersifat opsional (fallback ikon Material
     * Symbols bila kosong). Kolom is_placeholder mempertahankan lencana
     * "Contoh" dan hitungan data contoh pada halaman fasilitas.
     */
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('name', 150);
            $table->string('icon', 50);
            $table->text('description');
            $table->string('image', 255)->nullable();
            $table->string('image_alt', 150)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_placeholder')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
