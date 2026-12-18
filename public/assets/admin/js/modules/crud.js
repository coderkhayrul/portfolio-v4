/* =========================================================
   Admin CRUD Module — Forms, Multipart Uploads, Modals & Delete Confirmations
========================================================= */
$(function () {
  const api = window.AdminApi;

  // Create modal trigger
  $(document).on("click", ".js-open-create-modal", function () {
    const $btn = $(this);
    const $modal = $($btn.data("modal"));
    const $form = $modal.find("form");

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", "POST");
    $modal.find(".modal-title").text($btn.data("title") || "Create");
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  // Edit modal trigger
  $(document).on("click", ".js-open-edit-modal", function () {
    const $btn = $(this);
    const $modal = $($btn.data("modal"));
    const $form = $modal.find("form");
    const record = $btn.data("record") || {};

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", $btn.data("method") || "PUT");
    $modal.find(".modal-title").text($btn.data("title") || "Edit");

    Object.entries(record).forEach(([key, value]) => {
      const $field = $form.find(`[name="${key}"]`);
      if (!$field.length) {
        const $csv = $form.find(`.js-csv-array[data-target="${key}"]`);
        if ($csv.length && Array.isArray(value)) {
          $csv.val(value.join(", "));
        }
        return;
      }

      const $checkbox = $field.filter('[type="checkbox"]');
      if ($checkbox.length) {
        $checkbox.prop("checked", Boolean(value));
      } else {
        $field.val(value === null ? "" : value);
      }
    });

    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  // Generic AJAX form submission (.js-api-form) — supports JSON-like serialized OR multipart FormData
  $(document).on("submit", ".js-api-form", function (e) {
    e.preventDefault();
    const $form = $(this);
    const action = $form.attr("data-action");
    const method = ($form.attr("data-method") || "POST").toUpperCase();
    const redirectUrl = $form.attr("data-redirect");
    const shouldReload = $form.attr("data-reload") === "true";

    if (!action) return;

    api.clearErrors($form);

    // Trigger pre-submit hook for repeaters / metric pairs / custom serialization
    $form.trigger("admin:beforeSubmit");

    // Sync comma-separated array helpers into hidden array inputs
    $form.find(".js-generated-csv").remove();
    $form.find(".js-csv-array").each(function () {
      const target = $(this).data("target");
      const values = ($(this).val() || "").split(",").map((v) => $.trim(v)).filter(Boolean);
      values.forEach((val) => {
        $("<input>", {
          type: "hidden",
          name: `${target}[]`,
          value: val,
          class: "js-generated-csv",
        }).appendTo($form);
      });
    });

    const hasMultipart =
      $form.attr("enctype") === "multipart/form-data" ||
      $form.find('input[type="file"]').toArray().some((el) => el.files && el.files.length > 0);

    const $submit = $form.find('button[type="submit"], button[form="' + $form.attr("id") + '"]').first();
    const originalHtml = $submit.html();
    $submit.prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving…');

    let ajaxOptions;
    if (hasMultipart) {
      const fd = new FormData($form[0]);
      // Ensure unchecked boolean checkboxes inside FormData send 0 explicitly when marked .js-bool-input
      $form.find('input[type="checkbox"].js-bool-input').each(function () {
        if (!this.checked && this.name) {
          fd.set(this.name, "0");
        }
      });
      if (method !== "POST") {
        fd.set("_method", method);
      }
      ajaxOptions = {
        url: action,
        method: "POST",
        data: fd,
        processData: false,
        contentType: false,
      };
    } else {
      ajaxOptions = {
        url: action,
        method: method,
        data: $form.serialize(),
      };
    }

    $.ajax(ajaxOptions)
      .done((res) => {
        api.toast((res && res.message) || "Saved successfully.");
        if (res && res.user) {
          if (res.user.name) $(".js-admin-name").text(res.user.name);
          if (res.user.email) $(".js-admin-email").text(res.user.email);
          if (res.user.job_title) $(".js-admin-title").text(res.user.job_title);
          if (res.user.avatar_url) $(".js-admin-avatar").attr("src", res.user.avatar_url);
        }
        if ($form.attr("data-reset") === "true") {
          $form[0].reset();
        }
        const modalEl = $form.closest(".modal")[0];
        if (modalEl) {
          bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
        if (redirectUrl) {
          setTimeout(() => { window.location.href = redirectUrl; }, 450);
        } else if (shouldReload) {
          setTimeout(() => { window.location.reload(); }, 450);
        }
      })
      .fail((xhr) => {
        api.showErrors($form, xhr);
      })
      .always(() => {
        $submit.prop("disabled", false).html(originalHtml);
      });
  });

  // Delete confirmation modal flow (.js-api-delete)
  let pendingDelete = null;
  $(document).on("click", ".js-api-delete", function () {
    const $btn = $(this);
    pendingDelete = {
      url: $btn.data("url"),
      redirect: $btn.data("redirect") || "",
      $row: $btn.closest("tr, [data-media-card], .plan-col, .faq-admin, .page-row, .redirect-row, .tag-pill, .job, .skill-row, .repo-row, .prod-col"),
    };
    const itemName = $btn.data("name") || "this item";
    $("#confirmDeleteMessage").text(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`);
    bootstrap.Modal.getOrCreateInstance(document.getElementById("confirmDeleteModal")).show();
  });

  $("#confirmDeleteBtn").on("click", function () {
    if (!pendingDelete || !pendingDelete.url) return;
    const $btn = $(this);
    const { url, $row, redirect } = pendingDelete;

    $btn.prop("disabled", true).text("Deleting…");
    $.ajax({
      url: url,
      method: "DELETE",
    })
      .done((res) => {
        bootstrap.Modal.getOrCreateInstance(document.getElementById("confirmDeleteModal")).hide();
        if (redirect) {
          api.toast((res && res.message) || "Deleted successfully.");
          setTimeout(() => { window.location.href = redirect; }, 450);
          return;
        }
        if ($row && $row.length) {
          $row.fadeOut(220, () => $row.remove());
        }
        api.toast((res && res.message) || "Deleted successfully.");
      })
      .fail((xhr) => {
        api.showErrors($(), xhr);
      })
      .always(() => {
        $btn.prop("disabled", false).text("Delete");
        pendingDelete = null;
      });
  });
});
