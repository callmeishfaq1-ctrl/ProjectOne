<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyProductView extends Model
{
    use HasFactory;

    protected $table = 'daily_product_views';
    
    protected $fillable = [
        'product_id', 'view_date', 'view_count'
    ];

    protected $casts = [
        'view_date' => 'date'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    /**
     * Increment or create daily view count
     */
    public static function incrementDailyView($productId)
    {
        $today = now()->toDateString();
        
        return self::updateOrCreate(
            [
                'product_id' => $productId,
                'view_date' => $today
            ],
            [
                'view_count' => \DB::raw('view_count + 1')
            ]
        );
    }
    
    /**
     * Get today's view count for a product
     */
    public static function getTodaysViewCount($productId)
    {
        $today = now()->toDateString();
        
        $record = self::where('product_id', $productId)
            ->where('view_date', $today)
            ->first();
            
        return $record ? $record->view_count : 0;
    }
}