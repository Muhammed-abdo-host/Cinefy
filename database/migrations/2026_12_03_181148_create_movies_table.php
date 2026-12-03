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
        Schema::create('movies', function (Blueprint $table) {
        $table->id();
        $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
        $table->string('title', 150);
        $table->string('slug', 200)->unique();
        $table->text('description');
        $table->unsignedSmallInteger('release_year');
        $table->unsignedSmallInteger('duration');
        $table->string('poster');
        $table->string('director', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
