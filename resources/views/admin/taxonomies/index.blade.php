@extends('layouts.admin')

@section('title', 'Categories & Tags — Admin · khayrul.dev')
@section('page_title', 'Categories & Tags')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Categories &amp; Tags</div>
      <h1>Categories &amp; Tags</h1>
      <p>Organize projects and blog articles using shared taxonomies.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="a-card h-100">
        <div class="card-head">
          <div><h5>Categories</h5><small>Project and blog categories</small></div>
          <button type="button" class="btn btn-accent btn-sm js-open-create-modal" data-modal="#categoryModal" data-action="{{ route('api.v1.admin.categories.store') }}" data-title="Add Category">
            <i class="fa-solid fa-plus me-1"></i>Add
          </button>
        </div>
        <div class="table-responsive">
          <table class="table a-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Type</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              @forelse ($categories as $category)
                <tr>
                  <td><b style="color:var(--text)">{{ $category->name }}</b></td>
                  <td class="mono small">{{ $category->slug }}</td>
                  <td><span class="tag-s">{{ $category->type }}</span></td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="act-btn js-open-edit-modal" data-modal="#categoryModal" data-action="{{ route('api.v1.admin.categories.update', $category) }}" data-method="PUT" data-title="Edit Category" data-record='@json($category)' title="Edit">
                      <i class="fa-regular fa-pen-to-square"></i>
                    </button>
                    <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.categories.destroy', $category) }}" data-name="{{ $category->name }}" title="Delete">
                      <i class="fa-regular fa-trash-can"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center text-muted">No categories found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="a-card h-100">
        <div class="card-head">
          <div><h5>Tags</h5><small>Polymorphic tags</small></div>
          <button type="button" class="btn btn-accent btn-sm js-open-create-modal" data-modal="#tagModal" data-action="{{ route('api.v1.admin.tags.store') }}" data-title="Add Tag">
            <i class="fa-solid fa-plus me-1"></i>Add
          </button>
        </div>
        <div class="table-responsive">
          <table class="table a-table">
            <thead><tr><th>Tag</th><th>Slug</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              @forelse ($tags as $tag)
                <tr>
                  <td><b style="color:var(--text)">#{{ $tag->name }}</b></td>
                  <td class="mono small">{{ $tag->slug }}</td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="act-btn js-open-edit-modal" data-modal="#tagModal" data-action="{{ route('api.v1.admin.tags.update', $tag) }}" data-method="PUT" data-title="Edit Tag" data-record='@json($tag)' title="Edit">
                      <i class="fa-regular fa-pen-to-square"></i>
                    </button>
                    <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.tags.destroy', $tag) }}" data-name="{{ $tag->name }}" title="Delete">
                      <i class="fa-regular fa-trash-can"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted">No tags found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Category</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label" for="catName">Name *</label><input type="text" class="form-control" id="catName" name="name" required></div>
            <div class="mb-3"><label class="form-label" for="catSlug">Slug</label><input type="text" class="form-control" id="catSlug" name="slug" placeholder="optional"></div>
            <div class="mb-3">
              <label class="form-label" for="catType">Type *</label>
              <select class="form-select" id="catType" name="type" required>
                <option value="project">Project</option>
                <option value="post">Post</option>
                <option value="general">General</option>
              </select>
            </div>
            <div><label class="form-label" for="catDesc">Description</label><textarea class="form-control" id="catDesc" name="description" rows="2"></textarea></div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save</button></div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="tagModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tag</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="admin-form js-api-form" data-reload="true" novalidate>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label" for="tagName">Name *</label><input type="text" class="form-control" id="tagName" name="name" required></div>
            <div><label class="form-label" for="tagSlug">Slug</label><input type="text" class="form-control" id="tagSlug" name="slug" placeholder="optional"></div>
          </div>
          <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save</button></div>
        </form>
      </div>
    </div>
  </div>
@endsection
