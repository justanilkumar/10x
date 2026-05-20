@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="auth-container">
    <div class="glass-panel auth-card">
        <h2>Join Us</h2>
        <p class="auth-subtitle">Create an account to start learning.</p>

        <form method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Register</button>
        </form>

        <div class="auth-links">
            <p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>
</div>

<style>
/* Reusing the same auth styles from login, ideally this should go into custom.css, but placing here for portability */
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
.form-group input[type="email"],
.form-group input[type="password"],
.form-group input[type="text"] {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    border: 1px solid var(--glass-border);
    background: rgba(0, 0, 0, 0.2);
    color: var(--text-color);
    font-family: var(--font-main);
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
