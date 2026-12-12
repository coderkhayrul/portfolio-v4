@php
  $isEdit = isset($post);
  $selectedTags = $isEdit ? $post->tags->pluck('id')->all() : [];
@endphp

<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label" for="postTitle">Title *</label>
    <input type="text" class="form-control" id="postTitle" name="title" value="{{ $post->title ?? '' }}" required>
    <div class="invalid-feedback"></div>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="postSlug">Slug</label>
    <input type="text" class="form-control" id="postSlug" name="slug" value="{{ $post->slug ?? '' }}" placeholder="auto-generated-from-title">
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-md-4">
    <label class="form-label" for="postCategory">Category</label>
    <select class="form-select" id="postCategory" name="category_id">
      <option value="">Select category…</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ ($post->category_id ?? null) === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="postStatus">Status *</label>
    <select class="form-select" id="postStatus" name="status" required>
      @foreach (['published' => 'Published', 'scheduled' => 'Scheduled', 'draft' => 'Draft'] as $value => $label)
        <option value="{{ $value }}" {{ ($post->status ?? 'published') === $value ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="postReadTime">Read Time (minutes)</label>
    <input type="number" class="form-control" id="postReadTime" name="read_time" value="{{ $post->read_time ?? 5 }}" min="1" max="120">
  </div>

  <div class="col-md-6">
    <label class="form-label" for="postCover">Cover Image Path</label>
    <input type="text" class="form-control" id="postCover" name="cover_image" value="{{ $post->cover_image ?? '' }}" placeholder="assets/frontend/img/blog/...">
  </div>
  <div class="col-md-6">
    <label class="form-label" for="postPublishedAt">Publish Date</label>
    <input type="datetime-local" class="form-control" id="postPublishedAt" name="published_at" value="{{ isset($post?->published_at) ? $post->published_at->format('Y-m-d\TH:i') : '' }}">
  </div>

  <div class="col-12">
    <label class="form-label" for="postExcerpt">Excerpt *</label>
    <textarea class="form-control" id="postExcerpt" name="excerpt" rows="2" required>{{ $post->excerpt ?? '' }}</textarea>
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-12">
    <label class="form-label" for="postContent">Article Content (HTML) *</label>
    <textarea class="form-control mono" id="postContent" name="content" rows="10" required>{{ $post->content ?? '' }}</textarea>
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-md-8">
    <label class="form-label">Tags</label>
    <div class="d-flex flex-wrap gap-2">
      @foreach ($tags as $tag)
        <label class="badge-s muted" style="cursor:pointer;">
          <input type="checkbox" class="form-check-input me-1" name="tag_ids[]" value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags, true) ? 'checked' : '' }}>
          {{ $tag->name }}
        </label>
      @endforeach
    </div>
  </div>

  <div class="col-md-4 d-flex align-items-center pt-3">
    <div class="form-check form-switch">
      <input type="hidden" name="is_featured" value="0">
      <input class="form-check-input" type="checkbox" id="postFeatured" name="is_featured" value="1" {{ !empty($post?->is_featured) ? 'checked' : '' }}>
      <label class="form-check-label" for="postFeatured">Featured Article</label>
    </div>
  </div>
</div>
