<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Cartmiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check 1: Kya session mein 'cart' key majood hai?
        // Check 2: Kya cart khali to nahi? (Count 0)
        if (!session()->has('cart') || count(session('cart')) == 0) {
            
            // Agar cart khali hai, to wapis Shop page par bhej do
            return redirect()->route('shop')->with('error', 'Your cart is empty, please add products first!');
        }

        return $next($request);
    }
}