<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Berita kampus. Kolom is_sample mempertahankan lencana "Contoh" pada
     * kontrak tampilan frontend Tugas 8.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('title', 180);
            $table->string('category', 50)->index();
            $table->text('excerpt');
            $table->json('body');
            $table->string('image', 255);
            $table->string('image_alt', 150)->nullable();
            $table->date('published_at')->index();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
