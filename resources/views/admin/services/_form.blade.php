@php
  $service = $service ?? null;
  $isEdit = isset($service);
  $actionUrl = $isEdit ? route('api.v1.admin.services.update', $service) : route('api.v1.admin.services.store');
  $features = $isEdit && is_array($service->features) ? $service->features : [];
  $deliverables = $isEdit && is_array($service->deliverables_json) ? $service->deliverables_json : [];
  $techs = $isEdit && is_array($service->tech_json) ? $service->tech_json : [];
  $currentCover = $isEdit ? ($service->cover_image ?: '') : '';
  $currentIcon = $isEdit ? ($service->icon ?: 'fa-solid fa-code') : 'fa-solid fa-code';

  $iconChoices = [
    'fa-solid fa-pen-ruler' => 'Design',
    'fa-solid fa-code' => 'Code',
    'fa-solid fa-cubes' => 'Custom App',
    'fa-solid fa-cart-shopping' => 'E-Commerce',
    'fa-solid fa-server' => 'Server',
    'fa-solid fa-screwdriver-wrench' => 'Support',
    'fa-solid fa-mobile-screen' => 'Mobile',
    'fa-solid fa-palette' => 'UI/UX',
    'fa-solid fa-database' => 'Database',
    'fa-solid fa-cloud' => 'Cloud',
    'fa-solid fa-shield-halved' => 'Security',
    'fa-solid fa-rocket' => 'Launch',
    'fa-solid fa-chart-line' => 'Analytics',
    'fa-solid fa-magnifying-glass-chart' => 'SEO',
    'fa-solid fa-plug' => 'API',
    'fa-solid fa-headset' => 'Consulting',
  ];

  $defaultPicks = [
    'assets/frontend/img/projects/corporate-website.svg',
    'assets/frontend/img/projects/erp-dashboard.svg',
    'assets/frontend/img/projects/inventory-pos.svg',
    'assets/frontend/img/projects/multi-vendor-marketplace.svg',
    'assets/frontend/img/projects/laravel-ecommerce-starter.svg',
    'assets/frontend/img/projects/gallery-dashboard.svg',
  ];
@endphp

<form
  id="serviceForm"
  class="svc-form js-api-form"
  data-action="{{ $actionUrl }}"
  data-method="{{ $isEdit ? 'PUT' : 'POST' }}"
  data-redirect="{{ route('admin.services.index') }}"
  enctype="multipart/form-data"
  novalidate
