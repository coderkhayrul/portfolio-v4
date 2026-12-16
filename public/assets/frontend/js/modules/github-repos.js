/* =========================================================
   GitHub Repositories Renderer -> GET /api/v1/repositories
   Syncs from database API and enriches stars/forks from GitHub if online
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

  $.getJSON(endpoint).done(function (res) {
    const dbRepos = res && Array.isArray(res.data) ? res.data : [];
    if (!dbRepos.length) {
      return;
    }

    renderRepos(dbRepos);

    if (!username) {
      return;
    }

    // Best-effort live GitHub metric enrichment (non-blocking)
    $.getJSON("https://api.github.com/users/" + encodeURIComponent(username) + "/repos?per_page=100")
      .done(function (ghRepos) {
        if (!Array.isArray(ghRepos) || !ghRepos.length) {
          return;
        }
        const byName = {};
        ghRepos.forEach(function (r) {
          if (r && r.name) {
            byName[r.name.toLowerCase()] = r;
          }
        });

        const merged = dbRepos.map(function (repo) {
          const match = byName[(repo.name || "").toLowerCase()];
          if (!match) {
            return repo;
          }
          return $.extend({}, repo, {
            stars: match.stargazers_count != null ? match.stargazers_count : repo.stars,
            forks: match.forks_count != null ? match.forks_count : repo.forks,
            repo_url: match.html_url || repo.repo_url,
          });
        });

        renderRepos(merged);
      });
  });
});
