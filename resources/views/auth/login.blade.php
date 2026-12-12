@extends('layouts.auth')

@section('title', 'Sign In — Admin · khayrul.dev')

@section('content')
  <div class="auth-head">
    <span class="auth-icon"><i class="fa-solid fa-right-to-bracket"></i></span>
    <h1>Welcome back <span class="wave">&#128075;</span></h1>
    <p>Sign in to manage your portfolio.</p>
  </div>

  @if (session('status'))
    <div class="alert alert-success small mb-3" role="alert">
      {{ session('status') }}
    </div>
  @endif

  <form id="loginForm" class="auth-form" method="POST" action="{{ route('login') }}" novalidate>
    @csrf

    <div class="mb-3">
      <label class="form-label" for="email">Email address</label>
      <div class="input-ico">
        <i class="fa-regular fa-envelope"></i>
        <input
          type="email"
          class="form-control @error('email') is-invalid @enderror"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="you@example.com"
          autocomplete="email"
          required
          autofocus
        >
      </div>
      <div class="invalid-msg @error('email') show @enderror">
        @error('email')
          <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
        @enderror
      </div>
    </div>

    <div class="mb-3">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label" for="password">Password</label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="link-s small">Forgot password?</a>
        @endif
      </div>
      <div class="input-ico">
        <i class="fa-solid fa-lock"></i>
        <input
          type="password"
          class="form-control @error('password') is-invalid @enderror"
          id="password"
          name="password"
          placeholder="Enter your password"
          autocomplete="current-password"
          required
        >
        <button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
      </div>
      <div class="invalid-msg @error('password') show @enderror">
        @error('password')
          <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
        @enderror
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <label class="check-c" for="remember_me">
        <input id="remember_me" type="checkbox" name="remember" {{ old('remember', true) ? 'checked' : '' }}>
        <span></span>Remember me
      </label>
      <span class="caps-warn" hidden><i class="fa-solid fa-triangle-exclamation me-1"></i>Caps Lock is on</span>
    </div>

    <button type="submit" class="btn btn-accent w-100 btn-lg-c">
      <span class="btn-text">Sign In</span><i class="fa-solid fa-arrow-right ms-2"></i>
    </button>
  </form>
@endsection
