<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_product_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->date('view_date');
            $table->integer('view_count')->default(0);
            $table->timestamps();
            
            // Unique constraint for one record per product per day
            $table->unique(['product_id', 'view_date']);
            
            // Indexes for performance
            $table->index(['product_id', 'view_date']);
            $table->index('view_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_product_views');
    }
};