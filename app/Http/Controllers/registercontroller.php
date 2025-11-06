<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;
use App\Models\AuditLog;

class RegisterController extends Controller
{
    public function create()
    {
        // Use your existing register view
        return view('invent.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:registers,email',
            'password' => 'required|confirmed|min:8',
            'role' => 'required|in:admin,manager,supplier,user',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);

        $userData = [
            'username' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'company' => $validated['company'],
            'address' => $validated['address']
        ];

        // if ($validated['role'] === 'supplier') {
        //     $userData['phone'] = $validated['phone'];
        //     $userData['company'] = $validated['company'];
        //     $userData['address'] = $validated['address'];
        // }

        $user = Register::create($userData);

        AuditLog::create([
            'register_id' => $user->id,
            'action' => 'User registered',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('invent.login')
            ->with('success', 'Registration successful! Please login.')
            ->with('registered_role', $user->role);
    }
}