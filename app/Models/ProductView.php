<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ProductView extends Model
{
    use HasFactory;

    protected $table = 'product_views';
    protected $fillable = [
        'product_id', 'user_id', 'session_id', 
        'ip_address', 'duration_seconds', 'viewed_at'
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Track a product view with session-based duplicate prevention
     */
    public static function trackView($productId, $userId = null)
    {
        $sessionId = session()->getId();
        $ipAddress = request()->ip();
        $cacheKey = "product_view_{$productId}_{$sessionId}";
        
        // Check cache to prevent duplicate within 5 minutes
        if (Cache::has($cacheKey)) {
            return null;
        }
        
        try {
            // Create the view record
            $view = self::create([
                'product_id' => $productId,
                'user_id' => $userId,
                'session_id' => $sessionId,
                'ip_address' => $ipAddress,
                'viewed_at' => now(),
            ]);
            
            // Update daily view count
            DailyProductView::incrementDailyView($productId);
            
            // Set cache to prevent duplicate for 5 minutes
            Cache::put($cacheKey, true, 300);
            
            return $view;
            
        } catch (\Exception $e) {
            \Log::error('Error tracking product view: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get today's unique views count
     */
    public static function getTodaysUniqueViews($productId)
    {
        $today = now()->startOfDay();
        
        return self::where('product_id', $productId)
            ->where('viewed_at', '>=', $today)
            ->distinct('session_id')
            ->count();
    }
    
    /**
     * Get today's total views count
     */
    public static function getTodaysTotalViews($productId)
    {
        $today = now()->startOfDay();
        
        return self::where('product_id', $productId)
            ->where('viewed_at', '>=', $today)
            ->count();
    }
}