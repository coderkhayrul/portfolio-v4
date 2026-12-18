jQuery(($) => {
  const api = window.AdminApi;
  if (!api) return;

  // Search filter on pages table
  $(document).on('input', '#pageListSearch', function () {
    const q = ($(this).val() || '').trim().toLowerCase();
    $('#pagesListTable tbody tr').each(function () {
      const match = !q || $(this).text().toLowerCase().indexOf(q) > -1;
      $(this).toggle(match);
    });
  });

  // Quick toggle switches (show_in_header, is_active)
  $(document).on('change', '.js-page-toggle', function () {
    const $input = $(this);
    const url = $input.data('url');
    const field = $input.data('field');
    if (!url || !field) return;

    $.ajax({
      url,
      method: 'PATCH',
      data: { field },
    })
      .done((res) => api.toast((res && res.message) || 'Page updated.'))
      .fail((xhr) => {
        $input.prop('checked', !$input.is(':checked'));
        api.showErrors($(), xhr);
      });
  });

  // Drag-and-drop Header Menu Sorter (SortableJS)
  const sortableEl = document.getElementById('headerMenuSortable');
  if (sortableEl && typeof window.Sortable !== 'undefined') {
    window.Sortable.create(sortableEl, {
      animation: 180,
      handle: '.js-drag-handle',
      ghostClass: 'opacity-50',
      onEnd() {
        const orderedIds = [];
        $('#headerMenuSortable .header-sort-item').each(function (idx) {
          orderedIds.push(Number($(this).data('id')));
          $(this).find('.js-sort-pos').text(`#${idx + 1}`);
        });

        const url = $(sortableEl).data('reorder-url');
        if (!url || !orderedIds.length) return;

        $.ajax({
          url,
          method: 'POST',
          data: { ordered_ids: orderedIds },
        })
          .done((res) => api.toast((res && res.message) || 'Header menu order updated!'))
          .fail((xhr) => api.showErrors($(), xhr));
      },
    });
  }
});