>
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="a-card st-card">
        <div class="st-card-head"><h5>Basic information</h5><small>Name and descriptions shown on the website.</small></div>
        <div class="row g-3">
          <div class="col-md-7">
            <label class="form-label" for="svcName">Service name <span class="req">*</span></label>
            <input type="text" class="form-control js-slug-source js-seo-title-fallback" data-slug-target="#svcSlug" name="title" id="svcName" value="{{ $service->title ?? '' }}" placeholder="e.g. Web Development" required>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-md-5">
            <label class="form-label" for="svcSlug">Slug <small class="text-muted-c fw-normal">used in anchor</small></label>
            <div class="input-group-c slug"><span class="mono">#</span><input type="text" class="form-control mono js-slug-input" name="slug" id="svcSlug" value="{{ $service->slug ?? '' }}" placeholder="web-development"></div>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12">
            <label class="form-label" for="svcShort">Short description <span class="char-count" data-for="svcShort" data-max="160"></span> <span class="req">*</span></label>
            <textarea class="form-control js-seo-desc-fallback" name="short_desc" id="svcShort" rows="2" maxlength="500" placeholder="One or two lines shown on the service card…" required>{{ $service->short_desc ?? '' }}</textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="col-12">
            <label class="form-label" for="svcBody">Full description</label>
            <div class="editor">
              <div class="editor-bar">
                <button type="button" data-wrap="**" title="Bold"><i class="fa-solid fa-bold"></i></button>
                <button type="button" data-wrap="_" title="Italic"><i class="fa-solid fa-italic"></i></button>
                <button type="button" data-line="- " title="List"><i class="fa-solid fa-list-ul"></i></button>
                <span class="ms-auto mono small text-muted-c">Markdown supported</span>
              </div>
              <textarea class="form-control" name="full_desc" id="svcBody" rows="6" placeholder="Explain what you offer, who it is for and how you work…">{{ $service->full_desc ?? '' }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head d-flex justify-content-between align-items-start gap-2">
          <div><h5>What's included</h5><small>The checklist shown on the service card.</small></div>
          <span class="mono small text-muted-c"><span id="repCount">{{ count($features) }}</span> items</span>
        </div>
        <div class="rep-list" id="repList" data-name="features[]" data-placeholder="e.g. Responsive design for all devices">
          @forelse ($features as $feat)
            <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="features[]" value="{{ $feat }}" placeholder="e.g. Responsive design for all devices"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
          @empty
            <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="features[]" value="" placeholder="e.g. Responsive design for all devices"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
          @endforelse
        </div>
        <button type="button" class="btn btn-ghost btn-sm mt-3 js-rep-add" data-for="repList"><i class="fa-solid fa-plus me-2"></i>Add item</button>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>Deliverables &amp; technologies</h5><small>Type and press Enter (or comma) to add.</small></div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Deliverables</label>
            <div class="tag-input" data-name="deliverables_json">
              @foreach ($deliverables as $item)
                <span class="tag-chip">{{ $item }}<input type="hidden" name="deliverables_json[]" value="{{ $item }}"><button type="button" aria-label="Remove">&times;</button></span>
              @endforeach
              <input type="text" placeholder="e.g. Full source code" aria-label="Deliverable">
            </div>
          </div>
          <div class="col-12">
            <label class="form-label">Technologies</label>
            <div class="tag-input" data-name="tech_json">
              @foreach ($techs as $tech)
                <span class="tag-chip">{{ $tech }}<input type="hidden" name="tech_json[]" value="{{ $tech }}"><button type="button" aria-label="Remove">&times;</button></span>
              @endforeach
              <input type="text" placeholder="e.g. Laravel" aria-label="Technology">
            </div>
          </div>
        </div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>SEO</h5><small>How this service appears in Google.</small></div>
        <div class="row g-3">
          <div class="col-12"><label class="form-label" for="svcMetaT">Meta title <span class="char-count" data-for="svcMetaT" data-max="60"></span></label><input class="form-control js-seo-t" name="meta_title" id="svcMetaT" maxlength="180" value="{{ $service->meta_title ?? '' }}" placeholder="Defaults to title"></div>
          <div class="col-12"><label class="form-label" for="svcMetaD">Meta description <span class="char-count" data-for="svcMetaD" data-max="160"></span></label><textarea class="form-control js-seo-d" name="meta_description" id="svcMetaD" rows="2" maxlength="500" placeholder="Defaults to short description">{{ $service->meta_description ?? '' }}</textarea></div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="side-sticky">
        <div class="a-card st-card">
          <div class="st-card-head"><h5>Publish</h5><small>Visibility on your website.</small></div>
          <div class="row g-3">
            <div class="col-7">
              <label class="form-label">Status</label>
              <select class="form-select" name="is_active">
                <option value="1" {{ ($service->is_active ?? true) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($service) && ! $service->is_active ? 'selected' : '' }}>Draft</option>
              </select>
            </div>
            <div class="col-5">
              <label class="form-label">Order</label>
              <input type="number" class="form-control" name="sort_order" value="{{ $service->sort_order ?? ($nextOrder ?? 1) }}" min="0">
            </div>
            <div class="col-12">
              <label class="switch-row">
                <span><b>Show on home page</b><small>In "What I can do for you"</small></span>
                <span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="show_home" value="1" {{ ($service->show_home ?? true) ? 'checked' : '' }}><span></span></span>
              </label>
            </div>
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="button" class="btn btn-ghost btn-sm flex-fill js-save-draft">Save draft</button>
            <button type="submit" class="btn btn-accent btn-sm flex-fill"><i class="fa-solid fa-paper-plane me-2"></i>{{ $isEdit ? 'Update' : 'Publish' }}</button>
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Pricing</h5><small>Shown as "Starting from".</small></div>
          <div class="row g-3">
            <div class="col-6"><label class="form-label">Starting price</label><div class="input-group-c"><span class="mono">$</span><input type="number" step="0.01" class="form-control" name="price" value="{{ $service->price ?? '' }}" min="0" placeholder="400"></div></div>
            <div class="col-6">
              <label class="form-label">Billing</label>
              <select class="form-select" name="price_unit">
                @foreach (['one-time' => 'One-time', 'per month' => 'Per month', 'per hour' => 'Per hour', 'per project' => 'Per project'] as $uVal => $uLabel)
                  <option value="{{ $uVal }}" {{ strtolower((string) ($service->price_unit ?? 'one-time')) === $uVal ? 'selected' : '' }}>{{ $uLabel }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12"><label class="form-label">Display label (optional)</label><input class="form-control" name="price_label" value="{{ $service->price_label ?? '' }}" placeholder="e.g. From $400 · one-time"></div>
            <div class="col-12"><label class="switch-row py-2"><span><b>Hide price</b><small>Show "Get a quote" only</small></span><span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="hide_price" value="1" {{ !empty($service?->hide_price) ? 'checked' : '' }}><span></span></span></label></div>
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Icon</h5><small>Used on the service card.</small></div>
          <div class="icon-grid">
            @foreach ($iconChoices as $iconClass => $iconTitle)
              @php
                $shortIcon = str_replace(['fa-solid ', 'fa-brands ', 'fa-regular '], '', $iconClass);
                $isChecked = $currentIcon === $iconClass || str_contains($currentIcon, $shortIcon);
              @endphp
              <label class="icon-opt" title="{{ $iconTitle }}">
                <input type="radio" name="icon" value="{{ $iconClass }}" {{ $isChecked ? 'checked' : '' }}>
                <span><i class="{{ $iconClass }}"></i></span>
              </label>
            @endforeach
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Cover image</h5><small>Shown next to the service details.</small></div>
          <div class="cover-drop {{ $currentCover ? 'has-img' : '' }}" id="coverDrop">
            <img src="{{ $currentCover ? asset($currentCover) : '' }}" alt="Cover preview" id="coverImg">
            <div class="cd-empty"><i class="fa-solid fa-cloud-arrow-up"></i><b>Drop an image or click to upload</b><small>JPG, PNG or SVG &middot; max 5MB</small></div>
            <button type="button" class="cd-remove" id="coverRemove" aria-label="Remove image"><i class="fa-solid fa-xmark"></i></button>
            <input type="file" accept="image/*" name="cover" id="coverInput">
          </div>
          <input type="hidden" name="cover_image" id="coverPathInput" value="{{ $currentCover }}">
          <small class="text-muted-c d-block mt-3 mb-2">Or pick from assets:</small>
          <div class="pick-grid js-cover-pick">
            @foreach ($defaultPicks as $pickPath)
              <button type="button" class="pick-img {{ $currentCover === $pickPath ? 'active' : '' }}" data-src="{{ asset($pickPath) }}" data-path="{{ $pickPath }}"><img src="{{ asset($pickPath) }}" alt="" loading="lazy"></button>
            @endforeach
          </div>
        </div>

        @if ($isEdit)
          <div class="a-card st-card" style="border-color:rgba(244,63,94,.35)">
            <div class="st-card-head"><h5>Delete service</h5><small>Remove this service permanently.</small></div>
            <button
              type="button"
              class="btn btn-danger-c btn-sm w-100 js-api-delete"
              data-url="{{ route('api.v1.admin.services.destroy', $service) }}"
              data-name="{{ $service->title }}"
              data-redirect="{{ route('admin.services.index') }}"
            ><i class="fa-regular fa-trash-can me-2"></i>Delete this service</button>
          </div>
        @endif
      </div>
    </div>
  </div>
</form>

<div class="m-save d-xl-none">
  <button type="button" class="btn btn-ghost js-save-draft">Draft</button>
  <button type="submit" form="serviceForm" class="btn btn-accent flex-grow-1"><i class="fa-solid fa-floppy-disk me-2"></i>{{ $isEdit ? 'Update Service' : 'Save Service' }}</button>
</div>
