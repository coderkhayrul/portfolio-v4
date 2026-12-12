@extends('layouts.admin')

@section('title', 'Digital Products — Admin · khayrul.dev')
@section('page_title', 'Digital Products')

@section('content')
@php
  $shopEnabled = ($settings['shop_enabled'] ?? '0') === '1';
  $currency = $settings['shop_currency'] ?? 'USD ($)';
  $downloadLimit = $settings['shop_download_limit'] ?? '5 times';
  $stripeOn = ($settings['shop_stripe_enabled'] ?? '1') !== '0';
  $paypalOn = ($settings['shop_paypal_enabled'] ?? '0') === '1';
  $bkashOn = ($settings['shop_bkash_enabled'] ?? '1') !== '0';

  $comingCount = $products->whereIn('status', ['coming_soon', 'coming'])->count();
  $totalSales = (int) $products->sum('sales_count');
  $totalRevenue = $products->sum(fn ($p) => (float) ($p->price ?? 0) * (int) ($p->sales_count ?? 0));

  $thumbPicks = [
    'assets/frontend/img/products/laravel-admin-starter.svg',
    'assets/frontend/img/products/ecommerce-script.svg',
    'assets/frontend/img/products/pos-inventory.svg',
    'assets/frontend/img/products/bootstrap-templates.svg',
  ];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Digital Products</div>
      <h1>Digital Products</h1>
      <p>Scripts, templates and starter kits you offer on your website.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('shop') }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview shop</a>
      <button type="button" class="btn btn-accent js-open-product-modal" data-action="{{ route('api.v1.admin.products.store') }}">
        <i class="fa-solid fa-plus me-2"></i>Add Product
      </button>
    </div>
  </div>

  <!-- Shop status banner -->
  <div class="shop-banner a-card mb-4 {{ $shopEnabled ? 'open' : '' }}">
    <span class="sb-ico"><i class="fa-solid fa-store"></i></span>
    <div class="flex-grow-1">
      <b>{{ $shopEnabled ? 'Shop is live for visitors' : 'Shop is in preview mode' }}</b>
      <small>Visitors see products as "Coming soon" while preview mode is active. Toggle when ready to sell directly.</small>
    </div>
    <label class="switch-row m-0 border-0 bg-transparent p-0">
      <span class="me-2 text-nowrap"><b id="shopState">{{ $shopEnabled ? 'Shop live' : 'Shop closed' }}</b></span>
      <span class="form-switch-c">
        <input type="checkbox" id="shopToggle" data-url="{{ route('api.v1.admin.settings.update') }}" {{ $shopEnabled ? 'checked' : '' }}>
        <span></span>
      </span>
    </label>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-box"></i></span><div><b>{{ $products->count() }}</b><small>Products</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></span><div><b>{{ $comingCount }}</b><small>Coming soon</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-cart-shopping"></i></span><div><b>{{ number_format($totalSales) }}</b><small>Sales</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-sack-dollar"></i></span><div><b>${{ number_format($totalRevenue) }}</b><small>Revenue</small></div></div></div>
  </div>

  <div class="row g-4">
    <div class="col-xl-8">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="seg" id="prodFilter">
          <button type="button" class="active" data-f="all">All</button>
          <button type="button" data-f="published">Published</button>
          <button type="button" data-f="coming_soon">Coming soon</button>
          <button type="button" data-f="draft">Draft</button>
        </div>
        <div class="search-sm">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="prodSearch" placeholder="Search products…" aria-label="Search products">
        </div>
      </div>

      <div class="row g-3" id="itemGrid" data-kind="product">
        @forelse ($products as $product)
          @php
            $thumb = $product->thumbnail ?: 'assets/frontend/img/products/laravel-admin-starter.svg';
            $isComing = in_array($product->status, ['coming_soon', 'coming'], true);
            $badgeCls = $product->status === 'published' ? 'ok' : ($isComing ? 'warn' : 'muted');
            $statusLabel = $isComing ? 'Coming soon' : ucfirst($product->status);
          @endphp
          <div class="col-sm-6 col-xxl-4 prod-col" data-status="{{ $product->status }}">
            <div class="a-card prod-card">
              <div class="prod-thumb">
                <img src="{{ asset($thumb) }}" alt="{{ $product->title }}" loading="lazy">
                <span class="badge-s {{ $badgeCls }} prod-status">{{ $product->badge_text ?: $statusLabel }}</span>
              </div>
              <div class="prod-body">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="lab">{{ $product->type ?? 'Starter kit' }}</span>
                  <span class="mono small text-muted-c">v{{ $product->version ?? '1.0.0' }}</span>
                </div>
                <h5>{{ $product->title }}</h5>
                <p>{{ $product->short_desc }}</p>
                <div class="prod-foot">
                  <span class="prod-price">
                    @if ($product->price !== null)
                      <b>${{ rtrim(rtrim(number_format((float) $product->price, 2), '0'), '.') }}</b>
                    @else
                      <b>Free</b>
                    @endif
                    @if ($product->old_price !== null)
                      <del>${{ rtrim(rtrim(number_format((float) $product->old_price, 2), '0'), '.') }}</del>
                    @endif
                  </span>
                  <span class="mono small text-muted-c"><i class="fa-solid fa-download me-1"></i>{{ $product->sales_count ?? 0 }} sales</span>
                </div>
                <div class="d-flex gap-2 mt-3">
                  <button
                    type="button"
                    class="btn btn-ghost btn-sm flex-grow-1 js-open-product-modal"
                    data-action="{{ route('api.v1.admin.products.update', $product) }}"
                    data-record='@json($product)'
                  ><i class="fa-regular fa-pen-to-square me-2"></i>Edit</button>
                  @if ($product->demo_url)
                    <a href="{{ $product->demo_url }}" target="_blank" rel="noopener" class="act-btn" title="Live demo"><i class="fa-regular fa-eye"></i></a>
                  @endif
                  <button
                    type="button"
                    class="act-btn danger js-api-delete"
                    data-url="{{ route('api.v1.admin.products.destroy', $product) }}"
                    data-name="{{ $product->title }}"
                    title="Delete"
                  ><i class="fa-regular fa-trash-can"></i></button>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="a-card text-center py-5 text-muted-c">No digital products yet. Click "Add Product" to create one.</div>
          </div>
        @endforelse
      </div>

      <div class="a-card empty-row" id="itemEmpty" style="display:none;"><i class="fa-solid fa-box-open"></i>No products found.</div>
    </div>

    <div class="col-xl-4">
      <div class="side-sticky">
        <div class="a-card st-card">
          <div class="st-card-head"><h5>Recent orders</h5><small>Orders appear here when checkout is live.</small></div>
          <div class="empty-mini"><i class="fa-solid fa-receipt"></i><b>No orders yet</b><small>Open the shop to start selling digital downloads.</small></div>
        </div>

        <form
          class="a-card st-card js-api-form"
          id="payForm"
          data-action="{{ route('api.v1.admin.settings.update') }}"
          data-method="PUT"
          novalidate
        >
          <div class="st-card-head"><h5>Payments</h5><small>How customers will pay.</small></div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label" for="shopCurrency">Currency</label>
              <select class="form-select" id="shopCurrency" name="settings[shop_currency]">
                @foreach (['USD ($)', 'BDT (৳)', 'EUR (€)'] as $curr)
                  <option value="{{ $curr }}" {{ $currency === $curr ? 'selected' : '' }}>{{ $curr }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label" for="shopDownloadLimit">Download limit</label>
              <select class="form-select" id="shopDownloadLimit" name="settings[shop_download_limit]">
                @foreach (['3 times', '5 times', 'Unlimited'] as $lim)
                  <option value="{{ $lim }}" {{ $downloadLimit === $lim ? 'selected' : '' }}>{{ $lim }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <label class="switch-row mt-3 mb-2">
            <span><b><i class="fa-brands fa-stripe-s me-2"></i>Stripe</b><small>Cards worldwide</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[shop_stripe_enabled]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[shop_stripe_enabled]" value="1" {{ $stripeOn ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <label class="switch-row mb-2">
            <span><b><i class="fa-brands fa-paypal me-2"></i>PayPal</b><small>PayPal balance &amp; cards</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[shop_paypal_enabled]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[shop_paypal_enabled]" value="1" {{ $paypalOn ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <label class="switch-row mb-3">
            <span><b><i class="fa-solid fa-mobile-screen me-2"></i>bKash / SSLCommerz</b><small>Bangladeshi customers</small></span>
            <span class="form-switch-c">
              <input type="hidden" name="settings[shop_bkash_enabled]" value="0">
              <input type="checkbox" class="js-bool-input" name="settings[shop_bkash_enabled]" value="1" {{ $bkashOn ? 'checked' : '' }}><span></span>
            </span>
          </label>
          <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save payment settings</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Product Modal -->
  <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <form class="modal-content js-api-form" id="productForm" data-reload="true" enctype="multipart/form-data" novalidate>
        <div class="modal-header">
          <h5 class="modal-title"><span class="js-modal-title">Add product</span></h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label" for="prTitle">Product name <span class="req">*</span></label>
              <input class="form-control" id="prTitle" name="title" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="prType">Type</label>
              <select class="form-select" id="prType" name="type">
                <option value="Starter kit">Starter kit</option>
                <option value="Script">Script</option>
                <option value="Template">Template</option>
                <option value="Plugin">Plugin</option>
                <option value="E-book">E-book</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label" for="prDesc">Short description <span class="req">*</span></label>
              <textarea class="form-control" id="prDesc" name="short_desc" rows="2" maxlength="500" required></textarea>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 col-6">
              <label class="form-label" for="prPrice">Price ($)</label>
              <input type="number" step="0.01" class="form-control" id="prPrice" name="price" min="0" placeholder="49">
            </div>
            <div class="col-md-3 col-6">
              <label class="form-label" for="prOldPrice">Old / Compare price</label>
              <input type="number" step="0.01" class="form-control" id="prOldPrice" name="old_price" min="0" placeholder="optional">
            </div>
            <div class="col-md-3 col-6">
              <label class="form-label" for="prVersion">Version</label>
              <input class="form-control mono" id="prVersion" name="version" placeholder="1.0.0">
            </div>
            <div class="col-md-3 col-6">
              <label class="form-label" for="prBadge">Badge text</label>
              <input class="form-control" id="prBadge" name="badge_text" placeholder="COMING SOON">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="prStatus">Status <span class="req">*</span></label>
              <select class="form-select" id="prStatus" name="status" required>
                <option value="draft">Draft</option>
                <option value="coming_soon" selected>Coming soon</option>
                <option value="published">Published</option>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="prDemo">Live demo URL</label>
              <input type="url" class="form-control mono" id="prDemo" name="demo_url" placeholder="https://…">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="prOrder">Sort order</label>
              <input type="number" class="form-control" id="prOrder" name="sort_order" value="1" min="0">
            </div>
            <div class="col-12">
              <label class="form-label" for="prodTagsCsv">Feature tags <small class="text-muted-c fw-normal">comma separated</small></label>
              <input class="form-control js-csv-array" id="prodTagsCsv" data-target="tags_json" placeholder="Laravel 13, Sanctum, Bootstrap 5">
            </div>
            <div class="col-12">
              <label class="form-label">Product archive <small class="text-muted-c fw-normal">.zip delivered after purchase</small></label>
              <div class="file-row">
                <span class="file-ico"><i class="fa-solid fa-file-zipper"></i></span>
                <span class="flex-grow-1 min-w-0">
                  <b class="js-file-name text-truncate d-block">No archive uploaded</b>
                  <small class="d-block">ZIP &middot; max 50 MB</small>
                </span>
                <label class="btn btn-ghost btn-sm mb-0">
                  <i class="fa-solid fa-upload me-2"></i>Upload ZIP
                  <input type="file" name="product_file" accept=".zip" class="js-zip-input" hidden>
                </label>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="prThumbFile">Upload thumbnail</label>
              <input type="file" class="form-control form-control-sm" id="prThumbFile" name="thumbnail_file" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="prodThumbInput">Thumbnail path</label>
              <input type="text" class="form-control form-control-sm mono" id="prodThumbInput" name="thumbnail" placeholder="assets/frontend/img/products/…">
            </div>
            <div class="col-12">
              <label class="form-label">Or pick cover asset</label>
              <div class="pick-grid four js-thumb-pick">
                @foreach ($thumbPicks as $tPath)
                  <button type="button" class="pick-img" data-path="{{ $tPath }}"><img src="{{ asset($tPath) }}" alt="" loading="lazy"></button>
                @endforeach
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save product</button>
        </div>
      </form>
    </div>
  </div>
@endsection
