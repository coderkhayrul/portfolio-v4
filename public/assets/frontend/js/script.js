/* =========================================================
   Khayrul Islam Shanto — Portfolio
   script.js — shared UI interactions (requires jQuery + Bootstrap)
========================================================= */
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
  setTheme(saved || $html.attr("data-theme") || "dark");
  $("#themeToggle").on("click", () => setTheme($html.attr("data-theme") === "dark" ? "light" : "dark"));

  /* ---------- Typing effect ---------- */
  const $typed = $("#typed");
  const roles = ($typed.length && Array.isArray($typed.data("roles")) && $typed.data("roles").length)
    ? $typed.data("roles")
    : ["Team Lead", "Laravel Engineer", "Software Architect", "E-Commerce Expert", "Full-Stack Developer"];
  let r = 0, c = 0, del = false;
  if ($typed.length) (function type() {
    const word = roles[r];
    $typed.text(word.substring(0, c));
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
});

/* =========================================================
   SHARED: Dhaka clock (hire + contact pages)
========================================================= */
$(function () {
  if (!$(".js-dhaka-time").length) return;
  const OPEN = 10, CLOSE = 20, OFF_DAY = 5;
  const dhakaNow = () => {
    const parts = new Intl.DateTimeFormat("en-GB", {
      timeZone: "Asia/Dhaka",
      hour: "2-digit",
      minute: "2-digit",
      weekday: "short",
      hour12: false,
    }).formatToParts(new Date());
    const get = (t) => (parts.find((p) => p.type === t) || {}).value;
    const day = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"].indexOf(get("weekday"));
    return { h: +get("hour") % 24, m: get("minute"), day };
  };
  const tick = () => {
    const n = dhakaNow(), time = String(n.h).padStart(2, "0") + ":" + n.m;
    $(".js-dhaka-time").text(time);
    const online = n.day !== OFF_DAY && n.h >= OPEN && n.h < CLOSE;
    $("#liveBadge").text(online ? "● Online now" : "● Away").toggleClass("on", online).toggleClass("off", !online);
    $(".js-status-text").text(online ? "Online now · usually replies within a few hours" : "Away right now · I'll reply next working day");
    $("#liveStatus .pulse").css("background", online ? "#22c55e" : "#f59e0b");
    $("#hours li").removeClass("today").filter(`[data-day="${n.day}"]`).addClass("today");
  };
  tick();
  setInterval(tick, 30000);
});
