/* =========================================================
   Admin Catalog & Editor Modules
   Handles: Projects, Services/Plans/FAQs, Pages/Section Editor, Categories & Tags
========================================================= */
$(function () {
  const api = window.AdminApi;

  const slugify = (val) =>
    String(val || "")
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, "")
      .replace(/\s+/g, "-")
      .replace(/-+/g, "-")
      .replace(/^-|-$/g, "");

  /* ---------- 1. Hash Pill Tabs ---------- */
  const $hashTabs = $(".js-hash-tabs");
  if ($hashTabs.length) {
    if (location.hash) {
      const targetBtn = $hashTabs.find(`[data-hash="${location.hash.slice(1)}"]`)[0];
      if (targetBtn) bootstrap.Tab.getOrCreateInstance(targetBtn).show();
    }
    $hashTabs.on("shown.bs.tab", "button", function () {
      const hash = $(this).data("hash");
      if (hash) history.replaceState(null, "", "#" + hash);
    });
  }

  /* ---------- 2. Live Slugify + Char Counters + SERP Preview ---------- */
  $(document).on("input", ".js-slug-source", function () {
    const $target = $($(this).data("slug-target"));
    if ($target.length && !$target.data("touched")) {
      $target.val(slugify($(this).val())).trigger("input");
    }
  });
  $(document).on("input", ".js-slug-input", function () {
    if ($(this).val().trim() !== "") {
      $(this).data("touched", true);
    } else {
      $(this).data("touched", false);
    }
    const base = $(".js-serp-url").data("base") || "khayrul.dev";
    $(".js-serp-url").text(`${base} › ${$(this).val() || "slug"}`);
  });

  const updateCharCount = ($el) => {
    const id = $el.attr("id");
    if (!id) return;
    const $cnt = $(`.char-count[data-for="${id}"]`);
    if (!$cnt.length) return;
    const max = Number($cnt.data("max") || 160);
    const len = ($el.val() || "").length;
    $cnt.text(`${len}/${max}`).toggleClass("over", len > max);
  };
  $(document).on("input", "input[id], textarea[id]", function () {
    updateCharCount($(this));
  });
  $(".char-count").each(function () {
    const id = $(this).data("for");
    if (id) updateCharCount($("#" + id));
  });

  $(document).on("input", ".js-seo-t, .js-seo-title-fallback", function () {
    const val = $(".js-seo-t").val() || $(".js-seo-title-fallback").val() || "Title";
    $(".js-serp-t").text(val);
  });
  $(document).on("input", ".js-seo-d, .js-seo-desc-fallback", function () {
    const val = $(".js-seo-d").val() || $(".js-seo-desc-fallback").val() || "Description…";
    $(".js-serp-d").text(val);
  });

  /* ---------- 3. Repeatable Line Items (.rep-list) ---------- */
  $(document).on("click", ".js-rep-add", function () {
    const listId = $(this).data("for") || "repList";
    const $list = $("#" + listId);
    if (!$list.length) return;

    const mode = $list.data("mode") || "single";
    if (mode === "metric") {
      const $item = $(`
        <div class="res-item">
          <span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span>
          <input type="text" class="form-control mono res-val js-metric-val" placeholder="120+">
          <input type="text" class="form-control js-metric-label" placeholder="Active vendors">
          <button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button>
        </div>
      `);
      $list.append($item);
      $item.find("input").first().trigger("focus");
      return;
    }

    const inputName = $list.data("name") || "items[]";
    const placeholder = $list.data("placeholder") || "Enter item…";
    const $item = $(`
      <div class="rep-item">
        <span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span>
        <input type="text" class="form-control" name="${inputName}" placeholder="${placeholder}">
        <button type="button" class="act-btn danger js-rep-del" title="Remove"><i class="fa-solid fa-xmark"></i></button>
      </div>
    `);
    $list.append($item);
    $item.find("input").trigger("focus");
    $("#repCount").text($list.find(".rep-item").length);
  });

  $(document).on("click", ".js-rep-del", function () {
    const $list = $(this).closest(".rep-list");
    $(this).closest(".rep-item, .res-item").remove();
    if ($list.attr("id") === "repList") {
      $("#repCount").text($list.find(".rep-item").length);
    }
  });

  // Convert metric value/label pairs into metrics_json[i][value|label] before AJAX submit
  $(document).on("admin:beforeSubmit", ".js-api-form", function () {
    const $form = $(this);
    $form.find(".js-generated-metric").remove();
    $form.find("#resList .res-item").each(function (idx) {
      const val = ($(this).find(".js-metric-val").val() || "").trim();
      const label = ($(this).find(".js-metric-label").val() || "").trim();
      if (val || label) {
        $("<input>", { type: "hidden", name: `metrics_json[${idx}][value]`, value: val, class: "js-generated-metric" }).appendTo($form);
        $("<input>", { type: "hidden", name: `metrics_json[${idx}][label]`, value: label, class: "js-generated-metric" }).appendTo($form);
      }
    });
  });

  /* ---------- 4. Tag Chip Builder (.tag-input) ---------- */
  const addTagChip = ($wrap, raw) => {
    const val = String(raw || "").trim().replace(/,$/, "");
    if (!val) return;
    const fieldName = $wrap.data("name") || "tags";
    const exists = $wrap
      .find('input[type="hidden"]')
      .toArray()
      .some((el) => el.value.toLowerCase() === val.toLowerCase());
    if (exists) return;

    const $chip = $('<span class="tag-chip"></span>')
      .text(val)
      .append($("<input>", { type: "hidden", name: `${fieldName}[]`, value: val }))
      .append('<button type="button" aria-label="Remove">×</button>');
    $wrap.find('input[type="text"]').before($chip);
  };

  $(document).on("keydown", '.tag-input input[type="text"]', function (e) {
    if (e.key === "Enter" || e.key === ",") {
      e.preventDefault();
      addTagChip($(this).closest(".tag-input"), this.value);
      this.value = "";
    }
  });
  $(document).on("blur", '.tag-input input[type="text"]', function () {
    if (this.value.trim() !== "") {
      addTagChip($(this).closest(".tag-input"), this.value);
      this.value = "";
    }
  });
  $(document).on("click", ".tag-chip button", function () {
    $(this).closest(".tag-chip").remove();
  });

  /* ---------- 5. Simple Markdown Editor Toolbar ---------- */
  $(document).on("click", ".editor-bar button[data-wrap]", function () {
    const $ta = $(this).closest(".editor").find("textarea");
    const el = $ta[0];
    if (!el) return;
    const wrap = $(this).data("wrap");
    const s = el.selectionStart, e = el.selectionEnd;
    const sel = el.value.slice(s, e) || "text";
    el.setRangeText(`${wrap}${sel}${wrap}`, s, e, "select");
    $ta.trigger("focus");
  });
  $(document).on("click", ".editor-bar button[data-line]", function () {
    const $ta = $(this).closest(".editor").find("textarea");
    const el = $ta[0];
    if (!el) return;
    const prefix = $(this).data("line");
    const s = el.selectionStart;
    el.setRangeText(`\n${prefix}`, s, s, "end");
    $ta.trigger("focus");
  });

  /* ---------- 6. Cover Image Drop & Media Picker + Project Gallery ---------- */
  const setCoverPreview = (src, pathValue) => {
    if (src) {
      $("#coverImg").attr("src", src);
      $("#coverDrop").addClass("has-img");
    } else {
      $("#coverImg").attr("src", "");
      $("#coverDrop").removeClass("has-img");
    }
    if (pathValue !== undefined) {
      $("#coverPathInput").val(pathValue);
    }
  };

  $(document).on("change", "#coverInput", function () {
    const file = this.files && this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => setCoverPreview(ev.target.result);
    reader.readAsDataURL(file);
  });

  $(document).on("click", "#coverRemove", function (e) {
    e.preventDefault();
    e.stopPropagation();
    $("#coverInput").val("");
    $(".js-cover-pick .pick-img").removeClass("active");
    setCoverPreview("", "");
  });

  $(document).on("click", ".js-cover-pick .pick-img", function () {
    const $btn = $(this);
    $(".js-cover-pick .pick-img").removeClass("active");
    $btn.addClass("active");
    $("#coverInput").val("");
    setCoverPreview($btn.data("src"), $btn.data("path"));
  });

  const refreshGalleryCount = () => {
    const count = $("#galGrid .gal-item").length;
    $("#galCount").text(count);
    $("#galGrid .gal-cover").remove();
    $("#galGrid .gal-item").first().append('<span class="gal-cover">COVER</span>');
  };

  $(document).on("click", ".js-gal-pick .pick-img", function () {
    const src = $(this).data("src");
    const path = $(this).data("path");
    const exists = $("#galGrid input[name='gallery_json[]']").toArray().some((el) => el.value === path);
    if (exists) {
      api.toast("Image is already in the gallery.");
      return;
    }
    const $item = $(`
      <div class="gal-item">
        <img src="${src}" alt="Gallery item">
        <button type="button" class="gal-del" aria-label="Remove"><i class="fa-solid fa-xmark"></i></button>
        <input type="hidden" name="gallery_json[]" value="">
      </div>
    `);
    $item.find('input[name="gallery_json[]"]').val(path);
    $("#galGrid .gal-add").before($item);
    refreshGalleryCount();
  });

  $(document).on("click", "#galGrid .gal-del", function () {
    $(this).closest(".gal-item").remove();
    refreshGalleryCount();
  });

  $(document).on("click", ".js-save-draft", function () {
    const $form = $(this).closest("form");
    const $status = $form.find('[name="status"]');
    if ($status.length) $status.val("draft");
    const $active = $form.find('[name="is_active"]');
    if ($active.length) $active.val("0");
    $form.trigger("submit");
  });

  /* ---------- 7. Projects List Filtering & Inline Toggles ---------- */
  const filterAdminList = ($table, status, q, cat) => {
    let shown = 0;
    $table.find("tbody tr").each(function () {
      const $r = $(this);
      const rStatus = ($r.attr("data-status") || "").toLowerCase();
      const rCat = ($r.attr("data-cat") || "").toLowerCase();
      const text = $r.text().toLowerCase();
      const okStatus = !status || status === "all" || rStatus === status;
      const okCat = !cat || cat === "all" || rCat === cat.toLowerCase();
      const okQ = !q || text.indexOf(q) > -1;
      const show = okStatus && okCat && okQ;
      $r.toggle(show);
      if (show) shown++;
    });
    $("#listEmpty, #svcEmpty").toggle(shown === 0);
  };

  $(document).on("click", "#postTabs button, #svcFilter button", function () {
    const $bar = $(this).closest(".seg");
    $bar.find("button").removeClass("active");
    $(this).addClass("active");
    const status = $(this).data("f");
    const $table = $(this).closest(".a-card").find("table");
    const q = ($table.closest(".a-card").find('input[type="search"]').val() || "").trim().toLowerCase();
    const cat = $("#listCat").val() || "all";
    filterAdminList($table, status, q, cat);
  });

  $(document).on("input", "#listSearch, #svcSearch", function () {
    const $card = $(this).closest(".a-card");
    const $table = $card.find("table");
    const status = $card.find(".seg button.active").data("f") || "all";
    const cat = $("#listCat").val() || "all";
    filterAdminList($table, status, ($(this).val() || "").trim().toLowerCase(), cat);
  });

  $(document).on("change", "#listCat", function () {
    const $card = $(this).closest(".a-card");
    const $table = $card.find("table");
    const status = $card.find(".seg button.active").data("f") || "all";
    const q = ($("#listSearch").val() || "").trim().toLowerCase();
    filterAdminList($table, status, q, $(this).val() || "all");
  });

  $(document).on("click", ".js-toggle-project-flag", function () {
    const $btn = $(this);
    const field = $btn.data("field");
    const next = String($btn.attr("data-val")) === "1" ? 0 : 1;
    const payload = $btn.data("payload") || {};
    payload[field] = next;

    $.ajax({ url: $btn.data("url"), method: "PUT", data: payload })
      .done(() => {
        $btn.attr("data-val", String(next)).toggleClass("on", next === 1);
        if ($btn.find("i").length) {
          $btn.find("i").attr("class", next === 1 ? "fa-solid fa-star" : "fa-regular fa-star");
        }
        api.toast("Project updated.");
      })
      .fail((xhr) => api.showErrors($(), xhr));
  });

  $(document).on("change", ".js-toggle-project-switch, .js-toggle-service-switch", function () {
    const $cb = $(this);
    const field = $cb.data("field");
    const payload = $cb.data("payload") || {};
    payload[field] = $cb.is(":checked") ? 1 : 0;

    $.ajax({ url: $cb.data("url"), method: "PUT", data: payload })
      .done(() => {
        const $label = $cb.closest("tr").find(".js-status-label");
        if ($label.length) {
          $label
            .toggleClass("ok", $cb.is(":checked"))
            .toggleClass("muted", !$cb.is(":checked"))
            .text($cb.is(":checked") ? "Active" : "Draft");
          $cb.closest("tr").attr("data-status", $cb.is(":checked") ? "active" : "draft");
        }
        api.toast("Status updated.");
      })
      .fail((xhr) => {
        $cb.prop("checked", !$cb.is(":checked"));
        api.showErrors($(), xhr);
      });
  });

  /* ---------- 8. Services: Plans & FAQs Modals ---------- */
  $(document).on("click", ".js-open-plan-modal", function () {
    const $btn = $(this);
    const $modal = $("#planModal");
    const $form = $("#planForm");
    const record = $btn.data("record") || null;

    api.clearErrors($form);
    $form[0].reset();

    if (record) {
      $form.attr("data-action", $btn.data("action")).attr("data-method", "PUT");
      $("#planModalTitle").text("Edit plan");
      $form.find('[name="name"]').val(record.name || "");
      $form.find('[name="price"]').val(record.price || "");
      $form.find('[name="price_note"]').val(record.price_note || "one-time");
      $form.find('[name="subtitle"]').val(record.subtitle || "");
      $form.find('[name="is_popular"]').prop("checked", Boolean(record.is_popular));
      $form.find("#planFeaturesText").val((record.features_json || []).join("\n"));
    } else {
      $form.attr("data-action", $btn.data("action")).attr("data-method", "POST");
      $("#planModalTitle").text("Add plan");
    }
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  $(document).on("admin:beforeSubmit", "#planForm", function () {
    const $form = $(this);
    $form.find(".js-generated-feature").remove();
    const lines = ($("#planFeaturesText").val() || "").split("\n").map((s) => $.trim(s)).filter(Boolean);
    lines.forEach((line) => {
      $("<input>", { type: "hidden", name: "features_json[]", value: line, class: "js-generated-feature" }).appendTo($form);
    });
  });

  $(document).on("click", ".js-open-faq-modal", function () {
    const $btn = $(this);
    const $modal = $("#faqModal");
    const $form = $("#faqForm");
    const record = $btn.data("record") || null;

    api.clearErrors($form);
    $form[0].reset();

    if (record) {
      $form.attr("data-action", $btn.data("action")).attr("data-method", "PUT");
      $("#faqModalTitle").text("Edit question");
      $form.find('[name="question"]').val(record.question || "");
      $form.find('[name="answer"]').val(record.answer || "");
      $form.find('[name="group"]').val(record.group || "services");
    } else {
      $form.attr("data-action", $btn.data("action")).attr("data-method", "POST");
      $("#faqModalTitle").text("Add question");
    }
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  /* ---------- 9. Pages & Section Editor ---------- */
  const refreshPageOutline = () => {
    const $list = $("#secList");
    const $outline = $("#outline");
    if (!$list.length || !$outline.length) return;
    $outline.empty();
    let visibleCount = 0;
    $list.find(".sec-card").each(function () {
      const $card = $(this);
      const name = $card.find(".sec-toggle-btn b").text();
      const on = $card.find(".js-sec-show").is(":checked");
      $card.toggleClass("off", !on);
      if (on) {
        visibleCount++;
        $outline.append($("<li>").text(name));
      }
    });
    $("#secOn").text(visibleCount);
  };
  refreshPageOutline();

  $(document).on("click", ".sec-toggle-btn, .sec-chev", function () {
    $(this).closest(".sec-card").toggleClass("open");
  });
  $(document).on("change", ".js-sec-show", refreshPageOutline);
  $(document).on("click", ".js-expand-all", () => $("#secList .sec-card").addClass("open"));
  $(document).on("click", ".js-collapse-all", () => $("#secList .sec-card").removeClass("open"));

  $(document).on("click", "#pageFilter button", function () {
    $("#pageFilter button").removeClass("active");
    $(this).addClass("active");
    const f = $(this).data("f");
    const q = ($("#pageSearch").val() || "").trim().toLowerCase();
    $("#pageList .page-row").each(function () {
      const $r = $(this);
      const okF = f === "all" || $r.attr("data-status") === f;
      const okQ = !q || $r.text().toLowerCase().indexOf(q) > -1;
      $r.toggle(okF && okQ);
    });
  });
  $(document).on("input", "#pageSearch", function () {
    $("#pageFilter button.active").trigger("click");
  });

  // Navigation menu repeater -> serialize into hidden settings[header_menu] JSON string
  $(document).on("admin:beforeSubmit", "#navForm", function () {
    const items = [];
    $(this).find("#navList .rep-item").each(function () {
      const label = ($(this).find('[name="menu_label[]"]').val() || "").trim();
      const url = ($(this).find('[name="menu_url[]"]').val() || "").trim();
      if (label && url) items.push({ label, url });
    });
    $("#headerMenuJson").val(JSON.stringify(items));
  });

  /* ---------- 10. Categories & Tags Module ---------- */
  $(document).on("click", ".js-edit-cat", function () {
    const $btn = $(this);
    const record = $btn.data("record");
    const $pane = $btn.closest(".tab-pane");
    const $form = $pane.find(".cat-form");

    $form.attr("data-action", $btn.data("action")).attr("data-method", "PUT");
    $form.find(".js-form-title").text("Edit category");
    $form.find(".js-submit-text").text("Update category");
    $form.find(".js-cancel-cat").prop("hidden", false);

    $form.find('[name="name"]').val(record.name || "");
    $form.find('[name="slug"]').val(record.slug || "").data("touched", true);
    $form.find('[name="description"]').val(record.description || "");
    $form.find(`[name="color"][value="${record.color || "#c6f432"}"]`).prop("checked", true);
  });

  $(document).on("click", ".js-cancel-cat", function () {
    const $form = $(this).closest(".cat-form");
    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $form.data("create-action")).attr("data-method", "POST");
    $form.find(".js-form-title").text($form.data("create-title") || "Add category");
    $form.find(".js-submit-text").text("Add category");
    $form.find('[name="slug"]').data("touched", false);
    $(this).prop("hidden", true);
  });

  // Bulk comma-separated tag form
  $(document).on("submit", "#bulkTagForm", function (e) {
    e.preventDefault();
    const $form = $(this);
    const raw = ($form.find('[name="tag_names"]').val() || "").trim();
    if (!raw) return;

    const names = raw.split(",").map((s) => $.trim(s)).filter(Boolean);
    if (!names.length) return;

    const url = $form.data("action");
    const $btn = $form.find('button[type="submit"]').prop("disabled", true);

    $.when(
      ...names.map((name) =>
        $.ajax({ url, method: "POST", data: { name } })
      )
    )
      .done(() => {
        api.toast(`Added ${names.length} tag(s).`);
        setTimeout(() => window.location.reload(), 450);
      })
      .fail((xhr) => api.showErrors($form, xhr))
      .always(() => $btn.prop("disabled", false));
  });

  $(document).on("input", "#tagSearch", function () {
    const q = ($(this).val() || "").trim().toLowerCase();
    $("#tagCloud .tag-pill").each(function () {
      $(this).toggle(!q || $(this).text().toLowerCase().indexOf(q) > -1);
    });
  });

  $(document).on("click", ".js-tag-edit", function () {
    const $pill = $(this).closest(".tag-pill");
    const current = $pill.data("name") || "";
    const next = window.prompt("Rename tag:", current);
    if (!next || next.trim() === "" || next.trim() === current) return;

    $.ajax({
      url: $pill.data("url"),
      method: "PUT",
      data: { name: next.trim() },
    })
      .done((res) => {
        const updated = (res && res.data && res.data.name) || next.trim();
        $pill.data("name", updated);
        $pill.find(".tp-name").text("#" + updated);
        api.toast("Tag renamed.");
      })
      .fail((xhr) => api.showErrors($(), xhr));
  });
});
