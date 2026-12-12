@extends('layouts.admin')

@section('title', 'Media Library — Admin · khayrul.dev')
@section('page_title', 'Media Library')

@section('content')
@php
  $fmtBytes = static function (int $bytes): string {
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 1).' MB';
    return number_format(max(1, (int) ceil($bytes / 1024))).' KB';
  };
  $totalBytes = max(1, (int) ($stats['total_bytes'] ?? 0));
  $quotaBytes = 1073741824; // 1 GB reference
  $imgPct = round((($stats['image_bytes'] ?? 0) / $quotaBytes) * 100, 2);
  $docPct = round((($stats['doc_bytes'] ?? 0) / $quotaBytes) * 100, 2);
  $vidPct = round((($stats['video_bytes'] ?? 0) / $quotaBytes) * 100, 2);
  $folders = ['Projects', 'Blog', 'Products', 'Profile', 'Documents', 'Uploads'];
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Media</div>
      <h1>Media Library</h1>
      <p>All uploaded images, documents, and CV PDFs used across your website.</p>
    </div>
    <div class="head-actions">
      <label class="btn btn-accent mb-0">
        <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload files
        <input type="file" multiple hidden class="js-upload-input" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" data-upload-url="{{ route('api.v1.admin.media.store') }}">
      </label>
    </div>
  </div>

  <!-- Storage & Multi-File Dropzone -->
  <div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-5">
      <div class="a-card h-100">
        <div class="card-head mb-2">
          <div><h5>Storage</h5><small><b class="text-accent mono">{{ $fmtBytes($stats['total_bytes'] ?? 0) }}</b> of 1 GB quota</small></div>
          <span class="mono text-muted-c small">{{ $stats['total_count'] ?? 0 }} files</span>
        </div>
        <div class="storage-bar">
          <span class="lime-b" style="width:{{ max(0.5, $imgPct) }}%"></span>
          <span class="rose-b" style="width:{{ max(0, $docPct) }}%"></span>
          <span class="violet-b" style="width:{{ max(0, $vidPct) }}%"></span>
        </div>
        <ul class="storage-legend">
          <li><i class="lime-b"></i>Images<b class="mono">{{ $fmtBytes($stats['image_bytes'] ?? 0) }}</b></li>
          <li><i class="rose-b"></i>Documents<b class="mono">{{ $fmtBytes($stats['doc_bytes'] ?? 0) }}</b></li>
          <li><i class="violet-b"></i>Videos<b class="mono">{{ $fmtBytes($stats['video_bytes'] ?? 0) }}</b></li>
        </ul>
        @if (($stats['missing_alt'] ?? 0) > 0)
          <a href="#" class="alt-warn js-filter-noalt">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $stats['missing_alt'] }} image(s) missing alt text &mdash; filter to fix
          </a>
        @endif
      </div>
    </div>

    <div class="col-lg-7">
      <label class="dropzone h-100" id="dropzone" data-upload-url="{{ route('api.v1.admin.media.store') }}">
        <input type="file" multiple class="js-upload-input" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" hidden>
        <span class="dz-ico"><i class="fa-solid fa-cloud-arrow-up"></i></span>
        <b>Drag &amp; drop files here</b>
        <small>or <u>browse</u> &middot; JPG, PNG, SVG, WebP, PDF &middot; max 5 MB each</small>
        <div class="upload-queue" id="uploadQueue"></div>
      </label>
    </div>
  </div>

  <!-- Folders -->
  <div class="folder-bar">
    <button type="button" class="folder active" data-folder="all"><i class="fa-solid fa-photo-film"></i>All files<span class="cnt">{{ $stats['total_count'] ?? 0 }}</span></button>
    @foreach ($folders as $fName)
      <button type="button" class="folder" data-folder="{{ $fName }}">
        <i class="fa-solid fa-folder"></i>{{ $fName }}<span class="cnt">{{ $stats['folders'][$fName] ?? 0 }}</span>
      </button>
    @endforeach
  </div>

  <div class="a-card p-0">
    <div class="list-toolbar media-toolbar">
      <div class="search-sm"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="mSearch" placeholder="Search files…" aria-label="Search files"></div>
      <select class="form-select form-select-sm sel-sm" id="mType" aria-label="File type">
        <option value="all">All types</option>
        <option value="image">Images</option>
        <option value="doc">Documents</option>
        <option value="video">Videos</option>
        <option value="noalt">Missing alt text</option>
      </select>
      <select class="form-select form-select-sm sel-sm" id="mSort" aria-label="Sort">
        <option value="new">Newest first</option>
        <option value="old">Oldest first</option>
        <option value="name">Name A–Z</option>
        <option value="size">Largest first</option>
      </select>
      <div class="view-toggle-a ms-auto" id="mView">
        <button type="button" class="active" data-view="grid" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
        <button type="button" data-view="list" aria-label="List view"><i class="fa-solid fa-list"></i></button>
      </div>
      <div class="bulk-bar w-100" id="mBulk">
        <span class="mono"><b id="mBulkCount">0</b> selected</span>
        <button type="button" class="btn btn-ghost btn-sm" id="mSelectAll">Select all</button>
        <button type="button" class="btn btn-ghost btn-sm" id="mClear">Clear</button>
        <button type="button" class="btn btn-danger-c btn-sm ms-auto" id="mBulkDelete"><i class="fa-regular fa-trash-can me-1"></i>Delete</button>
      </div>
    </div>

    <div class="media-grid" id="mediaGrid">
      @forelse ($mediaItems as $item)
        @php
          $mime = (string) $item->mime_type;
          $kind = str_starts_with($mime, 'image/') ? 'image' : (str_starts_with($mime, 'video/') ? 'video' : 'doc');
          $hasAlt = trim((string) $item->alt_text) !== '';
          $assetUrl = asset($item->file_path);
          $mediaData = [
            'id' => $item->id,
            'name' => $item->file_name,
            'url' => $assetUrl,
            'path' => $item->file_path,
            'type' => $kind,
            'mime' => $mime,
            'folder' => $item->folder ?: 'Uploads',
            'size' => $fmtBytes((int) $item->file_size),
            'alt' => $item->alt_text ?? '',
            'date' => $item->created_at?->format('Y-m-d') ?? '',
          ];
        @endphp
        <div
          class="m-item"
          data-media='@json($mediaData)'
          data-type="{{ $kind }}"
          data-folder="{{ $item->folder ?: 'Uploads' }}"
          data-name="{{ $item->file_name }}"
          data-size="{{ (int) $item->file_size }}"
          data-ts="{{ $item->created_at?->timestamp ?? 0 }}"
          data-alt-present="{{ $hasAlt ? '1' : '0' }}"
          data-update-url="{{ route('api.v1.admin.media.update', $item) }}"
          data-delete-url="{{ route('api.v1.admin.media.destroy', $item) }}"
        >
          <div class="m-thumb">
            @if ($kind === 'image')
              <img src="{{ $assetUrl }}" alt="{{ $item->alt_text ?? $item->file_name }}" loading="lazy">
              @if (! $hasAlt)
                <span class="no-alt" title="Missing alt text"><i class="fa-solid fa-triangle-exclamation"></i></span>
              @endif
            @elseif ($kind === 'video')
              <span class="file-big violet"><i class="fa-solid fa-file-video"></i><em>VIDEO</em></span>
            @else
              <span class="file-big rose"><i class="fa-solid fa-file-pdf"></i><em>PDF</em></span>
            @endif
            <label class="check-c m-check"><input type="checkbox" class="m-sel" aria-label="Select {{ $item->file_name }}"><span></span></label>
          </div>
          <div class="m-info">
            <b>{{ $item->file_name }}</b>
            <small>{{ $fmtBytes((int) $item->file_size) }} &middot; {{ $item->folder ?: 'Uploads' }}</small>
          </div>
          <span class="m-date mono">{{ $item->created_at?->format('Y-m-d') }}</span>
        </div>
      @empty
        <div class="text-center text-muted-c py-5 w-100">No media files uploaded yet.</div>
      @endforelse
    </div>

    <div class="empty-row" id="mEmpty" style="display:none;"><i class="fa-regular fa-image"></i>No files match your filter.</div>
    <div class="list-foot">
      <span class="mono text-muted-c" id="mShowing">{{ $mediaItems->count() }} file(s)</span>
      <span class="mono text-muted-c">Click any file to edit alt text, copy URL, or change folder</span>
    </div>
  </div>

  <!-- Media Inspector Offcanvas Drawer -->
  <div class="offcanvas offcanvas-end media-panel" tabindex="-1" id="mediaPanel" aria-labelledby="mpName">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title text-truncate" id="mpName">File</h5>
      <button type="button" class="icon-btn" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="offcanvas-body">
      <div class="mp-preview" id="mpPreview"></div>
      <dl class="mp-meta">
        <div><dt>Type</dt><dd id="mpType"></dd></div>
        <div><dt>Size</dt><dd id="mpSize" class="mono"></dd></div>
        <div><dt>Uploaded</dt><dd id="mpDate" class="mono"></dd></div>
        <div><dt>Folder</dt><dd id="mpFolder"></dd></div>
      </dl>
      <label class="form-label">File URL</label>
      <div class="copy-field mb-3">
        <span class="mono" id="mpPath"></span>
        <button type="button" class="act-btn js-copy" data-copy="#mpPath" title="Copy URL"><i class="fa-regular fa-copy"></i></button>
      </div>
      <form id="mpForm" class="js-api-form" data-method="PUT" data-reload="true" novalidate>
        <div class="mb-3 js-img-only">
          <label class="form-label" for="mpAlt">Alt text <small class="text-muted-c fw-normal">improves SEO &amp; accessibility</small></label>
          <input class="form-control" name="alt_text" id="mpAlt" placeholder="e.g. Admin dashboard of the marketplace">
        </div>
        <div class="mb-3">
          <label class="form-label" for="mpFolderSel">Folder</label>
          <select class="form-select" name="folder" id="mpFolderSel">
            @foreach ($folders as $fName)
              <option value="{{ $fName }}">{{ $fName }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-accent w-100 mb-2"><i class="fa-solid fa-floppy-disk me-2"></i>Save details</button>
      </form>
      <div class="d-flex gap-2">
        <a href="#" class="btn btn-ghost btn-sm flex-fill" id="mpDownload" download><i class="fa-solid fa-download me-2"></i>Download</a>
        <button type="button" class="btn btn-danger-c btn-sm flex-fill" id="mpDelete"><i class="fa-regular fa-trash-can me-2"></i>Delete</button>
      </div>
    </div>
  </div>
@endsection
