<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   
    /**
     * Reverse the migrations.
     */
    public function up(): void
{
    // Agar table pehle se hai to usay drop kar do (Safety ke liye)
    Schema::dropIfExists('sessions');

    Schema::create('sessions', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->foreignId('user_id')->nullable()->index();
        $table->string('ip_address', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->longText('payload'); // <--- YEH COLUMN MISSING HAI AAPKE DB MEIN
        $table->integer('last_activity')->index();
    });
}
};