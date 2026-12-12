/* =========================================================
   Khayrul Islam Shanto — Portfolio Admin Panel
   admin.js — shared by every admin & auth view (jQuery + Bootstrap)
========================================================= */
$(function () {
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };

  /* ---------- Toast ---------- */
  const toast = (msg) => {
    $("#toastMsg").text(msg);
    $("#toast").addClass("show");
    clearTimeout(toast.t);
    toast.t = setTimeout(() => $("#toast").removeClass("show"), 2800);
  };
  window.adminToast = toast;

  /* ---------- Theme ---------- */
  const setTheme = (t) => {
    $("html").attr("data-theme", t);
    $("#themeToggle i").attr("class", t === "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon");
    $('meta[name="theme-color"]').attr("content", t === "dark" ? "#060b16" : "#f3f6fb");
    store.set("admin-theme", t);
  };
  setTheme(store.get("admin-theme") || "dark");
  $("#themeToggle").on("click", () => setTheme($("html").attr("data-theme") === "dark" ? "light" : "dark"));

  /* ---------- Sidebar ---------- */
  const isDesktop = () => window.innerWidth >= 992;
  if (store.get("admin-sidebar") === "mini") $("body").addClass("sidebar-mini");
  $("#sidebarToggle").on("click", () => {
    if (isDesktop()) {
      $("body").toggleClass("sidebar-mini");
      store.set("admin-sidebar", $("body").hasClass("sidebar-mini") ? "mini" : "full");
    } else {
      $("body").addClass("sidebar-open");
    }
  });
  $("#bottomMenu").on("click", () => $("body").addClass("sidebar-open"));
  $("#sidebarClose, #sideBackdrop").on("click", () => $("body").removeClass("sidebar-open"));
  $(document).on("keydown", (e) => { if (e.key === "Escape") $("body").removeClass("sidebar-open"); });

  /* ---------- Search shortcut ---------- */
  $(document).on("keydown", (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
      e.preventDefault();
      $(".top-search input").trigger("focus");
    }
  });

  /* ---------- Greeting & dates ---------- */
  const now = new Date();
  const h = now.getHours();
  $(".js-greet").text(h < 12 ? "Good morning" : h < 17 ? "Good afternoon" : "Good evening");
  $(".js-today").text(now.toLocaleDateString("en-GB", { weekday: "long", day: "numeric", month: "short", year: "numeric" }));
  $(".js-year").text(now.getFullYear());

  /* ---------- Notifications ---------- */
  $(".js-mark-read").on("click", function (e) {
    e.preventDefault();
    $(".drop-item").removeClass("unread");
    $(".icon-btn.has-dot").removeClass("has-dot");
    toast("All notifications marked as read.");
  });

  /* =========================================================
     VISITORS / ACTIVITY CHART (pure SVG — database-driven)
  ========================================================= */
  const $chart = $("#visitChart");
  if ($chart.length) {
    let chartData = {};
    try {
      chartData = JSON.parse($chart.attr("data-chart") || "{}");
    } catch (e) {
      chartData = {};
    }

    const fallbackDay = (offset) => {
      const d = new Date();
      d.setDate(d.getDate() - offset);
      return d.toLocaleDateString("en-GB", { day: "numeric", month: "short" });
    };

    const ensureSeries = (range) => {
      const s = chartData && Array.isArray(chartData[range]) ? chartData[range] : null;
      if (s && s.length) return s;
      return Array.from({ length: 7 }, (_, i) => ({
        label: fallbackDay(6 - i),
        views: 0,
        unique: 0
      }));
    };

    const NS = "http://www.w3.org/2000/svg";
    const el = (tag, attrs) => {
      const e = document.createElementNS(NS, tag);
      for (const k in attrs) e.setAttribute(k, attrs[k]);
      return e;
    };
    const fmt = (n) => (n >= 10000 ? (n / 1000).toFixed(1) + "k" : n.toLocaleString());
    const tip = $('<div class="chart-tip"></div>').appendTo($chart);

    const draw = (range) => {
      const data = ensureSeries(range);
      $chart.find("svg").remove();
      const W = Math.max($chart.width() || 560, 260);
      const H = Math.max($chart.height() || 240, 180);
      const pad = { l: 44, r: 10, t: 10, b: 28 };
      const iw = W - pad.l - pad.r;
      const ih = H - pad.t - pad.b;

      const maxRaw = Math.max(4, ...data.map((d) => Number(d.views || 0)));
      const max = maxRaw * 1.12;
      const step = Math.pow(10, Math.floor(Math.log10(Math.max(1, max / 4))));
      const tick = Math.max(1, Math.ceil(max / 4 / step) * step);
      const x = (i) => pad.l + (data.length === 1 ? iw / 2 : (i * iw) / (data.length - 1));
      const y = (v) => pad.t + ih - (Number(v || 0) / (tick * 4)) * ih;

      const svg = el("svg", { viewBox: `0 0 ${W} ${H}`, preserveAspectRatio: "none" });
      const defs = el("defs", {});
      [["gV", "#c6f432"], ["gU", "#38bdf8"]].forEach(([id, c]) => {
        const g = el("linearGradient", { id, x1: 0, y1: 0, x2: 0, y2: 1 });
        g.append(
          el("stop", { offset: 0, "stop-color": c, "stop-opacity": 0.28 }),
          el("stop", { offset: 1, "stop-color": c, "stop-opacity": 0 })
        );
        defs.append(g);
      });
      svg.append(defs);

      for (let i = 0; i <= 4; i++) {
        const yy = y(tick * i);
        svg.append(el("line", { x1: pad.l, x2: W - pad.r, y1: yy, y2: yy, class: "grid-line" }));
        const t = el("text", { x: pad.l - 10, y: yy + 4, "text-anchor": "end", class: "axis" });
        t.textContent = fmt(tick * i);
        svg.append(t);
      }

      const every = Math.max(1, Math.ceil(data.length / (W < 500 ? 5 : 10)));
      data.forEach((d, i) => {
        if (i % every !== 0 && i !== data.length - 1) return;
        const t = el("text", { x: x(i), y: H - 6, "text-anchor": "middle", class: "axis" });
        t.textContent = d.label;
        svg.append(t);
      });

      const path = (key) =>
        data
          .map((d, i) => {
            if (i === 0) return `M${x(0)},${y(d[key])}`;
            const x0 = x(i - 1), y0 = y(data[i - 1][key]), x1 = x(i), y1 = y(d[key]), cx = (x0 + x1) / 2;
            return `C${cx},${y0} ${cx},${y1} ${x1},${y1}`;
          })
          .join(" ");

      [["unique", "#38bdf8", "gU"], ["views", "#c6f432", "gV"]].forEach(([key, color, grad]) => {
        const p = path(key);
        svg.append(el("path", { d: `${p} L${x(data.length - 1)},${pad.t + ih} L${x(0)},${pad.t + ih} Z`, fill: `url(#${grad})` }));
        svg.append(el("path", { d: p, class: "line", stroke: color }));
      });

      const cross = el("line", { y1: pad.t, y2: pad.t + ih, class: "cross", opacity: 0 });
      const dotV = el("circle", { r: 5, fill: "#c6f432", stroke: "var(--card)", "stroke-width": 2, opacity: 0 });
      const dotU = el("circle", { r: 5, fill: "#38bdf8", stroke: "var(--card)", "stroke-width": 2, opacity: 0 });
      const hit = el("rect", { x: pad.l, y: pad.t, width: iw, height: ih, fill: "transparent" });
      svg.append(cross, dotU, dotV, hit);
      $chart.prepend(svg);

      const show = (clientX) => {
        const rect = svg.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const px = ((clientX - rect.left) / rect.width) * W;
        const idx = data.length === 1 ? 0 : Math.max(0, Math.min(data.length - 1, Math.round(((px - pad.l) / iw) * (data.length - 1))));
        const d = data[idx];
        [cross, dotV, dotU].forEach((n) => n.setAttribute("opacity", 1));
        cross.setAttribute("x1", x(idx));
        cross.setAttribute("x2", x(idx));
        dotV.setAttribute("cx", x(idx));
        dotV.setAttribute("cy", y(d.views));
        dotU.setAttribute("cx", x(idx));
        dotU.setAttribute("cy", y(d.unique));
        tip.empty()
          .append($("<b>").text(d.label))
          .append($("<div>").append($("<span>").text("Views / Activity")).append($("<span>").text(Number(d.views || 0).toLocaleString())))
          .append($("<div>").append($("<span>").text("Unique")).append($("<span>").text(Number(d.unique || 0).toLocaleString())))
          .addClass("show");
        const left = (x(idx) / W) * rect.width;
        const tw = tip.outerWidth();
        tip.css({
          left: Math.min(Math.max(left - tw / 2, 0), rect.width - tw),
          top: Math.max((y(d.views) / H) * rect.height - tip.outerHeight() - 14, 0)
        });
      };

      const hide = () => {
        [cross, dotV, dotU].forEach((n) => n.setAttribute("opacity", 0));
        tip.removeClass("show");
      };

      hit.addEventListener("mousemove", (e) => show(e.clientX));
      hit.addEventListener("touchmove", (e) => show(e.touches[0].clientX), { passive: true });
      hit.addEventListener("touchstart", (e) => show(e.touches[0].clientX), { passive: true });
      hit.addEventListener("mouseleave", hide);

      $("#sumViews").text(data.reduce((s, d) => s + Number(d.views || 0), 0).toLocaleString());
      $("#sumUnique").text(data.reduce((s, d) => s + Number(d.unique || 0), 0).toLocaleString());
    };

    let range = "30d";
    draw(range);
    $("#chartRange button").on("click", function () {
      $("#chartRange button").removeClass("active");
      $(this).addClass("active");
      range = $(this).data("range");
      draw(range);
    });
    let rt;
    $(window).on("resize", () => {
      clearTimeout(rt);
      rt = setTimeout(() => draw(range), 150);
    });
  }
});

