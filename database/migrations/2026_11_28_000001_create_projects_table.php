<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category')->default('solar')->index();
            $table->string('status')->default('completed')->index();
            $table->boolean('featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedSmallInteger('year')->nullable();
            $table->integer('sort_order')->default(0);

            // Bilingual JSON fields {"en": "...", "ar": "..."}
            $table->json('title');
            $table->json('summary');
            $table->json('description');
            $table->json('type')->nullable();
            $table->json('city');
            $table->json('scope')->nullable();
            $table->json('system')->nullable();
            $table->json('solution')->nullable();
            $table->json('standards')->nullable();

            // Location & specs
            $table->string('emirate')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('capacity')->nullable();
            $table->string('client_name')->nullable();

            // Media
            $table->string('cover')->nullable();
            $table->json('gallery')->nullable();
            $table->json('videos')->nullable();

            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
