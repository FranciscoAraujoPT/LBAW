@extends('layouts.app')

@section('content')
<div class="auth-container">
    <form method="POST" action="{{ route('password.email') }}">
        <h1 class="auth-title">Recover your password</h1>

        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>

        @error('email')
        <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit">Send Reset Link</button>

        @if (session('status'))
        <p class="success">{{ session('status') }}</p>
        @endif
    </form>
</div>
@endsection
