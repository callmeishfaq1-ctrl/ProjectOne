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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('username')->unique()->nullable(); // Login form ke liye
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->string('phone')->nullable(); // Checkout/Contact ke liye
        $table->string('role')->default('customer'); // 'admin' or 'customer'
        $table->text('address')->nullable(); // Shipping address
        $table->rememberToken();
        $table->timestamps();
    });
}
};
