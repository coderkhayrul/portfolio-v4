jQuery(($) => {
  const ga4Id = $('meta[name="ga4-id"]').attr('content') || '';
  if (ga4Id) {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() {
      window.dataLayer.push(arguments);
    };
    window.gtag('js', new Date());
    window.gtag('config', ga4Id);
  }

  const endpoint = $('meta[name="track-event-url"]').attr('content') || '/api/v1/track-event';

  function sendEvent(eventName, label = '', meta = {}) {
    if (!eventName) return;

    const payload = {
      event: eventName,
      path: window.location.pathname,
      label: label ? String(label).slice(0, 180) : '',
      meta,
    };

    if (navigator.sendBeacon) {
      const csrf = $('meta[name="csrf-token"]').attr('content') || '';
      const blob = new Blob([JSON.stringify(payload)], { type: 'application/json' });
      if (csrf === '') {
        navigator.sendBeacon(endpoint, blob);
        return;
      }
    }

    $.ajax({
      url: endpoint,
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || '',
        Accept: 'application/json',
      },
    });
  }

  window.trackPortfolioEvent = sendEvent;

  // CV download clicks
  $(document).on('click', 'a[href*="resume/download"]', function () {
    sendEvent('cv_download', $(this).text().trim() || 'Download CV');
  });

  // Hire Me CTA clicks
  $(document).on('click', 'a[href*="#contact"], a[href*="/hire"], [data-track-event="hire_me_click"]', function () {
    const label = $(this).text().trim() || $(this).attr('aria-label') || 'Hire Me';
    if (/hire|start a project|let.?s talk/i.test(label) || $(this).is('[data-track-event="hire_me_click"]')) {
      sendEvent('hire_me_click', label);
    }
  });

  // WhatsApp clicks
  $(document).on('click', 'a[href*="wa.me"], a[href*="api.whatsapp.com"]', function () {
    sendEvent('whatsapp_click', $(this).attr('href') || 'WhatsApp');
  });

  // Project details page view event
  if (/^\/projects\/[^/]+/.test(window.location.pathname)) {
    sendEvent('project_view', $('h1').first().text().trim() || window.location.pathname);
  }
});
