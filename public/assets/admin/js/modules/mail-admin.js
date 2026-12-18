jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  // Show/hide password toggle
  $(document).on('click', '.js-toggle-pw', function () {
    const target = $(this).data('target');
    const $input = $(target);
    if (!$input.length) return;
    const isPw = $input.attr('type') === 'password';
    $input.attr('type', isPw ? 'text' : 'password');
    $(this).find('i').attr('class', isPw ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye');
  });

  // Save dynamic SMTP mail settings
  $('#mailSettingsForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving…');

    $.ajax({
      url: $form.attr('data-action'),
      method: 'POST',
      data: {
        mail_is_active: $form.find('[name="mail_is_active"]').is(':checked') ? 1 : 0,
        mail_driver: $('#mailDriver').val(),
        mail_host: $('#mailHost').val(),
        mail_port: $('#mailPort').val(),
        mail_encryption: $('#mailEncryption').val(),
        mail_username: $('#mailUsername').val(),
        mail_password: $('#mailPassword').val(),
        mail_from_address: $('#mailFromAddr').val(),
        mail_from_name: $('#mailFromName').val(),
        mail_reply_to: $('#mailReplyTo').val(),
      },
    })
      .done((res) => {
        api.toast((res && res.message) || 'Mail settings saved.');
        $('#mailPassword').val('');
      })
      .fail((xhr) => api.showErrors($form, xhr))
      .always(() => $btn.prop('disabled', false).html(origHtml));
  });

  // Send diagnostic test email
  $('#testMailForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending…');

    $.ajax({
      url: $form.attr('data-action'),
      method: 'POST',
      data: { test_email: $('#testMailTo').val() },
    })
      .done((res) => api.toast((res && res.message) || 'Test email sent!'))
      .fail((xhr) => {
        const msg = xhr.responseJSON?.message || 'Test email failed.';
        api.toast(msg, true);
      })
      .always(() => $btn.prop('disabled', false).html(origHtml));
  });

  // Quick-pick recipient in Compose Email modal
  $(document).on('change', '#quickContactPick', function () {
    const email = $(this).val() || '';
    const name = $(this).find('option:selected').data('name') || '';
    if (email) {
      $('#composeEmail').val(email);
      $('#composeName').val(name);
    }
  });

  // Compose & send direct customer email
  $('#composeEmailForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending…');

    const fd = new FormData($form[0]);

    $.ajax({
      url: $form.attr('data-action'),
      method: 'POST',
      data: fd,
      processData: false,
      contentType: false,
    })
      .done((res) => {
        api.toast((res && res.message) || 'Email sent.');
        $form[0].reset();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('composeEmailModal')).hide();
        setTimeout(() => window.location.reload(), 450);
      })
      .fail((xhr) => api.showErrors($form, xhr))
      .always(() => $btn.prop('disabled', false).html(origHtml));
  });
});
