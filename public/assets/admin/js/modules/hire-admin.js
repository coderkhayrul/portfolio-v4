jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  // Inspect & update Hire Inquiry
  $(document).on('click', '.js-open-inquiry', function () {
    const $btn = $(this);
    const inq = $btn.data('inquiry') || {};
    const url = $btn.data('url');
    const attUrl = $btn.data('attachment-url');

    $('#inquiryUpdateForm').attr('data-url', url);
    $('#inqModalTitle').text(`Inquiry · ${inq.name || ''}`);
    $('#inqName').text(inq.name || '—');
    $('#inqContact').text([inq.email, inq.phone, inq.company_name].filter(Boolean).join(' · ') || '—');
    $('#inqEngagement').text(`${inq.engagement_type || ''} / ${inq.service_needed || ''}`);
    $('#inqMeta').text([inq.budget_range, inq.timeline].filter(Boolean).join(' · ') || '—');
    $('#inqBrief').text(inq.project_brief || '');
    $('#inqStatus').val(inq.status || 'new');
    $('#inqNotes').val(inq.admin_notes || '');

    if (attUrl) {
      $('#inqAttachmentLink').attr('href', attUrl).removeClass('d-none');
    } else {
      $('#inqAttachmentLink').addClass('d-none');
    }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('inquiryModal')).show();
  });

  $('#inquiryUpdateForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const url = $form.attr('data-url');
    if (!url) return;

    $.ajax({
      url,
      method: 'PUT',
      data: {
        status: $('#inqStatus').val(),
        admin_notes: $('#inqNotes').val(),
      },
    })
      .done((res) => {
        api.toast((res && res.message) || 'Inquiry updated.');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('inquiryModal')).hide();
        setTimeout(() => window.location.reload(), 400);
      })
      .fail((xhr) => api.showErrors($form, xhr));
  });

  // Open Engagement Package modal (Create / Edit)
  $(document).on('click', '.js-open-hire-pkg', function () {
    const $btn = $(this);
    const mode = $btn.data('mode');
    const url = $btn.data('url');
    const pkg = $btn.data('package') || {};
    const $form = $('#hirePackageForm');

    $form[0].reset();
    $form.attr('data-url', url).attr('data-method', mode === 'edit' ? 'PUT' : 'POST');
    $('#hpModalTitle').text(mode === 'edit' ? 'Edit Engagement Package' : 'Add Engagement Package');

    if (mode === 'edit') {
      $form.find('[name="title"]').val(pkg.title || '');
      $form.find('[name="subtitle"]').val(pkg.subtitle || '');
      $form.find('[name="price_label"]').val(pkg.price_label || '');
      $form.find('[name="billing_cycle"]').val(pkg.billing_cycle || 'fixed');
      $form.find('[name="badge_text"]').val(pkg.badge_text || '');
      $form.find('[name="icon_class"]').val(pkg.icon_class || 'fa-solid fa-rocket');
      $form.find('[name="sort_order"]').val(pkg.sort_order ?? 1);
      $form.find('[name="features_text"]').val(Array.isArray(pkg.features_json) ? pkg.features_json.join('\n') : '');
      $form.find('[name="is_featured"]').prop('checked', Boolean(pkg.is_featured));
      $form.find('[name="is_active"]').prop('checked', pkg.is_active !== false);
    }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('hirePackageModal')).show();
  });

  $('#hirePackageForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const url = $form.attr('data-url');
    const method = $form.attr('data-method') || 'POST';

    const features = ($form.find('[name="features_text"]').val() || '')
      .split(/\r?\n/)
      .map((v) => v.trim())
      .filter(Boolean);

    $.ajax({
      url,
      method,
      data: {
        title: $form.find('[name="title"]').val(),
        subtitle: $form.find('[name="subtitle"]').val(),
        price_label: $form.find('[name="price_label"]').val(),
        billing_cycle: $form.find('[name="billing_cycle"]').val(),
        badge_text: $form.find('[name="badge_text"]').val(),
        icon_class: $form.find('[name="icon_class"]').val(),
        sort_order: Number($form.find('[name="sort_order"]').val() || 0),
        features_json: features,
        is_featured: $form.find('[name="is_featured"]').is(':checked') ? 1 : 0,
        is_active: $form.find('[name="is_active"]').is(':checked') ? 1 : 0,
      },
    })
      .done((res) => {
        api.toast((res && res.message) || 'Package saved.');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('hirePackageModal')).hide();
        setTimeout(() => window.location.reload(), 400);
      })
      .fail((xhr) => api.showErrors($form, xhr));
  });

  // Dynamic FAQ rows
  $('#addHireFaqBtn').on('click', () => {
    $('#hireFaqRows').append(`
      <div class="p-3 rounded-3 hire-faq-row" style="background:var(--card-2);border:1px solid var(--border);">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="mono small text-muted-c">FAQ Item</span>
          <button type="button" class="act-btn danger js-remove-faq" title="Remove FAQ"><i class="fa-regular fa-trash-can"></i></button>
        </div>
        <input type="text" class="form-control mb-2 js-faq-q" placeholder="Question">
        <textarea class="form-control js-faq-a" rows="2" placeholder="Answer"></textarea>
      </div>
    `);
  });

  $(document).on('click', '.js-remove-faq', function () {
    $(this).closest('.hire-faq-row').remove();
  });

  // Save Hire Me page settings & FAQs
  $('#hireSettingsForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const faqs = [];

    $('.hire-faq-row').each(function () {
      const q = ($(this).find('.js-faq-q').val() || '').trim();
      const a = ($(this).find('.js-faq-a').val() || '').trim();
      if (q && a) {
        faqs.push({ question: q, answer: a });
      }
    });

    $.ajax({
      url: $form.attr('data-action'),
      method: 'PUT',
      data: {
        hire_is_available: $form.find('input[type="checkbox"][name="hire_is_available"]').is(':checked') ? 1 : 0,
        hire_status_text: $('#hsStatusText').val(),
        hire_response_time: $('#hsReplyTime').val(),
        hire_hero_title: $('#hsHeroTitle').val(),
        hire_hero_subtitle: $('#hsHeroSub').val(),
        hire_booking_url: $('#hsBooking').val(),
        hire_faqs_json: faqs,
      },
    })
      .done((res) => api.toast((res && res.message) || 'Hire Me settings saved.'))
      .fail((xhr) => api.showErrors($form, xhr));
  });
});
