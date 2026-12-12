@extends('layouts.admin')

@section('title', 'Services — Admin · khayrul.dev')
@section('page_title', 'Services')

@section('content')
      <div class="page-head">
        <div>
          <div class="crumb-s"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a><span>/</span>Services</div>
          <h1>Services</h1>
          <p>Manage the services, pricing plans and FAQ shown on your Services page.</p>
        </div>
        <div class="head-actions">
          <a href="{{ route('admin.services.create') }}" class="btn btn-accent"><i class="fa-solid fa-plus me-2"></i>Add Service</a>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon lime"><i class="fa-solid fa-layer-group"></i></span><div><b>{{ $services->count() }}</b><small>Total services</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon sky"><i class="fa-solid fa-circle-check"></i></span><div><b>{{ $services->where('is_active', true)->count() }}</b><small>Active</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon violet"><i class="fa-solid fa-tags"></i></span><div><b>{{ $plans->count() }}</b><small>Pricing plans</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="a-card mini-stat"><span class="stat-icon amber"><i class="fa-solid fa-circle-question"></i></span><div><b>{{ $faqs->count() }}</b><small>FAQ items</small></div></div></div>
      </div>

      <div class="pill-tabs js-hash-tabs" role="tablist">
        <button class="active" data-bs-toggle="pill" data-bs-target="#tab-services" data-hash="services" type="button"><i class="fa-solid fa-layer-group me-2"></i>Services <span class="cnt">{{ $services->count() }}</span></button>
        <button data-bs-toggle="pill" data-bs-target="#tab-plans" data-hash="plans" type="button"><i class="fa-solid fa-tags me-2"></i>Pricing Plans <span class="cnt">{{ $plans->count() }}</span></button>
        <button data-bs-toggle="pill" data-bs-target="#tab-faq" data-hash="faq" type="button"><i class="fa-solid fa-circle-question me-2"></i>FAQ <span class="cnt">{{ $faqs->count() }}</span></button>
      </div>

      <div class="tab-content">
        <!-- ============ SERVICES ============ -->
        <div class="tab-pane fade show active" id="tab-services" role="tabpanel">
          <div class="a-card p-0 overflow-hidden">
            <div class="list-toolbar">
              <div class="search-sm"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="svcSearch" placeholder="Search services…" aria-label="Search services"></div>
              <div class="seg" id="svcFilter">
                <button type="button" class="active" data-f="all">All</button>
                <button type="button" data-f="active">Active</button>
                <button type="button" data-f="draft">Draft</button>
              </div>
            </div>
            <div class="table-responsive-md">
              <table class="table a-table stack-table" id="svcTable">
                <thead>
                  <tr>
                    <th>Service</th>
                    <th>Starting price</th>
                    <th>Included</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($services as $service)
                    @php
                      $togglePayload = [
                        'title' => $service->title,
                        'short_desc' => $service->short_desc,
                        'icon' => $service->icon,
                      ];
                    @endphp
                    <tr data-status="{{ $service->is_active ? 'active' : 'draft' }}">
                      <td data-label="Service">
                        <div class="svc-cell">
                          <span class="svc-ico"><i class="{{ $service->icon }}"></i></span>
                          <div>
                            <a href="{{ route('admin.services.edit', $service) }}" class="svc-name">{{ $service->title }}</a>
                            <small>{{ \Illuminate\Support\Str::limit($service->short_desc, 90) }}</small>
                          </div>
                        </div>
                      </td>
                      <td data-label="Starting price">
                        @if ($service->hide_price)
                          <span class="mono text-muted-c">Quote only</span>
                        @elseif ($service->price)
                          <b class="mono">${{ number_format((float) $service->price, 0) }}</b>
                          <small class="d-block text-muted-c">{{ $service->price_unit ?? 'one-time' }}</small>
                        @else
                          <span class="mono">{{ $service->price_label ?: 'Custom' }}</span>
                        @endif
                      </td>
                      <td data-label="Included" class="mono text-nowrap">{{ count($service->features ?? []) }} items</td>
                      <td data-label="Status">
                        <label class="status-sw" title="Publish / unpublish">
                          <span class="form-switch-c">
                            <input
                              type="checkbox"
                              class="js-toggle-service-switch"
                              data-url="{{ route('api.v1.admin.services.update', $service) }}"
                              data-field="is_active"
                              data-payload='@json($togglePayload)'
                              {{ $service->is_active ? 'checked' : '' }}
                            >
                            <span></span>
                          </span>
                          <span class="badge-s {{ $service->is_active ? 'ok' : 'muted' }} js-status-label">{{ $service->is_active ? 'Active' : 'Draft' }}</span>
                        </label>
                      </td>
                      <td data-label="Updated" class="text-nowrap">{{ $service->updated_at?->format('M d, Y') }}</td>
                      <td class="text-end text-nowrap col-actions">
                        <a href="{{ route('admin.services.edit', $service) }}" class="act-btn" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="{{ route('services') }}#{{ $service->slug }}" target="_blank" rel="noopener" class="act-btn" title="View on site"><i class="fa-regular fa-eye"></i></a>
                        <button type="button" class="act-btn danger js-api-delete" data-url="{{ route('api.v1.admin.services.destroy', $service) }}" data-name="{{ $service->title }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="6" class="text-center text-muted-c py-4">No services configured yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="empty-row" id="svcEmpty" style="display:none;"><i class="fa-regular fa-folder-open"></i>No services match your search.</div>
          </div>
        </div>

        <!-- ============ PRICING PLANS ============ -->
        <div class="tab-pane fade" id="tab-plans" role="tabpanel">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <p class="text-muted-c m-0">Packages shown in the "Pricing" section of the Services page.</p>
            <button
              type="button"
              class="btn btn-ghost btn-sm js-open-plan-modal"
              data-action="{{ route('api.v1.admin.plans.store') }}"
            ><i class="fa-solid fa-plus me-2"></i>Add plan</button>
          </div>
          <div class="row g-3" id="planGrid">
            @forelse ($plans as $plan)
              <div class="col-md-6 col-xl-4 plan-col">
                <div class="a-card plan-admin {{ $plan->is_popular ? 'hot' : '' }}">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                      <h5 class="pa-name">{{ $plan->name }}</h5>
                      <small class="pa-sub text-muted-c">{{ $plan->subtitle }}</small>
                    </div>
                    @if ($plan->is_popular)
                      <span class="badge-s ok pa-pop">Popular</span>
                    @endif
                  </div>
                  <div class="pa-price"><b>{{ $plan->price }}</b><small class="mono">{{ $plan->price_note }}</small></div>
                  <ul class="pa-feats">
                    @foreach ($plan->features_json ?? [] as $feat)
                      <li><i class="fa-solid fa-check"></i>{{ $feat }}</li>
                    @endforeach
                  </ul>
                  <div class="d-flex gap-2 mt-auto">
                    <button
                      type="button"
                      class="btn btn-ghost btn-sm flex-grow-1 js-open-plan-modal"
                      data-action="{{ route('api.v1.admin.plans.update', $plan) }}"
                      data-record='@json($plan)'
                    ><i class="fa-regular fa-pen-to-square me-2"></i>Edit plan</button>
                    <button
                      type="button"
                      class="act-btn danger js-api-delete"
                      data-url="{{ route('api.v1.admin.plans.destroy', $plan) }}"
                      data-name="{{ $plan->name }}"
                      title="Delete plan"
                    ><i class="fa-regular fa-trash-can"></i></button>
                  </div>
                </div>
              </div>
            @empty
              <div class="col-12">
                <div class="a-card text-center py-4 text-muted-c">No pricing plans added yet. Click "Add plan" to create one.</div>
              </div>
            @endforelse
          </div>
        </div>

        <!-- ============ FAQ ============ -->
        <div class="tab-pane fade" id="tab-faq" role="tabpanel">
          <div class="a-card">
            <div class="card-head">
              <div><h5>Frequently asked questions</h5><small>Shown on Services, About &amp; Hire Me pages</small></div>
              <button
                type="button"
                class="btn btn-ghost btn-sm js-open-faq-modal"
                data-action="{{ route('api.v1.admin.faqs.store') }}"
              ><i class="fa-solid fa-plus me-2"></i>Add question</button>
            </div>
            <div class="faq-list" id="faqList">
              @forelse ($faqs as $faq)
                <div class="faq-admin">
                  <span class="badge-s muted text-uppercase">{{ $faq->group }}</span>
                  <div class="flex-grow-1 min-w-0">
                    <b class="fq-q">{{ $faq->question }}</b>
                    <p class="fq-a">{{ $faq->answer }}</p>
                  </div>
                  <div class="text-nowrap">
                    <button
                      type="button"
                      class="act-btn js-open-faq-modal"
                      data-action="{{ route('api.v1.admin.faqs.update', $faq) }}"
                      data-record='@json($faq)'
                      title="Edit"
                    ><i class="fa-regular fa-pen-to-square"></i></button>
                    <button
                      type="button"
                      class="act-btn danger js-api-delete"
                      data-url="{{ route('api.v1.admin.faqs.destroy', $faq) }}"
                      data-name="{{ $faq->question }}"
                      title="Delete"
                    ><i class="fa-regular fa-trash-can"></i></button>
                  </div>
                </div>
              @empty
                <p class="text-muted-c small mb-0">No FAQ entries added yet.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- Plan modal -->
      <div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form class="modal-content js-api-form" id="planForm" data-reload="true" novalidate>
            <div class="modal-header"><h5 class="modal-title" id="planModalTitle">Add plan</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-6"><label class="form-label">Plan name <span class="req">*</span></label><input class="form-control" name="name" required><div class="invalid-feedback"></div></div>
                <div class="col-6"><label class="form-label">Price <span class="req">*</span></label><input class="form-control" name="price" placeholder="$299" required><div class="invalid-feedback"></div></div>
                <div class="col-6"><label class="form-label">Price note</label><input class="form-control" name="price_note" placeholder="one-time"></div>
                <div class="col-6 d-flex align-items-end"><label class="switch-row w-100 py-2"><span><b>Most popular</b></span><span class="form-switch-c"><input type="checkbox" name="is_popular" value="1"><span></span></span></label></div>
                <div class="col-12"><label class="form-label">Subtitle</label><input class="form-control" name="subtitle"></div>
                <div class="col-12"><label class="form-label">Features <small class="text-muted-c fw-normal">one per line</small></label><textarea class="form-control" id="planFeaturesText" rows="5"></textarea></div>
              </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save plan</button></div>
          </form>
        </div>
      </div>

      <!-- FAQ modal -->
      <div class="modal fade" id="faqModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <form class="modal-content js-api-form" id="faqForm" data-reload="true" novalidate>
            <div class="modal-header"><h5 class="modal-title" id="faqModalTitle">Add question</h5><button type="button" class="icon-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
            <div class="modal-body">
              <div class="mb-3"><label class="form-label">Question <span class="req">*</span></label><input class="form-control" name="question" required><div class="invalid-feedback"></div></div>
              <div class="mb-3">
                <label class="form-label">Group</label>
                <select class="form-select" name="group">
                  <option value="services">Services page</option>
                  <option value="about">About page</option>
                  <option value="hire">Hire Me page</option>
                  <option value="general">General</option>
                </select>
              </div>
              <div class="mb-0"><label class="form-label">Answer <span class="req">*</span></label><textarea class="form-control" name="answer" rows="4" required></textarea><div class="invalid-feedback"></div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button></div>
          </form>
        </div>
      </div>
@endsection
