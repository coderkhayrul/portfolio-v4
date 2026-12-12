/* =========================================================
   Admin CRUD Module — Forms, Modals & Delete Confirmations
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

  // Generic AJAX form submission (.js-api-form)
  $(document).on("submit", ".js-api-form", function (e) {
    e.preventDefault();
    const $form = $(this);
    const action = $form.attr("data-action");
    const method = ($form.attr("data-method") || "POST").toUpperCase();
    const redirectUrl = $form.attr("data-redirect");
    const shouldReload = $form.attr("data-reload") === "true";

    if (!action) return;

    api.clearErrors($form);

    // Sync comma-separated array helpers into hidden array inputs
    $form.find(".js-generated-csv").remove();
    $form.find(".js-csv-array").each(function () {
      const target = $(this).data("target");
      const values = $(this).val().split(",").map((v) => $.trim(v)).filter(Boolean);
      values.forEach((val) => {
        $("<input>", {
          type: "hidden",
          name: `${target}[]`,
          value: val,
          class: "js-generated-csv",
        }).appendTo($form);
      });
    });

    const $submit = $form.find('button[type="submit"]').first();
    const originalHtml = $submit.html();
    $submit.prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving…');

    $.ajax({
      url: action,
      method: method,
      data: $form.serialize(),
    })
      .done((res) => {
        api.toast(res.message || "Saved successfully.");
        const modalEl = $form.closest(".modal")[0];
        if (modalEl) {
          bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
        if (redirectUrl) {
          setTimeout(() => { window.location.href = redirectUrl; }, 500);
        } else if (shouldReload) {
          setTimeout(() => { window.location.reload(); }, 500);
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
      $row: $btn.closest("tr, [data-media-card]"),
    };
    const itemName = $btn.data("name") || "this item";
    $("#confirmDeleteMessage").text(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`);
    bootstrap.Modal.getOrCreateInstance(document.getElementById("confirmDeleteModal")).show();
  });

  $("#confirmDeleteBtn").on("click", function () {
    if (!pendingDelete || !pendingDelete.url) return;
    const $btn = $(this);
    const { url, $row } = pendingDelete;

    $btn.prop("disabled", true).text("Deleting…");
    $.ajax({
      url: url,
      method: "DELETE",
    })
      .done((res) => {
        bootstrap.Modal.getOrCreateInstance(document.getElementById("confirmDeleteModal")).hide();
        if ($row && $row.length) {
          $row.fadeOut(220, () => $row.remove());
        }
        api.toast(res.message || "Deleted successfully.");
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
