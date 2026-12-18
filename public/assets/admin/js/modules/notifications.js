jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  // Persistent "Mark all read"
  $(document).on('click', '.js-mark-read', function (e) {
    e.preventDefault();
    const $link = $(this);
    const url = $link.data('url') || '/api/v1/admin/notifications/mark-all-read';

    $.ajax({
      url,
      method: 'POST',
    })
      .done((res) => {
        $('#topbarNotifList .drop-item').removeClass('unread');
        $('#notifBellBtn').removeClass('has-dot');
        $('#notifUnreadBadge').text('0');
        api.toast((res && res.message) || 'All notifications marked as read.');
      })
      .fail((xhr) => api.showErrors($(), xhr));
  });

  // Mark individual notification as read before navigating
  $(document).on('click', '.js-notif-item', function (e) {
    const $item = $(this);
    const readUrl = $item.data('read-url');
    const targetUrl = $item.attr('href');

    if (!$item.hasClass('unread') || !readUrl) {
      return;
    }

    e.preventDefault();
    $.ajax({
      url: readUrl,
      method: 'POST',
    }).always(() => {
      $item.removeClass('unread');
      const remaining = $('#topbarNotifList .drop-item.unread').length;
      $('#notifUnreadBadge').text(String(remaining));
      if (remaining === 0) {
        $('#notifBellBtn').removeClass('has-dot');
      }
      if (targetUrl) {
        window.location.href = targetUrl;
      }
    });
  });
});
