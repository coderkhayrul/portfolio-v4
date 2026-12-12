@php
  $post = $post ?? null;
  $isEdit = isset($post);
  $actionUrl = $isEdit ? route('api.v1.admin.posts.update', $post) : route('api.v1.admin.posts.store');
  $selectedCategoryId = old('category_id', $post->category_id ?? ($categories->first()?->id));
  $postTagNames = $isEdit ? $post->tags->pluck('name')->all() : [];
  $currentCover = $isEdit ? ($post->cover_image ?: '') : '';
  $defaultBlogPicks = [
    'assets/frontend/img/blog/service-repository-layer.svg',
    'assets/frontend/img/blog/inventory-never-oversells.svg',
    'assets/frontend/img/blog/deploy-laravel-ubuntu.svg',
    'assets/frontend/img/blog/laravel-queues-production.svg',
    'assets/frontend/img/blog/mysql-indexing-tips.svg',
    'assets/frontend/img/blog/role-permission-system.svg',
  ];
@endphp

<form
  id="contentForm"
  class="svc-form js-api-form"
  data-action="{{ $actionUrl }}"
  data-method="{{ $isEdit ? 'PUT' : 'POST' }}"
  data-redirect="{{ route('admin.posts.index') }}"
  enctype="multipart/form-data"
  novalidate
