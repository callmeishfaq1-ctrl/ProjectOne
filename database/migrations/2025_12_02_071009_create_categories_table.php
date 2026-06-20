<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            
            // Category ka Naam (e.g. Men, Women)
            $table->string('name');
            
            // URL ke liye (e.g. men-collection)
            $table->string('slug')->unique();
            
            // Hierarchy Magic: Agar ye NULL hai to Main Category hai (Men)
            // Agar isme ID hai, to ye Sub-Category hai (Shirts)
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('cascade');
            
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};