<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SignupController extends Controller
{
    public function showForm()
    {
        return view('auth.signup');
    }

    public function signup(Request $request)
    {
        // Validate the registration form inputs
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role'     => 'required|in:user,admin',
        ]);

        // Create a new user record
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

       Auth()->login($user);

       // Redirect based on the user role
        return $user->role === 'admin'
        ? redirect('/admin/dashboard')
        : redirect('/user/dashboard');
    }
}
