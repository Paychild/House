<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category'); // Villas, Penthouses, Apartments, Off-Plan
            $table->string('location');
            $table->decimal('price', 14, 2);
            $table->unsignedInteger('sqft');
            $table->unsignedTinyInteger('bedrooms');
            $table->unsignedTinyInteger('bathrooms');
            $table->unsignedTinyInteger('stories')->default(1);
            $table->string('hero_image');
            $table->json('gallery')->nullable();
            $table->boolean('ai_curated')->default(false);
            $table->string('tracker_title')->nullable();
            $table->unsignedTinyInteger('build_progress')->default(0);
            $table->string('target_quarter')->nullable();
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('saved_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id', 'property_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_properties');
        Schema::dropIfExists('properties');
    }
};
