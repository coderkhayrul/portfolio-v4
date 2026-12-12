@extends('layouts.admin')

@section('title', 'Skills — Admin · khayrul.dev')
@section('page_title', 'Skills')

@section('content')
@php
  $groupMeta = [
    'frontend' => ['label' => 'Frontend', 'icon' => 'fa-solid fa-display', 'tone' => 'lime'],
    'backend' => ['label' => 'Backend', 'icon' => 'fa-solid fa-server', 'tone' => 'sky'],
    'server' => ['label' => 'Server', 'icon' => 'fa-solid fa-cloud', 'tone' => 'violet'],
  ];

  $skillIcons = [
    'fa-brands fa-laravel' => 'laravel',
    'fa-brands fa-php' => 'php',
    'fa-brands fa-js' => 'js',
    'fa-brands fa-vuejs' => 'vuejs',
    'fa-brands fa-react' => 'react',
    'fa-brands fa-html5' => 'html5',
    'fa-brands fa-css3-alt' => 'css3-alt',
    'fa-brands fa-bootstrap' => 'bootstrap',
    'fa-brands fa-node-js' => 'node-js',
    'fa-brands fa-python' => 'python',
    'fa-brands fa-docker' => 'docker',
    'fa-brands fa-git-alt' => 'git-alt',
    'fa-brands fa-github' => 'github',
    'fa-brands fa-aws' => 'aws',
    'fa-brands fa-ubuntu' => 'ubuntu',
    'fa-brands fa-cloudflare' => 'cloudflare',
    'fa-brands fa-digital-ocean' => 'digital-ocean',
    'fa-brands fa-figma' => 'figma',
    'fa-solid fa-database' => 'database',
    'fa-solid fa-server' => 'server',
    'fa-solid fa-terminal' => 'terminal',
    'fa-solid fa-lock' => 'lock',
    'fa-solid fa-cloud' => 'cloud',
    'fa-solid fa-code' => 'code',
  ];

  $primaryCount = $skills->where('is_primary', true)->count();
  $avgLevel = $skills->isNotEmpty() ? (int) round((float) $skills->avg('proficiency')) : 0;
