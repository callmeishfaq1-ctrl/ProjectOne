@extends('layouts.app')

@section('content')
<style>
    /* Custom Style for Login/Register Pages */
    .auth-wrapper {
        min-height: 80vh; /* Screen ke beech mein laane ke liye */
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f8f9fa; /* Light background */
    }
    .auth-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 450px;
    }
    .auth-title {
        font-weight: 700;
        color: #333;
        text-align: center;
        margin-bottom: 30px;
    }
    .auth-btn {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
    }
    .switch-link {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <h3 class="auth-title">Login to Account</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Email or Username</label>
                <input type="text" name="email" class="form-control" placeholder="Enter email or username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

         <div class="mb-3">
    <button type="submit" class="btn btn-primary auth-btn">Login Now</button>
</div>

{{-- ADD FORGOT PASSWORD LINK HERE --}}
<div class="text-center mb-3">
    <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Your Password?</a>
</div>

<div class="switch-link">
    Don't have an account? 
    <a href="{{ route('register') }}" class="text-primary fw-bold">Register Here</a>
</div>
    </div>
</div>
@endsection