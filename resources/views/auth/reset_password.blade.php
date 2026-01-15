@extends('layouts.app')

@section('content')
<div class="auth-container">
    <form method="POST" action="{{ route('password.update') }}">
        <h1 class="auth-title">Set a New Password</h1>

        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>
        <input name="email" type="email" value="{{ old('email', request('email')) }}" required>

        <label>New Password</label>
        <input name="password" type="password" required>

        <label>Confirm Password</label>
        <input name="password_confirmation" type="password" required>

        @error('email')
        <span class="error">{{ $message }}</span>
        @enderror
        @error('password')
        <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit">Reset Password</button>
    </form>
</div>
@endsection
