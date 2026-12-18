/* =========================================================
   GitHub Repositories Lazy Refresher -> GET /api/v1/repositories
   SSR renders featured repos immediately; IntersectionObserver refreshes lazily
   from our own cached API (zero external api.github.com browser CORS calls).
========================================================= */
$(function () {
  const $grid = $("#repoGrid");
  if (!$grid.length) {
    return;
  }

  const endpoint = $grid.data("endpoint") || "/api/v1/repositories";
  const username = ($grid.data("username") || "").trim();
  const maxRepos = Number($grid.data("max") || 6);
  const showStars = String($grid.data("show-stars") ?? "1") !== "0";
  const hasSsrCards = $grid.children().length > 0;
  let loaded = false;

  function escapeHtml(value) {
    return $("<div>").text(value == null ? "" : String(value)).html();
  }

  function renderRepos(repos) {
    if (!Array.isArray(repos) || !repos.length) {
      return;
    }

    const html = repos
      .slice(0, maxRepos)
      .map(function (repo) {
        const href = repo.repo_url || (username ? "https://github.com/" + username : "#");
        const color = repo.language_color || "#777bb4";
        const lang = repo.language || "—";
        const stars = Number(repo.stars || 0);
        const forks = Number(repo.forks || 0);
        const metricsHtml = showStars
          ? '<span><i class="fa-regular fa-star me-1"></i>' +
            stars +
            "</span>" +
            '<span><i class="fa-solid fa-code-fork me-1"></i>' +
            forks +
            "</span>"
          : "";

        return (
          '<div class="col-md-6 col-lg-4 reveal in">' +
          '<a href="' +
          escapeHtml(href) +
          '" target="_blank" rel="noopener" class="card-c card-lift repo d-flex">' +
          '<div class="repo-head"><i class="fa-regular fa-folder"></i>' +
          escapeHtml(repo.name) +
          "</div>" +
          "<p>" +
          escapeHtml(repo.description || "No description") +
          "</p>" +
          '<div class="repo-meta">' +
          '<span><span class="lang-dot" style="background:' +
          escapeHtml(color) +
          '"></span>' +
          escapeHtml(lang) +
          "</span>" +
          metricsHtml +
          "</div>" +
          "</a>" +
          "</div>"
        );
      })
      .join("");

    $grid.html(html);
  }

  function fetchFromCachedApi() {
    if (loaded) {
      return;
    }
    loaded = true;

    $.getJSON(endpoint).done(function (res) {
      const dbRepos = res && Array.isArray(res.data) ? res.data : [];
      if (dbRepos.length) {
        renderRepos(dbRepos);
      }
    });
  }

  // If SSR already populated repositories, defer refresh until #github enters viewport
  if (hasSsrCards) {
    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(
        function (entries) {
          if (entries.some(function (entry) { return entry.isIntersecting; })) {
            observer.disconnect();
            fetchFromCachedApi();
          }
        },
        { rootMargin: "200px" }
      );
      observer.observe($grid[0]);
    }
    return;
  }

  fetchFromCachedApi();
});
