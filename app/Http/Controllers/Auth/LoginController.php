<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Validate input fields
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            return $user->role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/user/dashboard');
        }

        // If login fails, return with error
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

     // Log the user out and redirect to login page
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
