<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🔹 Show Register Page
    public function showRegister()
    {
        // Prevent access if already logged in
        if (session()->has('user')) {
            return redirect('/');
        }

        return view('register');
    }

    // 🔹 Register User
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login')->with('success', 'Registered successfully');
    }

    // 🔹 Show Login Page
    public function showLogin()
    {
        // Prevent access if already logged in
        if (session()->has('user')) {
            return redirect('/');
        }

        return view('login');
    }

    // 🔹 Login User
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            // ✅ Store session
           session([
    'user' => [

        'id' => $user->id,

        'name' => $user->name,

        'email' => $user->email

    ]
]);

            return redirect('/'); // homepage
        }

        return back()->with('error', 'Invalid credentials');
    }

    // 🔹 Logout User
    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}