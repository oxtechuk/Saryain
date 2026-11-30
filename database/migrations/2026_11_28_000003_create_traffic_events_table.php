<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traffic_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 40)->default('pageview')->index();
            $table->string('path', 191)->index();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('session_id', 100)->index();
            $table->string('visitor_hash', 64)->index();
            $table->string('referrer', 500)->nullable();
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->string('device_type', 20)->default('desktop')->index();
            $table->string('browser', 60)->nullable();
            $table->string('os', 60)->nullable();
            $table->string('country', 10)->nullable();
            $table->string('lang', 10)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traffic_events');
    }
};
