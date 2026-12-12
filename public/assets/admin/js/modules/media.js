jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  const esc = (s) =>
    String(s ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");

  /* =========================================================
     Media Library — Multi-File Upload, Filtering & Drawer
  ========================================================= */
  const $grid = $("#mediaGrid");
  const $dropzone = $("#dropzone");

  if ($grid.length) {
    let activeFolder = "all";

    function uploadBatch(fileList) {
      const files = Array.from(fileList || []);
      const uploadUrl = $dropzone.data("upload-url") || $(".js-upload-input").first().data("upload-url");
      if (!files.length || !uploadUrl) return;

      const $queue = $("#uploadQueue").empty();
      const folderVal = activeFolder !== "all" ? activeFolder : "Uploads";
      const dirMap = { Projects: "projects", Blog: "blog", Products: "products", Profile: "profile", Documents: "documents" };
      const directory = dirMap[folderVal] || "media";

      const requests = files.map((file) => {
        const $item = $(`<div class="uq-item"><span class="mono small text-truncate">${esc(file.name)}</span><small class="mono text-muted-c">Uploading…</small></div>`).appendTo($queue);
        const fd = new FormData();
        fd.append("file", file);
        fd.append("directory", directory);
        fd.append("folder", folderVal);

        return $.ajax({
          url: uploadUrl,
          method: "POST",
          data: fd,
          processData: false,
          contentType: false,
        })
          .done(() => $item.find("small").addClass("text-accent").text("Done"))
          .fail(() => $item.find("small").addClass("text-danger-c").text("Failed"));
      });

      $.when(...requests)
        .done(() => {
          api.toast(`${files.length} file(s) uploaded.`);
          setTimeout(() => window.location.reload(), 500);
        })
        .fail((xhr) => {
          if (xhr && xhr.status) api.showErrors($(), xhr);
        });
    }

    $(document).on("change", ".js-upload-input", function () {
      if (this.files && this.files.length) {
        uploadBatch(this.files);
        this.value = "";
      }
    });

    if ($dropzone.length) {
      $dropzone
        .on("dragover dragenter", (e) => {
          e.preventDefault();
          e.stopPropagation();
          $dropzone.addClass("dragover");
        })
        .on("dragleave drop", (e) => {
          e.preventDefault();
          e.stopPropagation();
          $dropzone.removeClass("dragover");
        })
        .on("drop", (e) => {
          const files = e.originalEvent?.dataTransfer?.files;
          if (files && files.length) uploadBatch(files);
        });
    }

    function applyMediaFilters() {
      const typeF = $("#mType").val() || "all";
      const sortF = $("#mSort").val() || "new";
      const q = ($("#mSearch").val() || "").trim().toLowerCase();

      const $items = $grid.find(".m-item");
      let visible = 0;

      $items.each(function () {
        const $it = $(this);
        const folder = $it.attr("data-folder") || "";
        const type = $it.attr("data-type") || "image";
        const hasAlt = $it.attr("data-alt-present") === "1";

        const okFolder = activeFolder === "all" || folder === activeFolder;
        let okType = true;
        if (typeF === "noalt") okType = type === "image" && !hasAlt;
        else if (typeF !== "all") okType = type === typeF;

        const okQ = !q || ($it.attr("data-name") || "").toLowerCase().indexOf(q) > -1;
        const show = okFolder && okType && okQ;
        $it.toggle(show);
        if (show) visible++;
      });

      // Client-side sort of visible DOM nodes
      const sorted = $items.get().sort((a, b) => {
        const $a = $(a);
        const $b = $(b);
        if (sortF === "name") return ($a.attr("data-name") || "").localeCompare($b.attr("data-name") || "");
        if (sortF === "size") return Number($b.attr("data-size") || 0) - Number($a.attr("data-size") || 0);
        if (sortF === "old") return Number($a.attr("data-ts") || 0) - Number($b.attr("data-ts") || 0);
        return Number($b.attr("data-ts") || 0) - Number($a.attr("data-ts") || 0);
      });
      $grid.append(sorted);

      $("#mEmpty").toggle(visible === 0);
      $("#mShowing").text(`${visible} file(s)`);
    }

    function syncMediaBulk() {
      const cnt = $grid.find(".m-sel:checked").length;
      $("#mBulkCount").text(cnt);
      $("#mBulk").toggleClass("show", cnt > 0);
    }

    applyMediaFilters();

    $(document).on("click", ".folder-bar .folder", function () {
      activeFolder = $(this).data("folder") || "all";
      $(".folder-bar .folder").removeClass("active");
      $(this).addClass("active");
      applyMediaFilters();
    });

    $(document).on("click", ".js-filter-noalt", function (e) {
      e.preventDefault();
      $("#mType").val("noalt").trigger("change");
    });

    $(document).on("input", "#mSearch", applyMediaFilters);
    $(document).on("change", "#mType, #mSort", applyMediaFilters);

    $(document).on("click", "#mView button[data-view]", function () {
      const mode = $(this).data("view");
      $(this).addClass("active").siblings().removeClass("active");
      $grid.toggleClass("list", mode === "list");
    });

    $(document).on("change", ".m-sel", syncMediaBulk);
    $(document).on("click", ".m-check, .m-sel", (e) => e.stopPropagation());

    $(document).on("click", "#mSelectAll", function () {
      $grid.find(".m-item:visible .m-sel").prop("checked", true);
      syncMediaBulk();
    });
    $(document).on("click", "#mClear", function () {
      $grid.find(".m-sel").prop("checked", false);
      syncMediaBulk();
    });
    $(document).on("click", "#mBulkDelete", function () {
      const $selected = $grid.find(".m-sel:checked").closest(".m-item");
      if (!$selected.length || !window.confirm(`Delete ${$selected.length} selected file(s)?`)) return;
      $.when(...$selected.map(function () {
        return $.ajax({ url: $(this).data("delete-url"), method: "DELETE" });
      }).get()).done(() => {
        api.toast("Selected files deleted.");
        setTimeout(() => window.location.reload(), 400);
      });
    });

    // Open Media Offcanvas Drawer
    $(document).on("click", ".m-item", function () {
      const $item = $(this);
      const data = $item.data("media") || {};
      const panelEl = document.getElementById("mediaPanel");
      if (!panelEl) return;

      $("#mpName").text(data.name || "File");
      $("#mpType").text(data.mime || data.type || "—");
      $("#mpSize").text(data.size || "—");
      $("#mpDate").text(data.date || "—");
      $("#mpFolder").text(data.folder || "Uploads");
      $("#mpPath").text(data.url || data.path || "");
      $("#mpDownload").attr("href", data.url || "#");
      $("#mpAlt").val(data.alt || "");
      $("#mpFolderSel").val(data.folder || "Uploads");
      $("#mpForm").attr("data-action", $item.data("update-url") || "").data("item-el", $item);
      $("#mpDelete").data({ url: $item.data("delete-url") || "", name: data.name || "file", itemEl: $item });

      const $prev = $("#mpPreview").empty();
      if (data.type === "image" && data.url) {
        $prev.html(`<img src="${esc(data.url)}" alt="${esc(data.alt || data.name)}">`);
      } else {
        $prev.html(`<span class="file-big rose"><i class="fa-regular fa-file-lines"></i><em>${esc((data.type || "FILE").toUpperCase())}</em></span>`);
      }
      $(".js-img-only").toggle(data.type === "image");

      bootstrap.Offcanvas.getOrCreateInstance(panelEl).show();
    });

    $(document).on("click", "#mpDelete", function () {
      const url = $(this).data("url");
      const name = $(this).data("name") || "file";
      const $item = $(this).data("itemEl");
      if (!url || !window.confirm(`Delete "${name}"?`)) return;

      $.ajax({ url, method: "DELETE" })
        .done(() => {
          const panel = bootstrap.Offcanvas.getInstance(document.getElementById("mediaPanel"));
          if (panel) panel.hide();
          if ($item) $item.remove();
          api.toast("File deleted.");
          applyMediaFilters();
        })
        .fail((xhr) => api.showErrors($(), xhr));
    });
  }

  /* =========================================================
     Shared Copy-to-Clipboard Button (.js-copy / .js-copy-media-url)
  ========================================================= */
  $(document).on("click", ".js-copy, .js-copy-media-url", function () {
    const $btn = $(this);
    let text = $btn.data("copy-text") || $btn.data("url") || "";
    const targetSel = $btn.data("copy");
    if (!text && targetSel) {
      text = $(targetSel).text().trim();
    }
    if (!text) return;

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(() => api.toast("Copied to clipboard."));
    } else {
      api.toast(text);
    }
  });
});
