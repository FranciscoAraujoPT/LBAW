@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
@endpush


@section('content')
  <div class="auth-container">
    <form method="POST" action="{{ route('register') }}">
      <h1 class="auth-title">Register here!</h1>
      @csrf

      <label for="username">Username</label>
      <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
        autocomplete="username">
      @error('username')
        <span id="username-error" class="error" role="alert">{{ $message }}</span>
      @enderror

      <label for="email">E-Mail Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
        inputmode="email">
      @error('email')
        <span id="email-error" class="error" role="alert">{{ $message }}</span>
      @enderror

      <label for="nationality">Nationality</label>
      <input id="nationality" type="text" name="nationality" value="{{ old('nationality') }}" required
        autocomplete="nationality" inputmode="nationality">
      @error('nationality')
        <span id="nationality-error" class="error" role="alert">{{ $message }}</span>
      @enderror



      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autocomplete="new-password">
      @error('password')
        <span id="password-error" class="error" role="alert">{{ $message }}</span>
      @enderror

      <label for="password_confirm">Confirm Password</label>
      <input id="password_confirm" type="password" name="password_confirmation" required autocomplete="new-password">

      <div class="buttons-row">
        <button type="submit">Register</button>
        <a class="button button-outline" href="{{ route('login') }}">Login</a>
      </div>
    </form>
  </div>
@endsection