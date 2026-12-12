/* =========================================================
   Khayrul Islam Shanto — Portfolio
   script.js — shared by every page (requires jQuery + Bootstrap)
========================================================= */
/* =========================================================
   CONFIG — এখানে আপনার তথ্য বসান
========================================================= */
const GITHUB_USERNAME = "";   // যেমন: "khayrulshanto" — দিলে রিপো থেকে লাইভ star/fork আসবে
const SELECTED_REPOS = [
  { name: "laravel-ecommerce-starter", desc: "Production-ready e-commerce starter built with Laravel, MySQL and Bootstrap.", lang: "PHP", color: "#777bb4", stars: 0, forks: 0 },
  { name: "laravel-role-permission", desc: "Simple, flexible role & permission management package for Laravel apps.", lang: "PHP", color: "#777bb4", stars: 0, forks: 0 },
  { name: "bd-courier-api", desc: "Unified API wrapper for popular Bangladeshi courier services.", lang: "PHP", color: "#777bb4", stars: 0, forks: 0 },
  { name: "vue-admin-dashboard", desc: "Clean admin dashboard UI built with Vue.js and Tailwind CSS.", lang: "Vue", color: "#42b883", stars: 0, forks: 0 },
  { name: "deploy-scripts", desc: "Bash scripts to provision Ubuntu servers for Laravel with Nginx & SSL.", lang: "Shell", color: "#89e051", stars: 0, forks: 0 },
  { name: "jquery-ajax-crud", desc: "Laravel + jQuery Ajax CRUD boilerplate with validation and toasts.", lang: "JavaScript", color: "#f1e05a", stars: 0, forks: 0 }
];

