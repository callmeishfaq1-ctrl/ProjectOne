<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_views')) {
            Schema::create('product_views', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
                $table->string('session_id')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('viewed_at')->useCurrent();
                $table->integer('duration_seconds')->default(0);
                
                $table->index('product_id');
                $table->index('viewed_at');
                $table->index(['product_id', 'viewed_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_views');
    }
};