>
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="a-card st-card">
        <input
          class="title-input js-slug-source js-seo-title-fallback"
          data-slug-target="#cSlug"
          name="title"
          id="cTitle"
          value="{{ $post->title ?? '' }}"
          placeholder="Post title…"
          required
        >
        <div class="invalid-feedback"></div>
        <div class="permalink mono">
          <i class="fa-solid fa-link me-2"></i>khayrul.dev/blog/
          <input class="js-slug-input" name="slug" id="cSlug" value="{{ $post->slug ?? '' }}" placeholder="post-slug" aria-label="Slug">
        </div>
        <div class="invalid-feedback"></div>
      </div>

      <div class="a-card st-card">
        <div class="editor md-editor">
          <div class="editor-bar">
            <button type="button" data-md="h2" title="Heading 2"><b class="mono">H2</b></button>
            <button type="button" data-md="h3" title="Heading 3"><b class="mono">H3</b></button>
            <span class="ed-sep"></span>
            <button type="button" data-md="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
            <button type="button" data-md="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
            <button type="button" data-md="code" title="Inline code"><i class="fa-solid fa-code"></i></button>
            <span class="ed-sep"></span>
            <button type="button" data-md="ul" title="Bullet list"><i class="fa-solid fa-list-ul"></i></button>
            <button type="button" data-md="ol" title="Numbered list"><i class="fa-solid fa-list-ol"></i></button>
            <button type="button" data-md="quote" title="Quote"><i class="fa-solid fa-quote-left"></i></button>
            <button type="button" data-md="codeblock" title="Code block"><i class="fa-solid fa-file-code"></i></button>
            <button type="button" data-md="link" title="Link"><i class="fa-solid fa-link"></i></button>
            <button type="button" data-md="image" title="Image"><i class="fa-regular fa-image"></i></button>
            <div class="ed-tabs ms-auto">
              <button type="button" class="active" data-ed="write">Write</button>
              <button type="button" data-ed="preview">Preview</button>
            </div>
          </div>
          <textarea class="form-control md-input" name="content" id="cContent" rows="16" placeholder="Start writing your article…" required>{{ $post->content ?? '' }}</textarea>
          <div class="md-preview post-prose" hidden></div>
          <div class="editor-foot mono">
            <span class="js-words">0 words</span>
            <span class="js-read">5 min read</span>
            <span class="ms-auto text-muted-c"><i class="fa-regular fa-circle-check me-1"></i>Markdown &amp; HTML ready</span>
          </div>
        </div>
        <div class="invalid-feedback"></div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head">
          <h5>Excerpt <span class="char-count" data-for="cExcerpt" data-max="160"></span></h5>
          <small>Shown on blog cards and used as the default meta description.</small>
        </div>
        <textarea class="form-control js-seo-desc-fallback" name="excerpt" id="cExcerpt" rows="3" maxlength="500" placeholder="A one or two sentence summary…" required>{{ $post->excerpt ?? '' }}</textarea>
        <div class="invalid-feedback"></div>
      </div>

      <div class="a-card st-card">
        <div class="st-card-head"><h5>SEO</h5><small>How this article appears in Google.</small></div>
        <div class="mb-3">
          <label class="form-label" for="metaT">Meta title <span class="char-count" data-for="metaT" data-max="60"></span></label>
          <input class="form-control js-seo-t" name="meta_title" id="metaT" maxlength="180" value="{{ $post->meta_title ?? '' }}" placeholder="Defaults to the title">
        </div>
        <div class="mb-3">
          <label class="form-label" for="metaD">Meta description <span class="char-count" data-for="metaD" data-max="160"></span></label>
          <textarea class="form-control js-seo-d" name="meta_description" id="metaD" rows="2" maxlength="500" placeholder="Defaults to the excerpt">{{ $post->meta_description ?? '' }}</textarea>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label" for="focusKw">Focus keyword</label><input class="form-control" id="focusKw" name="focus_keyword" value="{{ $post->focus_keyword ?? '' }}" placeholder="e.g. laravel service layer"></div>
          <div class="col-md-6"><label class="form-label" for="canonUrl">Canonical URL</label><input type="url" class="form-control mono" id="canonUrl" name="canonical_url" value="{{ $post->canonical_url ?? '' }}" placeholder="https://khayrul.dev/blog/…"></div>
        </div>
        <div class="serp">
          <small class="js-serp-url" data-base="khayrul.dev/blog">{{ 'khayrul.dev/blog › '.($post?->slug ?? 'post-slug') }}</small>
          <b class="js-serp-t">{{ $post?->meta_title ?: ($post?->title ?? 'Post title') }}</b>
          <p class="js-serp-d">{{ $post?->meta_description ?: ($post?->excerpt ?? 'Article excerpt preview…') }}</p>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="side-sticky">
        <div class="a-card st-card">
          <div class="st-card-head"><h5>Publish</h5><small>Who can see this post and when.</small></div>
          <div class="row g-3 mb-3">
            <div class="col-7">
              <label class="form-label" for="cStatus">Status</label>
              <select class="form-select" name="status" id="cStatus">
                <option value="published" {{ ($post->status ?? 'published') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ ($post->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="scheduled" {{ ($post->status ?? '') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
              </select>
            </div>
            <div class="col-5">
              <label class="form-label" for="cReadTime">Read (min)</label>
              <input type="number" class="form-control" name="read_time" id="cReadTime" value="{{ $post->read_time ?? 5 }}" min="1" max="120">
            </div>
          </div>

          <div class="mb-3 js-schedule" {{ ($post->status ?? '') === 'scheduled' ? '' : 'hidden' }}>
            <label class="form-label" for="cPublishAt">Publish on</label>
            <input type="datetime-local" class="form-control" name="published_at" id="cPublishAt" value="{{ isset($post?->published_at) ? $post->published_at->format('Y-m-d\TH:i') : '' }}">
          </div>

          <label class="switch-row mb-2">
            <span><b>Featured post</b><small>Shown first on the blog page</small></span>
            <span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="is_featured" value="1" {{ !empty($post?->is_featured) ? 'checked' : '' }}><span></span></span>
          </label>
          <label class="switch-row mb-2">
            <span><b>Allow comments</b></span>
            <span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="comments_enabled" value="1" {{ ($post->comments_enabled ?? true) ? 'checked' : '' }}><span></span></span>
          </label>
          <label class="switch-row mb-3">
            <span><b>Allow indexing</b><small>Include in search engines</small></span>
            <span class="form-switch-c"><input type="checkbox" class="js-bool-input" name="allow_indexing" value="1" {{ ($post->allow_indexing ?? true) ? 'checked' : '' }}><span></span></span>
          </label>

          <div class="d-flex gap-2">
            <button type="button" class="btn btn-ghost btn-sm flex-fill js-save-draft">Save draft</button>
            <button type="submit" class="btn btn-accent btn-sm flex-fill">
              <i class="fa-solid fa-paper-plane me-2"></i>{{ $isEdit ? 'Update' : 'Publish' }}
            </button>
          </div>
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Category &amp; tags</h5><small>Help readers find related posts.</small></div>
          <label class="form-label" for="postCatSelect">Category</label>
          <select class="form-select mb-3" id="postCatSelect" name="category_id">
            <option value="">Uncategorized</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
          </select>

          <label class="form-label">Tags <small class="text-muted-c fw-normal">press Enter or comma</small></label>
          <div class="tag-input" data-name="tag_names">
            @foreach ($postTagNames as $tName)
              <span class="tag-chip">{{ $tName }}<input type="hidden" name="tag_names[]" value="{{ $tName }}"><button type="button" aria-label="Remove">&times;</button></span>
            @endforeach
            <input type="text" placeholder="Add a tag…" aria-label="Add a tag…">
          </div>

          @if ($tags->isNotEmpty())
            <small class="text-muted-c d-block mt-2 mb-1">Quick pick existing:</small>
            <div class="d-flex flex-wrap gap-1">
              @foreach ($tags->take(10) as $tag)
                <button type="button" class="badge-s muted border-0 js-quick-tag" data-tag="{{ $tag->name }}">#{{ $tag->name }}</button>
              @endforeach
            </div>
          @endif
        </div>

        <div class="a-card st-card">
          <div class="st-card-head"><h5>Cover image</h5><small>1200×675px works best.</small></div>
          <div class="cover-drop {{ $currentCover ? 'has-img' : '' }}" id="coverDrop">
            <img src="{{ $currentCover ? asset($currentCover) : '' }}" alt="Cover preview" id="coverImg">
            <div class="cd-empty"><i class="fa-solid fa-cloud-arrow-up"></i><b>Drop an image or click to upload</b><small>JPG, PNG, SVG or WebP · max 5MB</small></div>
            <button type="button" class="cd-remove" id="coverRemove" aria-label="Remove image"><i class="fa-solid fa-xmark"></i></button>
            <input type="file" accept="image/*" name="cover" id="coverInput">
          </div>
          <input type="hidden" name="cover_image" id="coverPathInput" value="{{ $currentCover }}">

          <div class="mt-3">
            <label class="form-label" for="postTint">Card Tint</label>
            <select class="form-select form-select-sm" id="postTint" name="cover_tint">
              @foreach (['t-lime' => 'Electric Lime', 't-sky' => 'Sky Blue', 't-violet' => 'Violet', 't-amber' => 'Amber', 't-rose' => 'Rose'] as $tintKey => $tintLabel)
                <option value="{{ $tintKey }}" {{ ($post->cover_tint ?? 't-lime') === $tintKey ? 'selected' : '' }}>{{ $tintLabel }}</option>
              @endforeach
            </select>
          </div>

          <small class="text-muted-c d-block mt-3 mb-2">Or pick from your media:</small>
          <div class="pick-grid js-cover-pick">
            @foreach ($defaultBlogPicks as $pickPath)
              <button type="button" class="pick-img {{ $currentCover === $pickPath ? 'active' : '' }}" data-src="{{ asset($pickPath) }}" data-path="{{ $pickPath }}"><img src="{{ asset($pickPath) }}" alt="" loading="lazy"></button>
            @endforeach
          </div>
        </div>

        @if ($isEdit)
          <div class="a-card st-card" style="border-color:rgba(244,63,94,.35)">
            <div class="st-card-head"><h5>Delete post</h5><small>Permanently remove this article.</small></div>
            <button
              type="button"
              class="btn btn-danger-c btn-sm w-100 js-api-delete"
              data-url="{{ route('api.v1.admin.posts.destroy', $post) }}"
              data-name="{{ $post->title }}"
              data-redirect="{{ route('admin.posts.index') }}"
            ><i class="fa-regular fa-trash-can me-2"></i>Delete post</button>
          </div>
        @endif
      </div>
    </div>
  </div>
</form>

<div class="m-save d-xl-none">
  <button type="button" class="btn btn-ghost js-save-draft">Draft</button>
  <button type="submit" form="contentForm" class="btn btn-accent flex-grow-1"><i class="fa-solid fa-paper-plane me-2"></i>{{ $isEdit ? 'Update post' : 'Publish post' }}</button>
</div>