$(function () {

  /* ---------- Theme toggle ---------- */
  const $html = $("html");
  const setTheme = (t) => {
    $html.attr("data-theme", t);
    $("#themeToggle i").attr("class", t === "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon");
    $('meta[name="theme-color"]').attr("content", t === "dark" ? "#060b16" : "#f5f7fb");
    try { localStorage.setItem("theme", t); } catch (e) {}
  };
  let saved = null;
  try { saved = localStorage.getItem("theme"); } catch (e) {}
  setTheme(saved || "dark");
  $("#themeToggle").on("click", () => setTheme($html.attr("data-theme") === "dark" ? "light" : "dark"));

  /* ---------- Typing effect ---------- */
  const roles = ["Team Lead", "Laravel Engineer", "Software Architect", "E-Commerce Expert", "Full-Stack Developer"];
  let r = 0, c = 0, del = false;
  if ($("#typed").length) (function type() {
    const word = roles[r];
    $("#typed").text(word.substring(0, c));
    if (!del && c < word.length) { c++; setTimeout(type, 85); }
    else if (del && c > 0) { c--; setTimeout(type, 40); }
    else { del = !del; if (!del) r = (r + 1) % roles.length; setTimeout(type, del ? 1600 : 300); }
  })();

  /* ---------- Navbar on scroll + back to top ---------- */
  const $nav = $("#siteNav"), $top = $("#toTop");
  $(window).on("scroll", function () {
    const y = $(this).scrollTop();
    $nav.toggleClass("scrolled", y > 30);
    $top.toggleClass("show", y > 600);
  }).trigger("scroll");
  $top.on("click", () => $("html, body").animate({ scrollTop: 0 }, 500));

  /* ---------- Reveal + counters + meters ---------- */
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const el = e.target;
      el.classList.add("in");
      $(el).find(".counter").each(function () {
        const $c = $(this), to = +$c.data("count");
        $({ n: 0 }).animate({ n: to }, { duration: 1600, easing: "swing", step: (n) => $c.text(Math.ceil(n)) });
      });
      $(el).find(".meter-bar div").each(function () { $(this).css("width", $(this).data("width") + "%"); });
      io.unobserve(el);
    });
  }, { threshold: 0.15 });
  document.querySelectorAll(".reveal").forEach((el) => io.observe(el));

  /* ---------- Active nav (desktop + mobile bottom nav) ---------- */
  const sections = ["home", "about", "services", "skills", "experience", "projects", "github", "products", "blog", "contact"];
  const bottomMap = { home: "home", about: "about", services: "home", skills: "about", experience: "about", projects: "projects", github: "projects", products: "projects", blog: "blog", contact: "blog" };
  const spy = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const id = e.target.id;
      $(".site-nav .nav-link").removeClass("active").filter(function () {
        const href = $(this).attr("href") || "";
        const hashIndex = href.indexOf("#");
        const hash = hashIndex !== -1 ? href.slice(hashIndex) : "";
        if (hash === "#" + id) return true;
        if (id === "home" && hash === "") {
          try {
            return new URL(href, location.origin).pathname === location.pathname;
          } catch (err) {
            return href === "/";
          }
        }
        return false;
      }).addClass("active");
      $(".bn-item").removeClass("active").filter('[data-target="' + bottomMap[id] + '"]').addClass("active");
    });
  }, { rootMargin: "-45% 0px -50% 0px" });
  sections.forEach((id) => { const s = document.getElementById(id); if (s) spy.observe(s); });

  /* ---------- Service card mouse glow ---------- */
  $(".service").on("mousemove", function (e) {
    const r = this.getBoundingClientRect();
    this.style.setProperty("--mx", (e.clientX - r.left) + "px");
    this.style.setProperty("--my", (e.clientY - r.top) + "px");
  });

  /* ---------- Project filter ---------- */
  $("#projects .filter-btn").on("click", function () {
    const f = $(this).data("filter");
    $("#projects .filter-btn").removeClass("active");
    $(this).addClass("active");
    $("#projectGrid .project-item").each(function () {
      const show = f === "all" || $(this).data("cat") === f;
      $(this).toggleClass("hide", !show);
    });
  });

  /* ---------- GitHub repos ---------- */
  const user = GITHUB_USERNAME.trim();
  if (user) $("#ghProfileBtn").attr("href", "https://github.com/" + user);
  const repoCard = (r) => {
    const url = user ? `https://github.com/${user}/${r.name}` : "https://github.com/";
    return `
      <div class="col-md-6 col-lg-4 reveal in">
        <a href="${url}" target="_blank" rel="noopener" class="card-c card-lift repo d-flex">
          <div class="repo-head"><i class="fa-regular fa-folder"></i>${$("<span>").text(r.name).html()}</div>
          <p>${$("<span>").text(r.desc || "No description").html()}</p>
          <div class="repo-meta">
            <span><span class="lang-dot" style="background:${r.color}"></span>${$("<span>").text(r.lang || "—").html()}</span>
            <span><i class="fa-regular fa-star me-1"></i>${r.stars}</span>
            <span><i class="fa-solid fa-code-fork me-1"></i>${r.forks}</span>
          </div>
        </a>
      </div>`;
  };
  const renderRepos = (list) => $("#repoGrid").html(list.map(repoCard).join(""));
  renderRepos(SELECTED_REPOS);

  if (user) {
    $.getJSON(`https://api.github.com/users/${encodeURIComponent(user)}/repos?per_page=100`)
      .done((data) => {
        const merged = SELECTED_REPOS.map((r) => {
          const live = data.find((d) => d.name.toLowerCase() === r.name.toLowerCase());
          return live ? { ...r, desc: live.description || r.desc, lang: live.language || r.lang, stars: live.stargazers_count, forks: live.forks_count } : r;
        });
        renderRepos(merged);
      });
  }

  /* ---------- Toast ---------- */
  const toast = (msg) => {
    $("#toastMsg").text(msg);
    $("#toast").addClass("show");
    setTimeout(() => $("#toast").removeClass("show"), 3200);
  };

  /* ---------- Contact form (frontend validation) ---------- */
  $("#contactForm").on("submit", function (e) {
    e.preventDefault();
    if ($(this).find('[name="website"]').val()) return; // bot
    let ok = true;
    $(this).find("[required]").each(function () {
      const v = $.trim($(this).val());
      const bad = !v || (this.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      $(this).toggleClass("is-invalid", bad);
      if (bad) ok = false;
    });
    if (!ok) { toast("Please fill in the required fields correctly."); return; }

    const $btn = $("#sendBtn");
    $btn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending…');

    /* Laravel backend এ পাঠাতে:
       $.ajax({ url: "/contact", method: "POST",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                data: $(this).serialize() }) */
    setTimeout(() => {
      $btn.prop("disabled", false).html('<i class="fa-regular fa-paper-plane me-2"></i>Send Message');
      this.reset();
      toast("Thanks! Your message has been sent. I'll reply within 24 hours.");
    }, 1200);
  });
  $("#contactForm [required]").on("input", function () { $(this).removeClass("is-invalid"); });

  $("#newsletterForm").on("submit", function (e) {
    e.preventDefault();
    this.reset();
    toast("Subscribed! Thanks for joining.");
  });

  /* ---------- Command palette (Ctrl/Cmd + K) ---------- */
  const cmdEl = document.getElementById("cmdModal");
  if (cmdEl) {
    const cmdModal = new bootstrap.Modal(cmdEl);
    $(document).on("keydown", (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") { e.preventDefault(); cmdModal.toggle(); }
    });
    $("#cmdModal").on("shown.bs.modal", () => $("#cmdInput").val("").trigger("input").trigger("focus"));
    $("#cmdInput").on("input", function () {
      const q = $(this).val().toLowerCase();
      $(".cmd-item").removeClass("sel").each(function () { $(this).toggle($(this).text().toLowerCase().includes(q)); });
      $(".cmd-item:visible").first().addClass("sel");
    }).on("keydown", function (e) {
      const $vis = $(".cmd-item:visible"), i = $vis.index($(".cmd-item.sel"));
      if (e.key === "ArrowDown" || e.key === "ArrowUp") {
        e.preventDefault();
        const n = e.key === "ArrowDown" ? Math.min(i + 1, $vis.length - 1) : Math.max(i - 1, 0);
        $vis.removeClass("sel").eq(n).addClass("sel");
      }
      if (e.key === "Enter") { const href = $(".cmd-item.sel").attr("href"); if (href) { cmdModal.hide(); location.href = href; } }
    });
    $(".cmd-item").on("click", () => cmdModal.hide());
  }

  /* ---------- Year ---------- */
  $("#year").text(new Date().getFullYear());
});

