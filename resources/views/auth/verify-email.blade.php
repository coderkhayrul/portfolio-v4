@extends('layouts.auth')

@section('title', 'Verify Email — Admin · khayrul.dev')

@section('content')
  <div class="auth-head">
    <span class="auth-icon"><i class="fa-regular fa-envelope-open"></i></span>
    <h1>Verify your email</h1>
    <p>Check your inbox and click the verification link before continuing.</p>
  </div>

  @if (session('status') === 'verification-link-sent')
    <div class="alert alert-success small mb-3" role="alert">
      A new verification link has been sent to your email address.
    </div>
  @endif

  <div class="d-flex flex-column gap-3">
    <form class="auth-form" method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="btn btn-accent w-100 btn-lg-c">
        <span class="btn-text">Resend Verification Email</span><i class="fa-regular fa-paper-plane ms-2"></i>
      </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="text-center">
      @csrf
      <button type="submit" class="btn btn-ghost btn-sm">
        <i class="fa-solid fa-right-from-bracket me-2"></i>Log Out
      </button>
    </form>
  </div>
@endsection
