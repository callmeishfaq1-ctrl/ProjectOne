@extends('layouts.app')

@section('content')
<div class="container text-center py-5" style="min-height: 60vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    
    <div class="card p-5 shadow-lg border-0" style="border-radius: 20px;">
        <div style="font-size: 50px; color: #2ecc71;">
            ✅
        </div>
        <h1 class="mt-3">Thank You!</h1>
        <p class="lead">Your order has been placed successfully.</p>
        <p>We will contact you shortly for confirmation.</p>
        
        <a href="{{ route('shop') }}" class="btn btn-primary mt-3">Continue Shopping</a>
    </div>

</div>
@endsection