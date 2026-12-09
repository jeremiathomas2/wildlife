<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();       // supports inline HTML (<br>, <em>)
            $table->string('subtitle')->nullable();
            $table->text('copy')->nullable();
            $table->string('image')->nullable();       // Cloudinary / external image URL
            $table->string('video')->nullable();       // Cloudinary public id or full URL
            $table->string('alt')->nullable();
            $table->unsignedInteger('duration')->default(10000); // dwell time in ms
            $table->boolean('priority')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('status')->default('published'); // published | draft
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
