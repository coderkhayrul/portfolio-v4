@extends('layouts.admin')

@section('title', 'Add Service — Admin · khayrul.dev')
@section('page_title', 'Add Service')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span><a href="{{ route('admin.services.index') }}">Services</a><span>/</span>Create</div>
          <h1>Add new service</h1>
          <p>Create a service offering with pricing, deliverables and icon.</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.services.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left me-2"></i>Back</a>
          <button type="submit" form="serviceForm" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save Service</button>
        </div>
      </div>

      @include('admin.services._form')
@endsection
