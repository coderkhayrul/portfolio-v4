@extends('layouts.admin')

@section('title', 'Profile — Admin · khayrul.dev')
@section('page_title', 'Profile')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Profile</div>
      <h1>Admin Profile</h1>
      <p>Update your administrator name, login email, and password.</p>
    </div>
  </div>

  @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
    <div class="alert alert-success small mb-4" role="alert">
      Account details saved successfully.
    </div>
  @endif

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="a-card h-100">
        <div class="card-head"><div><h5>Account Information</h5><small>Update your name and email address</small></div></div>
        <form method="POST" action="{{ route('profile.update') }}" class="admin-form">
          @csrf
          @method('patch')
          <div class="mb-3">
            <label class="form-label" for="profName">Full Name *</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="profName" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="profEmail">Email Address *</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="profEmail" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Profile</button>
        </form>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="a-card h-100">
        <div class="card-head"><div><h5>Change Password</h5><small>Use a strong password to keep admin access secure</small></div></div>
        <form method="POST" action="{{ route('password.update') }}" class="admin-form">
          @csrf
          @method('put')
          <div class="mb-3">
            <label class="form-label" for="currPw">Current Password *</label>
            <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="currPw" name="current_password" autocomplete="current-password" required>
            @error('current_password', 'updatePassword')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="newPw">New Password *</label>
            <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="newPw" name="password" autocomplete="new-password" required>
            @error('password', 'updatePassword')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="confPw">Confirm Password *</label>
            <input type="password" class="form-control" id="confPw" name="password_confirmation" autocomplete="new-password" required>
          </div>
          <button type="submit" class="btn btn-accent"><i class="fa-solid fa-key me-2"></i>Update Password</button>
        </form>
      </div>
    </div>
  </div>
@endsection
