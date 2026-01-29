<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle the logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the password reset request form.
     */
    public function showResetRequestForm()
    {
        return view('auth.passwords.request');
    }

    /**
     * Send reset code to user.
     */
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();
        
        // Generate 6-digit OTP
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP and email in session
        Session::put('reset_email', $user->email);
        Session::put('reset_code', $code);
        Session::put('reset_code_expires', now()->addMinutes(15));
        
        // Simulate sending OTP (in real app, send via SMS/email)
        // For demo purposes, we'll show the code
        $request->session()->flash('info', "Demo Mode: Your OTP is <strong>$code</strong>. In production, this would be sent to your mobile/email.");
        
        return redirect()->route('password.verify')->with('email', $user->email);
    }

    /**
     * Show the verify code form.
     */
    public function showVerifyCodeForm(Request $request)
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('password.request');
        }
        
        return view('auth.passwords.verify');
    }

    /**
     * Verify the reset code.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $storedCode = Session::get('reset_code');
        $expires = Session::get('reset_code_expires');
        
        if (!$storedCode || !$expires) {
            return back()->withErrors(['code' => 'Reset session expired. Please start over.']);
        }
        
        if (now()->isAfter($expires)) {
            Session::forget(['reset_email', 'reset_code', 'reset_code_expires']);
            return back()->withErrors(['code' => 'Reset code has expired. Please request a new one.']);
        }
        
        if ($request->code !== $storedCode) {
            return back()->withErrors(['code' => 'Invalid reset code.']);
        }
        
        // Generate reset token
        $token = Str::random(60);
        Session::put('reset_token', $token);
        
        return redirect()->route('password.reset', ['token' => $token]);
    }

    /**
     * Show the password reset form.
     */
    public function showResetForm(Request $request, $token)
    {
        $storedToken = Session::get('reset_token');
        
        if (!$storedToken || $storedToken !== $token) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Invalid reset token.']);
        }
        
        return view('auth.passwords.reset', ['token' => $token]);
    }

    /**
     * Reset the password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $token = Session::get('reset_token');
        $email = Session::get('reset_email');
        
        if (!$token || !$email || $request->token !== $token) {
            return back()->withErrors(['token' => 'Invalid reset token.']);
        }

        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Clear session
        Session::forget(['reset_email', 'reset_code', 'reset_code_expires', 'reset_token']);

        return redirect()->route('login')
            ->with('success', 'Password has been reset successfully. Please login with your new password.');
    }
}
