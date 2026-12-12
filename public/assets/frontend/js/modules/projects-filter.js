/* =========================================================
   Projects Filtering, Search, Sort & View Toggle
   Connects Home #projectGrid & /projects #workGrid to /api/v1/projects
========================================================= */
$(function () {
  function escapeHtml(value) {
    return $("<div>").text(value == null ? "" : String(value)).html();
  }

  /* ---------------------------------------------------------
     1) Home Section Filter (#homeProjectFilters + #projectGrid)
  --------------------------------------------------------- */
  const $homeFilters = $("#homeProjectFilters");
  const $homeGrid = $("#projectGrid");

  if ($homeFilters.length && $homeGrid.length) {
    $homeFilters.on("click", ".filter-btn", function () {
      const $btn = $(this);
      const filter = $btn.data("filter") || "all";

      $homeFilters.find(".filter-btn").removeClass("active");
      $btn.addClass("active");

      const $items = $homeGrid.find(".project-item");
      $items.each(function () {
        const $item = $(this);
        const cat = $item.data("cat") || "all";
        const visible = filter === "all" || cat === filter;
        $item.toggle(visible);
      });
    });
  }

  /* ---------------------------------------------------------
     2) Projects Archive Page (#work + #workGrid via API v1)
  --------------------------------------------------------- */
  const $workSection = $("#work");
  const $workGrid = $("#workGrid");
  if (!$workSection.length || !$workGrid.length) {
    return;
  }

  const endpoint = $workGrid.data("endpoint") || "/api/v1/projects";
  const initialTotal = $workGrid.find(".project-item").length;
  let state = {
    category: "all",
    search: "",
    sort: "latest",
    limit: 9,
  };
  let searchDebounce = null;
  let lastItems = [];

  function buildWorkCard(project) {
    const catName = project.category && project.category.name ? project.category.name : "project";
    const catSlug = project.category && project.category.slug ? project.category.slug : "all";
    const tint = project.thumb_tint || "t-lime";
    const thumbSrc = project.thumbnail
      ? "/" + String(project.thumbnail).replace(/^\/+/, "")
      : "/assets/frontend/img/projects/multi-vendor-marketplace.svg";
    const detailsUrl = "/projects/" + encodeURIComponent(project.slug);

    let badgeHtml = "";
    if (project.is_flagship) {
      badgeHtml = '<span class="p-badge hot">FEATURED</span>';
    } else if (catSlug === "open-source") {
      badgeHtml = '<span class="p-badge">OPEN SOURCE</span>';
    }

    const techStack = Array.isArray(project.tech_stack) ? project.tech_stack.slice(0, 4) : [];
    const chipsHtml = techStack.length
      ? '<div class="d-flex flex-wrap gap-2 mb-3">' +
        techStack
          .map(function (t) {
            return '<span class="chip">' + escapeHtml(t) + "</span>";
          })
          .join("") +
        "</div>"
      : "";

    const liveBtnHtml = project.live_url
      ? '<a href="' +
        escapeHtml(project.live_url) +
        '" target="_blank" rel="noopener" class="icon-btn" aria-label="Live preview" title="Live preview"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>'
      : "";

    return (
      '<div class="col-md-6 col-lg-4 project-item" data-cat="' +
      escapeHtml(catSlug) +
      '" data-year="' +
      escapeHtml(project.year || "2025") +
      '" data-title="' +
      escapeHtml(project.title) +
      '">' +
      '<div class="card-c card-lift project-card">' +
      '<a href="' +
      detailsUrl +
      '" class="thumb ' +
      escapeHtml(tint) +
      '">' +
      '<img src="' +
      escapeHtml(thumbSrc) +
      '" alt="' +
      escapeHtml(project.title) +
      '" loading="lazy">' +
      badgeHtml +
      "</a>" +
      '<div class="project-body">' +
      '<div class="project-top"><span class="project-cat">// ' +
      escapeHtml(catName.toLowerCase()) +
      '</span><span class="project-year">' +
      escapeHtml(project.year || "2025") +
      "</span></div>" +
      '<h5><a href="' +
      detailsUrl +
      '">' +
      escapeHtml(project.title) +
      "</a></h5>" +
      "<p>" +
      escapeHtml(project.summary || "") +
      "</p>" +
      chipsHtml +
      '<div class="project-actions">' +
      '<a href="' +
      detailsUrl +
      '" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>' +
      liveBtnHtml +
      "</div>" +
      "</div>" +
      "</div>" +
      "</div>"
    );
  }

  function renderProjects(items) {
    lastItems = items;
    const total = items.length;
    const visible = items.slice(0, state.limit);

    if (!total) {
      $workGrid.empty();
      $("#emptyState").show();
      $("#loadMore").hide();
      $("#resultLine").html("showing <b>0</b> projects");
      return;
    }

    $("#emptyState").hide();
    $workGrid.html(visible.map(buildWorkCard).join(""));
    $("#resultLine").html(
      "showing <b>" + visible.length + "</b> of <b>" + total + "</b> projects"
    );
    $("#loadMore").toggle(visible.length < total);
  }

  function fetchProjects() {
    const params = {
      per_page: 50,
      sort: state.sort,
    };
    if (state.category !== "all") {
      params.category = state.category;
    }
    if (state.search) {
      params.search = state.search;
    }

    $.getJSON(endpoint, params)
      .done(function (res) {
        const items = res && Array.isArray(res.data) ? res.data : [];
        renderProjects(items);
      })
      .fail(function () {
        // Fallback: filter SSR DOM nodes cleanly if API is unreachable
        const $all = $workGrid.find(".project-item");
        let matched = 0;
        $all.each(function () {
          const $el = $(this);
          const catOk = state.category === "all" || $el.data("cat") === state.category;
          const qOk = !state.search || $el.text().toLowerCase().indexOf(state.search.toLowerCase()) > -1;
          const show = catOk && qOk && matched < state.limit;
          $el.toggle(show);
          if (catOk && qOk) {
            matched++;
          }
        });
        $("#resultLine").html("showing <b>" + Math.min(matched, state.limit) + "</b> of <b>" + matched + "</b> projects");
        $("#emptyState").toggle(matched === 0);
        $("#loadMore").toggle(matched > state.limit);
      });
  }

  // Initial load-more toggle on SSR grid
  $("#loadMore").toggle(initialTotal > state.limit);

  $workSection.on("click", ".filter-btn", function () {
    $workSection.find(".filter-btn").removeClass("active");
    $(this).addClass("active");
    state.category = $(this).data("filter") || "all";
    state.limit = 9;
    fetchProjects();
  });

  $("#pSearch").on("input", function () {
    const val = ($(this).val() || "").trim();
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(function () {
      state.search = val;
      state.limit = 9;
      fetchProjects();
    }, 220);
  });

  $("#pSort").on("change", function () {
    state.sort = $(this).val() || "latest";
    fetchProjects();
  });

  $workSection.on("click", ".view-toggle button", function () {
    $workSection.find(".view-toggle button").removeClass("active");
    $(this).addClass("active");
    $workGrid.toggleClass("list-view", $(this).data("view") === "list");
  });

  $("#loadMore").on("click", function () {
    state.limit += 6;
    if (lastItems.length) {
      renderProjects(lastItems);
    } else {
      fetchProjects();
    }
  });

  $("#resetFilters").on("click", function () {
    state = { category: "all", search: "", sort: "latest", limit: 9 };
    $("#pSearch").val("");
    $("#pSort").val("latest");
    $workSection.find(".filter-btn").removeClass("active").first().addClass("active");
    fetchProjects();
  });
});
