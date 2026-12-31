<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil kampus cabang (modul khusus Project 33): identitas, kontak,
     * sejarah, visi & misi, serta informasi pimpinan.
     *
     * Kolom is_main bersifat nullable + UNIQUE: cabang utama bernilai true,
     * cabang lain bernilai NULL. Dengan demikian database menolak adanya dua
     * cabang utama, sementara banyak cabang non-utama tetap diizinkan.
     */
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('name', 150);
            $table->string('short_name', 100);
            $table->string('portal_name', 100);
            $table->string('tagline', 150)->nullable();
            $table->string('address', 255);
            $table->string('address_short', 255)->nullable();
            $table->string('phone', 30);
            $table->string('email', 150);
            $table->string('hours', 100)->nullable();
            $table->unsignedSmallInteger('founded')->nullable();
            $table->string('accreditation', 100)->nullable();
            $table->string('hero_image', 255)->nullable();
            $table->text('summary')->nullable();
            $table->json('history')->nullable();
            $table->string('vision_label', 100)->nullable();
            $table->text('vision')->nullable();
            $table->text('vision_note')->nullable();
            $table->json('missions')->nullable();
            $table->json('leaders')->nullable();
            $table->boolean('is_main')->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