@endphp

  <div class="page-head">
    <div>
      <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Skills</div>
      <h1>Skills</h1>
      <p>Skills shown in the Toolkit section (home) and Tech Stack (about page). &#9733; = primary stack.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('home') }}#skills" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-regular fa-eye me-2"></i>Preview</a>
      <button type="button" class="btn btn-accent js-open-skill-modal" data-action="{{ route('api.v1.admin.skills.store') }}" data-group="frontend">
        <i class="fa-solid fa-plus me-2"></i>Add Skill
      </button>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon lime"><i class="fa-solid fa-code"></i></span><div><b>{{ $skills->count() }}</b><small>Total skills</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon amber"><i class="fa-solid fa-star"></i></span><div><b>{{ $primaryCount }}</b><small>Primary</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon sky"><i class="fa-solid fa-layer-group"></i></span><div><b>3</b><small>Groups</small></div></div></div>
    <div class="col-6 col-lg-3"><div class="a-card mini-stat h-100"><span class="stat-icon violet"><i class="fa-solid fa-gauge-high"></i></span><div><b>{{ $avgLevel }}%</b><small>Avg. level</small></div></div></div>
  </div>

  <!-- Grouped Skill Cards -->
  <div class="row g-4" id="skillGroups">
    @foreach ($groupMeta as $groupKey => $meta)
      @php $groupSkills = $skills->where('group', $groupKey); @endphp
      <div class="col-lg-6 col-xxl-4">
        <div class="a-card skill-group-c" data-group="{{ $groupKey }}">
          <div class="card-head mb-3">
            <div class="d-flex align-items-center gap-2">
              <span class="stat-icon {{ $meta['tone'] }}" style="width:38px;height:38px"><i class="{{ $meta['icon'] }}"></i></span>
              <div>
                <h5 class="m-0">{{ $meta['label'] }}</h5>
                <small>{{ $groupSkills->count() }} skills</small>
              </div>
            </div>
            <button
              type="button"
              class="btn btn-ghost btn-sm js-open-skill-modal"
              data-action="{{ route('api.v1.admin.skills.store') }}"
              data-group="{{ $groupKey }}"
              title="Add {{ $meta['label'] }} skill"
            ><i class="fa-solid fa-plus"></i></button>
          </div>

          <div class="skill-list">
            @forelse ($groupSkills as $skill)
              @php $color = $skill->icon_color ?: '#c6f432'; @endphp
              <div class="skill-row">
                <span class="sk-ico" style="--c:{{ $color }}"><i class="{{ $skill->icon_class ?: 'fa-solid fa-code' }}"></i></span>
                <div class="sk-main">
                  <div class="sk-top">
                    <b>{{ $skill->name }}</b>
                    @if ($skill->is_primary)
                      <i class="fa-solid fa-star sk-prim" title="Primary skill"></i>
                    @endif
                    <span class="mono">{{ $skill->proficiency }}%</span>
                  </div>
                  <div class="sk-bar"><span style="width:{{ $skill->proficiency }}%"></span></div>
                </div>
                <button
                  type="button"
                  class="act-btn js-open-skill-modal"
                  data-action="{{ route('api.v1.admin.skills.update', $skill) }}"
                  data-record='@json($skill)'
                  title="Edit"
                ><i class="fa-regular fa-pen-to-square"></i></button>
                <button
                  type="button"
                  class="act-btn danger js-api-delete"
                  data-url="{{ route('api.v1.admin.skills.destroy', $skill) }}"
                  data-name="{{ $skill->name }}"
                  title="Delete"
                ><i class="fa-regular fa-trash-can"></i></button>
              </div>
            @empty
              <p class="text-muted-c small m-0 py-3 text-center">No {{ strtolower($meta['label']) }} skills added yet.</p>
            @endforelse
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Skill Modal -->
  <div class="modal fade" id="skillModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content js-api-form" id="skillForm" data-reload="true" novalidate>
        <div class="modal-header">
          <h5 class="modal-title"><span class="js-modal-title">Add skill</span></h5>
          <button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label" for="skName">Skill name <span class="req">*</span></label>
              <input class="form-control" id="skName" name="name" required>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="skGroup">Group <span class="req">*</span></label>
              <select class="form-select" id="skGroup" name="group" required>
                <option value="frontend">Frontend</option>
                <option value="backend">Backend</option>
                <option value="server">Server</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label" for="skProfRange">Level <span class="mono text-accent" id="lvlOut">80%</span></label>
              <input type="range" class="form-range range-c" id="skProfRange" name="proficiency" min="1" max="100" step="1" value="80">
            </div>
            <div class="col-6">
              <label class="form-label" for="skColorPicker">Icon color</label>
              <input type="color" class="form-control form-control-color w-100" id="skColorPicker" name="icon_color" value="#c6f432">
            </div>
            <div class="col-3">
              <label class="form-label" for="skOrderInput">Order</label>
              <input type="number" class="form-control" id="skOrderInput" name="sort_order" value="0" min="0">
            </div>
            <div class="col-3 d-flex align-items-end">
              <div class="sk-preview" id="skPreview" style="color:#c6f432"><i class="fa-solid fa-code"></i></div>
            </div>
            <div class="col-12">
              <label class="form-label">Icon</label>
              <div class="icon-grid wide">
                @foreach ($skillIcons as $iconClass => $iconTitle)
                  <label class="icon-opt" title="{{ $iconTitle }}">
                    <input type="radio" name="icon_class" value="{{ $iconClass }}" {{ $iconClass === 'fa-solid fa-code' ? 'checked' : '' }}>
                    <span><i class="{{ $iconClass }}"></i></span>
                  </label>
                @endforeach
              </div>
            </div>
            <div class="col-12">
              <label class="switch-row">
                <span><b>Primary skill &#9733;</b><small>Highlighted as part of your main stack</small></span>
                <span class="form-switch-c">
                  <input type="hidden" name="is_primary" value="0">
                  <input type="checkbox" class="js-bool-input" id="skPrimarySwitch" name="is_primary" value="1"><span></span>
                </span>
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save skill</button>
        </div>
      </form>
    </div>
  </div>
@endsection
