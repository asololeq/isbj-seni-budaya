<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('artist_name');
            $table->string('category'); // e.g. Seni Rupa, Desain, Kriya, Musik, Tari, Teater, Film
            $table->string('medium')->nullable();
            $table->year('year')->nullable();
            $table->text('description')->nullable();
            $table->string('image');
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published'); // published, draft
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
