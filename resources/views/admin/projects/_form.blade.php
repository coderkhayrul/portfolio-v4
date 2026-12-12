@php
  $project = $project ?? null;
  $isEdit = isset($project);
  $actionUrl = $isEdit ? route('api.v1.admin.projects.update', $project) : route('api.v1.admin.projects.store');
  $selectedCategoryId = old('category_id', $project->category_id ?? ($categories->first()?->id));
  $selectedTagIds = $isEdit ? $project->tags->pluck('id')->all() : [];
  $constraints = $isEdit && is_array($project->constraints_json) ? $project->constraints_json : [];
  $approaches = $isEdit && is_array($project->approach_json) ? $project->approach_json : [];
  $features = $isEdit && is_array($project->highlights_json) ? $project->highlights_json : [];
  $metrics = $isEdit && is_array($project->metrics_json) ? $project->metrics_json : [];
  $techStack = $isEdit && is_array($project->tech_stack_json) ? $project->tech_stack_json : [];
  $gallery = $isEdit && is_array($project->gallery_json) ? $project->gallery_json : [];
  $currentCover = $isEdit ? ($project->thumbnail ?: '') : '';
  $defaultGalleryPicks = [
    'assets/frontend/img/projects/gallery-dashboard.svg',
    'assets/frontend/img/projects/gallery-vendor.svg',
    'assets/frontend/img/projects/gallery-storefront.svg',
    'assets/frontend/img/projects/gallery-checkout.svg',
    'assets/frontend/img/projects/gallery-orders.svg',
    'assets/frontend/img/projects/multi-vendor-marketplace.svg',
    'assets/frontend/img/projects/fashion-store.svg',
    'assets/frontend/img/projects/inventory-pos.svg',
    'assets/frontend/img/projects/customer-ledger.svg',
    'assets/frontend/img/projects/erp-dashboard.svg',
  ];
@endphp

<form
  id="contentForm"
  class="svc-form js-api-form"
  data-action="{{ $actionUrl }}"
  data-method="{{ $isEdit ? 'PUT' : 'POST' }}"
  data-redirect="{{ route('admin.projects.index') }}"
  enctype="multipart/form-data"
  novalidate
