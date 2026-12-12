@extends('layouts.admin')

@section('title', 'Edit Service — Admin · khayrul.dev')
@section('page_title', 'Edit Service')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.services.index') }}">Services</a><span>/</span>Edit</div>
          <h1>Edit: {{ $service->title }}</h1>
          <p>Last updated {{ $service->updated_at?->format('M d, Y') }} &middot; <a href="{{ route('services') }}#{{ $service->slug }}" target="_blank" rel="noopener" class="link-s">View on website <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></a></p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.services.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
          <button type="submit" form="serviceForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Update Service</button>
        </div>
      </div>

      @include('admin.services._form', ['service' => $service])
@endsection
