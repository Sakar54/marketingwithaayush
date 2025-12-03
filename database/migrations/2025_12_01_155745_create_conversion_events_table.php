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
        Schema::create('conversion_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name'); // PageView, Purchase, Lead, etc.
            $table->string('event_id')->nullable();
            $table->string('pixel_id')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('fbp')->nullable(); // Facebook browser ID
            $table->string('fbc')->nullable(); // Facebook click ID
            $table->json('user_data')->nullable(); // email, phone, etc.
            $table->json('custom_data')->nullable(); // value, currency, content_ids, etc.
            $table->string('source_url')->nullable();
            $table->boolean('sent_to_meta')->default(false);
            $table->json('meta_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversion_events');
    }
};
