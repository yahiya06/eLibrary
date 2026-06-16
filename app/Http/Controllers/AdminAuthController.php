<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
   
    public function showRegister()
    {
        return view('admin.admin-register');
    }

    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6|confirmed'
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/admin/admin-login')->with('success', 'Admin registered successfully');
    }

 
    public function showLogin()
    {
        return view('admin.admin-login');
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            // Store admin session
            session(['admin' => $admin]);

            return redirect('/admin/admin-home');
        }

        return back()->with('error', 'Invalid credentials');
    }

    
    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/admin-login');
    }
}