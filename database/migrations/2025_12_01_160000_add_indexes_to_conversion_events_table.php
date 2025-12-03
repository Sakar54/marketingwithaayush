<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversion_events', function (Blueprint $table) {
            $table->index(['event_name', 'created_at']);
            $table->index(['sent_to_meta', 'created_at']);
            $table->index('created_at');
            $table->index('event_name');
        });
    }

    public function down(): void
    {
        Schema::table('conversion_events', function (Blueprint $table) {
            $table->dropIndex(['event_name', 'created_at']);
            $table->dropIndex(['sent_to_meta', 'created_at']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['event_name']);
        });
    }
};