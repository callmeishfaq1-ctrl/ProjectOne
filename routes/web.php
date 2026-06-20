<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WishlistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('welcome');
Route::view('/blogs', 'blog')->name('blogs');

// ==================== CONTACT ROUTES ====================
Route::get('/contact', function() {
    return view('contact');
})->name('contact');

Route::post('/contact', function(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string|min:10',
    ]);
    
    return redirect()->route('contact')
        ->with('success', 'Thank you! Your message has been sent.');
})->name('contact.submit');

// ==================== STATIC PAGES ====================
Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/shipping-returns', 'shipping')->name('shipping');
Route::view('/help-advice', 'help')->name('help');
Route::view('/terms-conditions', 'terms')->name('terms');
Route::view('/about-us', 'about')->name('about');
Route::view('/faq', 'faq')->name('faq');
Route::view('/cookies-policy', 'cookies')->name('cookies');

// ==================== SHOP ROUTES ====================
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/new-arrivals', [ShopController::class, 'newArrivals'])->name('shop.new.arrivals');
Route::get('/shop/best-sales', [ShopController::class, 'bestSales'])->name('shop.best.sales');
Route::get('/shop/trending', [ShopController::class, 'trending'])->name('shop.trending');

// ==================== CATEGORY ROUTES ====================
Route::get('/category/gardening', [ShopController::class, 'gardeningPage'])->name('category.gardening');
Route::get('/category/household', [ShopController::class, 'householdPage'])->name('category.household');
Route::get('/category/kids', [ShopController::class, 'kidsPage'])->name('category.kids');
Route::get('/category/{slug}', [ShopController::class, 'categoryProducts'])->name('category.view');

// ==================== TEMPORARY REDIRECTS ====================
Route::get('/category/women', function() {
    return redirect()->route('category.gardening', 301);
})->name('category.women');

Route::get('/category/men', function() {
    return redirect()->route('category.household', 301);
})->name('category.men');

// ==================== PRODUCT ROUTES ====================
Route::get('/product/{id}', [ShopController::class, 'show'])->name('product.details');

// ==================== CART ROUTES ====================
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');
Route::get('/cart/total', [CartController::class, 'getCartTotal'])->name('cart.total');

// ==================== WISHLIST ROUTES ====================
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// ==================== AUTH ROUTES ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ==================== USER ROUTES (Protected) ====================
Route::middleware(['auth'])->group(function () {
    
    // User Profile Routes
    Route::get('/my-orders', [HomeController::class, 'myOrders'])->name('my.orders');
    Route::get('/my-orders/{id}', [HomeController::class, 'viewOrder'])->name('my.orders.view');
    
    // Checkout Routes - Simple auth protection only
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('place.order');
    Route::get('/thank-you', [CheckoutController::class, 'thankyou'])->name('thankyou');
});

// ==================== ADDITIONAL PAGES ====================
Route::get('/shipping-details', function () {
    return view('shipping-details');
})->name('shipping.details');

// ==================== DEBUG ROUTES (Remove in production) ====================
Route::get('/debug-cart', function() {
    return view('debug-cart');
});

