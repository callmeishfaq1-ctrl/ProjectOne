<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TrackerController extends Controller
{
    // Call this via AJAX to update user online status
    public function ping(Request $request)
    {
        $sessionId = session()->getId();
        $userId = Auth::id();
        
        DB::table('online_sessions')->updateOrInsert(
            ['id' => $sessionId],
            [
                'user_id' => $userId,
                'ip_address' => $request->ip(),
                'is_online' => true,
                'last_seen' => now(),
            ]
        );
        
        // Clean old sessions (5 mins)
        DB::table('online_sessions')
            ->where('last_seen', '<', now()->subMinutes(5))
            ->update(['is_online' => false]);
        
        return response()->json(['status' => 'ok']);
    }
    
    // Get online count
    public function onlineCount()
    {
        $count = DB::table('online_sessions')
            ->where('is_online', true)
            ->count();
            
        return response()->json(['count' => $count]);
    }
    
    // Track product view
    public function trackProductView(Request $request, $productId)
    {
        $sessionId = session()->getId();
        $userId = Auth::id();
        
        // Check if viewed in last 30 mins
        $recent = DB::table('product_views')
            ->where('product_id', $productId)
            ->where('session_id', $sessionId)
            ->where('viewed_at', '>', now()->subMinutes(30))
            ->exists();
            
        if (!$recent) {
            DB::table('product_views')->insert([
                'product_id' => $productId,
                'user_id' => $userId,
                'session_id' => $sessionId,
                'viewed_at' => now(),
            ]);
        }
        
        // Get views count for this product
        $views = DB::table('product_views')
            ->where('product_id', $productId)
            ->where('viewed_at', '>', now()->subDay())
            ->count();
            
        return response()->json(['views_today' => $views]);
    }
}