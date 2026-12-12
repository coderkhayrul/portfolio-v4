/* =========================================================
   Admin Engagement Module — Messages & Comments Moderation
========================================================= */
$(function () {
  const api = window.AdminApi;

  const updateMessageRowUi = ($row, isRead) => {
    const $badge = $row.find(".js-msg-status");
    $badge
      .toggleClass("ok", !isRead)
      .toggleClass("muted", isRead)
      .text(isRead ? "Read" : "Unread");
    $row.find(".js-toggle-read").data("read", isRead ? 1 : 0).attr("data-read", isRead ? "1" : "0");
  };

  // Open Inbox Message Modal & auto-mark as read
  $(document).on("click", ".js-open-message", function () {
    const $btn = $(this);
    const record = $btn.data("record") || {};
    const updateUrl = $btn.data("update-url");
    const $row = $btn.closest("tr");

    $("#mSenderName").text(record.name || "Message");
    $("#mSenderMeta").text(record.email || "");
    $("#mService").text(record.service || "General");
    $("#mBudget").text(record.budget || "—");
    $("#mPhone").text(record.phone || "—");
    $("#mBody").text(record.message || "");
    $("#mReplyMail").attr("href", record.email ? `mailto:${record.email}?subject=Re: ${encodeURIComponent(record.service || "Project Inquiry")}` : "#");

    bootstrap.Modal.getOrCreateInstance(document.getElementById("messageDrawerModal")).show();

    if (!record.is_read && updateUrl) {
      $.ajax({
        url: updateUrl,
        method: "PUT",
        data: { is_read: 1 },
      }).done(() => {
        record.is_read = true;
        $btn.data("record", record);
        updateMessageRowUi($row, true);
      });
    }
  });

  // Manual toggle message read/unread
  $(document).on("click", ".js-toggle-read", function () {
    const $btn = $(this);
    const $row = $btn.closest("tr");
    const current = String($btn.attr("data-read")) === "1";
    const next = !current;

    $.ajax({
      url: $btn.data("url"),
      method: "PUT",
      data: { is_read: next ? 1 : 0 },
    })
      .done(() => {
        updateMessageRowUi($row, next);
        api.toast(next ? "Message marked as read." : "Message marked as unread.");
      })
      .fail((xhr) => api.showErrors($(), xhr));
  });

  // Toggle blog comment approval
  $(document).on("click", ".js-toggle-comment", function () {
    const $btn = $(this);
    const $row = $btn.closest("tr");
    const current = String($btn.attr("data-approved")) === "1";
    const next = !current;

    $.ajax({
      url: $btn.data("url"),
      method: "PUT",
      data: { is_approved: next ? 1 : 0 },
    })
      .done(() => {
        $btn.attr("data-approved", next ? "1" : "0").attr("title", next ? "Unapprove" : "Approve");
        $row.find(".js-comment-status")
          .toggleClass("ok", next)
          .toggleClass("warn", !next)
          .text(next ? "Approved" : "Pending");
        api.toast(next ? "Comment approved." : "Comment moved to pending.");
      })
      .fail((xhr) => api.showErrors($(), xhr));
  });
});