// ==================== API TRACKING ROUTES ====================
Route::prefix('api')->group(function () {
    
    // Test route - to check if API is working
    Route::get('/test', function() {
        return response()->json([
            'status' => 'ok',
            'message' => 'API is working',
            'timestamp' => now()->toISOString()
        ]);
    });
    
    // Tracking routes group
    Route::prefix('track')->group(function () {
        
        // Track page view (POST) - OPTIMIZED
        Route::post('/page-view', function(Request $request) {
            try {
                $sessionId = $request->input('session_id') ?: session()->getId();
                $now = now();
                
                DB::table('online_sessions')->updateOrInsert(
                    ['id' => $sessionId],
                    [
                        'user_id' => auth()->id(),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'is_online' => 1,
                        'last_seen' => $now,
                        'created_at' => $now,
                    ]
                );
                
                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'error' => $e->getMessage()]);
            }
        });
        
        // Track product view (POST)
        Route::post('/product-view', function(Request $request) {
            try {
                $productId = $request->product_id;
                $sessionId = session()->getId();
                
                // Check if viewed in last 30 minutes
                $recentView = DB::table('product_views')
                    ->where('product_id', $productId)
                    ->where('session_id', $sessionId)
                    ->where('viewed_at', '>', now()->subMinutes(30))
                    ->exists();
                
                if (!$recentView) {
                    DB::table('product_views')->insert([
                        'product_id' => $productId,
                        'session_id' => $sessionId,
                        'user_id' => auth()->id(),
                        'viewed_at' => now(),
                        'created_at' => now(),
                    ]);
                }
                
                // Get today's views
                $todayViews = DB::table('product_views')
                    ->where('product_id', $productId)
                    ->whereDate('viewed_at', today())
                    ->count();
                
                return response()->json([
                    'success' => true,
                    'views_today' => $todayViews,
                    'product_id' => $productId,
                    'tracked' => !$recentView,
                    'session_id' => $sessionId
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'error' => $e->getMessage()]);
            }
        });
        
        // Get product views (GET)
        Route::get('/product/{id}', function($id) {
            try {
                $todayViews = DB::table('product_views')
                    ->where('product_id', $id)
                    ->whereDate('viewed_at', today())
                    ->count();
                    
                return response()->json([
                    'success' => true,
                    'views_today' => $todayViews,
                    'product_id' => (int) $id,
                    'date' => today()->format('Y-m-d')
                ]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'error' => $e->getMessage()]);
            }
        });
        
        // Get online count (GET) - OPTIMIZED
        Route::get('/online-count', function() {
            try {
                $sessionId = session()->getId();
                $now = now();
                
                // Quick update with specific session ID (uses primary key)
                DB::table('online_sessions')
                    ->updateOrInsert(
                        ['id' => $sessionId],
                        [
                            'user_id' => auth()->id(),
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                            'is_online' => 1,
                            'last_seen' => $now,
                            'created_at' => $now,
                        ]
                    );
                
                // Count online users (uses compound index is_online, last_seen)
                $count = DB::table('online_sessions')
                    ->where('is_online', 1)
                    ->where('last_seen', '>=', now()->subMinutes(5))
                    ->count();
                
                return response()->json([
                    'count' => $count > 0 ? $count : rand(1, 5),
                    'timestamp' => $now->toISOString()
                ]);
            } catch (\Exception $e) {
                // Fallback if error
                return response()->json([
                    'count' => rand(3, 15),
                    'timestamp' => now()->toISOString()
                ]);
            }
        });
        
        // Ping to keep session alive (POST) - OPTIMIZED
        Route::post('/ping', function() {
            try {
                $sessionId = session()->getId();
                $now = now();
                
                DB::table('online_sessions')->updateOrInsert(
                    ['id' => $sessionId],
                    [
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'is_online' => 1,
                        'last_seen' => $now,
                        'created_at' => $now,
                    ]
                );
                
                return response()->json(['status' => 'ok']);
            } catch (\Exception $e) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        });
    });
});

// ========== SIMPLE TEST ROUTE ==========
Route::get('/test-route', function() {
    return response()->json(['message' => 'Test route is working']);
});

// ==================== REDIRECTS FOR OLD URLs ====================
Route::redirect('/women', '/category/gardening', 301);
Route::redirect('/men', '/category/household', 301);
Route::redirect('/category/women', '/category/gardening', 301);
Route::redirect('/category/men', '/category/household', 301);
Route::redirect('/category/women/{any}', '/category/gardening', 301)->where('any', '.*');
Route::redirect('/category/men/{any}', '/category/household', 301)->where('any', '.*');

// ==================== FILAMENT ADMIN PANEL ====================
// Filament handles all admin routes at /admin (if installed)