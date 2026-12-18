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
     1. CONTACT INBOX (#mailApp)
  ========================================================= */
  if ($("#mailApp").length) {
    let activeFolder = "inbox";
    let activeLabel = "";

    function filterMailList() {
      const q = ($("#mailSearch").val() || "").trim().toLowerCase();
      let visible = 0;

      $("#mailItems .mail-item").each(function () {
        const $item = $(this);
        const folder = $item.attr("data-folder") || "inbox";
        const label = $item.attr("data-label") || "";
        const isStar = $item.attr("data-star") === "1";
        const isUnread = $item.hasClass("unread");

        let okFolder = true;
        if (activeFolder === "starred") okFolder = isStar && folder !== "trash";
        else if (activeFolder === "unread") okFolder = isUnread && folder !== "trash";
        else okFolder = folder === activeFolder;

        const okLabel = !activeLabel || label.toLowerCase() === activeLabel.toLowerCase();
        const okQ = !q || $item.text().toLowerCase().indexOf(q) > -1;
        const show = okFolder && okLabel && okQ;
        $item.toggle(show);
        if (show) visible++;
      });

      $("#mailEmpty").toggle(visible === 0);
    }

    function renderThread(replies) {
      const $thread = $("#mrThread").empty();
      if (!Array.isArray(replies) || !replies.length) return;

      replies.forEach((rep) => {
        const dt = rep.sent_at ? new Date(rep.sent_at).toLocaleString() : "Sent";
        const att = rep.attachment_path
          ? `<div class="mt-2 small mono"><i class="fa-solid fa-paperclip me-1"></i>${esc(rep.attachment_path.split("/").pop())}</div>`
          : "";
        $thread.append(`
          <div class="mr-reply">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <b>You replied</b>
              <small class="mono text-muted-c">${esc(dt)}</small>
            </div>
            <div style="white-space:pre-line">${esc(rep.body)}</div>
            ${att}
          </div>
        `);
      });
    }

    function loadMessageIntoReader($item, autoMarkRead = true) {
      if (!$item.length) return;
      const msg = $item.data("msg") || {};
      const updateUrl = $item.data("update-url");
      const replyUrl = $item.data("reply-url");
      const deleteUrl = $item.data("delete-url");

      $("#mailItems .mail-item").removeClass("active");
      $item.addClass("active");
      $("#mailApp").addClass("open-read").data("active-item", $item);

      $("#mrSubject").text(msg.subject || `${msg.service || "Project"} inquiry`);
      $("#mrAvatar").attr("class", `avatar-i ${msg.tone || "lime"}`).text(msg.ini || "U");
      $("#mrName").text(msg.name || "Visitor");
      $("#mrEmail").text(msg.email || "").attr("href", msg.email ? `mailto:${msg.email}` : "#");
      $("#mrDate").text(msg.date || "");
      $("#mrLabel").text(msg.label || msg.service || "General");
      $("#mrBudget").text(msg.budget || "—");
      $("#mrPhone").text(msg.phone || "—");
      $("#mrBody").text(msg.message || "");
      $("#rbTo").text(msg.name || "Sender");
      $("#mrMeta").text(`IP ${msg.ip || "—"} · Sent from ${msg.source_page || "/#contact"}`);
      $("#leadStatus").val(msg.lead_status || "New");
      $("#replySubject").val(`Re: ${msg.subject || `${msg.service || "Project"} inquiry`}`);
      $("#replyForm").attr("data-action", replyUrl || "").attr("data-name", msg.name || "");
      renderThread(msg.replies || []);

      // Update star & action bar urls
      const $bar = $("#mailRead .mr-bar");
      $bar.data({ msg, updateUrl, deleteUrl });
      $bar.find(".js-star i").attr("class", msg.is_starred ? "fa-solid fa-star text-warning" : "fa-regular fa-star");

      if (autoMarkRead && !msg.is_read && updateUrl) {
        $.ajax({ url: updateUrl, method: "PUT", data: { is_read: 1 } }).done(() => {
          msg.is_read = true;
          $item.data("msg", msg).removeClass("unread");
          const unreadEl = $('[data-cnt="unread"]');
          const curr = Math.max(0, (parseInt(unreadEl.text(), 10) || 1) - 1);
          unreadEl.text(curr);
        });
      }
    }

    // Initialize first visible item on desktop
    const $firstMail = $("#mailItems .mail-item:visible").first();
    if ($firstMail.length) {
      loadMessageIntoReader($firstMail, false);
    }
    filterMailList();

    $(document).on("click", ".mail-folders .mf-link[data-f], #mfChips button[data-f]", function () {
      activeFolder = $(this).data("f");
      activeLabel = "";
      $(".mail-folders .mf-link, #mfChips button").removeClass("active");
      $(`.mail-folders .mf-link[data-f="${activeFolder}"], #mfChips button[data-f="${activeFolder}"]`).addClass("active");
      filterMailList();
    });

    $(document).on("click", ".mail-folders .mf-link[data-label]", function () {
      const lbl = $(this).data("label");
      activeLabel = activeLabel === lbl ? "" : lbl;
      $(".mail-folders .mf-link[data-label]").removeClass("active");
      if (activeLabel) $(this).addClass("active");
      filterMailList();
    });

    $(document).on("input", "#mailSearch", filterMailList);

    $(document).on("click", "#mailItems .mail-item", function () {
      loadMessageIntoReader($(this), true);
    });

    $(document).on("click", "#mailRead .js-back", function () {
      $("#mailApp").removeClass("open-read");
    });

    function patchActiveMessage(payload, successMsg, afterDone) {
      const $item = $("#mailApp").data("active-item");
      const updateUrl = $item && $item.data("update-url");
      if (!$item || !updateUrl) return;

      $.ajax({ url: updateUrl, method: "PUT", data: payload })
        .done((res) => {
          const updated = (res && res.data) || {};
          const msg = { ...($item.data("msg") || {}), ...updated };
          $item.data("msg", msg);
          if (typeof afterDone === "function") afterDone($item, msg);
          api.toast(successMsg);
        })
        .fail((xhr) => api.showErrors($(), xhr));
    }

    $(document).on("click", "#mailRead .js-star", function () {
      const $item = $("#mailApp").data("active-item");
      if (!$item) return;
      const msg = $item.data("msg") || {};
      const next = !msg.is_starred;
      patchActiveMessage({ is_starred: next ? 1 : 0 }, next ? "Starred." : "Star removed.", ($el, updated) => {
        $el.attr("data-star", updated.is_starred ? "1" : "0");
        $el.find(".mi-star").toggleClass("on", Boolean(updated.is_starred));
        $("#mailRead .js-star i").attr("class", updated.is_starred ? "fa-solid fa-star text-warning" : "fa-regular fa-star");
      });
    });

    $(document).on("click", "#mailRead .js-unread", function () {
      const $item = $("#mailApp").data("active-item");
      if (!$item) return;
      const msg = $item.data("msg") || {};
      const nextRead = !msg.is_read;
      patchActiveMessage({ is_read: nextRead ? 1 : 0 }, nextRead ? "Marked as read." : "Marked as unread.", ($el, updated) => {
        $el.toggleClass("unread", !updated.is_read);
      });
    });

    $(document).on("click", "#mailRead .js-archive", function () {
      patchActiveMessage({ folder: "archived" }, "Moved to Archive.", ($el) => {
        $el.attr("data-folder", "archived");
        filterMailList();
      });
    });

    $(document).on("click", "#mailRead .js-spam", function () {
      patchActiveMessage({ folder: "spam" }, "Marked as Spam.", ($el) => {
        $el.attr("data-folder", "spam");
        filterMailList();
      });
    });

    $(document).on("click", "#mailRead .js-trash", function () {
      const $item = $("#mailApp").data("active-item");
      if (!$item) return;
      const folder = $item.attr("data-folder") || "inbox";
      if (folder === "trash") {
        const deleteUrl = $item.data("delete-url");
        if (!deleteUrl || !window.confirm("Permanently delete this message?")) return;
        $.ajax({ url: deleteUrl, method: "DELETE" }).done(() => {
          $item.remove();
          $("#mailApp").removeClass("open-read");
          api.toast("Message deleted permanently.");
          filterMailList();
        });
      } else {
        patchActiveMessage({ folder: "trash" }, "Moved to Trash.", ($el) => {
          $el.attr("data-folder", "trash");
          filterMailList();
        });
      }
    });

    $(document).on("change", "#leadStatus", function () {
      patchActiveMessage({ lead_status: $(this).val() }, `Lead status updated to ${$(this).val()}.`);
    });

    $(document).on("click", ".tpl-chip[data-tpl]", function () {
      const $item = $("#mailApp").data("active-item");
      const firstName = (($item && $item.data("msg")?.name) || "there").split(" ")[0];
      const text = ($(this).data("tpl") || "").replace(/\{first\}/g, firstName);
      $("#replyText").val(text).focus();
    });

    $(document).on("change", "#replyAttach", function () {
      const f = this.files && this.files[0];
      $("#attachName").text(f ? f.name : "Attach");
    });

    $(document).on("submit", "#replyForm", function (e) {
      e.preventDefault();
      const $form = $(this);
      const url = $form.attr("data-action");
      const body = ($("#replyText").val() || "").trim();
      if (!url || !body) {
        api.toast("Please write a reply first.", true);
        return;
      }

      const fd = new FormData();
      const subject = ($("#replySubject").val() || "").trim();
      if (subject) {
        fd.append("subject", subject);
      }
      fd.append("body", body);
      const fileInput = $("#replyAttach")[0];
      if (fileInput && fileInput.files && fileInput.files[0]) {
        fd.append("attachment", fileInput.files[0]);
      }

      const $btn = $form.find('button[type="submit"]').prop("disabled", true);
      $.ajax({ url, method: "POST", data: fd, processData: false, contentType: false })
        .done((res) => {
          const updated = (res && res.data) || {};
          const $item = $("#mailApp").data("active-item");
          if ($item) {
            const msg = { ...($item.data("msg") || {}), replies: updated.replies || updated.replies_json || [], is_read: true, status: "replied" };
            $item.data("msg", msg).removeClass("unread");
            $item.find(".mi-tags .badge-s").first().attr("class", "badge-s ok").text("Replied");
            renderThread(msg.replies);
          }
          api.toast((res && res.message) || "Reply sent.");
          $("#replyText").val("");
          $("#replyAttach").val("");
          $("#attachName").text("Attach");
          api.toast("Reply recorded.");
        })
        .fail((xhr) => api.showErrors($form, xhr))
        .always(() => $btn.prop("disabled", false));
    });

    $(document).on("click", ".js-mark-all", function () {
      const url = $(this).data("url");
      if (!url) return;
      $.post(url)
        .done((res) => {
          $("#mailItems .mail-item.unread").each(function () {
            const msg = $(this).data("msg") || {};
            msg.is_read = true;
            $(this).data("msg", msg).removeClass("unread");
          });
          $('[data-cnt="unread"]').text("0");
          api.toast((res && res.message) || "All messages marked as read.");
        })
        .fail((xhr) => api.showErrors($(), xhr));
    });
  }

  /* =========================================================
     2. COMMENTS MODERATION (#cmList)
  ========================================================= */
  if ($("#cmList").length) {
    function filterComments() {
      const statusF = $("#cmTabs button.active").data("f") || "all";
      const postF = String($("#cmPost").val() || "all");
      const q = ($("#cmSearch").val() || "").trim().toLowerCase();

      let visible = 0;
      $("#cmList article.cm").each(function () {
        const $c = $(this);
        const st = $c.attr("data-status") || "pending";
        const pId = String($c.attr("data-post-id") || "");
        const okSt = statusF === "all" || st === statusF;
        const okPost = postF === "all" || pId === postF;
        const okQ = !q || $c.text().toLowerCase().indexOf(q) > -1;
        const show = okSt && okPost && okQ;
        $c.toggle(show);
        if (show) visible++;
      });

      $("#cmEmpty").toggle(visible === 0);
    }

    function syncCmBulk() {
      const cnt = $("#cmList .cm-sel:checked").length;
      $("#cmBulkCount").text(cnt);
      $("#cmBulk").toggleClass("show", cnt > 0);
    }

    filterComments();

    $(document).on("click", "#cmTabs button[data-f]", function () {
      $(this).addClass("active").siblings().removeClass("active");
      filterComments();
    });
    $(document).on("input", "#cmSearch", filterComments);
    $(document).on("change", "#cmPost", filterComments);
    $(document).on("change", "#cmList .cm-sel", syncCmBulk);

    $(document).on("click", "#cmSelAll", function () {
      const $checks = $("#cmList article.cm:visible .cm-sel");
      const allChecked = $checks.length > 0 && $checks.filter(":checked").length === $checks.length;
      $checks.prop("checked", !allChecked);
      syncCmBulk();
    });

    function updateCommentStatus($card, newStatus, toastLabel) {
      const url = $card.data("update-url");
      if (!url) return;

      $.ajax({ url, method: "PUT", data: { status: newStatus } })
        .done(() => {
          $card.attr("data-status", newStatus).toggleClass("cm-pending", newStatus === "pending");
          const cls = newStatus === "approved" ? "ok" : newStatus === "pending" ? "warn" : newStatus === "spam" ? "bad" : "muted";
          $card.find(".cm-status").attr("class", `badge-s ${cls} cm-status`).text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
          api.toast(toastLabel);
          filterComments();
        })
        .fail((xhr) => api.showErrors($(), xhr));
    }

    $(document).on("click", "#cmList .js-approve", function () { updateCommentStatus($(this).closest(".cm"), "approved", "Comment approved."); });
    $(document).on("click", "#cmList .js-unapprove, #cmList .js-notspam, #cmList .js-restore", function () {
      updateCommentStatus($(this).closest(".cm"), "pending", "Comment moved to pending.");
    });
    $(document).on("click", "#cmList .js-spam", function () { updateCommentStatus($(this).closest(".cm"), "spam", "Marked as spam."); });
    $(document).on("click", "#cmList .js-trash", function () { updateCommentStatus($(this).closest(".cm"), "trash", "Moved to trash."); });

    $(document).on("click", "#cmList .js-delete", function () {
      const $card = $(this).closest(".cm");
      const url = $card.data("delete-url");
      if (!url || !window.confirm("Delete this comment permanently?")) return;
      $.ajax({ url, method: "DELETE" }).done(() => {
        $card.fadeOut(180, function () { $(this).remove(); filterComments(); });
        api.toast("Comment deleted.");
      });
    });

    $(document).on("click", "#cmList .js-reply", function () {
      const $card = $(this).closest(".cm");
      $("#cmReplyForm").attr("data-action", $card.data("reply-url"));
      $("#cmReplyAuthor").text($card.data("author") || "Reader");
      $("#cmReplyBody").val("");
      bootstrap.Modal.getOrCreateInstance(document.getElementById("cmReplyModal")).show();
    });

    $(document).on("click", "#cmList .js-edit", function () {
      const $card = $(this).closest(".cm");
      $("#cmEditForm").attr("data-action", $card.data("update-url"));
      $("#cmEditBody").val($card.find(".cm-text").text().trim());
      bootstrap.Modal.getOrCreateInstance(document.getElementById("cmEditModal")).show();
    });

    $(document).on("click", ".js-approve-all", function () {
      const $pending = $('#cmList article.cm[data-status="pending"]');
      if (!$pending.length) {
        api.toast("No pending comments to approve.");
        return;
      }
      $.when(...$pending.map(function () {
        return $.ajax({ url: $(this).data("update-url"), method: "PUT", data: { status: "approved" } });
      }).get()).done(() => {
        api.toast(`Approved ${$pending.length} pending comment(s).`);
        setTimeout(() => window.location.reload(), 400);
      });
    });

    $(document).on("click", ".js-empty-spam", function () {
      const $spam = $('#cmList article.cm[data-status="spam"]');
      if (!$spam.length) {
        api.toast("Spam folder is already empty.");
        return;
      }
      if (!window.confirm(`Permanently delete ${$spam.length} spam comment(s)?`)) return;
      $.when(...$spam.map(function () {
        return $.ajax({ url: $(this).data("delete-url"), method: "DELETE" });
      }).get()).done(() => {
        api.toast(`Deleted ${$spam.length} spam comment(s).`);
        setTimeout(() => window.location.reload(), 400);
      });
    });

    $(document).on("click", "#cmBulk [data-bulk]", function () {
      const bulkAction = $(this).data("bulk");
      const $selected = $("#cmList .cm-sel:checked").closest(".cm");
      if (!$selected.length) return;
      $.when(...$selected.map(function () {
        return $.ajax({ url: $(this).data("update-url"), method: "PUT", data: { status: bulkAction } });
      }).get()).done(() => {
        api.toast(`Updated ${$selected.length} comment(s).`);
        setTimeout(() => window.location.reload(), 400);
      });
    });
  }

  /* =========================================================
     3. SUBSCRIBERS (#subTable)
  ========================================================= */
  if ($("#subTable").length) {
    function filterSubs() {
      const f = $("#subFilter button.active").data("f") || "all";
      const q = ($("#subSearch").val() || "").trim().toLowerCase();
      let visible = 0;

      $("#subTable tbody tr[data-status]").each(function () {
        const $r = $(this);
        const st = $r.attr("data-status") || "active";
        const okF = f === "all" || st === f;
        const okQ = !q || $r.text().toLowerCase().indexOf(q) > -1;
        const show = okF && okQ;
        $r.toggle(show);
        if (show) visible++;
      });

      $("#subEmpty").toggle(visible === 0);
      $("#subShowing").text(`${visible} subscriber(s) shown`);
    }

    function syncSubBulk() {
      const cnt = $("#subTable tbody .row-check:checked").length;
      $("#subBulkCount").text(cnt);
      $("#subBulk").toggleClass("show", cnt > 0);
    }

    filterSubs();

    $(document).on("click", "#subFilter button[data-f]", function () {
      $(this).addClass("active").siblings().removeClass("active");
      filterSubs();
    });
    $(document).on("input", "#subSearch", filterSubs);
    $(document).on("change", "#subAll", function () {
      $("#subTable tbody tr:visible .row-check").prop("checked", this.checked);
      syncSubBulk();
    });
    $(document).on("change", "#subTable tbody .row-check", syncSubBulk);

    function downloadSubscribersCsv($rows) {
      const lines = ["email,name,source,status,subscribed_at"];
      $rows.each(function () {
        const $r = $(this);
        const email = ($r.find(".s-email").text() || "").trim().replace(/"/g, '""');
        const name = ($r.find(".s-name").text() || "").trim().replace(/"/g, '""');
        const source = ($r.data("source") || "").toString().replace(/"/g, '""');
        const status = ($r.attr("data-status") || "").trim();
        const date = ($r.find(".s-date").text() || "").trim();
        lines.push(`"${email}","${name}","${source}","${status}","${date}"`);
      });
      const blob = new Blob([lines.join("\n")], { type: "text/csv;charset=utf-8;" });
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url;
      a.download = "subscribers-export.csv";
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
      api.toast(`Exported ${$rows.length} subscriber(s).`);
    }

    $(document).on("click", ".js-export", function () {
      downloadSubscribersCsv($("#subTable tbody tr:visible[data-status]"));
    });
    $(document).on("click", ".js-bulk-export", function () {
      downloadSubscribersCsv($("#subTable tbody .row-check:checked").closest("tr"));
    });

    $(document).on("click", "#subTable .js-unsub", function () {
      const $btn = $(this);
      const $r = $btn.closest("tr");
      const current = $r.attr("data-status") || "active";
      const next = current === "active" ? "unsub" : "active";
      $.ajax({ url: $btn.data("url"), method: "PUT", data: { status: next } })
        .done(() => {
          $r.attr("data-status", next);
          $r.find(".js-sub-badge").attr("class", `badge-s js-sub-badge ${next === "active" ? "ok" : "muted"}`).text(next === "active" ? "Active" : "Unsubscribed");
          api.toast(next === "active" ? "Subscriber reactivated." : "Subscriber unsubscribed.");
          filterSubs();
        })
        .fail((xhr) => api.showErrors($(), xhr));
    });

    $(document).on("change", "#csvInput", function () {
      const f = this.files && this.files[0];
      $("#importBtn").prop("disabled", !f);
      $("#importResult").text(f ? `Selected: ${f.name} (${Math.round(f.size / 1024)} KB)` : "");
    });

    $(document).on("click", "#importBtn", function () {
      const input = $("#csvInput")[0];
      const url = $(this).data("url");
      if (!url || !input || !input.files || !input.files[0]) return;
      const fd = new FormData();
      fd.append("file", input.files[0]);
      const $btn = $(this).prop("disabled", true);
      $.ajax({ url, method: "POST", data: fd, processData: false, contentType: false })
        .done((res) => {
          api.toast((res && res.message) || "Import completed.");
          setTimeout(() => window.location.reload(), 450);
        })
        .fail((xhr) => api.showErrors($(), xhr))
        .always(() => $btn.prop("disabled", false));
    });

    $(document).on("click", ".js-bulk-unsub", function () {
      const $rows = $("#subTable tbody .row-check:checked").closest("tr");
      if (!$rows.length) return;
      $.when(...$rows.map(function () {
        return $.ajax({ url: $(this).find(".js-unsub").data("url"), method: "PUT", data: { status: "unsub" } });
      }).get()).done(() => {
        api.toast("Selected subscribers unsubscribed.");
        setTimeout(() => window.location.reload(), 400);
      });
    });

    $(document).on("click", ".js-bulk-del", function () {
      const $rows = $("#subTable tbody .row-check:checked").closest("tr");
      if (!$rows.length || !window.confirm(`Delete ${$rows.length} selected subscriber(s)?`)) return;
      $.when(...$rows.map(function () {
        return $.ajax({ url: $(this).find(".js-api-delete").data("url"), method: "DELETE" });
      }).get()).done(() => {
        api.toast("Selected subscribers deleted.");
        setTimeout(() => window.location.reload(), 400);
      });
    });
  }
});
