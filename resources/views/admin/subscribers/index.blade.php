@extends('layouts.admin')

@section('title', 'Subscribers — Admin · khayrul.dev')
@section('page_title', 'Subscribers')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Subscribers</div>
      <h1>Newsletter Subscribers</h1>
      <p>Manage active newsletter email addresses.</p>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Email</th><th>Status</th><th>Subscribed</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($subscribers as $subscriber)
            <tr>
              <td class="mono" style="color:var(--text)">{{ $subscriber->email }}</td>
              <td><span class="badge-s {{ $subscriber->is_active ? 'ok' : 'muted' }}">{{ $subscriber->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td class="text-nowrap small">{{ $subscriber->created_at?->format('M d, Y') }}</td>
              <td class="text-end">
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.subscribers.destroy', $subscriber) }}" data-name="{{ $subscriber->email }}" title="Remove">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">No subscribers yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($subscribers->hasPages())
      <div class="mt-3">{{ $subscribers->links() }}</div>
    @endif
  </div>
@endsection
