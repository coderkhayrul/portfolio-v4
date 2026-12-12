@extends('layouts.admin')

@section('title', 'Pages — Admin · khayrul.dev')
@section('page_title', 'Pages')

@section('content')
      @php
        $rawMenu = $settings['header_menu'] ?? null;
        $menuItems = is_string($rawMenu) ? json_decode($rawMenu, true) : null;
        if (!is_array($menuItems) || $menuItems === []) {
            $menuItems = [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Services', 'url' => '/services'],
                ['label' => 'Projects', 'url' => '/projects'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => 'Contact', 'url' => '/#contact'],
            ];
        }
      @endphp

      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Pages</div>
          <h1>Pages</h1>
          <p>Edit page sections, SEO metadata, header navigation and footer text.</p>
        </div>
        <div class="head-actions">
          <button type="button" class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#newPageModal"><i class="fa-solid fa-plus me-2"></i>New Page</button>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-xl-8">
          <div class="a-card p-0 overflow-hidden">
            <div class="list-toolbar">
              <div class="search-sm"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="pageSearch" placeholder="Search pages…" aria-label="Search pages"></div>
              <div class="seg" id="pageFilter">
                <button type="button" class="active" data-f="all">All</button>
                <button type="button" data-f="published">Published</button>
                <button type="button" data-f="draft">Drafts</button>
              </div>
            </div>
            <div id="pageList">
              @forelse ($pages as $page)
                @php
                  $pageUrl = $page->slug === 'home' ? route('home') : url('/'.$page->slug);
                @endphp
                <div class="page-row" data-status="{{ $page->is_published ? 'published' : 'draft' }}">
                  <span class="svc-ico"><i class="{{ $page->icon ?: 'fa-solid fa-file-lines' }}"></i></span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                      <a href="{{ route('admin.pages.edit', $page) }}" class="pr-name">{{ $page->title }}</a>
                      @if ($page->is_front_page || $page->slug === 'home')
                        <span class="lab lime">Front page</span>
                      @endif
                      <span class="badge-s {{ $page->is_published ? 'ok' : 'muted' }}">{{ $page->is_published ? 'Published' : 'Draft' }}</span>
                    </div>
                    <small class="mono text-muted-c">/{{ $page->slug === 'home' ? '' : $page->slug }} &middot; {{ ucfirst($page->template ?? 'landing') }}</small>
                    <p class="pr-sec">{{ $page->meta_title ?: 'No custom meta title set' }}</p>
                  </div>
                  <span class="pr-date mono text-muted-c d-none d-md-block">Edited {{ $page->updated_at?->format('M d, Y') }}</span>
                  <div class="text-nowrap">
                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-ghost btn-sm"><i class="fa-regular fa-pen-to-square me-1"></i>Edit</a>
                    <a href="{{ $pageUrl }}" target="_blank" rel="noopener" class="act-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                    @if (! $page->is_front_page && $page->slug !== 'home')
                      <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.pages.destroy', $page) }}" data-name="{{ $page->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    @endif
                  </div>
                </div>
              @empty
                <div class="p-4 text-center text-muted-c">No pages found.</div>
              @endforelse
            </div>
          </div>
        </div>

        <div class="col-xl-4">
          <div class="side-sticky">
            <form
              class="a-card st-card js-api-form"
              id="navForm"
              data-action="{{ route('api.v1.admin.settings.update') }}"
              data-method="PUT"
              novalidate
            >
              <div class="st-card-head"><h5>Header menu</h5><small>Links in the top navigation bar.</small></div>
              <div class="rep-list" id="navList" data-name="menu_label[]">
                @foreach ($menuItems as $mItem)
                  <div class="rep-item">
                    <span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span>
                    <input class="form-control" name="menu_label[]" value="{{ $mItem['label'] ?? '' }}" placeholder="Label">
                    <input class="form-control mono" name="menu_url[]" value="{{ $mItem['url'] ?? '' }}" placeholder="/path">
                    <button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button>
                  </div>
                @endforeach
              </div>
              <input type="hidden" name="settings[header_menu]" id="headerMenuJson">
              <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-ghost btn-sm js-rep-add" data-for="navList"><i class="fa-solid fa-plus me-2"></i>Add link</button>
                <button type="submit" class="btn btn-accent btn-sm ms-auto"><i class="fa-solid fa-floppy-disk me-2"></i>Save menu</button>
              </div>
            </form>

            <form
              class="a-card st-card js-api-form"
              id="footerForm"
              data-action="{{ route('api.v1.admin.settings.update') }}"
              data-method="PUT"
              novalidate
            >
              <div class="st-card-head"><h5>Footer</h5><small>Text at the bottom of every page.</small></div>
              <label class="form-label">About text</label>
              <textarea class="form-control mb-3" rows="3" name="settings[footer_about]">{{ $settings['footer_about'] ?? 'Web Engineer & Laravel Team Lead building custom software, websites and e-commerce solutions that scale.' }}</textarea>
              <label class="form-label">Copyright</label>
              <input class="form-control mb-3" name="settings[footer_copyright]" value="{{ $settings['footer_copyright'] ?? '© {year} Khayrul Islam Shanto. All rights reserved.' }}">
              <label class="switch-row mb-3">
                <span><b>Show newsletter form</b></span>
                <span class="form-switch-c">
                  <input type="hidden" name="settings[footer_show_newsletter]" value="0">
                  <input type="checkbox" name="settings[footer_show_newsletter]" value="1" {{ ($settings['footer_show_newsletter'] ?? '1') === '1' ? 'checked' : '' }}>
                  <span></span>
                </span>
              </label>
              <button type="submit" class="btn btn-ghost w-100"><i class="fa-solid fa-floppy-disk me-2"></i>Save footer</button>
            </form>
          </div>
        </div>
      </div>

      <div class="modal fade" id="newPageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form
            class="modal-content js-api-form"
            id="newPageForm"
            data-action="{{ route('api.v1.admin.pages.store') }}"
            data-method="POST"
            data-reload="true"
            novalidate
          >
            <div class="modal-header"><h5 class="modal-title">New page</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
            <div class="modal-body">
              <div class="mb-3"><label class="form-label">Page title <span class="req">*</span></label><input class="form-control" name="title" placeholder="e.g. Refund Policy" required><div class="invalid-feedback"></div></div>
              <div class="mb-3"><label class="form-label">Slug</label><input class="form-control mono" name="slug" placeholder="refund-policy (auto if blank)"></div>
              <label class="form-label">Template</label>
              <div class="tpl-grid">
                <label class="tpl-opt"><input type="radio" name="template" value="text" checked><span><i class="fa-solid fa-align-left"></i><b>Text page</b><small>Privacy, terms, policies</small></span></label>
                <label class="tpl-opt"><input type="radio" name="template" value="landing"><span><i class="fa-solid fa-layer-group"></i><b>Landing page</b><small>Build with sections</small></span></label>
              </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-plus me-2"></i>Create page</button></div>
          </form>
        </div>
      </div>
@endsection