/* =========================================================
   AUTH PAGES — Client-side validation + Laravel submit
========================================================= */
$(function () {
  if (!$(".auth-form").length) return;
  const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const setErr = ($input, msg) => {
    const $msg = $input.closest(".mb-3").find(".invalid-msg");
    $input.toggleClass("is-invalid", !!msg).toggleClass("is-valid", !msg && !!$input.val());
    $msg.empty();
    if (msg) {
      $msg.append('<i class="fa-solid fa-circle-exclamation"></i>').append(document.createTextNode(msg)).addClass("show");
    } else {
      $msg.removeClass("show");
    }
    return !msg;
  };

  $(".pw-toggle").on("click", function () {
    const $i = $(this).siblings("input");
    const show = $i.attr("type") === "password";
    $i.attr("type", show ? "text" : "password");
    $(this)
      .attr("aria-label", show ? "Hide password" : "Show password")
      .find("i")
      .attr("class", show ? "fa-regular fa-eye-slash" : "fa-regular fa-eye");
  });

  $('input[type="password"]').on("keyup keydown", function (e) {
    if (e.originalEvent && e.originalEvent.getModifierState) {
      $(".caps-warn").prop("hidden", !e.originalEvent.getModifierState("CapsLock"));
    }
  });

  const busy = ($form, on, text) => {
    const $b = $form.find('button[type="submit"]');
    $b.prop("disabled", on);
    if (on) {
      $b.data("html", $b.html()).html('<span class="spinner-border spinner-border-sm me-2"></span>' + text);
    } else if ($b.data("html")) {
      $b.html($b.data("html"));
    }
  };
  const fail = ($form) => {
    $form.removeClass("shake");
    void $form[0].offsetWidth;
    $form.addClass("shake");
  };

  $(".auth-form").on("input", ".is-invalid", function () {
    $(this).closest("form").trigger("validate-field", [this]);
  });

  const validateLogin = () => {
    const $e = $("#loginForm #email"), $p = $("#loginForm #password");
    const a = setErr($e, !$e.val().trim() ? "Email is required." : !EMAIL.test($e.val().trim()) ? "Enter a valid email address." : "");
    const b = setErr($p, !$p.val() ? "Password is required." : "");
    return a && b;
  };

  $("#loginForm").on("validate-field", validateLogin).on("submit", function (e) {
    const $f = $(this);
    if (!validateLogin()) {
      e.preventDefault();
      return fail($f);
    }
    busy($f, true, "Signing in…");
  });
});
