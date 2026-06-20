<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_sessions', function (Blueprint $table) {
            // IMPORTANT: String ID for session ID, NOT auto-increment
            $table->string('id')->primary();
            
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            // THE CRITICAL COLUMN
            $table->boolean('is_online')->default(true);
            
            $table->timestamp('last_seen')->useCurrent();
            $table->timestamp('created_at')->useCurrent();
            
            // Indexes for performance
            $table->index(['is_online', 'last_seen']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_sessions');
    }
};