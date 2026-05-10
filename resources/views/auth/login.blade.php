@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/LogoKPM.png') }}" alt="Logo" class="logo"">
            <h2>Login to Wall of Fame</h2>
        </div>

        <!--Display error message if login fails -->
        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" required autofocus>
                @error('email')
                    <small class="input-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                </div>
                @error('password')
                    <small class="input-error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn-red full-width center-button">Login</button>
        </form>

        <p class="signup-text">Don't have an account? <a href="{{ url('/signup') }}">Sign up here</a></p>
    </div>
</div>

<script>
    // Show/hide password script
    function togglePassword() {
        const pw = document.getElementById('password');
        pw.type = pw.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
