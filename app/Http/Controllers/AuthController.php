<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // 1. Show Login Form
    public function showLogin()
    {
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        return view('auth.login');
    }

    // 2. Show Register Form
    public function showRegister()
    {
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        return view('auth.register');
    }

    // 3. Show Forgot Password Form
    public function showForgotPassword()
    {
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        return view('auth.forgot-password');
    }

    // 4. Register Logic
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->username,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer'
        ]);

        Auth::login($user);

        return redirect()->route('welcome')->with('success', 'Account created successfully!');
    }

    // 5. Login Logic
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            if(Auth::user()->role === 'admin') {
    return redirect('/admin'); // ✅ CORRECT - Goes to Filament admin
}

            return redirect()->intended(route('welcome'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid credentials provided.']);
    }

    // 6. Logout Logic
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome')->with('success', 'Logged out successfully');
    }

    // 7. Send Reset Link (UPDATED WITH EMAIL)
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);
        
        // Generate token
        $token = Str::random(60);
        
        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();
        
        // Store new token
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now()
        ]);
        
        // Build reset link
        $resetLink = url("/reset-password/{$token}");
        
        try {
            // Send email
            Mail::send('emails.password-reset', [
                'resetLink' => $resetLink,
                'email' => $request->email
            ], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Reset Your Password - ' . config('app.name'));
            });
            
            return back()->with('success', 'Password reset link has been sent to your email.');
            
        } catch (\Exception $e) {
            // If email fails, show error but still store token
            return back()->with('success', 'Password reset link generated. Please save this token: ' . $token)
                         ->with('token', $token);
        }
    }

    // 8. Show Reset Form
    public function showResetForm($token)
    {
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        
        // Check if token exists
        $record = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();
            
        if (!$record) {
            return redirect()->route('password.request')
                ->with('error', 'Invalid or expired reset link.');
        }
        
        // Check if token is older than 1 hour
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->diffInMinutes(now()) > 60) {
            DB::table('password_reset_tokens')->where('token', $token)->delete();
            return redirect()->route('password.request')
                ->with('error', 'Reset link has expired. Please request a new one.');
        }
        
        return view('auth.reset-password', ['token' => $token]);
    }

    // 9. Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed'
        ]);
        
        // Verify token
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();
            
        if (!$record) {
            return back()->withErrors(['email' => 'Invalid token or email.']);
        }
        
        // Check if token is older than 1 hour
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->diffInMinutes(now()) > 60) {
            DB::table('password_reset_tokens')->where('token', $request->token)->delete();
            return back()->withErrors(['email' => 'Reset link has expired. Please request a new one.']);
        }
        
        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();
        
        // Delete used token
        DB::table('password_reset_tokens')
            ->where('token', $request->token)
            ->delete();
        
        return redirect()->route('login')->with('success', 'Password reset successful! You can now login.');
    }
}