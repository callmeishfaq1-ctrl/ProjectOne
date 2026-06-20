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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Registered user (optional)
            
            // Billing/Shipping Info
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');
            $table->string('city');
            $table->string('zip_code')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code');
            
            // Order Info
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method')->default('cod'); // cod, paypal, bank
            $table->string('status')->default('pending'); // pending, processing, completed, cancelled
            
            $table->timestamps();
        });
    }
       
};
