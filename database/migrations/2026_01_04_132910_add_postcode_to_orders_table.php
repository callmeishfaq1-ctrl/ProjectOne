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
        Schema::table('orders', function (Blueprint $table) {
            // Add postcode column if it doesn't exist
            if (!Schema::hasColumn('orders', 'postcode')) {
                $table->string('postcode', 20)->nullable()->after('county');
            }
            
            // Also check and add other missing columns that your CheckoutController needs
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->nullable()->after('user_id');
            }
            
            // Ensure all required columns exist
            $requiredColumns = [
                'first_name' => ['type' => 'string', 'after' => 'order_number'],
                'last_name' => ['type' => 'string', 'after' => 'first_name'],
                'email' => ['type' => 'string', 'after' => 'last_name'],
                'phone' => ['type' => 'string', 'length' => 20, 'after' => 'email'],
                'address_line1' => ['type' => 'string', 'after' => 'phone'],
                'address_line2' => ['type' => 'string', 'after' => 'address_line1'],
                'city' => ['type' => 'string', 'after' => 'address_line2'],
                'county' => ['type' => 'string', 'after' => 'city'],
                'country' => ['type' => 'string', 'default' => 'United Kingdom', 'after' => 'postcode'],
                'total_amount' => ['type' => 'decimal', 'precision' => 10, 'scale' => 2, 'default' => 0],
                'shipping_cost' => ['type' => 'decimal', 'precision' => 10, 'scale' => 2, 'default' => 0],
                'tax' => ['type' => 'decimal', 'precision' => 10, 'scale' => 2, 'default' => 0],
                'tax_rate' => ['type' => 'decimal', 'precision' => 5, 'scale' => 2, 'default' => 20],
                'discount' => ['type' => 'decimal', 'precision' => 10, 'scale' => 2, 'default' => 0],
                'grand_total' => ['type' => 'decimal', 'precision' => 10, 'scale' => 2, 'default' => 0],
                'currency' => ['type' => 'string', 'length' => 3, 'default' => 'GBP'],
                'payment_method' => ['type' => 'string'],
                'payment_status' => ['type' => 'string', 'default' => 'pending'],
                'delivery_method' => ['type' => 'string', 'default' => 'standard'],
                'status' => ['type' => 'string', 'default' => 'pending'],
                'notes' => ['type' => 'text', 'nullable' => true],
            ];
            
            foreach ($requiredColumns as $column => $config) {
                if (!Schema::hasColumn('orders', $column)) {
                    if ($config['type'] === 'decimal') {
                        $table->decimal($column, $config['precision'], $config['scale'])
                              ->default($config['default'] ?? null);
                    } else {
                        $table->{$config['type']}($column, $config['length'] ?? null)
                              ->nullable(array_key_exists('nullable', $config) ? $config['nullable'] : false)
                              ->default($config['default'] ?? null);
                    }
                    
                    if (isset($config['after'])) {
                        // Note: We can't use after() here as columns might not exist yet
                        // Laravel will add them in the order they're defined
                    }
                }
            }
        });
        
        // Update existing records to have UK country if null
        \Illuminate\Support\Facades\DB::table('orders')
            ->whereNull('country')
            ->orWhere('country', '')
            ->update(['country' => 'United Kingdom']);
            
        // Update existing records to have default values
        \Illuminate\Support\Facades\DB::table('orders')
            ->whereNull('currency')
            ->update(['currency' => 'GBP']);
            
        \Illuminate\Support\Facades\DB::table('orders')
            ->whereNull('tax_rate')
            ->update(['tax_rate' => 20]);
            
        \Illuminate\Support\Facades\DB::table('orders')
            ->whereNull('payment_status')
            ->update(['payment_status' => 'pending']);
            
        \Illuminate\Support\Facades\DB::table('orders')
            ->whereNull('status')
            ->update(['status' => 'pending']);
            
        // Generate order numbers for existing orders
        $orders = \App\Models\Order::whereNull('order_number')->get();
        foreach ($orders as $order) {
            $order->update([
                'order_number' => 'ORD-' . date('Ymd', strtotime($order->created_at)) . '-' . strtoupper(uniqid())
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // You can choose to drop columns if needed
            // For safety, we won't drop columns in rollback
            // $table->dropColumn(['postcode', 'order_number']);
        });
    }
};