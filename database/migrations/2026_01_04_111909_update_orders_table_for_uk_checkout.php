<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update existing NULL country values to 'United Kingdom'
        DB::table('orders')->whereNull('country')->orWhere('country', '')->update(['country' => 'United Kingdom']);
        
        Schema::table('orders', function (Blueprint $table) {
            // Split name into first_name and last_name
            if (Schema::hasColumn('orders', 'name')) {
                // Add last_name column first
                $table->string('last_name')->after('name')->nullable();
                
                // Rename name to first_name (we'll update data separately)
                $table->renameColumn('name', 'first_name');
            }
            
            // Split address into address_line1 and address_line2
            if (Schema::hasColumn('orders', 'address')) {
                $table->renameColumn('address', 'address_line1');
                $table->string('address_line2')->nullable()->after('address_line1');
            }
            
            // Add county field
            if (!Schema::hasColumn('orders', 'county')) {
                $table->string('county')->nullable()->after('city');
            }
            
            // Fix country field
            $table->string('country')->nullable(false)->default('United Kingdom')->change();
            
            // Add UK specific order fields
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 2)->default(0)->after('total_amount');
            }
            
            if (!Schema::hasColumn('orders', 'tax')) {
                $table->decimal('tax', 10, 2)->default(0)->after('shipping_cost');
            }
            
            if (!Schema::hasColumn('orders', 'discount')) {
                $table->decimal('discount', 10, 2)->default(0)->after('tax');
            }
            
            if (!Schema::hasColumn('orders', 'grand_total')) {
                $table->decimal('grand_total', 10, 2)->after('discount');
            }
            
            if (!Schema::hasColumn('orders', 'currency')) {
                $table->string('currency')->default('GBP')->after('grand_total');
            }
            
            if (!Schema::hasColumn('orders', 'tax_rate')) {
                $table->integer('tax_rate')->default(20)->after('currency');
            }
            
            // Payment information
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('payment_method');
            }
            
            if (!Schema::hasColumn('orders', 'card_last_four')) {
                $table->string('card_last_four', 4)->nullable()->after('payment_status');
            }
            
            if (!Schema::hasColumn('orders', 'card_brand')) {
                $table->string('card_brand')->nullable()->after('card_last_four');
            }
            
            // Delivery information
            if (!Schema::hasColumn('orders', 'delivery_method')) {
                $table->string('delivery_method')->default('standard')->after('card_brand');
            }
            
            if (!Schema::hasColumn('orders', 'tracking_number')) {
                $table->string('tracking_number')->nullable()->after('delivery_method');
            }
            
            if (!Schema::hasColumn('orders', 'estimated_delivery')) {
                $table->timestamp('estimated_delivery')->nullable()->after('tracking_number');
            }
            
            if (!Schema::hasColumn('orders', 'tracking_url')) {
                $table->string('tracking_url')->nullable()->after('estimated_delivery');
            }
            
            // Order notes
            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('tracking_url');
            }
            
            // Drop unused columns if they exist
            if (Schema::hasColumn('orders', 'zip_code')) {
                $table->dropColumn('zip_code');
            }
        });
        
        // AFTER creating all columns, update the data
        
        // 1. Split first_name and last_name from existing name data
        $orders = DB::table('orders')->get();
        foreach ($orders as $order) {
            if (isset($order->first_name)) {
                $nameParts = explode(' ', $order->first_name, 2);
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update([
                        'first_name' => $nameParts[0] ?? '',
                        'last_name' => $nameParts[1] ?? '',
                    ]);
            }
        }
        
        // 2. Calculate grand_total for existing orders
        // Wait for the transaction to complete first
        sleep(1);
        
        // Update grand_total for existing orders
        DB::statement("
            UPDATE orders 
            SET grand_total = COALESCE(total_amount, 0) + COALESCE(shipping_cost, 0) + COALESCE(tax, 0) - COALESCE(discount, 0)
            WHERE grand_total IS NULL OR grand_total = 0
        ");
        
        // 3. Set currency for existing orders
        DB::table('orders')->whereNull('currency')->update(['currency' => 'GBP']);
        
        // 4. Set tax_rate for existing orders
        DB::table('orders')->whereNull('tax_rate')->update(['tax_rate' => 20]);
        
        // 5. Set delivery_method for existing orders
        DB::table('orders')->whereNull('delivery_method')->update(['delivery_method' => 'standard']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Reverse name changes
            if (Schema::hasColumn('orders', 'first_name') && Schema::hasColumn('orders', 'last_name')) {
                // Combine first_name and last_name back to name
                $table->renameColumn('first_name', 'name');
                $table->dropColumn('last_name');
            }
            
            // Reverse address changes
            if (Schema::hasColumn('orders', 'address_line1')) {
                $table->renameColumn('address_line1', 'address');
                if (Schema::hasColumn('orders', 'address_line2')) {
                    $table->dropColumn('address_line2');
                }
            }
            
            // Remove added columns
            $columnsToDrop = [
                'county', 'shipping_cost', 'tax', 'discount', 'grand_total',
                'currency', 'tax_rate', 'payment_status', 'card_last_four',
                'card_brand', 'delivery_method', 'tracking_number',
                'estimated_delivery', 'tracking_url', 'notes'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Re-add zip_code if it was removed
            if (!Schema::hasColumn('orders', 'zip_code')) {
                $table->string('zip_code')->nullable();
            }
            
            // Revert country to nullable
            $table->string('country')->nullable()->change();
        });
    }
};