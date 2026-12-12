/* =========================================================
   Contact Form Module -> POST /api/v1/contact
========================================================= */
$(function () {
  const $form = $("#contactForm");
  if (!$form.length) {
    return;
  }

  const endpoint = $form.data("action") || "/api/v1/contact";
  const $submitBtn = $("#sendBtn");
  const defaultBtnHtml = $submitBtn.html();

  $form.on("submit", function (e) {
    e.preventDefault();

    if (window.FrontendApi) {
      window.FrontendApi.clearErrors($form);
    }

    // Honeypot bot trap
    if (($form.find('input[name="website"]').val() || "").trim() !== "") {
      $form[0].reset();
      if (window.FrontendApi) {
        window.FrontendApi.toast("Message received. Thank you!");
      }
      return;
    }

    const name = ($form.find('[name="name"]').val() || "").trim();
    const email = ($form.find('[name="email"]').val() || "").trim();
    const message = ($form.find('[name="message"]').val() || "").trim();

    if (!name || !email || !message) {
      $form.find("[required]").each(function () {
        if (!($(this).val() || "").trim()) {
          $(this).addClass("is-invalid");
        }
      });
      if (window.FrontendApi) {
        window.FrontendApi.toast("Please fill in your name, email, and project details.");
      }
      return;
    }

    $submitBtn.prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Sending...');

    $.ajax({
      url: endpoint,
      method: "POST",
      data: $form.serialize(),
    })
      .done(function (res) {
        $form[0].reset();
        if (window.FrontendApi) {
          window.FrontendApi.toast(
            (res && res.message) || "Message sent! Khayrul will reply within 24 hours."
          );
        }
      })
      .fail(function (xhr) {
        if (window.FrontendApi) {
          window.FrontendApi.showErrors($form, xhr, "Could not send message. Please try again.");
        }
      })
      .always(function () {
        $submitBtn.prop("disabled", false).html(defaultBtnHtml);
      });
  });

  $form.on("input change", "input, textarea, select", function () {
    const $el = $(this);
    if ($el.hasClass("is-invalid")) {
      $el.removeClass("is-invalid");
      $el.parent().find(".invalid-feedback.js-api-err").remove();
    }
  });
});
