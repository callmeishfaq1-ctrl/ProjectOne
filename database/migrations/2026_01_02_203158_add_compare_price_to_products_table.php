<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('compare_price', 10, 2)->nullable()->after('price');
            $table->decimal('cost', 10, 2)->nullable()->after('compare_price');
            $table->string('brand', 100)->nullable()->after('quantity');
            $table->string('status')->default('in_stock')->after('is_featured');
            $table->string('meta_title')->nullable()->after('status');
            $table->text('meta_description')->nullable()->after('meta_title');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['compare_price', 'cost', 'brand', 'status', 'meta_title', 'meta_description']);
        });
    }
};