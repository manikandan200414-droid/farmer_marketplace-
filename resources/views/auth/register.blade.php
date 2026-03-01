@extends('layouts.guest')

@section('content')
<div class="auth-header">
    <h2 class="auth-title">Join the Marketplace</h2>
    <p class="auth-subtitle">Start your journey with our fresh organic community.</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="form-group">
        <label for="name" class="form-label">Full Name</label>
        <div class="input-group">
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe">
            <i class="fa-solid fa-user"></i>
        </div>
        @error('name')
            <div class="error-msg">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="name@example.com">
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
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
            <i class="fa-solid fa-lock"></i>
        </div>
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <div class="input-group">
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            <i class="fa-solid fa-shield-check"></i>
        </div>
    </div>

    <button type="submit" class="btn-primary">
        Register Account
    </button>
</form>

<div class="auth-footer">
    Already have an account? <a href="{{ route('login') }}">Sign in instead</a>
</div>
@endsection
