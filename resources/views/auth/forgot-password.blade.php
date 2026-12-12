@extends('layouts.auth')

@section('title', 'Forgot Password — Admin · khayrul.dev')

@section('content')
  <div class="auth-head">
    <span class="auth-icon"><i class="fa-solid fa-key"></i></span>
    <h1>Reset password</h1>
    <p>Enter your admin email address and we will send you a password reset link.</p>
  </div>

  @if (session('status'))
    <div class="alert alert-success small mb-3" role="alert">
      {{ session('status') }}
    </div>
  @endif

  <form class="auth-form" method="POST" action="{{ route('password.email') }}" novalidate>
    @csrf

    <div class="mb-4">
      <label class="form-label" for="email">Email address</label>
      <div class="input-ico">
        <i class="fa-regular fa-envelope"></i>
        <input
          type="email"
          class="form-control @error('email') is-invalid @enderror"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="hello@khayrul.dev"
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

    <button type="submit" class="btn btn-accent w-100 btn-lg-c mb-3">
      <span class="btn-text">Email Reset Link</span><i class="fa-regular fa-paper-plane ms-2"></i>
    </button>

    <div class="text-center">
      <a href="{{ route('login') }}" class="link-s small"><i class="fa-solid fa-arrow-left me-1"></i>Back to Sign In</a>
    </div>
  </form>
@endsection
