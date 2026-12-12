/* =========================================================
   Khayrul Islam Shanto — Portfolio Admin Panel
   admin.js — shared by every admin page (requires jQuery + Bootstrap)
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

  /* ---------- Delete (demo) ---------- */
  $(document).on("click", ".js-delete", function () {
    const $row = $(this).closest("tr");
    $row.fadeOut(250, () => $row.remove());
    toast("Item moved to trash.");
    // Laravel: $.ajax({ url: "/admin/posts/" + id, method: "DELETE", headers: { "X-CSRF-TOKEN": ... } })
  });

  /* =========================================================
     VISITORS CHART (pure SVG — no library)
     Replace DEMO data with data from your Laravel controller.
  ========================================================= */
  const $chart = $("#visitChart");
  if ($chart.length) {
    const seeded = (seed) => () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    const make = (n, base, grow, seed, labelFn) => {
      const r = seeded(seed), out = [];
      for (let i = 0; i < n; i++) {
        const views = Math.round(base + grow * i + Math.sin(i / 2.2) * base * .18 + r() * base * .35);
        out.push({ label: labelFn(i), views, unique: Math.round(views * (.55 + r() * .12)) });
      }
      return out;
    };
    const day = (offset) => { const d = new Date(); d.setDate(d.getDate() - offset); return d; };
    const DEMO = {
      "7d": make(7, 720, 25, 11, (i) => day(6 - i).toLocaleDateString("en-GB", { weekday: "short" })),
      "30d": make(30, 620, 9, 23, (i) => day(29 - i).toLocaleDateString("en-GB", { day: "numeric", month: "short" })),
      "12m": make(12, 15000, 900, 5, (i) => { const d = new Date(); d.setMonth(d.getMonth() - (11 - i)); return d.toLocaleDateString("en-GB", { month: "short" }); })
    };
    const NS = "http://www.w3.org/2000/svg";
    const el = (tag, attrs) => { const e = document.createElementNS(NS, tag); for (const k in attrs) e.setAttribute(k, attrs[k]); return e; };
    const fmt = (n) => n >= 10000 ? (n / 1000).toFixed(1) + "k" : n.toLocaleString();
    const tip = $('<div class="chart-tip"></div>').appendTo($chart);

    const draw = (range) => {
      const data = DEMO[range];
      $chart.find("svg").remove();
      const W = $chart.width(), H = $chart.height();
      const pad = { l: 44, r: 10, t: 10, b: 28 };
      const iw = W - pad.l - pad.r, ih = H - pad.t - pad.b;
      const max = Math.max(...data.map((d) => d.views)) * 1.12;
      const step = Math.pow(10, Math.floor(Math.log10(max / 4)));
      const tick = Math.ceil(max / 4 / step) * step;
      const x = (i) => pad.l + (data.length === 1 ? iw / 2 : (i * iw) / (data.length - 1));
      const y = (v) => pad.t + ih - (v / (tick * 4)) * ih;

      const svg = el("svg", { viewBox: `0 0 ${W} ${H}`, preserveAspectRatio: "none" });
      const defs = el("defs", {});
      [["gV", "#c6f432"], ["gU", "#38bdf8"]].forEach(([id, c]) => {
        const g = el("linearGradient", { id, x1: 0, y1: 0, x2: 0, y2: 1 });
        g.append(el("stop", { offset: 0, "stop-color": c, "stop-opacity": .28 }), el("stop", { offset: 1, "stop-color": c, "stop-opacity": 0 }));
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
      const every = Math.ceil(data.length / (W < 500 ? 5 : 10));
      data.forEach((d, i) => {
        if (i % every !== 0 && i !== data.length - 1) return;
        const t = el("text", { x: x(i), y: H - 6, "text-anchor": "middle", class: "axis" });
        t.textContent = d.label;
        svg.append(t);
      });

      // smooth path (monotone-ish cubic)
      const path = (key) => data.map((d, i) => {
        if (i === 0) return `M${x(0)},${y(d[key])}`;
        const x0 = x(i - 1), y0 = y(data[i - 1][key]), x1 = x(i), y1 = y(d[key]), cx = (x0 + x1) / 2;
        return `C${cx},${y0} ${cx},${y1} ${x1},${y1}`;
      }).join(" ");
      [["unique", "#38bdf8", "gU"], ["views", "#c6f432", "gV"]].forEach(([key, color, grad]) => {
        const p = path(key);
        svg.append(el("path", { d: `${p} L${x(data.length - 1)},${pad.t + ih} L${x(0)},${pad.t + ih} Z`, fill: `url(#${grad})` }));
        const line = el("path", { d: p, class: "line", stroke: color });
        svg.append(line);
      });

      const cross = el("line", { y1: pad.t, y2: pad.t + ih, class: "cross", opacity: 0 });
      const dotV = el("circle", { r: 5, fill: "#c6f432", stroke: "var(--card)", "stroke-width": 2, opacity: 0 });
      const dotU = el("circle", { r: 5, fill: "#38bdf8", stroke: "var(--card)", "stroke-width": 2, opacity: 0 });
      const hit = el("rect", { x: pad.l, y: pad.t, width: iw, height: ih, fill: "transparent" });
      svg.append(cross, dotU, dotV, hit);
      $chart.prepend(svg);

      const show = (clientX) => {
        const rect = svg.getBoundingClientRect();
        const px = ((clientX - rect.left) / rect.width) * W;
        const i = Math.max(0, Math.min(data.length - 1, Math.round(((px - pad.l) / iw) * (data.length - 1))));
        const d = data[i];
        [cross, dotV, dotU].forEach((n) => n.setAttribute("opacity", 1));
        cross.setAttribute("x1", x(i)); cross.setAttribute("x2", x(i));
        dotV.setAttribute("cx", x(i)); dotV.setAttribute("cy", y(d.views));
        dotU.setAttribute("cx", x(i)); dotU.setAttribute("cy", y(d.unique));
        tip.html(`<b>${d.label}</b><div><span>Page views</span><span>${d.views.toLocaleString()}</span></div><div><span>Unique</span><span>${d.unique.toLocaleString()}</span></div>`).addClass("show");
        const left = (x(i) / W) * rect.width;
        const tw = tip.outerWidth();
        tip.css({ left: Math.min(Math.max(left - tw / 2, 0), rect.width - tw), top: Math.max((y(d.views) / H) * rect.height - tip.outerHeight() - 14, 0) });
      };
      const hide = () => { [cross, dotV, dotU].forEach((n) => n.setAttribute("opacity", 0)); tip.removeClass("show"); };
      hit.addEventListener("mousemove", (e) => show(e.clientX));
      hit.addEventListener("touchmove", (e) => show(e.touches[0].clientX), { passive: true });
      hit.addEventListener("touchstart", (e) => show(e.touches[0].clientX), { passive: true });
      hit.addEventListener("mouseleave", hide);

      $("#sumViews").text(data.reduce((s, d) => s + d.views, 0).toLocaleString());
      $("#sumUnique").text(data.reduce((s, d) => s + d.unique, 0).toLocaleString());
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
    $(window).on("resize", () => { clearTimeout(rt); rt = setTimeout(() => draw(range), 150); });
  }
});

/* =========================================================
   AUTH PAGES — login & register (frontend validation, demo submit)
   Laravel: remove the demo setTimeout and submit to your routes.
========================================================= */
$(function () {
  if (!$(".auth-form").length) return;
  const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const setErr = ($input, msg) => {
    const $msg = $input.closest(".mb-3").find(".invalid-msg");
    $input.toggleClass("is-invalid", !!msg).toggleClass("is-valid", !msg && !!$input.val());
    $msg.html(msg ? '<i class="fa-solid fa-circle-exclamation"></i>' + msg : "").toggleClass("show", !!msg);
    return !msg;
  };

  // show / hide password
  $(".pw-toggle").on("click", function () {
    const $i = $(this).siblings("input");
    const show = $i.attr("type") === "password";
    $i.attr("type", show ? "text" : "password");
    $(this).attr("aria-label", show ? "Hide password" : "Show password")
      .find("i").attr("class", show ? "fa-regular fa-eye-slash" : "fa-regular fa-eye");
  });

  // caps lock warning
  $('input[type="password"]').on("keyup keydown", function (e) {
    if (e.originalEvent && e.originalEvent.getModifierState) $(".caps-warn").prop("hidden", !e.originalEvent.getModifierState("CapsLock"));
  });

  // password strength (register)
  const rules = {
    len: (v) => v.length >= 8,
    case: (v) => /[a-z]/.test(v) && /[A-Z]/.test(v),
    num: (v) => /\d/.test(v),
    sym: (v) => /[^A-Za-z0-9]/.test(v)
  };
  $("#registerForm #password").on("input", function () {
    const v = $(this).val();
    let score = 0;
    $("#pwRules li").each(function () {
      const ok = rules[$(this).data("rule")](v);
      if (ok) score++;
      $(this).toggleClass("ok", ok).find("i").attr("class", ok ? "fa-solid fa-circle-check" : "fa-regular fa-circle");
    });
    $("#pwMeter").attr("data-level", v ? score : 0);
  });

  const busy = ($form, on, text) => {
    const $b = $form.find('button[type="submit"]');
    $b.prop("disabled", on);
    if (on) $b.data("html", $b.html()).html('<span class="spinner-border"></span>' + text);
    else $b.html($b.data("html"));
  };
  const fail = ($form) => { $form.removeClass("shake"); void $form[0].offsetWidth; $form.addClass("shake"); };

  // live re-validation after first error
  $(".auth-form").on("input", ".is-invalid", function () { $(this).closest("form").trigger("validate-field", [this]); });

  /* ---- Login ---- */
  const validateLogin = () => {
    const $e = $("#loginForm #email"), $p = $("#loginForm #password");
    const a = setErr($e, !$e.val().trim() ? "Email is required." : !EMAIL.test($e.val().trim()) ? "Enter a valid email address." : "");
    const b = setErr($p, !$p.val() ? "Password is required." : "");
    return a && b;
  };
  $("#loginForm").on("validate-field", validateLogin).on("submit", function (e) {
    e.preventDefault();
    const $f = $(this);
    if (!validateLogin()) return fail($f);
    busy($f, true, "Signing in…");
    // Laravel: $.post("/admin/login", $f.serialize()).done(...).fail(...)
    setTimeout(() => {
      window.adminToast && window.adminToast("Signed in successfully. Redirecting…");
      setTimeout(() => { window.location.href = "dashboard.html"; }, 700);
    }, 900);
  });

  /* ---- Register ---- */
  const validateRegister = () => {
    const $n = $("#registerForm #name"), $e = $("#registerForm #email"), $p = $("#registerForm #password"), $c = $("#registerForm #password_confirmation");
    const pv = $p.val();
    const ok = [
      setErr($n, $n.val().trim().length < 3 ? "Please enter your full name." : ""),
      setErr($e, !$e.val().trim() ? "Email is required." : !EMAIL.test($e.val().trim()) ? "Enter a valid email address." : ""),
      setErr($p, !pv ? "Password is required." : pv.length < 8 ? "Password must be at least 8 characters." : ""),
      setErr($c, !$c.val() ? "Please confirm your password." : $c.val() !== pv ? "Passwords do not match." : "")
    ];
    const terms = $("#terms").is(":checked");
    $(".terms-msg").html(terms ? "" : '<i class="fa-solid fa-circle-exclamation"></i>Please accept the terms to continue.').toggleClass("show", !terms);
    return ok.every(Boolean) && terms;
  };
  $("#registerForm").on("validate-field", validateRegister).on("change", "#terms", function () {
    if (this.checked) $(".terms-msg").removeClass("show");
  }).on("submit", function (e) {
    e.preventDefault();
    const $f = $(this);
    if (!validateRegister()) return fail($f);
    busy($f, true, "Creating account…");
    // Laravel: $.post("/admin/register", $f.serialize()).done(...).fail(...)
    setTimeout(() => {
      busy($f, false);
      window.adminToast && window.adminToast("Account created! You can sign in now.");
      setTimeout(() => { window.location.href = "login.html"; }, 1200);
    }, 1000);
  });
});
