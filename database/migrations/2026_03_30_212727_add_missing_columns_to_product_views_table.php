<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToProductViewsTable extends Migration
{
    public function up()
    {
        Schema::table('product_views', function (Blueprint $table) {
            // Add missing columns
            $table->unsignedBigInteger('product_id')->after('id');
            $table->string('session_id')->nullable()->after('product_id');
            $table->unsignedBigInteger('user_id')->nullable()->after('session_id');
            $table->timestamp('viewed_at')->nullable()->after('user_id');
            
            // Add indexes
            $table->index('product_id');
            $table->index('session_id');
            $table->index('viewed_at');
            $table->index('user_id');
        });
    }
    
    public function down()
    {
        Schema::table('product_views', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['product_id']);
            $table->dropIndex(['session_id']);
            $table->dropIndex(['viewed_at']);
            $table->dropIndex(['user_id']);
            
            // Drop columns
            $table->dropColumn(['product_id', 'session_id', 'user_id', 'viewed_at']);
        });
    }
}