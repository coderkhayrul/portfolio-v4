/* =========================================================
   Admin API Client & Shared AJAX Helpers
========================================================= */
$(function () {
  const csrfToken = $('meta[name="csrf-token"]').attr("content");

  $.ajaxSetup({
    headers: {
      "X-CSRF-TOKEN": csrfToken || "",
      "X-Requested-With": "XMLHttpRequest",
      "Accept": "application/json",
    },
    xhrFields: {
      withCredentials: true,
    },
  });

  window.AdminApi = {
    toast(message) {
      if (typeof window.adminToast === "function") {
        window.adminToast(message);
        return;
      }
      $("#toastMsg").text(message);
      $("#toast").addClass("show");
      setTimeout(() => $("#toast").removeClass("show"), 2800);
    },

    clearErrors($form) {
      $form.find(".is-invalid").removeClass("is-invalid");
      $form.find(".invalid-feedback").text("");
      $form.find(".invalid-feedback.js-api-err").remove();
    },

    showErrors($form, xhr) {
      if (xhr && xhr.status === 429) {
        this.toast("Too many requests. Please wait a moment and try again.");
        return;
      }

      const json = (xhr && xhr.responseJSON) || {};
      const errors = json.errors || {};
      const firstKey = Object.keys(errors)[0];

      Object.entries(errors).forEach(([field, messages]) => {
        const $input = $form.find(`[name="${field}"], [name="${field}[]"]`).first();
        if ($input.length) {
          $input.addClass("is-invalid");
          const $wrap = $input.closest("div");
          let $fb = $wrap.find(".invalid-feedback").first();
          if (!$fb.length) {
            $fb = $('<div class="invalid-feedback js-api-err d-block"></div>').appendTo($wrap);
          }
          $fb.text(messages[0] || "Invalid value.").addClass("d-block");
        }
      });

      const msg = (firstKey && errors[firstKey][0]) || json.message || "Request failed. Please check your input.";
      this.toast(msg);
    },
  };
});