>
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="a-card st-card">
        <input
          type="text"
          class="title-input js-slug-source js-seo-title-fallback"
          data-slug-target="#cSlug"
          name="title"
          id="cTitle"
          value="{{ $project->title ?? '' }}"
          placeholder="Project name…"
          required
        >
        <div class="invalid-feedback"></div>
        <div class="permalink mono">
          <i class="fa-solid fa-link me-2"></i>khayrul.dev/projects/<input type="text" name="slug" id="cSlug" class="js-slug-input" value="{{ $project->slug ?? '' }}" placeholder="project-slug" aria-label="Slug">
        </div>
        <label class="form-label mt-3" for="cShort">Short summary <span class="char-count" data-for="cShort" data-max="240"></span> <span class="req">*</span></label>
        <textarea class="form-control js-seo-desc-fallback" name="summary" id="cShort" rows="2" maxlength="500" placeholder="One or two sentences shown on project cards…" required>{{ $project->summary ?? '' }}</textarea>
        <div class="invalid-feedback"></div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>Project facts</h5><small>Shown in the info strip at the top of the case study.</small></div>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label">Client</label><input class="form-control" name="client" value="{{ $project->client ?? '' }}" placeholder="Company name"></div>
          <div class="col-md-4"><label class="form-label">My role</label><input class="form-control" name="role" value="{{ $project->role ?? '' }}" placeholder="Architect & Lead Dev"></div>
          <div class="col-md-4"><label class="form-label">Year</label><input type="text" class="form-control" name="year" value="{{ $project->year ?? date('Y') }}" placeholder="2026"></div>
          <div class="col-md-4"><label class="form-label">Timeline</label><input class="form-control" name="timeline" value="{{ $project->timeline ?? '' }}" placeholder="4 Months"></div>
          <div class="col-md-4"><label class="form-label">Team size</label><input class="form-control" name="team_size" value="{{ $project->team_size ?? '' }}" placeholder="4 People"></div>
          <div class="col-md-4">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id">
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (int) $selectedCategoryId === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6"><label class="form-label">Live URL</label><div class="input-group-c"><span><i class="fa-solid fa-globe"></i></span><input type="url" class="form-control" name="live_url" value="{{ $project->live_url ?? '' }}" placeholder="https://"></div></div>
          <div class="col-md-6"><label class="form-label">Source code (GitHub)</label><div class="input-group-c"><span><i class="fa-brands fa-github"></i></span><input type="url" class="form-control" name="github_url" value="{{ $project->github_url ?? '' }}" placeholder="https://github.com/…"></div></div>
        </div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>Case study</h5><small>Each part becomes a section on the project details page.</small></div>
        <div class="cs-steps">
          <div class="cs-step">
            <span class="cs-num">01</span>
            <div>
              <label class="form-label">Overview</label>
              <textarea class="form-control" name="overview" rows="4" placeholder="What is the project and what was your role?">{{ $project->overview ?? '' }}</textarea>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">02</span>
            <div>
              <label class="form-label">The problem / challenge</label>
              <textarea class="form-control" name="challenge" rows="3" placeholder="What needed to be solved?">{{ $project->challenge ?? '' }}</textarea>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">03</span>
            <div>
              <label class="form-label">Constraints</label>
              <div class="rep-list" id="conList" data-name="constraints_json[]" data-placeholder="e.g. Tight 4-month deadline">
                @forelse ($constraints as $item)
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="constraints_json[]" value="{{ $item }}" placeholder="e.g. Tight 4-month deadline"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @empty
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="constraints_json[]" value="" placeholder="e.g. Tight 4-month deadline"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @endforelse
              </div>
              <button type="button" class="btn btn-ghost btn-sm mt-3 js-rep-add" data-for="conList"><i class="fa-solid fa-plus me-2"></i>Add item</button>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">04</span>
            <div>
              <label class="form-label">Approach summary &amp; key steps</label>
              <textarea class="form-control mb-3" name="approach" rows="2" placeholder="High-level technical approach…">{{ $project->approach ?? '' }}</textarea>
              <div class="rep-list" id="appList" data-name="approach_json[]" data-placeholder="e.g. Modular service architecture">
                @forelse ($approaches as $item)
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="approach_json[]" value="{{ $item }}" placeholder="e.g. Modular service architecture"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @empty
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="approach_json[]" value="" placeholder="e.g. Modular service architecture"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @endforelse
              </div>
              <button type="button" class="btn btn-ghost btn-sm mt-3 js-rep-add" data-for="appList"><i class="fa-solid fa-plus me-2"></i>Add item</button>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">05</span>
            <div>
              <label class="form-label">Key features / highlights</label>
              <div class="rep-list" id="featList" data-name="highlights_json[]" data-placeholder="e.g. Vendor dashboards">
                @forelse ($features as $item)
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="highlights_json[]" value="{{ $item }}" placeholder="e.g. Vendor dashboards"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @empty
                  <div class="rep-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input class="form-control" name="highlights_json[]" value="" placeholder="e.g. Vendor dashboards"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @endforelse
              </div>
              <button type="button" class="btn btn-ghost btn-sm mt-3 js-rep-add" data-for="featList"><i class="fa-solid fa-plus me-2"></i>Add item</button>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">06</span>
            <div>
              <label class="form-label">Results &amp; metrics <small class="text-muted-c fw-normal">e.g. "120+" &middot; "Active vendors"</small></label>
              <div class="rep-list" id="resList" data-mode="metric">
                @forelse ($metrics as $metric)
                  @php
                    $mVal = is_array($metric) ? ($metric['value'] ?? '') : '';
                    $mLbl = is_array($metric) ? ($metric['label'] ?? '') : (string) $metric;
                  @endphp
                  <div class="res-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input type="text" class="form-control mono res-val js-metric-val" value="{{ $mVal }}" placeholder="120+"><input type="text" class="form-control js-metric-label" value="{{ $mLbl }}" placeholder="Active vendors"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @empty
                  <div class="res-item"><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><input type="text" class="form-control mono res-val js-metric-val" value="" placeholder="120+"><input type="text" class="form-control js-metric-label" value="" placeholder="Active vendors"><button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button></div>
                @endforelse
              </div>
              <button type="button" class="btn btn-ghost btn-sm mt-3 js-rep-add" data-for="resList"><i class="fa-solid fa-plus me-2"></i>Add result</button>
              <label class="form-label mt-3">Outcome summary</label>
              <textarea class="form-control" name="outcome" rows="2" placeholder="Measurable business result…">{{ $project->outcome ?? '' }}</textarea>
            </div>
          </div>
          <div class="cs-step">
            <span class="cs-num">07</span>
            <div>
              <label class="form-label">What I learned</label>
              <textarea class="form-control" name="learnings" rows="2" placeholder="One key lesson from this project…">{{ $project->learnings ?? '' }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head d-flex justify-content-between align-items-start gap-2">
          <div><h5>Gallery &amp; Screenshots</h5><small>Select existing images or upload new screenshots.</small></div>
          <span class="mono small text-muted-c"><span id="galCount">{{ count($gallery) }}</span> images</span>
        </div>
        <div class="gal-grid" id="galGrid">
          @foreach ($gallery as $idx => $gItem)
            @php
              $gSrc = is_array($gItem) ? ($gItem['src'] ?? $gItem['path'] ?? '') : (string) $gItem;
              $gAlt = is_array($gItem) ? ($gItem['label'] ?? 'Gallery image') : 'Gallery image';
            @endphp
            @if ($gSrc !== '')
              <div class="gal-item">
                <img src="{{ asset($gSrc) }}" alt="{{ $gAlt }}">
                <button type="button" class="gal-del" aria-label="Remove"><i class="fa-solid fa-xmark"></i></button>
                @if ($idx === 0)<span class="gal-cover">COVER</span>@endif
                <input type="hidden" name="gallery_json[]" value="{{ $gSrc }}">
              </div>
            @endif
          @endforeach
          <label class="gal-add"><i class="fa-solid fa-plus"></i><span>Upload</span><input type="file" name="gallery_uploads[]" accept="image/*" multiple hidden id="galUpload"></label>
        </div>
        <small class="text-muted-c d-block mt-3 mb-2">Add from project assets or media:</small>
        <div class="pick-grid js-gal-pick">
          @foreach ($defaultGalleryPicks as $pickPath)
            <button type="button" class="pick-img" data-src="{{ asset($pickPath) }}" data-path="{{ $pickPath }}"><img src="{{ asset($pickPath) }}" alt="" loading="lazy"></button>
          @endforeach
        </div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>SEO</h5><small>How this project appears in search engines.</small></div>
        <div class="mb-3"><label class="form-label">Meta title <span class="char-count" data-for="metaT" data-max="60"></span></label><input class="form-control js-seo-t" name="meta_title" id="metaT" maxlength="180" value="{{ $project->meta_title ?? '' }}" placeholder="Defaults to the project title"></div>
        <div class="mb-3"><label class="form-label">Meta description <span class="char-count" data-for="metaD" data-max="160"></span></label><textarea class="form-control js-seo-d" name="meta_description" id="metaD" rows="2" maxlength="500" placeholder="Defaults to the summary">{{ $project->meta_description ?? '' }}</textarea></div>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label">Focus keyword</label><input class="form-control" name="focus_keyword" value="{{ $project->focus_keyword ?? '' }}" placeholder="e.g. laravel multi-vendor"></div>
          <div class="col-md-6"><label class="form-label">Canonical URL</label><input type="url" class="form-control mono" name="canonical_url" value="{{ $project->canonical_url ?? '' }}" placeholder="https://khayrul.dev/projects/…"></div>
        </div>
        <div class="serp"><small class="js-serp-url" data-base="khayrul.dev/projects">{{ 'khayrul.dev/projects › '.($project?->slug ?? 'project-slug') }}</small><b class="js-serp-t">{{ $project?->meta_title ?: ($project?->title ?? 'Project Title') }}</b><p class="js-serp-d">{{ $project?->meta_description ?: ($project?->summary ?? 'Project summary preview…') }}</p></div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="side-sticky">
        <div class="a-card st-card">
          <div class="st-card-head"><h5>Publish</h5><small>Visibility on your website.</small></div>
          <div class="row g-3 mb-3">
            <div class="col-7">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" id="cStatus">
                <option value="published" {{ ($project->status ?? 'published') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ ($project->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="archived" {{ ($project->status ?? '') === 'archived' ? 'selected' : '' }}>Archived</option>
              </select>
            </div>
            <div class="col-5">
              <label class="form-label">Sort order</label>
              <input type="number" class="form-control" name="sort_order" value="{{ $project->sort_order ?? 1 }}" min="0">
            </div>
          </div>
          <label class="switch-row mb-2"><span><b>Flagship case study</b><small>Big hero card on Projects</small></span><span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="is_flagship" value="1" {{ !empty($project?->is_flagship) ? 'checked' : '' }}><span></span></span></label>
          <label class="switch-row mb-2"><span><b>Featured</b><small>Highlight in related cards</small></span><span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="is_featured" value="1" {{ !empty($project?->is_featured) ? 'checked' : '' }}><span></span></span></label>
          <label class="switch-row mb-2"><span><b>Show on home page</b><small>In "Selected work"</small></span><span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="show_home" value="1" {{ ($project->show_home ?? true) ? 'checked' : '' }}><span></span></span></label>
          <label class="switch-row mb-3"><span><b>Allow indexing</b><small>Include in search results</small></span><span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="allow_indexing" value="1" {{ ($project->allow_indexing ?? true) ? 'checked' : '' }}><span></span></span></label>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-ghost btn-sm flex-fill js-save-draft">Save draft</button>
            <button type="submit" class="btn btn-accent btn-sm flex-fill"><i class="fa-solid fa-floppy-disk me-2"></i>{{ $isEdit ? 'Update' : 'Publish' }}</button>
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Cover thumbnail</h5><small>Card cover image &amp; tint.</small></div>
          <div class="cover-drop {{ $currentCover ? 'has-img' : '' }}" id="coverDrop">
            <img src="{{ $currentCover ? asset($currentCover) : '' }}" alt="Cover preview" id="coverImg">
            <div class="cd-empty"><i class="fa-solid fa-cloud-arrow-up"></i><b>Drop an image or click to upload</b><small>JPG, PNG, WEBP or SVG &middot; max 5MB</small></div>
            <button type="button" class="cd-remove" id="coverRemove" aria-label="Remove image"><i class="fa-solid fa-xmark"></i></button>
            <input type="file" accept="image/*" name="cover" id="coverInput">
          </div>
          <input type="hidden" name="thumbnail" id="coverPathInput" value="{{ $currentCover }}">
          <div class="mt-3">
            <label class="form-label">Card Tint</label>
            <select class="form-select form-select-sm" name="thumb_tint">
              @foreach (['t-lime' => 'Electric Lime', 't-sky' => 'Sky Blue', 't-violet' => 'Violet', 't-amber' => 'Amber', 't-rose' => 'Rose'] as $tintKey => $tintLabel)
                <option value="{{ $tintKey }}" {{ ($project->thumb_tint ?? 't-lime') === $tintKey ? 'selected' : '' }}>{{ $tintLabel }}</option>
              @endforeach
            </select>
          </div>
          <small class="text-muted-c d-block mt-3 mb-2">Or pick from assets:</small>
          <div class="pick-grid js-cover-pick">
            @foreach (array_slice($defaultGalleryPicks, 5, 6) as $pickPath)
              <button type="button" class="pick-img {{ $currentCover === $pickPath ? 'active' : '' }}" data-src="{{ asset($pickPath) }}" data-path="{{ $pickPath }}"><img src="{{ asset($pickPath) }}" alt="" loading="lazy"></button>
            @endforeach
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Tech stack</h5><small>Type and press Enter (or comma).</small></div>
          <div class="tag-input" data-name="tech_stack_json">
            @foreach ($techStack as $tech)
              <span class="tag-chip">{{ $tech }}<input type="hidden" name="tech_stack_json[]" value="{{ $tech }}"><button type="button" aria-label="Remove">&times;</button></span>
            @endforeach
            <input type="text" placeholder="e.g. Laravel" aria-label="Add tech">
          </div>
        </div>

        @if ($tags->isNotEmpty())
          <div class="a-card st-card">
            <div class="st-card-head"><h5>Tags</h5><small>Associate taxonomy tags.</small></div>
            <div class="d-flex flex-wrap gap-2">
              @foreach ($tags as $tag)
                <label class="check-c">
                  <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTagIds, true) ? 'checked' : '' }}>
                  <span></span>#{{ $tag->name }}
                </label>
              @endforeach
            </div>
          </div>
        @endif

        @if ($isEdit)
          <div class="a-card st-card" style="border-color:rgba(244,63,94,.35)">
            <div class="st-card-head"><h5>Delete project</h5><small>Permanently remove this project.</small></div>
            <button
              type="button"
              class="btn btn-danger-c btn-sm w-100 js-api-delete"
              data-url="{{ route('api.v1.admin.projects.destroy', $project) }}"
              data-name="{{ $project->title }}"
              data-redirect="{{ route('admin.projects.index') }}"
            ><i class="fa-regular fa-trash-can me-2"></i>Delete project</button>
          </div>
        @endif
      </div>
    </div>
  </div>
</form>

<div class="m-save d-xl-none">
  <button type="button" class="btn btn-ghost js-save-draft">Draft</button>
  <button type="submit" form="contentForm" class="btn btn-accent flex-grow-1"><i class="fa-solid fa-floppy-disk me-2"></i>{{ $isEdit ? 'Update project' : 'Publish project' }}</button>
</div>
