
@extends('layouts.auth')

@section('title', 'Sign In')

@section('form')

<div class="form-brand">
    <div class="form-brand-icon">
        <i class="fas fa-car"></i>
    </div>
    <div>
        <strong>SmartGate</strong>
    </div>
</div>

<h1 class="form-heading">Welcome back</h1>
<p class="form-subtitle">Sign in to access your SmartGate system.</p>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login.post') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="email">Email address</label>

        <div class="input-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input @error('email') is-error @enderror"
                placeholder="Enter your email address"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        @error('email')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>

        <div class="input-wrap">
            <i class="fas fa-lock input-icon"></i>

            <input
                type="password"
                id="password"
                name="password"
                class="form-input"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >

            <button
                type="button"
                class="toggle-btn"
                onclick="togglePassword()"
                aria-label="Show or hide password"
            >
                <i class="fas fa-eye" id="password-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-row">
        <a href="{{ route('password.request') }}" class="link">
            Forgot password?
        </a>
    </div>

    <button type="submit" class="btn btn-primary" id="login-button">
        <span id="button-text">Sign In</span>
        <span class="spinner"></span>
    </button>
</form>

@endsection

@push('scripts')
<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eye = document.getElementById('password-eye');

        if (password.type === 'password') {
            password.type = 'text';
            eye.classList.remove('fa-eye');
            eye.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            eye.classList.remove('fa-eye-slash');
            eye.classList.add('fa-eye');
        }
    }

    document.querySelector('form').addEventListener('submit', function () {
        const button = document.getElementById('login-button');
        button.classList.add('loading');
        button.disabled = true;
        document.getElementById('button-text').textContent = 'Signing in...';
    });
</script>
@endpush
