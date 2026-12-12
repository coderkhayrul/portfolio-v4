/* =========================================================
   Blog Comment Module -> POST /api/v1/blog/{slug}/comments
========================================================= */
$(function () {
  const $form = $("#commentForm");
  if (!$form.length) {
    return;
  }

  const endpoint = $form.data("action");
  if (!endpoint) {
    return;
  }

  const $btn = $form.find('button[type="submit"]');
  const defaultBtnHtml = $btn.html();

  $form.on("submit", function (e) {
    e.preventDefault();

    if (window.FrontendApi) {
      window.FrontendApi.clearErrors($form);
    }

    // Honeypot trap
    if (($form.find('input[name="website"]').val() || "").trim() !== "") {
      $form[0].reset();
      if (window.FrontendApi) {
        window.FrontendApi.toast("Thanks for your comment!");
      }
      return;
    }

    const name = ($form.find('[name="name"]').val() || "").trim();
    const email = ($form.find('[name="email"]').val() || "").trim();
    const body = ($form.find('[name="body"]').val() || "").trim();

    if (!name || !email || !body) {
      $form.find("[required]").each(function () {
        if (!($(this).val() || "").trim()) {
          $(this).addClass("is-invalid");
        }
      });
      if (window.FrontendApi) {
        window.FrontendApi.toast("Please fill in your name, email, and comment.");
      }
      return;
    }

    $btn.prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i>Posting...');

    $.ajax({
      url: endpoint,
      method: "POST",
      data: $form.serialize(),
    })
      .done(function (res) {
        $form[0].reset();
        if (window.FrontendApi) {
          window.FrontendApi.toast(
            (res && res.message) || "Comment submitted and pending approval. Thank you!"
          );
        }
      })
      .fail(function (xhr) {
        if (window.FrontendApi) {
          window.FrontendApi.showErrors($form, xhr, "Unable to post comment. Please try again.");
        }
      })
      .always(function () {
        $btn.prop("disabled", false).html(defaultBtnHtml);
      });
  });

  $form.on("input", "input, textarea", function () {
    const $el = $(this);
    if ($el.hasClass("is-invalid")) {
      $el.removeClass("is-invalid");
      $el.parent().find(".invalid-feedback.js-api-err").remove();
    }
  });
});
