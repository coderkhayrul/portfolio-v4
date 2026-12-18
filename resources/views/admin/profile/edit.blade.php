@extends('layouts.admin')

@section('title', 'Profile — Admin · khayrul.dev')
@section('page_title', 'Profile')

@section('content')
@php
  $avatar = $user->avatar ?: (($settings['profile_photo'] ?? '') ?: 'assets/frontend/img/profile.svg');
  $cvPath = $settings['cv_path'] ?? '';
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Profile</div>
      <h1>Admin Profile</h1>
      <p>Manage your login account, avatar, password, and shortcut to public portfolio bio.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('admin.settings.index') }}#profile" class="btn btn-ghost"><i class="fa-solid fa-sliders me-2"></i>Public Bio &amp; CV</a>
    </div>
  </div>

  @if (session('success') || session('status') === 'profile-updated' || session('status') === 'password-updated')
    <div class="alert alert-success small mb-4" role="alert">
      {{ session('success') ?? 'Account details saved successfully.' }}
    </div>
  @endif

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="a-card h-100">
        <div class="card-head"><div><h5>Account Information</h5><small>Administrator name, title, avatar and sign-in email</small></div></div>

        <form
          id="adminProfileForm"
          method="POST"
          action="{{ route('profile.update') }}"
          data-action="{{ route('profile.update') }}"
          data-method="PATCH"
          enctype="multipart/form-data"
          class="admin-form js-api-form"
          novalidate
        >
          @csrf
          @method('patch')

          <div class="d-flex align-items-center gap-3 p-3 mb-3 rounded-3" style="background:var(--card-2);border:1px solid var(--border)">
            <img src="{{ asset($avatar) }}" alt="{{ $user->name }}" id="profAvatarPreview" class="rounded-circle up-preview js-admin-avatar" style="width:60px;height:60px;object-fit:cover;">
            <div class="min-w-0 flex-grow-1">
              <b class="d-block text-truncate js-admin-name">{{ $user->name }}</b>
              <small class="text-muted-c d-block text-truncate js-admin-title">{{ $user->job_title ?: 'Administrator' }}</small>
              @if ($cvPath)
                <span class="mono small text-accent"><i class="fa-regular fa-file-pdf me-1"></i>CV uploaded</span>
              @endif
            </div>
            <label class="btn btn-ghost btn-sm mb-0">
              <i class="fa-solid fa-camera me-1"></i>Photo
              <input type="file" name="avatar" accept="image/*" class="js-preview" hidden>
            </label>
          </div>
          <div class="invalid-feedback d-block mb-2" data-error-for="avatar"></div>

          <div class="mb-3">
            <label class="form-label" for="profName">Full Name *</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="profName" name="name" value="{{ old('name', $user->name) }}" required>
            <div class="invalid-feedback">@error('name'){{ $message }}@enderror</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="profTitle">Job Title</label>
            <input type="text" class="form-control @error('job_title') is-invalid @enderror" id="profTitle" name="job_title" value="{{ old('job_title', $user->job_title ?: 'Administrator') }}">
            <div class="invalid-feedback">@error('job_title'){{ $message }}@enderror</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="profEmail">Email Address *</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="profEmail" name="email" value="{{ old('email', $user->email) }}" required>
            <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
          </div>
          <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Profile</button>
        </form>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="a-card h-100">
        <div class="card-head"><div><h5>Change Password</h5><small>Use a strong password to keep admin access secure</small></div></div>
        <form
          id="adminPasswordForm"
          method="POST"
          action="{{ route('password.update') }}"
          data-action="{{ route('password.update') }}"
          data-method="PUT"
          data-reset="true"
          class="admin-form js-api-form"
          novalidate
        >
          @csrf
          @method('put')
          <div class="mb-3">
            <label class="form-label" for="currPw">Current Password *</label>
            <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="currPw" name="current_password" autocomplete="current-password" required>
            <div class="invalid-feedback">@error('current_password', 'updatePassword'){{ $message }}@enderror</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="newPw">New Password *</label>
            <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="newPw" name="password" autocomplete="new-password" required>
            <div class="invalid-feedback">@error('password', 'updatePassword'){{ $message }}@enderror</div>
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
