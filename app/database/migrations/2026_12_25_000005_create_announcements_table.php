<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pengumuman kampus. Kolom is_placeholder mempertahankan lencana
     * "Contoh" pada kartu pengumuman frontend Tugas 8.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('title', 180);
            $table->string('category', 50)->index();
            $table->text('excerpt');
            $table->json('body');
            $table->date('published_at')->index();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_placeholder')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
