@extends('layouts.auth')

@section('title', 'Set New Password — Admin · khayrul.dev')

@section('content')
  <div class="auth-head">
    <span class="auth-icon"><i class="fa-solid fa-shield-halved"></i></span>
    <h1>Choose a new password</h1>
    <p>Update your administrator password to regain access.</p>
  </div>

  <form class="auth-form" method="POST" action="{{ route('password.store') }}" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
      <label class="form-label" for="email">Email address</label>
      <div class="input-ico">
        <i class="fa-regular fa-envelope"></i>
        <input
          type="email"
          class="form-control @error('email') is-invalid @enderror"
          id="email"
          name="email"
          value="{{ old('email', $request->email) }}"
          autocomplete="username"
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
      <label class="form-label" for="password">New password</label>
      <div class="input-ico">
        <i class="fa-solid fa-lock"></i>
        <input
          type="password"
          class="form-control @error('password') is-invalid @enderror"
          id="password"
          name="password"
          placeholder="At least 8 characters"
          autocomplete="new-password"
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

    <div class="mb-4">
      <label class="form-label" for="password_confirmation">Confirm password</label>
      <div class="input-ico">
        <i class="fa-solid fa-lock"></i>
        <input
          type="password"
          class="form-control @error('password_confirmation') is-invalid @enderror"
          id="password_confirmation"
          name="password_confirmation"
          placeholder="Repeat your password"
          autocomplete="new-password"
          required
        >
        <button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
      </div>
      <div class="invalid-msg @error('password_confirmation') show @enderror">
        @error('password_confirmation')
          <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
        @enderror
      </div>
    </div>

    <button type="submit" class="btn btn-accent w-100 btn-lg-c">
      <span class="btn-text">Reset Password</span><i class="fa-solid fa-check ms-2"></i>
    </button>
  </form>
@endsection
