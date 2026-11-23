<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category'); // Aksi, Petualangan, Balap, Olahraga
            $table->string('year', 10);
            $table->decimal('rating', 2, 1)->default(4.5);
            $table->string('platform'); // PS5, PS4
            $table->string('cover_image')->nullable(); // contoh: shadow-blade.jpg
            $table->string('cover_class')->default('cover-1');
            $table->text('desc');
            $table->longText('full_desc');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};