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
    },

    showErrors($form, xhr) {
      const json = xhr.responseJSON || {};
      const errors = json.errors || {};
      const firstKey = Object.keys(errors)[0];

      Object.entries(errors).forEach(([field, messages]) => {
        const $input = $form.find(`[name="${field}"], [name="${field}[]"]`).first();
        if ($input.length) {
          $input.addClass("is-invalid");
          $input.closest("div").find(".invalid-feedback").text(messages[0] || "Invalid value.");
        }
      });

      const msg = (firstKey && errors[firstKey][0]) || json.message || "Request failed. Please check your input.";
      this.toast(msg);
    },
  };
});
