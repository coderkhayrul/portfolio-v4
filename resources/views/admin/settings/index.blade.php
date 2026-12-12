@extends('layouts.admin')

@section('title', 'Settings — Admin · khayrul.dev')
@section('page_title', 'Settings')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Settings</div>
      <h1>Site Settings</h1>
      <p>Update portfolio identity, contact info, social links, theme defaults, and stats.</p>
    </div>
  </div>

  <form class="admin-form js-api-form" data-action="{{ route('api.v1.admin.settings.update') }}" data-method="PUT" novalidate>
    <div class="row g-4">
      @foreach ($settings as $group => $items)
        <div class="col-lg-6">
          <div class="a-card h-100">
            <div class="card-head">
              <div>
                <h5 class="text-capitalize">{{ $group }}</h5>
                <small>{{ $items->count() }} configuration keys</small>
              </div>
            </div>
            <div class="row g-3">
              @foreach ($items as $item)
                <div class="col-12">
                  <label class="form-label mono small" for="set_{{ $item->key }}">{{ $item->key }}</label>
                  @if ($item->type === 'text')
                    <textarea class="form-control" id="set_{{ $item->key }}" name="settings[{{ $item->key }}]" rows="2">{{ $item->value }}</textarea>
                  @else
                    <input type="text" class="form-control" id="set_{{ $item->key }}" name="settings[{{ $item->key }}]" value="{{ $item->value }}">
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4">
      <button type="submit" class="btn btn-accent"><i class="fa-solid fa-floppy-disk me-2"></i>Save All Settings</button>
    </div>
  </form>
@endsection
