@php
  $isEdit = isset($project);
  $selectedTags = $isEdit ? $project->tags->pluck('id')->all() : [];
@endphp

<div class="row g-3">
  <div class="col-md-8">
    <label class="form-label" for="pTitle">Project Title *</label>
    <input type="text" class="form-control" id="pTitle" name="title" value="{{ $project->title ?? '' }}" required>
    <div class="invalid-feedback"></div>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pSlug">Slug</label>
    <input type="text" class="form-control" id="pSlug" name="slug" value="{{ $project->slug ?? '' }}" placeholder="auto-generated-from-title">
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-md-4">
    <label class="form-label" for="pCategory">Category</label>
    <select class="form-select" id="pCategory" name="category_id">
      <option value="">Select category…</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ ($project->category_id ?? null) === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
      @endforeach
    </select>
    <div class="invalid-feedback"></div>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pStatus">Status *</label>
    <select class="form-select" id="pStatus" name="status" required>
      @foreach (['published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived'] as $value => $label)
        <option value="{{ $value }}" {{ ($project->status ?? 'published') === $value ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
    <div class="invalid-feedback"></div>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pYear">Year</label>
    <input type="text" class="form-control" id="pYear" name="year" value="{{ $project->year ?? date('Y') }}">
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-12">
    <label class="form-label" for="pSummary">Summary *</label>
    <textarea class="form-control" id="pSummary" name="summary" rows="3" required>{{ $project->summary ?? '' }}</textarea>
    <div class="invalid-feedback"></div>
  </div>

  <div class="col-md-4">
    <label class="form-label" for="pClient">Client</label>
    <input type="text" class="form-control" id="pClient" name="client" value="{{ $project->client ?? '' }}">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pRole">Role</label>
    <input type="text" class="form-control" id="pRole" name="role" value="{{ $project->role ?? '' }}">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pTimeline">Timeline</label>
    <input type="text" class="form-control" id="pTimeline" name="timeline" value="{{ $project->timeline ?? '' }}">
  </div>

  <div class="col-md-4">
    <label class="form-label" for="pThumbnail">Thumbnail Path</label>
    <input type="text" class="form-control" id="pThumbnail" name="thumbnail" value="{{ $project->thumbnail ?? '' }}" placeholder="assets/frontend/img/projects/...">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pLiveUrl">Live URL</label>
    <input type="url" class="form-control" id="pLiveUrl" name="live_url" value="{{ $project->live_url ?? '' }}">
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pGithubUrl">GitHub URL</label>
    <input type="url" class="form-control" id="pGithubUrl" name="github_url" value="{{ $project->github_url ?? '' }}">
  </div>

  <div class="col-md-4">
    <label class="form-label" for="pChallenge">Challenge</label>
    <textarea class="form-control" id="pChallenge" name="challenge" rows="4">{{ $project->challenge ?? '' }}</textarea>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pApproach">Approach</label>
    <textarea class="form-control" id="pApproach" name="approach" rows="4">{{ $project->approach ?? '' }}</textarea>
  </div>
  <div class="col-md-4">
    <label class="form-label" for="pOutcome">Outcome</label>
    <textarea class="form-control" id="pOutcome" name="outcome" rows="4">{{ $project->outcome ?? '' }}</textarea>
  </div>

  <div class="col-md-6">
    <label class="form-label" for="pTechStack">Tech Stack (comma-separated)</label>
    <input type="text" class="form-control js-csv-array" id="pTechStack" data-target="tech_stack_json" value="{{ implode(', ', $project->tech_stack_json ?? []) }}" placeholder="Laravel, MySQL, Vue.js, Redis">
  </div>
  <div class="col-md-6">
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

  <div class="col-md-6 d-flex align-items-center gap-4 pt-2">
    <div class="form-check form-switch">
      <input type="hidden" name="is_flagship" value="0">
      <input class="form-check-input" type="checkbox" id="pFlagship" name="is_flagship" value="1" {{ !empty($project?->is_flagship) ? 'checked' : '' }}>
      <label class="form-check-label" for="pFlagship">Flagship Project</label>
    </div>
    <div class="form-check form-switch">
      <input type="hidden" name="is_featured" value="0">
      <input class="form-check-input" type="checkbox" id="pFeatured" name="is_featured" value="1" {{ !empty($project?->is_featured) ? 'checked' : '' }}>
      <label class="form-check-label" for="pFeatured">Featured</label>
    </div>
  </div>
  <div class="col-md-6">
    <label class="form-label" for="pSort">Sort Order</label>
    <input type="number" class="form-control" id="pSort" name="sort_order" value="{{ $project->sort_order ?? 0 }}" min="0">
  </div>
</div>
