@extends('layouts.admin')

@section('title', 'Digital Products — Admin · khayrul.dev')
@section('page_title', 'Digital Products')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Digital Products</div>
      <h1>Digital Products</h1>
      <p>Manage scripts, starter kits, and UI templates showcased in the shop.</p>
    </div>
    <div class="head-actions">
      <button type="button" class="btn btn-accent js-open-create-modal" data-modal="#productModal" data-action="{{ route('api.v1.admin.products.store') }}" data-title="Add Digital Product">
        <i class="fa-solid fa-plus me-2"></i>Add Product
      </button>
    </div>
  </div>

  <div class="a-card">
    <div class="table-responsive">
      <table class="table a-table">
        <thead><tr><th>Product</th><th>Price</th><th>Badge</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse ($products as $product)
            <tr>
              <td>
                <div class="post-cell">
                  <img src="{{ asset($product->thumbnail ?: 'assets/frontend/img/products/laravel-admin-starter.svg') }}" alt="{{ $product->title }}" loading="lazy">
                  <div>
                    <b style="color:var(--text)">{{ $product->title }}</b>
                    <small>{{ Str::limit($product->short_desc, 60) }}</small>
                  </div>
                </div>
              </td>
              <td class="mono">{{ $product->price !== null ? '$' . number_format((float) $product->price, 2) : '$—' }}</td>
              <td><span class="tag-s">{{ $product->badge_text ?? '—' }}</span></td>
              <td><span class="badge-s {{ $product->status === 'published' ? 'ok' : ($product->status === 'coming_soon' ? 'warn' : 'muted') }}">{{ str_replace('_', ' ', ucfirst($product->status)) }}</span></td>
              <td class="text-end text-nowrap">
                <button type="button" class="act-btn js-open-edit-modal" data-modal="#productModal" data-action="{{ route('api.v1.admin.products.update', $product) }}" data-method="PUT" data-title="Edit Product" data-record='@json($product)' title="Edit">
                  <i class="fa-regular fa-pen-to-square"></i>
                </button>
                <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.products.destroy', $product) }}" data-name="{{ $product->title }}" title="Delete">
                  <i class="fa-regular fa-trash-can"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No products found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Digital Product</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="prTitle">Title *</label><input type="text" class="form-control" id="prTitle" name="title" required></div>
              <div class="col-md-6"><label class="form-label" for="prBadge">Badge Text</label><input type="text" class="form-control" id="prBadge" name="badge_text" placeholder="COMING SOON"></div>
              <div class="col-md-4"><label class="form-label" for="prPrice">Price (USD)</label><input type="number" step="0.01" class="form-control" id="prPrice" name="price"></div>
              <div class="col-md-4"><label class="form-label" for="prOldPrice">Old Price</label><input type="number" step="0.01" class="form-control" id="prOldPrice" name="old_price"></div>
              <div class="col-md-4">
                <label class="form-label" for="prStatus">Status *</label>
                <select class="form-select" id="prStatus" name="status" required>
                  <option value="coming_soon">Coming Soon</option>
                  <option value="published">Published</option>
                  <option value="draft">Draft</option>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label" for="prThumb">Thumbnail Path</label><input type="text" class="form-control" id="prThumb" name="thumbnail"></div>
              <div class="col-md-6"><label class="form-label" for="prDemo">Demo URL</label><input type="url" class="form-control" id="prDemo" name="demo_url"></div>
              <div class="col-12"><label class="form-label" for="prDesc">Short Description *</label><textarea class="form-control" id="prDesc" name="short_desc" rows="2" required></textarea></div>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Product</button></div>
        </form>
      </div>
    </div>
  </div>
@endsection
