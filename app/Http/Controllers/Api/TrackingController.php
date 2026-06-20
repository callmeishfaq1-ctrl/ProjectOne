<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\DailyProductView;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class TrackingController extends Controller
{
    /**
     * Track a product view
     */
    public function trackProductView(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);
        
        $productId = $request->input('product_id');
        $userId = auth()->check() ? auth()->id() : null;
        $sessionId = $request->session()->getId();
        
        // Track the view
        $tracked = ProductView::trackView($productId, $userId, $sessionId);
        
        // Get updated view count
        $viewsToday = DailyProductView::getTodaysViewCount($productId);
        
        return response()->json([
            'success' => (bool) $tracked,
            'product_id' => $productId,
            'views_today' => $viewsToday,
            'message' => $tracked ? 'View tracked successfully' : 'View already tracked recently'
        ]);
    }
    
    /**
     * Get product views for today
     */
    public function getProductViews($id)
    {
        // Check if product exists
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }
        
        // Get today's view count from daily views table
        $viewsToday = DailyProductView::getTodaysViewCount($id);
        
        // Get unique views count
        $uniqueViews = ProductView::getTodaysUniqueViews($id);
        
        return response()->json([
            'product_id' => $id,
            'views_today' => $viewsToday,
            'unique_views_today' => $uniqueViews,
            'updated_at' => now()->toDateTimeString()
        ]);
    }
    
    /**
     * Get online users count
     */
    public function getOnlineCount(Request $request)
    {
        $onlineUsers = Cache::remember('online_users_count', 1, function () {
            // Get users active in last 5 minutes
            $fiveMinutesAgo = Carbon::now()->subMinutes(5);
            
            // Count unique sessions in last 5 minutes
            $count = ProductView::where('viewed_at', '>=', $fiveMinutesAgo)
                ->distinct('session_id')
                ->count();
            
            // If no data, show random count between 3-15
            if ($count == 0) {
                $count = rand(3, 15);
            }
            
            return $count;
        });
        
        return response()->json([
            'count' => $onlineUsers,
            'updated_at' => now()->toDateTimeString()
        ]);
    }
    
    /**
     * Track page view for online users
     */
    public function trackPageView(Request $request)
    {
        $sessionId = $request->input('session_id') ?: $request->session()->getId();
        $userId = auth()->check() ? auth()->id() : null;
        
        // Insert or update in product_views table to track active session
        ProductView::updateOrCreate(
            ['session_id' => $sessionId],
            [
                'product_id' => 0,
                'user_id' => $userId,
                'viewed_at' => Carbon::now()
            ]
        );
        
        return response()->json(['success' => true]);
    }
}