<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // 🔹 Show all users
   public function index()
{
    if (!session()->has('admin')) {
        return redirect('/admin/admin-login');
    }

    $users = \App\Models\User::all();

    return view('admin.admin-user', compact('users')); // ✅ UPDATED
}

    // 🔹 Show edit form
    public function edit($id)
{
    if (!session()->has('admin')) {
        return redirect('/admin/admin-login');
    }

    $user = \App\Models\User::findOrFail($id);

    return view('admin.admin-user-edit', compact('user')); // ✅ important
}

    // 🔹 Update user
    public function update(Request $request, $id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect('/admin/users')->with('success', 'User updated');
    }

    // 🔹 Delete user
    public function destroy($id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        User::findOrFail($id)->delete();

        return redirect('/admin/users')->with('success', 'User deleted');
    }
}