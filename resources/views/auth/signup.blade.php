@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/LogoKPM.png') }}" alt="Logo" class="logo">
            <h2>Create an Account</h2>
        </div>

        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('signup') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <div class="form-group">
                <label for="role">Register As</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn-red full-width center-button">Sign Up</button>
        </form>

        <p class="signup-text">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </div>
</div>
@endsection
