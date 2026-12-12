/* =========================================================
   Newsletter Subscription Module -> POST /api/v1/newsletter
========================================================= */
$(function () {
  $(document).on("submit", "#newsletterForm, .js-subscribe", function (e) {
    e.preventDefault();

    const $form = $(this);
    const endpoint = $form.data("action") || "/api/v1/newsletter";
    const $email = $form.find('input[name="email"]');
    const $btn = $form.find('button[type="submit"]');
    const originalHtml = $btn.html();

    if (window.FrontendApi) {
      window.FrontendApi.clearErrors($form);
    }

    // Honeypot check
    if (($form.find('input[name="website"]').val() || "").trim() !== "") {
      $form[0].reset();
      if (window.FrontendApi) {
        window.FrontendApi.toast("Subscribed! Thanks for joining.");
      }
      return;
    }

    const emailVal = ($email.val() || "").trim();
    if (!emailVal || emailVal.indexOf("@") === -1) {
      $email.addClass("is-invalid");
      if (window.FrontendApi) {
        window.FrontendApi.toast("Please enter a valid email address.");
      }
      return;
    }

    $btn.prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin"></i>');

    $.ajax({
      url: endpoint,
      method: "POST",
      data: $form.serialize(),
    })
      .done(function (res) {
        $form[0].reset();
        if (window.FrontendApi) {
          window.FrontendApi.toast((res && res.message) || "Subscribed! Welcome aboard.");
        }
      })
      .fail(function (xhr) {
        if (window.FrontendApi) {
          window.FrontendApi.showErrors($form, xhr, "Subscription failed. Please try again.");
        }
      })
      .always(function () {
        $btn.prop("disabled", false).html(originalHtml);
      });
  });
});
