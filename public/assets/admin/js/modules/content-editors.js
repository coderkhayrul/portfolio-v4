jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  const esc = (s) =>
    String(s ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");

  /* ---------- 1. Blog Posts List Filtering & Bulk Actions ---------- */
  function filterPostsTable() {
    const $table = $('.js-list-table[data-kind="post"]');
    if (!$table.length) return;

    const statusFilter = $("#postTabs button.active").data("f") || "all";
    const catFilter = String($("#listCat").val() || "all");
    const q = ($("#listSearch").val() || "").trim().toLowerCase();

    let visible = 0;
    $table.find("tbody tr[data-status]").each(function () {
      const $tr = $(this);
      const okStatus = statusFilter === "all" || $tr.attr("data-status") === statusFilter;
      const okCat = catFilter === "all" || String($tr.attr("data-cat-id") || "") === catFilter;
      const okQ = !q || $tr.text().toLowerCase().indexOf(q) > -1;
      const show = okStatus && okCat && okQ;
      $tr.toggle(show);
      if (show) visible++;
    });

    $("#postEmpty").toggle(visible === 0);
  }

  function syncBulkBar() {
    const checked = $('.js-list-table[data-kind="post"] tbody .row-check:checked').length;
    $("#listBulkCount").text(checked);
    $("#listBulk").toggleClass("show", checked > 0);
  }

  $(document).on("click", "#postTabs button[data-f]", function () {
    $(this).addClass("active").siblings().removeClass("active");
    filterPostsTable();
  });
  $(document).on("input", "#listSearch", filterPostsTable);
  $(document).on("change", "#listCat", filterPostsTable);

  $(document).on("change", ".js-check-all", function () {
    const checked = this.checked;
    $(this)
      .closest("table")
      .find("tbody tr:visible .row-check")
      .prop("checked", checked);
    syncBulkBar();
  });

  $(document).on("change", '.js-list-table[data-kind="post"] .row-check', syncBulkBar);

  $(document).on("click", "#listBulk [data-bulk]", function () {
    const action = $(this).data("bulk");
    const url = $("#listBulk").data("url");
    const ids = $('.js-list-table[data-kind="post"] tbody .row-check:checked')
      .map(function () {
        return Number($(this).val());
      })
      .get()
      .filter(Boolean);

    if (!url || !ids.length) return;

    if (action === "delete" && !window.confirm(`Delete ${ids.length} selected post(s)? This cannot be undone.`)) {
      return;
    }

    const $btn = $(this).prop("disabled", true);
    $.ajax({ url, method: "POST", data: { ids, action } })
      .done((res) => {
        api.toast((res && res.message) || "Posts updated.");
        setTimeout(() => window.location.reload(), 400);
      })
      .fail((xhr) => api.showErrors($(), xhr))
      .always(() => $btn.prop("disabled", false));
  });

  /* ---------- 2. Blog Post Markdown Editor & Stats ---------- */
  function updateWordMetrics() {
    const $ed = $(".md-editor");
    if (!$ed.length) return;
    const text = ($ed.find(".md-input").val() || "").trim();
    const words = text ? text.split(/\s+/).length : 0;
    const mins = Math.max(1, Math.ceil(words / 200));
    $ed.find(".js-words").text(`${words.toLocaleString()} words`);
    $ed.find(".js-read").text(`${mins} min read`);
    $("#cReadTime").val(mins);
  }

  function simpleMarkdownToHtml(raw) {
    let html = esc(raw || "");
    html = html.replace(/```([\w-]*)\n([\s\S]*?)```/g, (_, _lang, code) => `<pre><code>${code}</code></pre>`);
    html = html.replace(/`([^`\n]+)`/g, "<code>$1</code>");
    html = html.replace(/^### (.+)$/gm, "<h3>$1</h3>");
    html = html.replace(/^## (.+)$/gm, "<h2>$1</h2>");
    html = html.replace(/^&gt; (.+)$/gm, "<blockquote>$1</blockquote>");
    html = html.replace(/\*\*([^*]+)\*\*/g, "<strong>$1</strong>");
    html = html.replace(/\_([^_]+)\_/g, "<em>$1</em>");
    html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+|\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
    html = html.replace(/^- (.+)$/gm, "<li>$1</li>");
    html = html.replace(/(<li>[\s\S]*?<\/li>)(?![\s\S]*<li>)/g, "<ul>$1</ul>");
    return html
      .split(/\n{2,}/)
      .map((block) => (/^<(h2|h3|blockquote|pre|ul|ol)/.test(block.trim()) ? block : `<p>${block.replace(/\n/g, "<br>")}</p>`))
      .join("\n");
  }

  $(document).on("input", ".md-editor .md-input", updateWordMetrics);
  if ($(".md-editor").length) updateWordMetrics();

  $(document).on("click", ".md-editor [data-md]", function () {
    const $ed = $(this).closest(".md-editor");
    const $ta = $ed.find(".md-input");
    const el = $ta[0];
    if (!el) return;

    const kind = $(this).data("md");
    const start = el.selectionStart || 0;
    const end = el.selectionEnd || 0;
    const val = $ta.val() || "";
    const sel = val.slice(start, end) || "text";

    const map = {
      h2: `\n## ${sel}\n`,
      h3: `\n### ${sel}\n`,
      bold: `**${sel}**`,
      italic: `_${sel}_`,
      code: `\`${sel}\``,
      ul: `\n- ${sel}`,
      ol: `\n1. ${sel}`,
      quote: `\n> ${sel}\n`,
      codeblock: `\n\`\`\`php\n${sel}\n\`\`\`\n`,
      link: `[${sel}](https://khayrul.dev)`,
      image: `![${sel}](/assets/frontend/img/blog/service-repository-layer.svg)`,
    };

    const insert = map[kind] ?? sel;
    $ta.val(val.slice(0, start) + insert + val.slice(end)).trigger("input").focus();
  });

  $(document).on("click", ".md-editor [data-ed]", function () {
    const mode = $(this).data("ed");
    const $ed = $(this).closest(".md-editor");
    $(this).addClass("active").siblings().removeClass("active");
    const $ta = $ed.find(".md-input");
    const $prev = $ed.find(".md-preview");

    if (mode === "preview") {
      $prev.html(simpleMarkdownToHtml($ta.val())).prop("hidden", false);
      $ta.prop("hidden", true);
    } else {
      $prev.prop("hidden", true);
      $ta.prop("hidden", false);
    }
  });

  function syncPostScheduleVisibility() {
    const $status = $("#cStatus");
    if (!$status.length || !$(".js-schedule").length) return;
    $(".js-schedule").prop("hidden", $status.val() !== "scheduled");
  }
  $(document).on("change", "#cStatus", syncPostScheduleVisibility);
  syncPostScheduleVisibility();

  // Quick-add tag chip below tag-input
  $(document).on("click", ".js-quick-tag", function () {
    const tag = ($(this).data("tag") || "").trim();
    const $wrap = $(this).closest(".a-card").find(".tag-input");
    if (!tag || !$wrap.length) return;
    const nameAttr = $wrap.data("name") || "tag_names";
    const exists = $wrap.find('input[type="hidden"]').toArray().some((el) => el.value.toLowerCase() === tag.toLowerCase());
    if (exists) {
      api.toast(`Tag "${tag}" already added.`);
      return;
    }
    const chip = $(`<span class="tag-chip">${esc(tag)}<input type="hidden" name="${nameAttr}[]" value="${esc(tag)}"><button type="button" aria-label="Remove">&times;</button></span>`);
    $wrap.find('input[type="text"]').before(chip);
  });

  /* ---------- 3. Experience Timeline Modal ---------- */
  function toggleExpEndDate() {
    const isCurrent = $("#expCurrentSwitch").is(":checked");
    $("#expEndDate").prop("disabled", isCurrent);
    if (isCurrent) $("#expEndDate").val("");
  }

  $(document).on("change", "#expCurrentSwitch", toggleExpEndDate);

  $(document).on("click", ".js-open-exp-modal", function () {
    const $btn = $(this);
    const $modal = $("#experienceModal");
    const $form = $modal.find("form");
    const record = $btn.data("record") || null;

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", record ? "PUT" : "POST");
    $modal.find(".js-modal-title").text(record ? "Edit experience" : "Add experience");

    if (record) {
      $form.find('[name="role"]').val(record.role || "");
      $form.find('[name="company"]').val(record.company || "");
      $form.find('[name="location"]').val(record.location || "");
      $form.find('[name="employment_type"]').val(record.employment_type || "Full-time");
      $form.find('[name="start_date"]').val(record.start_date || "");
      $form.find('[name="end_date"]').val(record.end_date || "");
      $form.find('[name="period"]').val(record.period || "");
      $form.find('[name="sort_order"]').val(record.sort_order ?? 0);
      $form.find('[name="description"]').val(record.description || "");
      $("#expCurrentSwitch").prop("checked", Boolean(record.is_current));
      $("#expHighlightsText").val(Array.isArray(record.highlights_json) ? record.highlights_json.join("\n") : "");
      $("#expTagsCsv").val(Array.isArray(record.tags_json) ? record.tags_json.join(", ") : "");
    } else {
      $("#expCurrentSwitch").prop("checked", false);
      $form.find('[name="sort_order"]').val(1);
    }

    toggleExpEndDate();
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  $(document).on("admin:beforeSubmit", "#experienceForm", function () {
    const $form = $(this);
    $form.find(".js-generated-highlight").remove();
    const lines = ($("#expHighlightsText").val() || "")
      .split(/\r?\n/)
      .map((l) => l.trim())
      .filter(Boolean);

    lines.forEach((line) => {
      $("<input>", {
        type: "hidden",
        name: "highlights_json[]",
        value: line,
        class: "js-generated-highlight",
      }).appendTo($form);
    });
  });

  /* ---------- 4. Skills Modal & Live Preview ---------- */
  function updateSkillPreview() {
    const color = $("#skColorPicker").val() || "#c6f432";
    const icon = $('#skillModal [name="icon_class"]:checked').val() || "fa-solid fa-code";
    const level = $("#skProfRange").val() || 80;
    $("#lvlOut").text(`${level}%`);
    $("#skPreview").css("color", color).html(`<i class="${esc(icon)}"></i>`);
  }

  $(document).on("input", "#skProfRange", updateSkillPreview);
  $(document).on("input change", "#skColorPicker", updateSkillPreview);
  $(document).on("change", '#skillModal [name="icon_class"]', updateSkillPreview);

  $(document).on("click", ".js-open-skill-modal", function () {
    const $btn = $(this);
    const $modal = $("#skillModal");
    const $form = $modal.find("form");
    const record = $btn.data("record") || null;
    const defaultGroup = $btn.data("group") || "frontend";

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", record ? "PUT" : "POST");
    $modal.find(".js-modal-title").text(record ? "Edit skill" : "Add skill");

    if (record) {
      $form.find('[name="name"]').val(record.name || "");
      $form.find('[name="group"]').val(record.group || "frontend");
      $("#skProfRange").val(record.proficiency ?? 85);
      $("#skColorPicker").val(record.icon_color || "#c6f432");
      $form.find('[name="sort_order"]').val(record.sort_order ?? 0);
      $("#skPrimarySwitch").prop("checked", Boolean(record.is_primary));
      const ico = record.icon_class || "fa-solid fa-code";
      const $radio = $form.find(`[name="icon_class"][value="${ico}"]`);
      if ($radio.length) {
        $radio.prop("checked", true);
      } else {
        $form.find('[name="icon_class"][value="fa-solid fa-code"]').prop("checked", true);
      }
    } else {
      $form.find('[name="group"]').val(defaultGroup);
      $("#skProfRange").val(80);
      $("#skColorPicker").val("#c6f432");
      $form.find('[name="icon_class"][value="fa-solid fa-code"]').prop("checked", true);
      $("#skPrimarySwitch").prop("checked", false);
    }

    updateSkillPreview();
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  /* ---------- 5. GitHub Repositories Module ---------- */
  function filterRepos() {
    const $list = $("#repoList");
    if (!$list.length) return;
    const f = $("#repoFilter button.active").data("f") || "all";
    const q = ($("#repoSearch").val() || "").trim().toLowerCase();

    let visibleRows = 0;
    let shownOnSite = 0;
    $list.find(".repo-row").each(function () {
      const $row = $(this);
      const isShown = $row.attr("data-visible") === "1";
      if (isShown) shownOnSite++;
      const okF = f === "all" || (f === "shown" && isShown) || (f === "hidden" && !isShown);
      const okQ = !q || $row.text().toLowerCase().indexOf(q) > -1;
      const show = okF && okQ;
      $row.toggleClass("hide", !show);
      if (show) visibleRows++;
    });

    $("#shownCount").text(shownOnSite);
    $("#repoEmpty").toggle(visibleRows === 0);
  }

  $(document).on("click", "#repoFilter button[data-f]", function () {
    $(this).addClass("active").siblings().removeClass("active");
    filterRepos();
  });
  $(document).on("input", "#repoSearch", filterRepos);
  $(document).on("change", "#ghMax", function () {
    $("#maxCount").text($(this).val() || "6");
  });

  // Inline repository toggles (featured star & website visibility)
  $(document).on("click change", ".js-toggle-repo-attr", function (e) {
    const $el = $(this);
    if ($el.is('input[type="checkbox"]') && e.type === "click") return;
    if (!$el.is('input[type="checkbox"]') && e.type === "change") return;

    const url = $el.data("url");
    const field = $el.data("field");
    const basePayload = $el.data("payload") || {};
    if (!url || !field) return;

    const $row = $el.closest(".repo-row");
    const nextVal = $el.is('input[type="checkbox"]') ? ($el.is(":checked") ? 1 : 0) : ($el.hasClass("on") ? 0 : 1);
    const payload = { ...basePayload, [field]: nextVal };

    $.ajax({ url, method: "PUT", data: payload })
      .done(() => {
        basePayload[field] = Boolean(nextVal);
        $el.data("payload", basePayload);
        $row.find(".js-toggle-repo-attr").each(function () {
          const p = $(this).data("payload") || {};
          p[field] = Boolean(nextVal);
          $(this).data("payload", p);
        });

        if (field === "is_featured") {
          $el.toggleClass("on", Boolean(nextVal));
          $el.find("i").attr("class", nextVal ? "fa-solid fa-star" : "fa-regular fa-star");
        } else if (field === "is_visible") {
          $row.attr("data-visible", nextVal ? "1" : "0").toggleClass("off", !nextVal);
          filterRepos();
        }
        api.toast("Repository updated.");
      })
      .fail((xhr) => {
        if ($el.is('input[type="checkbox"]')) $el.prop("checked", !nextVal);
        api.showErrors($(), xhr);
      });
  });

  $(document).on("click", ".js-open-repo-modal", function () {
    const $btn = $(this);
    const $modal = $("#repoModal");
    const $form = $modal.find("form");
    const record = $btn.data("record") || null;

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", record ? "PUT" : "POST");
    $modal.find(".js-modal-title").text(record ? "Edit repository" : "Add repository");

    if (record) {
      $form.find('[name="name"]').val(record.name || "");
      $form.find('[name="repo_url"]').val(record.repo_url || "");
      $form.find('[name="language"]').val(record.language || "");
      $form.find('[name="language_color"]').val(record.language_color || "#777bb4");
      $form.find('[name="stars"]').val(record.stars ?? 0);
      $form.find('[name="forks"]').val(record.forks ?? 0);
      $form.find('[name="sort_order"]').val(record.sort_order ?? 1);
      $form.find('[name="description"]').val(record.description || "");
      $("#rpFeaturedSwitch").prop("checked", Boolean(record.is_featured));
      $("#rpVisibleSwitch").prop("checked", record.is_visible !== false);
    } else {
      $form.find('[name="language_color"]').val("#777bb4");
      $("#rpVisibleSwitch").prop("checked", true);
    }

    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  /* ---------- 6. Digital Products Module ---------- */
  function filterProducts() {
    const $grid = $('#itemGrid[data-kind="product"]');
    if (!$grid.length) return;
    const f = $("#prodFilter button.active").data("f") || "all";
    const q = ($("#prodSearch").val() || "").trim().toLowerCase();

    let visible = 0;
    $grid.find(".prod-col").each(function () {
      const $col = $(this);
      const st = $col.attr("data-status") || "";
      const norm = st === "coming" ? "coming_soon" : st;
      const okF = f === "all" || norm === f;
      const okQ = !q || $col.text().toLowerCase().indexOf(q) > -1;
      const show = okF && okQ;
      $col.toggle(show);
      if (show) visible++;
    });
    $("#itemEmpty").toggle(visible === 0);
  }

  $(document).on("click", "#prodFilter button[data-f]", function () {
    $(this).addClass("active").siblings().removeClass("active");
    filterProducts();
  });
  $(document).on("input", "#prodSearch", filterProducts);

  $(document).on("change", "#shopToggle", function () {
    const enabled = this.checked;
    const url = $(this).data("url");
    $(".shop-banner").toggleClass("open", enabled);
    $("#shopState").text(enabled ? "Shop live" : "Shop closed");
    if (!url) return;

    $.ajax({
      url,
      method: "PUT",
      data: { settings: { shop_enabled: enabled ? "1" : "0" } },
    })
      .done(() => api.toast(enabled ? "Shop enabled on public website." : "Shop switched to preview mode."))
      .fail((xhr) => api.showErrors($(), xhr));
  });

  $(document).on("click", "#productModal .js-thumb-pick .pick-img", function () {
    const path = $(this).data("path") || "";
    $("#productModal .js-thumb-pick .pick-img").removeClass("active");
    $(this).addClass("active");
    $("#prodThumbInput").val(path);
  });

  $(document).on("change", "#productModal .js-zip-input", function () {
    const file = this.files && this.files[0];
    if (file) {
      $("#productModal .js-file-name").text(file.name);
    }
  });

  $(document).on("click", ".js-open-product-modal", function () {
    const $btn = $(this);
    const $modal = $("#productModal");
    const $form = $modal.find("form");
    const record = $btn.data("record") || null;

    api.clearErrors($form);
    $form[0].reset();
    $form.attr("data-action", $btn.data("action"));
    $form.attr("data-method", record ? "PUT" : "POST");
    $modal.find(".js-modal-title").text(record ? "Edit product" : "Add product");
    $("#productModal .js-thumb-pick .pick-img").removeClass("active");

    if (record) {
      $form.find('[name="title"]').val(record.title || "");
      $form.find('[name="type"]').val(record.type || "Starter kit");
      $form.find('[name="short_desc"]').val(record.short_desc || "");
      $form.find('[name="price"]').val(record.price ?? "");
      $form.find('[name="old_price"]').val(record.old_price ?? "");
      $form.find('[name="version"]').val(record.version || "1.0.0");
      $form.find('[name="badge_text"]').val(record.badge_text || "");
      const normStatus = record.status === "coming" ? "coming_soon" : (record.status || "coming_soon");
      $form.find('[name="status"]').val(normStatus);
      $form.find('[name="demo_url"]').val(record.demo_url || "");
      $form.find('[name="sort_order"]').val(record.sort_order ?? 1);
      $("#prodThumbInput").val(record.thumbnail || "");
      if (record.thumbnail) {
        $(`#productModal .js-thumb-pick .pick-img[data-path="${record.thumbnail}"]`).addClass("active");
      }
      $("#prodTagsCsv").val(Array.isArray(record.tags_json) ? record.tags_json.join(", ") : "");
      $("#productModal .js-file-name").text(record.file_path ? record.file_path.split("/").pop() : "No archive uploaded");
    } else {
      $form.find('[name="version"]').val("1.0.0");
      $form.find('[name="status"]').val("coming_soon");
      $form.find('[name="sort_order"]').val(1);
      $("#prodThumbInput").val("");
      $("#productModal .js-file-name").text("No archive uploaded");
    }

    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });
});
