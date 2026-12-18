/* =========================================================
   Frontend API Client, CSRF Setup & Shared Helpers
========================================================= */
(function ($) {
  const csrfToken = $('meta[name="csrf-token"]').attr("content") || "";

  function isSameOriginUrl(url) {
    if (!url || /^\/(?!\/)/.test(url)) {
      return true;
    }
    try {
      return new URL(url, window.location.origin).origin === window.location.origin;
    } catch (e) {
      return false;
    }
  }

  $.ajaxSetup({
    beforeSend: function (xhr, settings) {
      if (!isSameOriginUrl(settings.url)) {
        return;
      }
      if (csrfToken) {
        xhr.setRequestHeader("X-CSRF-TOKEN", csrfToken);
      }
      xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
      xhr.setRequestHeader("Accept", "application/json");
      settings.xhrFields = $.extend({}, settings.xhrFields, { withCredentials: true });
    },
  });

  let toastTimer;

  function toast(message) {
    const $toast = $("#toast");
    const $msg = $("#toastMsg");
    if (!$toast.length || !$msg.length) {
      return;
    }

    $msg.text(message);
    $toast.addClass("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      $toast.removeClass("show");
    }, 3400);
  }

  function clearErrors($form) {
    if (!$form || !$form.length) {
      return;
    }
    $form.find(".is-invalid").removeClass("is-invalid");
    $form.find(".invalid-feedback.js-api-err").remove();
  }

  function showErrors($form, xhr, fallbackMessage) {
    clearErrors($form);

    if (xhr && xhr.status === 429) {
      toast("Too many requests. Please wait a minute before trying again.");
      return;
    }

    const res = xhr && xhr.responseJSON ? xhr.responseJSON : null;
    if (xhr && xhr.status === 422 && res && res.errors) {
      let firstMessage = null;
      $.each(res.errors, function (field, messages) {
        const msg = Array.isArray(messages) ? messages[0] : String(messages);
        if (!firstMessage) {
          firstMessage = msg;
        }
        const $input = $form.find('[name="' + field + '"]').first();
        if ($input.length && !$input.hasClass("hp-field")) {
          $input.addClass("is-invalid");
          const $parent = $input.parent();
          const $err = $('<div class="invalid-feedback js-api-err d-block"></div>').text(msg);
          $parent.append($err);
        }
      });
      toast(firstMessage || res.message || fallbackMessage || "Please check your inputs.");
      return;
    }

    toast((res && res.message) || fallbackMessage || "Something went wrong. Please try again.");
  }

  window.FrontendApi = {
    toast: toast,
    clearErrors: clearErrors,
    showErrors: showErrors,
  };
})(jQuery);
