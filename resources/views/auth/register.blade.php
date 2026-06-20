@extends('layouts.app')

@section('content')
<style>
    /* Same styling as Login to keep consistency */
    .auth-wrapper {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f8f9fa;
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
        <h3 class="auth-title">Create New Account</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create password (min 6 chars)" required>
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success auth-btn">Register Now</button>
            </div>
        </form>

        <div class="switch-link">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-success fw-bold">Login Here</a>
        </div>
    </div>
</div>
@endsection