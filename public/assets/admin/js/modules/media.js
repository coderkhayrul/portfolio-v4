/* =========================================================
   Admin Media Library Module — Drag & Drop Upload + Copy URL
========================================================= */
$(function () {
  const api = window.AdminApi;
  const $dropzone = $("#mediaDropzone");
  const $input = $("#mediaFileInput");
  const $form = $("#mediaUploadForm");

  if ($dropzone.length && $input.length) {
    const uploadFile = (file) => {
      if (!file) return;
      const formData = new FormData();
      formData.append("file", file);
      formData.append("alt_text", $("#mediaAlt").val() || "");
      formData.append("directory", $("#mediaDir").val() || "media");

      const $btn = $("#mediaBrowseBtn");
      $btn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Uploading…');

      $.ajax({
        url: $form.data("action"),
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
      })
        .done((res) => {
          api.toast("File uploaded successfully.");
          if (res.data) {
            setTimeout(() => window.location.reload(), 450);
          }
        })
        .fail((xhr) => api.showErrors($form, xhr))
        .always(() => {
          $btn.prop("disabled", false).html('<i class="fa-solid fa-upload me-2"></i>Select &amp; Upload');
          $input.val("");
        });
    };

    $dropzone.on("click", () => $input.trigger("click"));
    $("#mediaBrowseBtn").on("click", () => $input.trigger("click"));

    $input.on("change", function () {
      if (this.files && this.files[0]) {
        uploadFile(this.files[0]);
      }
    });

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
        if (files && files[0]) {
          uploadFile(files[0]);
        }
      });
  }

  // Copy media asset URL
  $(document).on("click", ".js-copy-media-url", function () {
    const url = $(this).data("url");
    if (!url) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(() => api.toast("URL copied to clipboard!"));
    } else {
      api.toast(url);
    }
  });
});
