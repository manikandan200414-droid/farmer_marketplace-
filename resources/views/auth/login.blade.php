@extends('layouts.guest')

@section('content')
<div class="auth-header">
    <h2 class="auth-title">Welcome Back</h2>
    <p class="auth-subtitle">Sign in to manage your premium marketplace.</p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@example.com">
            <i class="fa-solid fa-envelope"></i>
        </div>
        @error('email')
            <div class="error-msg">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            <i class="fa-solid fa-lock"></i>
        </div>
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
        <input id="remember_me" type="checkbox" name="remember" style="width: 18px; height: 18px; cursor: pointer; accent-color: #00b4db;">
        <label for="remember_me" style="font-size: 0.9rem; color: var(--text-muted); cursor: pointer;">Remember this session</label>
        <a href="#" style="margin-left: auto; font-size: 0.85rem; color: #00b4db; text-decoration: none; font-weight: 600;">Forgot password?</a>
    </div>

    <button type="submit" class="btn-primary">
        Sign Into Dashboard
    </button>
</form>

<div class="auth-footer">
    Don't have an account? <a href="{{ route('register') }}">Create an account</a>
</div>
@endsection
