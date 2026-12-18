jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  let activeRow = null;

  $(document).on('click', '.js-open-newsletter-modal', function () {
    const $btn = $(this);
    const mode = $btn.data('mode') || 'all';
    const $form = $('#sendNewsletterForm');

    $form[0].reset();
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').text('');
    $('#snRecipientMode').val(mode);

    if (mode === 'individual') {
      activeRow = $btn.closest('tr');
      const id = $btn.data('subscriber-id');
      const name = $btn.data('subscriber-name') || '';
      const email = $btn.data('subscriber-email') || '';
      $('#snSubscriberId').val(id);
      $('#snModalTitle').text('Send Newsletter to Subscriber');
      $('#snRecipientHint').text('Direct branded email with one-click unsubscribe link.');
      $('#snIndividualBadge').text(`${name} <${email}>`);
      $('#snIndividualBadgeWrap').removeClass('d-none');
    } else {
      activeRow = null;
      $('#snSubscriberId').val('');
      $('#snModalTitle').text('Broadcast Newsletter to All Active');
      $('#snRecipientHint').text('Sends a branded email with unsubscribe link to every active subscriber.');
      $('#snIndividualBadgeWrap').addClass('d-none');
    }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('sendNewsletterModal')).show();
  });

  $('#sendNewsletterForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const origHtml = $btn.html();

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending…');

    $.ajax({
      url: $form.attr('data-action'),
      method: 'POST',
      data: $form.serialize(),
    })
      .done((res) => {
        api.toast((res && res.message) || 'Newsletter sent.');
        if (activeRow && activeRow.length && res?.data?.last_sent_at) {
          activeRow.find('.js-last-sent').text(res.data.last_sent_at);
        }
        bootstrap.Modal.getOrCreateInstance(document.getElementById('sendNewsletterModal')).hide();
      })
      .fail((xhr) => api.showErrors($form, xhr))
      .always(() => $btn.prop('disabled', false).html(origHtml));
  });
});
