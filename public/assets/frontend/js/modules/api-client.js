/* =========================================================
   Frontend API Client & CSRF Setup (jQuery + Sanctum Stateful)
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
});
