@extends('layouts.auth')

@section('title', 'Confirm Password — Admin · khayrul.dev')

@section('content')
  <div class="auth-head">
    <span class="auth-icon"><i class="fa-solid fa-lock"></i></span>
    <h1>Confirm password</h1>
    <p>This is a secure area. Please confirm your password before continuing.</p>
  </div>

  <form class="auth-form" method="POST" action="{{ route('password.confirm') }}" novalidate>
    @csrf

    <div class="mb-4">
      <label class="form-label" for="password">Password</label>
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
          autofocus
        >
        <button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
      </div>
      <div class="invalid-msg @error('password') show @enderror">
        @error('password')
          <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
        @enderror
      </div>
    </div>

    <button type="submit" class="btn btn-accent w-100 btn-lg-c">
      <span class="btn-text">Confirm</span><i class="fa-solid fa-arrow-right ms-2"></i>
    </button>
  </form>
@endsection
