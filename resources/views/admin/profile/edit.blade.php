@extends('layouts.admin')

@section('title', 'Profile — Admin · khayrul.dev')
@section('page_title', 'Profile')

@section('content')
@php
  $avatar = ($settings['profile_photo'] ?? '') ?: 'assets/frontend/img/profile.svg';
  $cvPath = $settings['cv_path'] ?? '';
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Profile</div>
      <h1>Admin Profile</h1>
      <p>Manage your login account, password, and shortcut to public portfolio bio.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.settings.index') }}#profile" class="btn btn-ghost"><i class="fa-solid fa-sliders me-2"></i>Public Bio &amp; CV</a>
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
        <div class="card-head"><div><h5>Account Information</h5><small>Administrator name and sign-in email</small></div></div>
        <div class="d-flex align-items-center gap-3 p-3 mb-3 rounded-3" style="background:var(--card-2);border:1px solid var(--border)">
          <img src="{{ asset($avatar) }}" alt="{{ $user->name }}" class="rounded-circle" style="width:56px;height:56px;object-fit:cover;">
          <div class="min-w-0">
            <b class="d-block text-truncate">{{ $settings['owner_name'] ?? $user->name }}</b>
            <small class="text-muted-c d-block text-truncate">{{ $settings['role_title'] ?? 'Administrator' }}</small>
            @if ($cvPath)
              <span class="mono small text-accent"><i class="fa-regular fa-file-pdf me-1"></i>CV uploaded</span>
            @endif
          </div>
        </div>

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
