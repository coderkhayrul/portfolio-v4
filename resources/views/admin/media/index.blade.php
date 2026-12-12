@extends('layouts.admin')

@section('title', 'Media Library — Admin · khayrul.dev')
@section('page_title', 'Media Library')

@section('content')
  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Media Library</div>
      <h1>Media Library</h1>
      <p>Drag &amp; drop images, SVGs, or your CV PDF (max 5 MB), then copy URLs directly.</p>
    </div>
  </div>

  <div class="a-card mb-4">
    <form id="mediaUploadForm" class="admin-form" data-action="{{ route('api.v1.admin.media.store') }}" enctype="multipart/form-data">
      <div class="row g-3 align-items-center">
        <div class="col-lg-8">
          <div class="dropzone-c" id="mediaDropzone">
            <i class="fa-solid fa-cloud-arrow-up d-block"></i>
            <h5 class="mb-1">Drop files here or click to browse</h5>
            <p class="text-muted small mb-0">Allowed: JPG, PNG, WEBP, SVG, PDF &middot; Max 5 MB</p>
            <input type="file" id="mediaFileInput" name="file" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" hidden>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="mb-3">
            <label class="form-label" for="mediaAlt">Alt Text / Label</label>
            <input type="text" class="form-control" id="mediaAlt" name="alt_text" placeholder="Optional description">
          </div>
          <div class="mb-3">
            <label class="form-label" for="mediaDir">Folder</label>
            <select class="form-select" id="mediaDir" name="directory">
              <option value="media">General Media</option>
              <option value="projects">Projects</option>
              <option value="blog">Blog Covers</option>
              <option value="products">Products</option>
              <option value="cv">CV / Resume (PDF)</option>
            </select>
          </div>
          <button type="button" class="btn btn-accent w-100" id="mediaBrowseBtn"><i class="fa-solid fa-upload me-2"></i>Select &amp; Upload</button>
        </div>
      </div>
    </form>
  </div>

  <div class="row g-3 g-lg-4" id="mediaGrid">
    @forelse ($mediaItems as $item)
      <div class="col-sm-6 col-md-4 col-xl-3" data-media-card="{{ $item->id }}">
        <div class="a-card media-card">
          <div class="media-thumb">
            @if (str_contains((string) $item->mime_type, 'pdf'))
              <i class="fa-regular fa-file-pdf fa-3x text-accent"></i>
            @else
              <img src="{{ asset($item->file_path) }}" alt="{{ $item->alt_text ?? $item->file_name }}" loading="lazy">
            @endif
          </div>
          <div class="media-body">
            <div class="media-name" title="{{ $item->file_name }}">{{ $item->file_name }}</div>
            <div class="media-meta">{{ number_format($item->file_size / 1024, 1) }} KB &middot; {{ $item->mime_type }}</div>
            <div class="d-flex gap-2 mt-auto pt-2">
              <button type="button" class="btn btn-ghost btn-sm flex-grow-1 js-copy-media-url" data-url="{{ asset($item->file_path) }}">
                <i class="fa-regular fa-copy me-1"></i>Copy URL
              </button>
              <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.media.destroy', $item) }}" data-name="{{ $item->file_name }}" title="Delete">
                <i class="fa-regular fa-trash-can"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12"><div class="a-card text-center text-muted py-4">No media files uploaded yet.</div></div>
    @endforelse
  </div>

  @if ($mediaItems->hasPages())
    <div class="mt-4">{{ $mediaItems->links() }}</div>
  @endif
@endsection