/* =========================================================
   PAGE MODULES — each block runs only on the page that has its elements
========================================================= */
$(function () {

  const showToast = (msg) => {
    $("#toastMsg").text(msg);
    $("#toast").addClass("show");
    setTimeout(() => $("#toast").removeClass("show"), 3000);
  };

  // Press "/" to focus the page search box (projects & blog)
  $(document).on("keydown", function (e) {
    if (e.key !== "/" || $(e.target).is("input, textarea, select")) return;
    const $s = $("#pSearch, #bSearch").first();
    if ($s.length) { e.preventDefault(); $s.trigger("focus"); }
  });

  /* -------------------------------------------------------
     PROJECTS PAGE — filter, search, sort, view, load more
  ------------------------------------------------------- */
  if ($("#workGrid").length) {
    const PAGE_SIZE = 9;
    let shown = PAGE_SIZE, cat = "all", q = "";
    const $grid = $("#workGrid");

    const apply = () => {
      const sort = $("#pSort").val();
      const items = $grid.children(".project-item").get().sort((a, b) => {
        if (sort === "az") return a.dataset.title.localeCompare(b.dataset.title);
        if (sort === "oldest") return a.dataset.year - b.dataset.year || a.dataset.order - b.dataset.order;
        return b.dataset.year - a.dataset.year || a.dataset.order - b.dataset.order;
      });
      $grid.append(items);

      let match = 0, visible = 0;
      $(items).each(function () {
        const ok = (cat === "all" || this.dataset.cat === cat) && (!q || $(this).text().toLowerCase().includes(q));
        if (ok) match++;
        const show = ok && match <= shown;
        if (show) visible++;
        $(this).toggleClass("hide", !show);
      });
      $("#resultLine").html("showing <b>" + visible + "</b> of " + match + " project" + (match === 1 ? "" : "s"));
      $("#emptyState").toggleClass("show", match === 0);
      $("#loadMore").toggle(match > shown);
    };

    $("#work .filter-btn").on("click", function () {
      $("#work .filter-btn").removeClass("active");
      $(this).addClass("active");
      cat = $(this).data("filter"); shown = PAGE_SIZE; apply();
    });
    let t;
    $("#pSearch").on("input", function () {
      clearTimeout(t);
      t = setTimeout(() => { q = $.trim($(this).val()).toLowerCase(); shown = PAGE_SIZE; apply(); }, 150);
    });
    $("#pSort").on("change", apply);
    $("#loadMore").on("click", () => { shown += PAGE_SIZE; apply(); });
    $("#resetFilters").on("click", () => {
      $("#pSearch").val(""); q = ""; cat = "all"; shown = PAGE_SIZE;
      $("#work .filter-btn").removeClass("active").first().addClass("active");
      apply();
    });
    $(".view-toggle button").on("click", function () {
      $(".view-toggle button").removeClass("active");
      $(this).addClass("active");
      $grid.toggleClass("list-view", $(this).data("view") === "list");
    });
    apply();
  }

  /* -------------------------------------------------------
     BLOG PAGE — category filter, search, pagination
  ------------------------------------------------------- */
  if ($("#postGrid").length) {
    const PER_PAGE = 6;
    let cat = "all", q = "", page = 1;
    const $items = $("#postGrid .post-item");

    const render = () => {
      const matches = $items.filter(function () {
        return (cat === "all" || this.dataset.cat === cat) && (!q || $(this).text().toLowerCase().includes(q));
      });
      const pages = Math.max(1, Math.ceil(matches.length / PER_PAGE));
      page = Math.min(page, pages);
      $items.addClass("hide");
      matches.slice((page - 1) * PER_PAGE, page * PER_PAGE).removeClass("hide");

      $("#bResult").html("showing <b>" + Math.min(PER_PAGE, matches.length - (page - 1) * PER_PAGE) + "</b> of " + matches.length + " article" + (matches.length === 1 ? "" : "s"));
      $("#bEmpty").toggleClass("show", matches.length === 0);

      const $p = $("#bPager").empty();
      if (pages > 1) {
        const li = (label, p, dis, act) => `<li class="page-item${dis ? " disabled" : ""}${act ? " active" : ""}"><a class="page-link" href="#posts" data-page="${p}">${label}</a></li>`;
        $p.append(li('<i class="fa-solid fa-chevron-left"></i>', page - 1, page === 1));
        for (let i = 1; i <= pages; i++) $p.append(li(i, i, false, i === page));
        $p.append(li('<i class="fa-solid fa-chevron-right"></i>', page + 1, page === pages));
      }
    };

    const setCat = (c) => {
      cat = c; page = 1;
      $(".blog-filter .filter-btn").removeClass("active").filter('[data-filter="' + c + '"]').addClass("active");
      $(".side-cat").removeClass("active").filter('[data-filter="' + c + '"]').addClass("active");
      render();
    };
    $(".blog-filter .filter-btn").on("click", function () { setCat($(this).data("filter")); });
    $(".side-cat").on("click", function (e) {
      e.preventDefault();
      setCat($(this).data("filter"));
      document.getElementById("posts").scrollIntoView({ behavior: "smooth" });
    });
    let t;
    $("#bSearch").on("input", function () {
      clearTimeout(t);
      t = setTimeout(() => {
        q = $.trim($(this).val()).toLowerCase(); page = 1; render();
        if (q) document.getElementById("posts").scrollIntoView({ behavior: "smooth" });
      }, 250);
    });
    $("#bPager").on("click", ".page-link", function (e) {
      if ($(this).parent().hasClass("disabled")) { e.preventDefault(); return; }
      page = +$(this).data("page"); render();
    });
    $("#bReset").on("click", () => { $("#bSearch").val(""); q = ""; setCat("all"); });
    render();
  }

  /* -------------------------------------------------------
     ARTICLE PAGES (project details + blog details)
  ------------------------------------------------------- */
  // Reading progress bar
  const $article = $("[data-progress]");
  if ($article.length && $("#readProgress").length) {
    $(window).on("scroll resize", function () {
      const top = $article.offset().top, h = $article.outerHeight();
      const y = $(this).scrollTop() + $(this).height() * 0.4;
      $("#readProgress").css("width", Math.min(Math.max((y - top) / h, 0), 1) * 100 + "%");
    }).trigger("scroll");
  }

  // Table of contents — highlight current section
  const $tocLinks = $("[data-toc] a");
  if ($tocLinks.length) {
    const ids = [...new Set($tocLinks.map(function () { return $(this).attr("href").slice(1); }).get())];
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const id = e.target.id;
        $tocLinks.removeClass("active").filter('[href="#' + id + '"]').addClass("active");
        document.querySelectorAll('.toc-mobile a[href="#' + id + '"], .svc-nav a[href="#' + id + '"]').forEach((m) => {
          const bar = m.parentNode;
          if (bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: m.offsetLeft - 16, behavior: "smooth" });
        });
      });
    }, { rootMargin: "-35% 0px -60% 0px" });
    ids.forEach((id) => { const el = document.getElementById(id); if (el) spy.observe(el); });
  }

  // Gallery (project details)
  $(".g-thumb").on("click", function () {
    const d = $(this).data();
    $(".g-thumb").removeClass("active");
    $(this).addClass("active");
    const $stage = $("#galStage").addClass("switching");
    setTimeout(() => {
      $("#galImg").attr({ src: d.src, alt: d.label });
      $("#galLabel").html('<i class="fa-solid ' + d.icon + ' me-2"></i>' + $("<span>").text(d.label).html());
      $("#galPath").text(d.path);
      $stage.removeClass("switching");
    }, 180);
  });

  // Share buttons
  $(".js-share").on("click", function (e) {
    e.preventDefault();
    const u = encodeURIComponent(location.href), t = encodeURIComponent(document.title);
    const urls = {
      facebook: "https://www.facebook.com/sharer/sharer.php?u=" + u,
      linkedin: "https://www.linkedin.com/sharing/share-offsite/?url=" + u,
      x: "https://twitter.com/intent/tweet?url=" + u + "&text=" + t
    };
    window.open(urls[$(this).data("net")], "_blank", "noopener,width=620,height=560");
  });

  // Copy helpers
  const copyText = (text, msg) => {
    const done = () => showToast(msg);
    if (navigator.clipboard) navigator.clipboard.writeText(text).then(done, done);
    else done();
  };
  $(".js-copy-link").on("click", function (e) { e.preventDefault(); copyText(location.href, "Link copied to clipboard!"); });
  $(".code-copy").on("click", function () {
    const $b = $(this);
    copyText($b.closest(".code-block").find("code").text(), "Code copied!");
    $b.html('<i class="fa-solid fa-check"></i> Copied');
    setTimeout(() => $b.html('<i class="fa-regular fa-copy"></i> Copy'), 1800);
  });

  // Comment form (frontend only — connect to Laravel later)
  $("#commentForm").on("submit", function (e) {
    e.preventDefault();
    let ok = true;
    $(this).find("[required]").each(function () {
      const v = $.trim($(this).val());
      const bad = !v || (this.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      $(this).toggleClass("is-invalid", bad);
      if (bad) ok = false;
    });
    if (!ok) { showToast("Please fill in all required fields."); return; }
    this.reset();
    showToast("Thanks! Your comment is awaiting moderation.");
  }).on("input", "[required]", function () { $(this).removeClass("is-invalid"); });

  // Sidebar newsletter forms
  $(".js-subscribe").on("submit", function (e) {
    e.preventDefault();
    this.reset();
    showToast("Subscribed! Thanks for joining.");
  });
});
