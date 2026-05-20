@extends('layouts.app')
@section('title', 'Verify OTP')

@section('content')
<div class="auth-container">
    <div class="glass-panel auth-card">
        <h2>Verify Email</h2>
        <p class="auth-subtitle">We sent a 6-digit code to your email. Please enter it below.</p>

        @if(session()->has('registration_data.otp'))
            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.95rem;">
                <i class="fa-solid fa-circle-check" style="margin-right: 5px;"></i> Development Mode: Your OTP is <strong style="font-size: 1.1rem; letter-spacing: 1px;">{{ session('registration_data.otp') }}</strong>
            </div>
        @endif

        <form method="POST" action="{{ route('register.verify') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="otp" style="text-align: center;">One-Time Password</label>
                <input type="text" id="otp" name="otp" required autofocus maxlength="6" pattern="\d{6}" placeholder="------" style="text-align: center; font-size: 2rem; letter-spacing: 0.5rem; padding: 1rem;">
                @error('otp')
                    <span class="error-msg" style="text-align: center;">{{ $message }}</span>
                @enderror
                @error('email')
                    <span class="error-msg" style="text-align: center;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Verify & Complete</button>
        </form>

        <div class="auth-links">
            <p>Check your email (or logs if testing locally). <a href="{{ route('register') }}">Start over</a></p>
        </div>
    </div>
</div>

<style>
/* Reusing the auth styles */
.auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 150px);
}
.auth-card {
    padding: 3rem;
    width: 100%;
    max-width: 450px;
    text-align: center;
}
.auth-card h2 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}
.auth-subtitle {
    color: var(--text-muted);
    margin-bottom: 2rem;
}
.auth-form {
    text-align: left;
}
.form-group {
    margin-bottom: 1.5rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.form-group input[type="text"] {
    width: 100%;
    border-radius: 8px;
    border: 1px solid var(--glass-border);
    background: rgba(0, 0, 0, 0.2);
    color: var(--text-color);
    font-family: var(--font-mono);
    transition: var(--transition-smooth);
}
[data-theme="light"] .form-group input {
    background: rgba(255, 255, 255, 0.5);
}
.form-group input:focus {
    outline: none;
    border-color: var(--accent-primary);
    box-shadow: 0 0 0 3px var(--accent-glow);
}
.error-msg {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
}
.auth-links {
    margin-top: 1.5rem;
    font-size: 0.95rem;
}
.auth-links a {
    color: var(--accent-primary);
    text-decoration: none;
}
.auth-links a:hover {
    text-decoration: underline;
}
</style>
@endsection
