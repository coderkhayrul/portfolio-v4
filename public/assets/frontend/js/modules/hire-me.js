jQuery(($) => {
  // Smooth scroll & pre-select engagement package
  $(document).on('click', '.js-select-plan', function () {
    const plan = $(this).data('plan');
    if (plan) {
      $('#hireEngagement').val(plan);
    }

    const target = document.getElementById('discoveryForm');
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    if (typeof window.trackPortfolioEvent === 'function') {
      window.trackPortfolioEvent('hire_me_click', `Plan: ${plan}`);
    }
  });

  // Discovery form AJAX submission
  $('#hireMeForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const url = $form.data('action');
    const $btn = $form.find('button[type="submit"]');
    const origHtml = $btn.html();

    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').text('');
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending…');

    const fd = new FormData($form[0]);

    $.ajax({
      url,
      method: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '',
        Accept: 'application/json',
      },
    })
      .done((res) => {
        $form[0].reset();
        const msg = (res && res.message) || 'Your project brief has been received!';
        if (window.showToast) {
          window.showToast(msg);
        } else if ($('#toast').length && $('#toastMsg').length) {
          $('#toastMsg').text(msg);
          $('#toast').addClass('show');
          setTimeout(() => $('#toast').removeClass('show'), 4000);
        }
      })
      .fail((xhr) => {
        const errors = xhr.responseJSON?.errors || {};
        let firstMsg = xhr.responseJSON?.message || 'Please check your input and try again.';

        Object.entries(errors).forEach(([field, messages]) => {
          const text = Array.isArray(messages) ? messages[0] : String(messages);
          const $input = $form.find(`[name="${field}"]`);
          if ($input.length) {
            $input.addClass('is-invalid');
            $input.closest('.col-12, .col-md-6').find('.invalid-feedback').text(text);
          }
          firstMsg = text;
        });

        if ($('#toast').length && $('#toastMsg').length) {
          $('#toastMsg').text(firstMsg);
          $('#toast').addClass('show');
          setTimeout(() => $('#toast').removeClass('show'), 4500);
        }
      })
      .always(() => {
        $btn.prop('disabled', false).html(origHtml);
      });
  });
});
