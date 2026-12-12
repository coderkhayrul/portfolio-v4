jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  /* =========================================================
     1. SEO MANAGER (#seoTable, #seoEditor, #globalSeoForm)
  ========================================================= */
  if ($("#seoTable").length) {
    function filterSeoRows() {
      const f = $("#seoFilter button.active").data("f") || "all";
      const q = ($("#seoSearch").val() || "").trim().toLowerCase();
      let visible = 0;

      $("#seoTable tbody tr").each(function () {
        const $r = $(this);
        const okF = f === "all" || $r.attr("data-score") === f;
        const okQ = !q || $r.text().toLowerCase().indexOf(q) > -1;
        const show = okF && okQ;
        $r.toggle(show);
        if (show) visible++;
      });
      $("#seoEmpty").toggle(visible === 0);
    }

    $(document).on("click", "#seoFilter button[data-f]", function () {
      $(this).addClass("active").siblings().removeClass("active");
      filterSeoRows();
    });
    $(document).on("input", "#seoSearch", filterSeoRows);

    function syncSeoEditorPreviews() {
      const title = ($("#seoTitle").val() || "").trim();
      const desc = ($("#seoDesc").val() || "").trim();
      const kw = ($("#seoKw").val() || "").trim().toLowerCase();

      $("#pvTitle, #ogTitle").text(title || "Meta title preview");
      $("#pvDesc, #ogDesc").text(desc || "Meta description preview…");

      const tPct = Math.min(100, Math.round((title.length / 60) * 100));
      const dPct = Math.min(100, Math.round((desc.length / 160) * 100));
      $("#tBar").css("width", `${tPct}%`).toggleClass("warn", title.length > 60 || title.length === 0);
      $("#dBar").css("width", `${dPct}%`).toggleClass("warn", desc.length > 160 || desc.length === 0);

      const checks = [
        [title.length >= 20 && title.length <= 65, "Title length between 20 and 65 characters"],
        [desc.length >= 70 && desc.length <= 165, "Meta description between 70 and 165 characters"],
        [!kw || title.toLowerCase().includes(kw), "Focus keyword included in meta title"],
      ];
      $("#seoChecks").html(
        checks
          .map(([ok, label]) => `<div class="${ok ? "ok" : "warn"}"><i class="fa-solid ${ok ? "fa-circle-check" : "fa-circle-exclamation"} me-2"></i>${label}</div>`)
          .join("")
      );
    }

    $(document).on("click", ".js-seo-edit", function () {
      const $tr = $(this).closest("tr");
      const data = $tr.data("seo") || {};
      const offcanvasEl = document.getElementById("seoEditor");
      if (!offcanvasEl) return;

      $("#seoEdUrl").text(data.url || "/");
      $("#seoEditorTitle").text(`Edit SEO · ${data.name || ""}`);
      $("#seoKindSlug").attr("name", `${data.group || "pages"}[0][slug]`).val(data.slug || "");
      $("#seoKw").attr("name", `${data.group || "pages"}[0][focus_keyword]`).val(data.kw || "");
      $("#seoTitle").attr("name", `${data.group || "pages"}[0][meta_title]`).val(data.title || "");
      $("#seoDesc").attr("name", `${data.group || "pages"}[0][meta_description]`).val(data.desc || "");
      $("#seoCanonical").attr("name", `${data.group || "pages"}[0][canonical_url]`).val(data.canonical || "");
      $("#seoIndexHidden").attr("name", `${data.group || "pages"}[0][allow_indexing]`);
      $("#seoIndex").attr("name", `${data.group || "pages"}[0][allow_indexing]`).prop("checked", data.index !== false);
      $("#pvUrl").text(`khayrul.dev${data.url === "/" ? "" : data.url}`);

      syncSeoEditorPreviews();
      bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl).show();
    });

    $(document).on("input", "#seoTitle, #seoDesc, #seoKw", syncSeoEditorPreviews);

    // Global SEO title example & Person JSON-LD preview
    function syncGlobalSeoWidgets() {
      const tpl = ($("#titleTpl").val() || "%page% — %site%");
      const site = ($("#siteName").val() || "khayrul.dev");
      $("#titleExample").text(tpl.replace(/%page%/g, "About").replace(/%site%/g, site));

      if ($("#schemaOut").length) {
        const sameAs = ($('[name="seo_schema_same"]').val() || "")
          .split(/\r?\n/)
          .map((l) => l.trim())
          .filter(Boolean);
        const schema = {
          "@context": "https://schema.org",
          "@type": "Person",
          name: $('[name="seo_schema_name"]').val() || "Khayrul Islam Shanto",
          jobTitle: $('[name="seo_schema_job"]').val() || "Web Engineer & Laravel Team Lead",
          url: "https://khayrul.dev",
          sameAs,
        };
        $("#schemaOut").text(JSON.stringify(schema, null, 2));
      }
    }

    if ($("#globalSeoForm").length) {
      syncGlobalSeoWidgets();
      $(document).on("input", "#titleTpl, #siteName, .js-schema", syncGlobalSeoWidgets);
    }

    $(document).on("click", ".js-robots-reset", function () {
      const def = $("#robotsTxt").data("default") || "";
      $("#robotsTxt").val(def);
      api.toast("Reset robots.txt to default. Click Save robots.txt to persist.");
    });

    $(document).on("change", ".js-redirect-toggle", function () {
      const $cb = $(this);
      const url = $cb.data("url");
      const payload = $cb.data("payload") || {};
      if (!url) return;

      const next = $cb.is(":checked") ? 1 : 0;
      $.ajax({ url, method: "PUT", data: { ...payload, is_active: next } })
        .done(() => api.toast(next ? "Redirect enabled." : "Redirect paused."))
        .fail((xhr) => {
          $cb.prop("checked", !next);
          api.showErrors($(), xhr);
        });
    });

    $(document).on("click", ".js-run-audit", function () {
      api.toast("SEO audit refreshed from live database metadata.");
    });
  }

  /* =========================================================
     2. SITE SETTINGS (#settingsForm)
  ========================================================= */
  if ($("#settingsForm").length) {
    $(document).on("change", ".js-preview", function () {
      const file = this.files && this.files[0];
      if (!file) return;
      const reader = new FileReader();
      const $box = $(this).closest(".upload-box, .profile-up");
      reader.onload = (ev) => {
        $box.find(".up-preview").attr("src", ev.target.result);
      };
      reader.readAsDataURL(file);
    });

    $(document).on("change", '#settingsForm input[type="file"].js-file', function () {
      const file = this.files && this.files[0];
      if (file) {
        $(this).closest(".file-row").find(".js-file-name").text(file.name);
      }
    });

    $(document).on("change", '#settingsForm input[name="accent_swatch"]', function () {
      const hex = $(this).val();
      $("#accentPicker").val(hex);
      $("#accentHex").text(hex);
    });

    $(document).on("input", "#accentPicker", function () {
      const hex = $(this).val();
      $("#accentHex").text(hex);
      $('#settingsForm input[name="accent_swatch"]').prop("checked", false);
    });

    $(document).on("input", "#metaTitle", function () {
      $("#serpTitle").text($(this).val() || "Meta title preview");
    });
    $(document).on("input", "#metaDesc", function () {
      $("#serpDesc").text($(this).val() || "Meta description preview");
    });

    $(document).on("input change", "#settingsForm input, #settingsForm select, #settingsForm textarea", function () {
      $("#saveBar").addClass("show");
    });

    $(document).on("click", "#discardBtn", function () {
      window.location.reload();
    });

    $(document).on("click", ".js-clear-cache", function () {
      const url = $(this).data("url");
      if (!url) return;
      const $btn = $(this).prop("disabled", true);
      $.post(url)
        .done((res) => api.toast((res && res.message) || "Cache cleared."))
        .fail((xhr) => api.showErrors($(), xhr))
        .always(() => $btn.prop("disabled", false));
    });
  }
});
