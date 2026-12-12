@extends('layouts.admin')

@section('title', 'Categories & Tags — Admin · khayrul.dev')
@section('page_title', 'Categories & Tags')

@section('content')
@php
  $blogCats = $categories->whereIn('type', ['post', 'general']);
  $projectCats = $categories->whereIn('type', ['project', 'general']);
  $swatches = ['#c6f432', '#38bdf8', '#a78bfa', '#fb7185', '#f59e0b', '#ff2d20'];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Categories &amp; Tags</div>
      <h1>Categories &amp; Tags</h1>
      <p>Organize blog posts and portfolio case studies with color-coded taxonomies and shared tags.</p>
    </div>
  </div>

  <!-- Tabs matching _admin_design/categories.html -->
  <ul class="nav pill-tabs js-hash-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-blog" data-hash="blog" type="button" role="tab">
        Blog categories <span class="cnt">{{ $blogCats->count() }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-project" data-hash="project" type="button" role="tab">
        Project categories <span class="cnt">{{ $projectCats->count() }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-tags" data-hash="tags" type="button" role="tab">
        Tags <span class="cnt">{{ $tags->count() }}</span>
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- ============ BLOG CATEGORIES ============ -->
    <div class="tab-pane fade show active" id="tab-blog" role="tabpanel">
      <div class="row g-3 align-items-start">
        <div class="col-lg-4">
          <form
            class="a-card st-card cat-form js-api-form"
            data-create-action="{{ route('api.v1.admin.categories.store') }}"
            data-create-title="Add blog category"
            data-action="{{ route('api.v1.admin.categories.store') }}"
            data-method="POST"
            data-reload="true"
            novalidate
          >
            <input type="hidden" name="type" value="post">
            <h5 class="mb-3 js-form-title">Add blog category</h5>
            <div class="mb-3">
              <label class="form-label" for="blogCatName">Name <span class="req">*</span></label>
              <input class="form-control js-slug-source" id="blogCatName" name="name" data-slug-target="#blogCatSlug" placeholder="e.g. Architecture" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="blogCatSlug">Slug</label>
              <div class="slug-box"><span>/blog/category/</span><input class="js-slug-input" id="blogCatSlug" name="slug" placeholder="architecture"></div>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="blogCatDesc">Description</label>
              <textarea class="form-control" id="blogCatDesc" name="description" rows="2" placeholder="One-liner shown on archive page…"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Accent color</label>
              <div class="swatches">
                @foreach ($swatches as $idx => $hex)
                  <label class="sw" style="--sw:{{ $hex }}">
                    <input type="radio" name="color" value="{{ $hex }}" @checked($idx === 0)><span></span>
                  </label>
                @endforeach
              </div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-accent flex-grow-1 justify-content-center" type="submit">
                <i class="fa-solid fa-plus"></i><span class="js-submit-text">Add category</span>
              </button>
              <button class="btn btn-ghost js-cancel-cat" type="button" hidden>Cancel</button>
            </div>
          </form>
        </div>

        <div class="col-lg-8">
          <div class="a-card p-0">
            <div class="card-head px-3 pt-3 pb-2">
              <div><h5>Blog categories</h5><small>Displayed in blog filters and article cards</small></div>
            </div>
            <div class="table-responsive">
              <table class="table a-table cat-table mb-0">
                <thead><tr><th>Category</th><th>Slug</th><th class="text-end">Posts</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                  @forelse ($blogCats as $cat)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <span class="cat-dot" style="background:{{ $cat->color ?: '#c6f432' }}"></span>
                          <div>
                            <b class="cat-name">{{ $cat->name }}</b>
                            @if ($cat->description)
                              <small class="cat-desc">{{ $cat->description }}</small>
                            @endif
                          </div>
                        </div>
                      </td>
                      <td class="mono small">{{ $cat->slug }}</td>
                      <td class="text-end mono"><b>{{ $cat->posts_count ?? 0 }}</b></td>
                      <td class="text-end text-nowrap">
                        <button
                          type="button"
                          class="act-btn js-edit-cat"
                          data-action="{{ route('api.v1.admin.categories.update', $cat) }}"
                          data-record='@json($cat)'
                          title="Edit"
                        ><i class="fa-regular fa-pen-to-square"></i></button>
                        <button
                          type="button"
                          class="act-btn danger js-api-delete"
                          data-url="{{ route('api.v1.admin.categories.destroy', $cat) }}"
                          data-name="{{ $cat->name }}"
                          title="Delete"
                        ><i class="fa-regular fa-trash-can"></i></button>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted-c py-4">No blog categories yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============ PROJECT CATEGORIES ============ -->
    <div class="tab-pane fade" id="tab-project" role="tabpanel">
      <div class="row g-3 align-items-start">
        <div class="col-lg-4">
          <form
            class="a-card st-card cat-form js-api-form"
            data-create-action="{{ route('api.v1.admin.categories.store') }}"
            data-create-title="Add project category"
            data-action="{{ route('api.v1.admin.categories.store') }}"
            data-method="POST"
            data-reload="true"
            novalidate
          >
            <input type="hidden" name="type" value="project">
            <h5 class="mb-3 js-form-title">Add project category</h5>
            <div class="mb-3">
              <label class="form-label" for="projCatName">Name <span class="req">*</span></label>
              <input class="form-control js-slug-source" id="projCatName" name="name" data-slug-target="#projCatSlug" placeholder="e.g. FinTech &amp; SaaS" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="projCatSlug">Slug</label>
              <div class="slug-box"><span>/projects?cat=</span><input class="js-slug-input" id="projCatSlug" name="slug" placeholder="fintech-saas"></div>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="projCatDesc">Description</label>
              <textarea class="form-control" id="projCatDesc" name="description" rows="2" placeholder="One-liner shown on project filter…"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Accent color</label>
              <div class="swatches">
                @foreach ($swatches as $idx => $hex)
                  <label class="sw" style="--sw:{{ $hex }}">
                    <input type="radio" name="color" value="{{ $hex }}" @checked($idx === 1)><span></span>
                  </label>
                @endforeach
              </div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-accent flex-grow-1 justify-content-center" type="submit">
                <i class="fa-solid fa-plus"></i><span class="js-submit-text">Add category</span>
              </button>
              <button class="btn btn-ghost js-cancel-cat" type="button" hidden>Cancel</button>
            </div>
          </form>
        </div>

        <div class="col-lg-8">
          <div class="a-card p-0">
            <div class="card-head px-3 pt-3 pb-2">
              <div><h5>Project categories</h5><small>Used by portfolio filter tabs and case study cards</small></div>
            </div>
            <div class="table-responsive">
              <table class="table a-table cat-table mb-0">
                <thead><tr><th>Category</th><th>Slug</th><th class="text-end">Projects</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                  @forelse ($projectCats as $cat)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <span class="cat-dot" style="background:{{ $cat->color ?: '#38bdf8' }}"></span>
                          <div>
                            <b class="cat-name">{{ $cat->name }}</b>
                            @if ($cat->description)
                              <small class="cat-desc">{{ $cat->description }}</small>
                            @endif
                          </div>
                        </div>
                      </td>
                      <td class="mono small">{{ $cat->slug }}</td>
                      <td class="text-end mono"><b>{{ $cat->projects_count ?? 0 }}</b></td>
                      <td class="text-end text-nowrap">
                        <button
                          type="button"
                          class="act-btn js-edit-cat"
                          data-action="{{ route('api.v1.admin.categories.update', $cat) }}"
                          data-record='@json($cat)'
                          title="Edit"
                        ><i class="fa-regular fa-pen-to-square"></i></button>
                        <button
                          type="button"
                          class="act-btn danger js-api-delete"
                          data-url="{{ route('api.v1.admin.categories.destroy', $cat) }}"
                          data-name="{{ $cat->name }}"
                          title="Delete"
                        ><i class="fa-regular fa-trash-can"></i></button>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted-c py-4">No project categories yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============ TAGS ============ -->
    <div class="tab-pane fade" id="tab-tags" role="tabpanel">
      <div class="a-card">
        <div class="card-head flex-wrap gap-2">
          <div><h5>All tags</h5><small>Shared across blog posts &amp; project case studies</small></div>
          <div class="d-flex gap-2 flex-wrap align-items-center">
            <div class="t-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="tagSearch" placeholder="Filter tags…"></div>
            <form id="bulkTagForm" class="d-flex gap-2" data-action="{{ route('api.v1.admin.tags.store') }}" novalidate>
              <input class="form-control form-control-sm" name="tag_names" placeholder="Add comma-separated tags…" style="min-width:220px;" required>
              <button class="btn btn-accent btn-sm text-nowrap" type="submit"><i class="fa-solid fa-plus me-1"></i>Add</button>
            </form>
          </div>
        </div>

        <div class="tag-cloud" id="tagCloud">
          @forelse ($tags as $tag)
            @php $usageCount = ($tag->posts_count ?? 0) + ($tag->projects_count ?? 0); @endphp
            <span
              class="tag-pill"
              data-name="{{ $tag->name }}"
              data-url="{{ route('api.v1.admin.tags.update', $tag) }}"
            >
              <span class="tp-name">#{{ $tag->name }}</span>
              <em>{{ $usageCount }}</em>
              <button type="button" class="js-tag-edit" title="Rename tag" aria-label="Rename tag"><i class="fa-regular fa-pen-to-square"></i></button>
              <button
                type="button"
                class="js-api-delete"
                data-url="{{ route('api.v1.admin.tags.destroy', $tag) }}"
                data-name="#{{ $tag->name }}"
                title="Delete tag"
                aria-label="Delete tag"
              ><i class="fa-solid fa-xmark"></i></button>
            </span>
          @empty
            <p class="text-muted-c small m-0">No tags added yet. Add comma-separated tags above.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
