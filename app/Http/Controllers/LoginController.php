<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Register;
use App\Models\AuditLog;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // If user is already logged in, redirect to their dashboard
        if (Auth::check()) {
            return redirect()->route('user.dashboard', ['userId' => Auth::id()]);
        }
        // Use your existing login view
        return view('invent.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to login using the Register model
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Ensure role is set
            if (empty($user->role) || !in_array($user->role, ['admin', 'manager', 'supplier', 'user'])) {
                $user->role = 'user';
                $user->save();
            }

            // Store user info in session
            session([
                'role' => $user->role,
                'user_id' => $user->id,
                'username' => $user->username,
                'user_email' => $user->email
            ]);

            AuditLog::create([
                'register_id' => $user->id,
                'action' => 'User logged in',
                'ip_address' => $request->ip(),
            ]);

            // Redirect to dashboard
            return redirect()->route('user.dashboard', ['userId' => $user->id])
                ->with('success', 'Welcome ' . ucfirst($user->role) . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        AuditLog::create([
            'register_id' => $user ? $user->id : null,
            'action' => 'User logged out',
            'ip_address' => $request->ip(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('invent.login')->with('success', 'Logged out successfully!');
    }
}