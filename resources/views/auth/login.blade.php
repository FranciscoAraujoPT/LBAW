@extends('layouts.app')

@push('styles')
<!-- <link rel="stylesheet" href="{{ asset('css/milligram.css') }}"> -->
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush


@section('content')
<div class="auth-container">
    <form method="POST" action="{{ route('login') }}">
        <h1 class="auth-title">Login to your TogetherWeCan account!</h1>
    
        @csrf
    
        <label for="email">E-mail</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
            autofocus
            inputmode="email"
            autocomplete="email"
        >
        @error('email')
            <span id="email-error" class="error" role="alert">
                {{ $message }}
            </span>
        @enderror
    
        <label for="password" >Password</label>
        <input
            id="password"
            name="password"
            type="password"
            required
            autocomplete="current-password"
        >
        @error('password')
            <span id="password-error" class="error" role="alert">
                {{ $message }}
            </span>
        @enderror
    
        <div class="remember-forgot-row">
            <label class="remember-me">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>

            <a href="{{ route('password.request') }}" class="forgot-link">Forgot your password?</a>
        </div>

        <div class="buttons-row">
            <button type="submit">Login</button>
            <a class="button button-outline" href="{{ route('register') }}">Register</a>
        </div>
    
        @if (session('status'))
            <p class="success" role="status">{{ session('status') }}</p>
        @endif
    </form>
</div>
@endsection

