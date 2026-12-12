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

/* =========================================================
   SETTINGS PAGE
   Laravel: submit #settingsForm to your settings route (PUT).
========================================================= */
$(function () {
  const $form = $("#settingsForm");
  if (!$form.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);

  /* tabs — remember the open tab in the URL hash */
  const openTab = (key) => {
    const btn = document.querySelector('.st-tab[data-hash="' + key + '"]');
    if (btn) bootstrap.Tab.getOrCreateInstance(btn).show();
  };
  if (location.hash) openTab(location.hash.slice(1));
  $(".st-tab").on("shown.bs.tab", function () {
    history.replaceState(null, "", "#" + $(this).data("hash"));
    this.scrollIntoView({ block: "nearest", inline: "center", behavior: "smooth" });
    if (window.innerWidth < 1200) window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /* unsaved changes bar */
  const snapshot = () => $form.serialize();
  let saved = snapshot();
  const check = () => $("#saveBar").toggleClass("show", snapshot() !== saved);
  $form.on("input change", check);
  $("#discardBtn").on("click", () => { location.reload(); });
  window.addEventListener("beforeunload", (e) => { if (snapshot() !== saved) { e.preventDefault(); e.returnValue = ""; } });
  $form.on("submit", function (e) {
    e.preventDefault();
    const $b = $('button[type="submit"][form="settingsForm"]').prop("disabled", true);
    // Laravel: $.ajax({ url: "/admin/settings", method: "POST", data: new FormData(this), processData: false, contentType: false })
    setTimeout(() => {
      $b.prop("disabled", false);
      saved = snapshot();
      check();
      toast("Settings saved successfully.");
    }, 700);
  });

  /* character counters */
  $(".char-count").each(function () {
    const $c = $(this), $f = $("#" + $c.data("for")), max = $c.data("max");
    const upd = () => { const n = $f.val().length; $c.text(n + " / " + max).toggleClass("over", n > max); };
    $f.on("input", upd); upd();
  });

  /* SEO preview */
  $("#metaTitle").on("input", function () { $("#serpTitle").text($(this).val() || "Page title"); });
  $("#metaDesc").on("input", function () { $("#serpDesc").text($(this).val() || "Page description"); });

  /* image preview on upload */
  $(".js-preview").on("change", function () {
    const f = this.files && this.files[0];
    if (!f) return;
    const url = URL.createObjectURL(f);
    $(this).closest(".upload-box, .profile-up").find(".up-preview").attr("src", url);
  });
  $(".js-file").on("change", function () {
    const f = this.files && this.files[0];
    if (f) $(this).closest(".file-row").find(".js-file-name").text(f.name + " · " + (f.size / 1048576).toFixed(1) + " MB");
  });

  /* show / hide password */
  $(".input-group-c .pw-toggle").on("click", function () {
    const $i = $(this).siblings("input"), show = $i.attr("type") === "password";
    $i.attr("type", show ? "text" : "password");
    $(this).find("i").attr("class", show ? "fa-regular fa-eye-slash" : "fa-regular fa-eye");
  });

  /* accent color — live preview */
  const setAccent = (c) => {
    document.documentElement.style.setProperty("--accent", c);
    document.documentElement.style.setProperty("--accent-ink", c);
    $("#accentHex").text(c);
    $("#accentPicker").val(c);
  };
  $('input[name="accent"]').on("change", function () { setAccent(this.value); });
  $("#accentPicker").on("input", function () { $('input[name="accent"]').prop("checked", false); setAccent(this.value); });

  /* demo actions */
  $(".js-test-mail").on("click", function () {
    const $b = $(this).prop("disabled", true);
    setTimeout(() => { $b.prop("disabled", false); toast("Test email sent to " + $('input[name="admin_email"]').val()); }, 900);
  });
  $(".js-update-password").on("click", function () {
    const cur = $('input[name="current_password"]').val(), n = $('input[name="new_password"]').val(), c = $('input[name="new_password_confirmation"]').val();
    if (!cur || !n) return toast("Please fill in your current and new password.");
    if (n.length < 8) return toast("New password must be at least 8 characters.");
    if (n !== c) return toast("New passwords do not match.");
    $('input[name="current_password"], input[name="new_password"], input[name="new_password_confirmation"]').val("");
    toast("Password updated successfully.");
  });
  $(document).on("click", ".js-revoke", function () { $(this).closest(".session").fadeOut(250, function () { $(this).remove(); }); toast("Device logged out."); });
  $(".js-revoke-all").on("click", function () { $(".js-revoke").closest(".session").fadeOut(250, function () { $(this).remove(); }); toast("All other devices logged out."); });
  $(".js-backup").on("click", function () {
    const $b = $(this).prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Creating…');
    setTimeout(() => { $b.prop("disabled", false).html('<i class="fa-solid fa-plus me-2"></i>Create backup now'); toast("Backup created successfully."); }, 1400);
  });
  $(document).on("click", ".js-del-backup", function () { $(this).closest(".session").fadeOut(250, function () { $(this).remove(); }); toast("Backup deleted."); });
  $(".js-clear-cache").on("click", () => toast("Application cache cleared."));
  $("#dangerInput").on("input", function () { $("#dangerConfirm").prop("disabled", $(this).val() !== "RESET"); });
  $("#dangerConfirm").on("click", function () {
    bootstrap.Modal.getInstance(document.getElementById("dangerModal")).hide();
    $("#dangerInput").val(""); $(this).prop("disabled", true);
    toast("Demo only — nothing was deleted.");
  });
});

/* =========================================================
   SHARED HELPERS (tabs with hash, drag-sort, char counters)
========================================================= */
$(function () {
  /* pill tabs that remember the open tab in the URL hash */
  const $tabs = $(".js-hash-tabs");
  if ($tabs.length) {
    const btn = location.hash && $tabs.find('[data-hash="' + location.hash.slice(1) + '"]')[0];
    if (btn) bootstrap.Tab.getOrCreateInstance(btn).show();
    $tabs.find("[data-hash]").on("shown.bs.tab", function () { history.replaceState(null, "", "#" + $(this).data("hash")); });
  }

  /* generic drag & drop sorting: container[data-sortable] > children[draggable] */
  window.makeSortable = (container, itemSel, onDrop) => {
    let dragged = null;
    // only the grip handle starts a drag, so text inside inputs stays selectable
    $(container).on("mousedown touchstart", ".drag-h", function () { $(this).closest(itemSel).attr("draggable", "true"); })
      .on("mouseup", itemSel, function () { $(this).attr("draggable", "false"); });
    $(container).on("dragstart", itemSel, function (e) {
      if (!$(e.target).closest(itemSel).length) return;
      dragged = this; $(this).addClass("dragging");
      e.originalEvent.dataTransfer.effectAllowed = "move";
      e.originalEvent.dataTransfer.setData("text/plain", "");
    }).on("dragend", itemSel, function () {
      $(this).removeClass("dragging").attr("draggable", "false"); $(container).find(".drag-over").removeClass("drag-over"); dragged = null;
    }).on("dragover", itemSel, function (e) {
      if (!dragged || dragged === this) return;
      e.preventDefault(); $(container).find(".drag-over").removeClass("drag-over"); $(this).addClass("drag-over");
    }).on("drop", itemSel, function (e) {
      e.preventDefault(); if (!dragged || dragged === this) return;
      const before = $(dragged).index() > $(this).index();
      before ? $(this).before(dragged) : $(this).after(dragged);
      $(this).removeClass("drag-over");
      onDrop && onDrop();
    });
  };

  /* character counters outside the settings page */
  if (!$("#settingsForm").length) {
    $(".char-count").each(function () {
      const $c = $(this), $f = $("#" + $c.data("for")), max = $c.data("max");
      const upd = () => { const n = ($f.val() || "").length; $c.text(n + " / " + max).toggleClass("over", n > max); };
      $f.on("input", upd); upd();
    });
  }
});

/* =========================================================
   SERVICES LIST PAGE
========================================================= */
$(function () {
  const $table = $("#svcTable");
  if (!$table.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  const $rows = () => $table.find("tbody tr");

  /* search + filter */
  let filter = "all";
  const apply = () => {
    const q = $.trim($("#svcSearch").val()).toLowerCase();
    let n = 0;
    $rows().each(function () {
      const ok = (filter === "all" || $(this).attr("data-status") === filter) && (!q || $(this).text().toLowerCase().includes(q));
      $(this).toggle(ok); if (ok) n++;
    });
    $("#svcEmpty").toggleClass("show", n === 0);
    $("#svcShowing").text(n + " service" + (n === 1 ? "" : "s"));
  };
  $("#svcSearch").on("input", apply);
  $("#svcFilter button").on("click", function () {
    $("#svcFilter button").removeClass("active"); $(this).addClass("active");
    filter = $(this).data("f"); apply();
  });

  /* selection + bulk */
  const updBulk = () => {
    const n = $table.find(".row-check:checked").length;
    $("#bulkCount").text(n); $("#bulkBar").toggleClass("show", n > 0);
    $("#checkAll").prop("checked", n > 0 && n === $table.find(".row-check:visible").length);
    $rows().each(function () { $(this).toggleClass("selected", $(this).find(".row-check").is(":checked")); });
  };
  $("#checkAll").on("change", function () { $table.find(".row-check:visible").prop("checked", this.checked); updBulk(); });
  $table.on("change", ".row-check", updBulk);
  const setStatus = ($tr, st) => {
    $tr.attr("data-status", st).find(".js-status").prop("checked", st === "active");
    $tr.find(".js-status-label").text(st === "active" ? "Active" : "Draft").toggleClass("ok", st === "active").toggleClass("muted", st !== "active");
  };
  $("#bulkBar [data-bulk]").on("click", function () {
    const act = $(this).data("bulk"), $sel = $table.find(".row-check:checked").closest("tr");
    if (act === "delete") { pending = $sel; $("#deleteText").text($sel.length + " services will be removed from your website."); deleteModal.show(); return; }
    $sel.each(function () { setStatus($(this), act); });
    $table.find(".row-check").prop("checked", false); updBulk(); apply();
    toast($sel.length + " service(s) " + (act === "active" ? "published." : "unpublished."));
  });

  /* status switch */
  $table.on("change", ".js-status", function () {
    const $tr = $(this).closest("tr"); setStatus($tr, this.checked ? "active" : "draft"); apply();
    toast($tr.find(".svc-name").text() + (this.checked ? " is now live." : " moved to drafts."));
    // Laravel: $.post("/admin/services/" + $tr.data("id") + "/status", { status: ... })
  });

  /* duplicate */
  $table.on("click", ".js-duplicate", function () {
    const $tr = $(this).closest("tr"), $c = $tr.clone();
    $c.find(".svc-name").text($tr.find(".svc-name").text() + " (copy)");
    $c.find(".row-check").prop("checked", false);
    setStatus($c, "draft"); $tr.after($c); apply();
    toast("Service duplicated as draft.");
  });

  /* delete with confirm */
  const deleteModal = new bootstrap.Modal("#deleteModal");
  let pending = null;
  $table.on("click", ".js-ask-delete", function () {
    pending = $(this).closest("tr");
    $("#deleteText").text('"' + pending.find(".svc-name").text() + '" will be removed from your website.');
    deleteModal.show();
  });
  $("#confirmDelete").on("click", function () {
    if (!pending) return;
    const n = pending.length;
    pending.fadeOut(250, function () { $(this).remove(); apply(); updBulk(); });
    deleteModal.hide(); toast(n > 1 ? n + " services deleted." : "Service deleted."); pending = null;
  });

  /* drag to reorder (handle only) */
  window.makeSortable($table.find("tbody"), "tr", () => toast("Order updated."));

  /* ---------- Pricing plans ---------- */
  const planModal = new bootstrap.Modal("#planModal");
  let $editingPlan = null;
  const renderPlan = ($card, p) => {
    $card.attr("data-plan", JSON.stringify(p)).toggleClass("hot", !!p.popular);
    $card.find(".pa-name").text(p.name); $card.find(".pa-sub").text(p.sub);
    $card.find(".pa-price b").text(p.price); $card.find(".pa-price small").text(p.per);
    $card.find(".pa-pop").prop("hidden", !p.popular);
    $card.find(".pa-feats").html(p.features.map((f) => '<li><i class="fa-solid fa-check"></i>' + $("<span>").text(f).html() + "</li>").join(""));
  };
  const openPlan = ($card) => {
    $editingPlan = $card;
    const p = $card ? JSON.parse($card.attr("data-plan")) : { name: "", sub: "", price: "", per: "one-time", popular: false, features: [] };
    const f = document.getElementById("planForm");
    f.name.value = p.name; f.sub.value = p.sub; f.price.value = p.price; f.per.value = p.per; f.popular.checked = p.popular; f.features.value = p.features.join("\n");
    $("#planModalTitle").text($card ? "Edit plan" : "Add plan");
    planModal.show();
  };
  $(document).on("click", ".js-edit-plan", function () { openPlan($(this).closest(".plan-admin")); });
  $(".js-add-plan").on("click", () => openPlan(null));
  $("#planForm").on("submit", function (e) {
    e.preventDefault();
    if (!this.name.value.trim() || !this.price.value.trim()) return toast("Plan name and price are required.");
    const p = { name: this.name.value.trim(), sub: this.sub.value.trim(), price: this.price.value.trim(), per: this.per.value.trim(), popular: this.popular.checked,
      features: this.features.value.split("\n").map((s) => s.trim()).filter(Boolean) };
    if (p.popular) $(".plan-admin").each(function () { const d = JSON.parse($(this).attr("data-plan")); if (d.popular) { d.popular = false; renderPlan($(this), d); } });
    if (!$editingPlan) {
      const $col = $(".plan-admin").first().closest("[class*=col-]").clone();
      $("#planGrid").append($col); $editingPlan = $col.find(".plan-admin");
    }
    renderPlan($editingPlan, p); planModal.hide(); toast("Plan saved.");
  });
  $(document).on("click", ".js-del-card", function () { $(this).closest("[class*=col-]").fadeOut(250, function () { $(this).remove(); }); toast("Plan deleted."); });

  /* ---------- FAQ ---------- */
  const faqModal = new bootstrap.Modal("#faqModal");
  let $editingFaq = null;
  const openFaq = ($item) => {
    $editingFaq = $item;
    const f = document.getElementById("faqForm");
    f.q.value = $item ? $item.find(".fq-q").text() : ""; f.a.value = $item ? $item.find(".fq-a").text() : "";
    $("#faqModalTitle").text($item ? "Edit question" : "Add question"); faqModal.show();
  };
  $(".js-add-faq").on("click", () => openFaq(null));
  $(document).on("click", ".js-edit-faq", function () { openFaq($(this).closest(".faq-admin")); });
  $("#faqForm").on("submit", function (e) {
    e.preventDefault();
    if (!this.q.value.trim() || !this.a.value.trim()) return toast("Question and answer are required.");
    if (!$editingFaq) { $editingFaq = $(".faq-admin").first().clone(); $("#faqList").append($editingFaq); }
    $editingFaq.find(".fq-q").text(this.q.value.trim()); $editingFaq.find(".fq-a").text(this.a.value.trim());
    faqModal.hide(); toast("Question saved.");
  });
  $(document).on("click", ".js-del-faq", function () { $(this).closest(".faq-admin").fadeOut(250, function () { $(this).remove(); }); toast("Question deleted."); });
  window.makeSortable("#faqList", ".faq-admin", () => toast("FAQ order updated."));
});

/* =========================================================
   SERVICE CREATE / EDIT FORM
========================================================= */
$(function () {
  const $form = $("#serviceForm");
  if (!$form.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);

  /* slug from name (until the slug is edited by hand) */
  const slugify = (s) => s.toLowerCase().replace(/&/g, " and ").replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
  let slugTouched = $form.data("mode") === "edit";
  $("#svcSlug").on("input", () => { slugTouched = true; });
  $("#svcName").on("input", function () {
    $(this).removeClass("is-invalid");
    if (!slugTouched) $("#svcSlug").val(slugify($(this).val()));
  });

  /* mini editor */
  const ta = document.getElementById("svcBody");
  $(".editor-bar button").on("click", function () {
    const s = ta.selectionStart, e = ta.selectionEnd, v = ta.value, sel = v.slice(s, e);
    let out;
    if ($(this).data("wrap")) { const w = $(this).data("wrap"); out = w + (sel || "text") + w; }
    else if ($(this).data("line")) { out = (sel || "item").split("\n").map((l) => "- " + l).join("\n"); }
    else { out = "[" + (sel || "link text") + "](https://)"; }
    ta.setRangeText(out, s, e, "end"); ta.focus(); $form.trigger("input");
  });

  /* repeater: what's included */
  const repCount = () => $("#repCount").text($("#repList .rep-item").length);
  $(".js-rep-add").on("click", () => {
    const $i = $("#repList .rep-item").first().clone();
    $i.find("input").val(""); $("#repList").append($i); $i.find("input").trigger("focus"); repCount();
  });
  $("#repList").on("click", ".js-rep-del", function () {
    if ($("#repList .rep-item").length === 1) { $(this).siblings("input").val(""); return; }
    $(this).closest(".rep-item").remove(); repCount();
  }).on("keydown", "input", function (e) {
    if (e.key === "Enter") { e.preventDefault(); $(".js-rep-add").trigger("click"); }
  });
  window.makeSortable("#repList", ".rep-item");

  /* tag inputs */
  $(".tag-input").each(function () {
    const $box = $(this), name = $box.data("name"), $in = $box.children("input[type=text]");
    const add = (t) => {
      t = t.trim().replace(/,$/, ""); if (!t) return;
      if ($box.find('input[type=hidden]').filter(function () { return this.value.toLowerCase() === t.toLowerCase(); }).length) return;
      $('<span class="tag-chip"></span>').text(t).append($('<input type="hidden">').attr({ name: name + "[]", value: t }), '<button type="button" aria-label="Remove">×</button>').insertBefore($in);
    };
    $box.on("click", (e) => { if (e.target === $box[0]) $in.trigger("focus"); });
    $box.on("click", ".tag-chip button", function () { $(this).parent().remove(); $form.trigger("input"); });
    $in.on("keydown", function (e) {
      if (e.key === "Enter" || e.key === ",") { e.preventDefault(); add(this.value); this.value = ""; $form.trigger("input"); }
      else if (e.key === "Backspace" && !this.value) { $box.find(".tag-chip").last().remove(); }
    }).on("blur", function () { add(this.value); this.value = ""; });
  });

  /* cover image: upload, drag-drop, pick from media, remove */
  const $drop = $("#coverDrop"), setCover = (src) => { $("#coverImg").attr("src", src || ""); $drop.toggleClass("has-img", !!src); };
  $("#coverInput").on("change", function () { if (this.files[0]) setCover(URL.createObjectURL(this.files[0])); $(".pick-img").removeClass("active"); });
  $drop.on("dragover", (e) => { e.preventDefault(); $drop.addClass("over"); }).on("dragleave drop", () => $drop.removeClass("over"));
  $("#coverRemove").on("click", (e) => { e.preventDefault(); setCover(""); $("#coverInput").val(""); $(".pick-img").removeClass("active"); });
  $(".pick-img").on("click", function () { $(".pick-img").removeClass("active"); $(this).addClass("active"); setCover($(this).data("src")); });
  $(".pick-img").each(function () { if ($(this).data("src") === $("#coverImg").attr("src")) $(this).addClass("active"); });

  /* save */
  const save = (status) => {
    const $n = $("#svcName");
    if (!$n.val().trim()) { $n.addClass("is-invalid").trigger("focus"); window.scrollTo({ top: $n.offset().top - 120, behavior: "smooth" }); return toast("Please enter a service name."); }
    if (status) $form.find('[name="status"]').val(status);
    // Laravel: $.ajax({ url: form action, method: "POST", data: new FormData($form[0]), processData: false, contentType: false })
    toast(status === "Draft" ? "Saved as draft." : ($form.data("mode") === "edit" ? "Service updated successfully." : "Service created successfully."));
    if ($form.data("mode") === "create" && status !== "Draft") setTimeout(() => { window.location.href = "services.html"; }, 1100);
  };
  $form.on("submit", (e) => { e.preventDefault(); save(); });
  $(".js-save-draft").on("click", () => save("Draft"));
  $(".js-delete-service").on("click", () => { toast("Service deleted."); setTimeout(() => { window.location.href = "services.html"; }, 900); });
});

/* =========================================================
   COPY BUTTONS (any page): data-copy="#selector" or data-copy-text="…"
========================================================= */
$(function () {
  $(document).on("click", ".js-copy", function () {
    const sel = $(this).data("copy"), txt = $(this).data("copy-text") || (sel ? $(sel).text() : "");
    const done = () => window.adminToast && window.adminToast("Copied to clipboard.");
    if (navigator.clipboard) navigator.clipboard.writeText(txt).then(done, done); else done();
  });
});

/* =========================================================
   SEO PAGE
========================================================= */
$(function () {
  const $table = $("#seoTable");
  if (!$table.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  const esc = (s) => $("<span>").text(s).html();

  /* search + filter */
  let f = "all";
  const apply = () => {
    const q = $.trim($("#seoSearch").val()).toLowerCase(); let n = 0;
    $table.find("tbody tr").each(function () {
      const ok = (f === "all" || $(this).attr("data-score") === f) && (!q || $(this).text().toLowerCase().includes(q));
      $(this).toggle(ok); if (ok) n++;
    });
    $("#seoEmpty").toggleClass("show", n === 0);
  };
  $("#seoSearch").on("input", apply);
  $("#seoFilter button").on("click", function () { $("#seoFilter button").removeClass("active"); $(this).addClass("active"); f = $(this).data("f"); apply(); });
  $(".js-issue-link[href='#pages']").on("click", function (e) {
    e.preventDefault();
    bootstrap.Tab.getOrCreateInstance(document.querySelector('[data-hash="pages"]')).show();
    $('#seoFilter [data-f="bad"]').trigger("click");
    document.getElementById("tab-pages").scrollIntoView({ behavior: "smooth" });
  });

  /* score — same rules as the audit */
  const score = (t, d, kw) => {
    let s = 0;
    s += t.length >= 30 && t.length <= 60 ? 35 : t ? 18 : 0;
    s += d.length >= 110 && d.length <= 160 ? 35 : d ? 18 : 0;
    s += kw ? 15 : 0;
    s += kw && t.toLowerCase().includes(kw.toLowerCase().split(" ")[0]) ? 15 : 0;
    return s;
  };
  const level = (s) => (s >= 80 ? ["ok", "Good"] : s >= 50 ? ["warn", "Needs work"] : ["bad", "Poor"]);

  /* editor */
  const ed = new bootstrap.Offcanvas("#seoEditor");
  let $row = null;
  const preview = () => {
    const t = $("#seoTitle").val(), d = $("#seoDesc").val(), kw = $("#seoKw").val().trim();
    $("#pvTitle, #ogTitle").text(t || "Untitled page");
    $("#pvDesc, #ogDesc").text(d || "No description — Google will pick text from the page.");
    const bar = (el, n, lo, hi) => $(el).css("width", Math.min(n / hi * 100, 100) + "%").attr("class", n >= lo && n <= hi ? "good" : n ? "mid" : "");
    bar("#tBar", t.length, 30, 60); bar("#dBar", d.length, 110, 160);
    const checks = [
      [t.length >= 30 && t.length <= 60, "Title is 30–60 characters (" + t.length + ")"],
      [d.length >= 110 && d.length <= 160, "Description is 110–160 characters (" + d.length + ")"],
      [!!kw, "Focus keyword is set"],
      [!!kw && t.toLowerCase().includes(kw.toLowerCase().split(" ")[0]), "Keyword appears in the title"],
      [!!kw && d.toLowerCase().includes(kw.toLowerCase().split(" ")[0]), "Keyword appears in the description"]
    ];
    $("#seoChecks").html(checks.map(([ok, txt]) => `<div class="${ok ? "ok" : "no"}"><i class="fa-solid ${ok ? "fa-circle-check" : "fa-circle-xmark"}"></i>${esc(txt)}</div>`).join(""));
  };
  $("#seoForm").on("input change", preview);
  $table.on("click", ".js-seo-edit", function () {
    $row = $(this).closest("tr");
    const d = JSON.parse($row.attr("data-seo"));
    $("#seoEditorTitle").text(d.name); $("#seoEdUrl").text(d.url);
    $("#pvUrl").text("khayrul.dev" + (d.url === "/" ? "" : " › " + d.url.slice(1).replace(/\//g, " › ")));
    $("#seoKw").val(d.kw); $("#seoTitle").val(d.title); $("#seoDesc").val(d.desc); $("#seoIndex").prop("checked", d.index);
    $("#seoTitle, #seoDesc").trigger("input");
    preview(); ed.show();
  });
  $("#seoForm").on("submit", function (e) {
    e.preventDefault(); if (!$row) return;
    const d = JSON.parse($row.attr("data-seo"));
    Object.assign(d, { title: $("#seoTitle").val().trim(), desc: $("#seoDesc").val().trim(), kw: $("#seoKw").val().trim(), index: $("#seoIndex").is(":checked") });
    const s = score(d.title, d.desc, d.kw), [cls, lab] = level(s);
    $row.attr({ "data-seo": JSON.stringify(d), "data-score": cls });
    $row.find(".seo-t").html(d.title ? esc(d.title) : '<span class="text-danger-c">Missing</span>');
    $row.find(".score-pill").attr("class", "score-pill " + cls).html(`<b>${s}</b>${lab}`);
    $row.find("td[data-label=Indexing]").html(d.index ? '<span class="badge-s ok">Index</span>' : '<span class="badge-s muted">No-index</span>');
    ed.hide(); toast("SEO saved for " + d.name + "."); apply();
    // Laravel: $.post("/admin/seo/pages", {...d})
  });

  /* audit */
  $(".js-run-audit").on("click", function () {
    const $b = $(this).prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Auditing…');
    $("#scoreRing").css("--p", 0);
    setTimeout(() => {
      let total = 0, n = 0;
      $table.find("tbody tr").each(function () { const d = JSON.parse($(this).attr("data-seo")); total += score(d.title, d.desc, d.kw); n++; });
      const s = Math.round(total / n);
      $("#scoreRing").css("--p", s); $("#scoreVal").text(s);
      $("#auditTime").text("just now");
      $b.prop("disabled", false).html('<i class="fa-solid fa-rotate me-2"></i>Run SEO audit');
      toast("Audit complete — score " + s + "/100.");
    }, 1200);
  });

  /* global: title template + schema */
  const tpl = () => $("#titleExample").text($("#titleTpl").val().replace("%page%", "About").replace("%site%", $("#siteName").val()));
  $("#titleTpl, #siteName").on("input", tpl); tpl();
  const schema = () => {
    const f = document.getElementById("globalSeoForm");
    const obj = { "@context": "https://schema.org", "@type": "Person", name: f.schema_name.value, jobTitle: f.schema_job.value, url: "https://khayrul.dev",
      sameAs: f.schema_same.value.split("\n").map((s) => s.trim()).filter(Boolean) };
    $("#schemaOut").text(JSON.stringify(obj, null, 2));
  };
  $(".js-schema").on("input", schema); schema();
  $("#globalSeoForm").on("submit", (e) => { e.preventDefault(); toast("Global SEO settings saved."); });

  /* redirects */
  $("#redirectForm").on("submit", function (e) {
    e.preventDefault();
    let from = this.from.value.trim(), to = this.to.value.trim();
    if (!from || !to) return toast("Please fill in both paths.");
    if (!from.startsWith("/")) from = "/" + from;
    if (from === to) return toast("From and To cannot be the same.");
    const t = this.type.value;
    $("#redirectTable tbody").prepend(`<tr><td data-label="From" class="mono">${esc(from)}</td><td data-label="To" class="mono"><i class="fa-solid fa-arrow-right-long me-2 text-muted-c"></i>${esc(to)}</td><td data-label="Type"><span class="badge-s ${t === "301" ? "ok" : "warn"}">${t}</span></td><td data-label="Hits" class="mono">0</td><td data-label="Active"><span class="form-switch-c sm"><input type="checkbox" class="js-redirect-toggle" checked><span></span></span></td><td class="text-end col-actions"><button type="button" class="act-btn danger js-redirect-del" title="Delete"><i class="fa-regular fa-trash-can"></i></button></td></tr>`);
    this.reset(); toast("Redirect added.");
  });
  $("#redirectTable").on("click", ".js-redirect-del", function () { $(this).closest("tr").fadeOut(200, function () { $(this).remove(); }); toast("Redirect deleted."); })
    .on("change", ".js-redirect-toggle", function () { toast(this.checked ? "Redirect enabled." : "Redirect paused."); });

  /* sitemap & robots */
  $(".js-regen").on("click", function () {
    const $b = $(this).prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Generating…');
    setTimeout(() => { $b.prop("disabled", false).html('<i class="fa-solid fa-rotate me-2"></i>Regenerate now'); $("#smTime").text("just now"); toast("sitemap.xml regenerated."); }, 1000);
  });
  $(".js-robots-reset").on("click", () => { $("#robotsTxt").val($("#robotsTxt").data("default")); toast("robots.txt reset to default."); });
  $(".js-save-robots").on("click", () => {
    if (!/Disallow:\s*\/admin/i.test($("#robotsTxt").val())) toast("Saved — but /admin/ is no longer blocked. Consider adding it back.");
    else toast("robots.txt saved.");
  });
});

/* =========================================================
   MEDIA LIBRARY
========================================================= */
$(function () {
  const $grid = $("#mediaGrid");
  if (!$grid.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  let folder = "all";

  /* filter / search / sort */
  const apply = () => {
    const q = $.trim($("#mSearch").val()).toLowerCase(), type = $("#mType").val(), sort = $("#mSort").val();
    const items = $grid.children(".m-item").get().sort((a, b) => {
      if (sort === "name") return a.dataset.name.localeCompare(b.dataset.name);
      if (sort === "size") return b.dataset.size - a.dataset.size;
      return sort === "old" ? a.dataset.date.localeCompare(b.dataset.date) : b.dataset.date.localeCompare(a.dataset.date);
    });
    $grid.append(items);
    let n = 0;
    $(items).each(function () {
      const d = JSON.parse(this.dataset.media);
      const okType = type === "all" || (type === "noalt" ? d.type === "image" && !d.alt : d.type === type);
      const ok = okType && (folder === "all" || this.dataset.folder === folder) && (!q || d.name.toLowerCase().includes(q) || (d.alt || "").toLowerCase().includes(q));
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#mEmpty").toggleClass("show", n === 0);
    $("#mShowing").text(n + " file" + (n === 1 ? "" : "s"));
  };
  $("#mSearch").on("input", apply);
  $("#mType, #mSort").on("change", apply);
  $(".folder").on("click", function () { $(".folder").removeClass("active"); $(this).addClass("active"); folder = $(this).data("folder"); apply(); });
  $(".js-filter-noalt").on("click", (e) => { e.preventDefault(); $("#mType").val("noalt"); $('.folder[data-folder="all"]').trigger("click"); });
  $("#mView button").on("click", function () { $("#mView button").removeClass("active"); $(this).addClass("active"); $grid.toggleClass("list", $(this).data("view") === "list"); });
  if (location.hash === "#noalt") { $("#mType").val("noalt"); }
  apply();

  /* selection */
  const updSel = () => {
    const n = $grid.find(".m-sel:checked").length;
    $grid.find(".m-item").each(function () { $(this).toggleClass("selected", $(this).find(".m-sel").is(":checked")); });
    $("#mBulkCount").text(n); $("#mBulk").toggleClass("show", n > 0); $grid.toggleClass("selecting", n > 0);
  };
  $grid.on("click", ".m-check", (e) => e.stopPropagation()).on("change", ".m-sel", updSel);
  $("#mSelectAll").on("click", () => { $grid.find(".m-item:not(.hide) .m-sel").prop("checked", true); updSel(); });
  $("#mClear").on("click", () => { $grid.find(".m-sel").prop("checked", false); updSel(); });
  $("#mBulkDelete").on("click", () => {
    const $s = $grid.find(".m-sel:checked").closest(".m-item"), n = $s.length;
    $s.fadeOut(200, function () { $(this).remove(); apply(); updSel(); });
    toast(n + " file(s) deleted.");
  });

  /* details panel */
  const panel = new bootstrap.Offcanvas("#mediaPanel");
  let $cur = null;
  $grid.on("click", ".m-item", function () {
    if ($grid.hasClass("selecting")) { const $c = $(this).find(".m-sel"); $c.prop("checked", !$c.prop("checked")); return updSel(); }
    $cur = $(this);
    const d = JSON.parse(this.dataset.media);
    $("#mpName").text(d.name);
    $("#mpPreview").html(d.type === "image" ? `<img src="${d.url}" alt="">` : $(this).find(".file-big").prop("outerHTML"));
    $("#mpType").text({ image: "Image", doc: "Document", video: "Video" }[d.type]);
    $("#mpSize").text(d.size); $("#mpDim").text(d.dim); $("#mpDate").text(d.date); $("#mpFolder").text(d.folder);
    $("#mpPath").text("https://khayrul.dev" + d.path);
    $("#mpAlt").val(d.alt); $(".js-img-only").toggle(d.type === "image");
    $("#mpFolderSel").val(d.folder);
    $("#mpDownload").attr("href", d.url);
    panel.show();
  });
  $("#mpForm").on("submit", function (e) {
    e.preventDefault(); if (!$cur) return;
    const d = JSON.parse($cur[0].dataset.media);
    d.alt = $("#mpAlt").val().trim(); d.folder = $("#mpFolderSel").val();
    $cur[0].dataset.media = JSON.stringify(d); $cur.attr("data-folder", d.folder);
    $cur.find("img").attr("alt", d.alt);
    $cur.find(".no-alt").toggle(d.type !== "image" || !d.alt);
    $("#mpFolder").text(d.folder);
    toast("File details saved."); apply();
  });
  $("#mpDelete").on("click", () => { if (!$cur) return; $cur.remove(); panel.hide(); apply(); toast("File deleted."); });

  /* upload (demo: files are previewed locally) */
  const $dz = $("#dropzone");
  const human = (n) => (n >= 1048576 ? (n / 1048576).toFixed(1) + " MB" : Math.max(1, Math.round(n / 1024)) + " KB");
  const upload = (files) => {
    [...files].forEach((file) => {
      if (file.size > 20 * 1048576) return toast(file.name + " is larger than 20 MB.");
      const $q = $(`<div class="uq-item"><i class="fa-regular fa-file"></i><div><b></b><div class="uq-bar"><span></span></div></div><small class="mono">0%</small></div>`);
      $q.find("b").text(file.name); $("#uploadQueue").append($q);
      let p = 0;
      const t = setInterval(() => {
        p = Math.min(100, p + 12 + Math.random() * 18);
        $q.find(".uq-bar span").css("width", p + "%"); $q.find("small").text(Math.round(p) + "%");
        if (p < 100) return;
        clearInterval(t);
        $q.find("small").replaceWith('<i class="fa-solid fa-circle-check"></i>');
        setTimeout(() => $q.fadeOut(300, () => $q.remove()), 1200);
        const isImg = file.type.startsWith("image/"), url = URL.createObjectURL(file);
        const type = isImg ? "image" : file.type.startsWith("video/") ? "video" : "doc";
        const d = { id: Date.now(), name: file.name, url, path: "/uploads/" + file.name, type, folder: folder === "all" ? "Projects" : folder, size: human(file.size), dim: "—", alt: "", date: new Date().toISOString().slice(0, 10) };
        const thumb = isImg ? `<img src="${url}" alt="">` : `<span class="file-big ${type === "video" ? "violet" : "rose"}"><i class="fa-solid ${type === "video" ? "fa-file-video" : "fa-file-pdf"}"></i><em>${(file.name.split(".").pop() || "").toUpperCase()}</em></span>`;
        const $it = $(`<div class="m-item"><div class="m-thumb">${thumb}${isImg ? '<span class="no-alt" title="Missing alt text"><i class="fa-solid fa-triangle-exclamation"></i></span>' : ""}<label class="check-c m-check"><input type="checkbox" class="m-sel"><span></span></label></div><div class="m-info"><b></b><small></small></div><span class="m-date mono"></span></div>`);
        $it.attr({ "data-type": type, "data-folder": d.folder, "data-name": d.name, "data-size": file.size, "data-date": d.date })[0].dataset.media = JSON.stringify(d);
        $it.find(".m-info b").text(d.name); $it.find(".m-info small").text(d.size + " · " + (isImg ? "image" : type)); $it.find(".m-date").text(d.date);
        $grid.prepend($it); apply();
      }, 120);
    });
    // Laravel: const fd = new FormData(); fd.append("files[]", file); $.ajax({ url: "/admin/media", method: "POST", data: fd, processData: false, contentType: false, xhr: ... progress })
  };
  $(".js-upload-input").on("change", function () { upload(this.files); this.value = ""; });
  $dz.on("dragover dragenter", (e) => { e.preventDefault(); $dz.addClass("over"); })
     .on("dragleave", (e) => { if (!$dz[0].contains(e.relatedTarget)) $dz.removeClass("over"); })
     .on("drop", (e) => { e.preventDefault(); $dz.removeClass("over"); upload(e.originalEvent.dataTransfer.files); });
});

/* =========================================================
   MESSAGES (inbox)
========================================================= */
$(function () {
  const $app = $("#mailApp");
  if (!$app.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  const esc = (s) => $("<span>").text(s).html();
  let folder = "inbox", label = "", $cur = null;
  const data = ($el) => JSON.parse($el.attr("data-msg"));
  const save = ($el, d) => $el.attr({ "data-msg": JSON.stringify(d), "data-folder": d.folder, "data-star": d.star ? 1 : 0 }).toggleClass("unread", d.unread);

  const counts = () => {
    const all = $(".mail-item").get().map((e) => data($(e)));
    const c = { inbox: all.filter((d) => d.folder === "inbox").length, starred: all.filter((d) => d.star && !["spam", "trash"].includes(d.folder)).length,
      unread: all.filter((d) => d.unread && d.folder !== "trash").length, archived: all.filter((d) => d.folder === "archived").length,
      spam: all.filter((d) => d.folder === "spam").length, trash: all.filter((d) => d.folder === "trash").length };
    Object.keys(c).forEach((k) => $(`[data-cnt="${k}"]`).text(c[k] || ""));
    $(".nav-badge.count").filter(function () { return $(this).closest('[href="messages.html"]').length; }).text(c.unread || "").toggle(!!c.unread);
    $(".ab-dot").text(c.unread || "").toggle(!!c.unread);
  };

  const apply = () => {
    const q = $.trim($("#mailSearch").val()).toLowerCase(); let n = 0;
    $(".mail-item").each(function () {
      const d = data($(this));
      let ok = folder === "starred" ? d.star && !["spam", "trash"].includes(d.folder) : folder === "unread" ? d.unread && d.folder !== "trash" : d.folder === folder;
      if (label) ok = d.label === label && !["spam", "trash"].includes(d.folder);
      if (q) ok = ok && (d.name + d.email + d.subject + d.body).toLowerCase().includes(q);
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#mailEmpty").toggleClass("show", n === 0);
    if ($cur && $cur.hasClass("hide")) { const $f = $(".mail-item:not(.hide)").first(); $f.length ? open($f, false) : $(".mail-read").css("visibility", "hidden"); }
  };
  const setFolder = (f, l) => {
    folder = f || "inbox"; label = l || "";
    $(".mf-link").removeClass("active").filter(l ? `[data-label="${l}"]` : `[data-f="${folder}"]`).addClass("active");
    $("#mfChips button").removeClass("active").filter(`[data-f="${folder}"]`).addClass(l ? "" : "active");
    apply();
  };
  $(".mf-link").on("click", function () { $(this).data("label") ? setFolder("inbox", $(this).data("label")) : setFolder($(this).data("f")); });
  $("#mfChips button").on("click", function () { setFolder($(this).data("f")); });
  $("#mailSearch").on("input", apply);

  const open = ($el, show = true, markRead = true) => {
    $cur = $el; const d = data($el);
    $(".mail-read").css("visibility", "");
    $(".mail-item").removeClass("active"); $el.addClass("active");
    if (d.unread && markRead) { d.unread = false; save($el, d); counts(); }
    $("#mrSubject").text(d.subject);
    $("#mrAvatar").attr("class", "avatar-i " + d.tone).text(d.ini);
    $("#mrName").text(d.name); $("#mrEmail").text(d.email).attr("href", "mailto:" + d.email);
    $("#mrDate").text(d.date); $("#mrLabel").text(d.label || "—"); $("#mrBudget").text(d.budget); $("#mrPhone").text(d.phone || "—");
    $("#mrBody").text(d.body);
    $("#mrThread").html((d.replies || []).map((r) => `<div class="mr-reply"><small><i class="fa-solid fa-reply me-1"></i>You replied · ${esc(r.at)}</small>${esc(r.text)}</div>`).join(""));
    $("#rbTo").text(d.name.split(" ")[0]); $("#replyText").val("");
    $("#leadStatus").val(d.status);
    $(".js-star").toggleClass("on", d.star).find("i").attr("class", d.star ? "fa-solid fa-star" : "fa-regular fa-star");
    $(".mr-scroll").scrollTop(0);
    if (show) $app.addClass("reading");
  };
  $app.on("click", ".mail-item", function () { open($(this)); });
  $(".js-back").on("click", () => $app.removeClass("reading"));
  $(document).on("keydown", (e) => { if (e.key === "Escape") $app.removeClass("reading"); });

  /* actions */
  const update = (fn, msg, move) => { if (!$cur) return; const d = data($cur); fn(d); save($cur, d); counts(); toast(msg); if (move) { $app.removeClass("reading"); apply(); } };
  $(".js-star").on("click", function () { update((d) => (d.star = !d.star), "Updated star."); open($cur, false); });
  $(".js-unread").on("click", () => { update((d) => (d.unread = true), "Marked as unread.", true); });
  $(".js-archive").on("click", () => update((d) => (d.folder = d.folder === "archived" ? "inbox" : "archived"), "Message archived.", true));
  $(".js-spam").on("click", () => update((d) => (d.folder = "spam"), "Moved to spam.", true));
  $(".js-trash").on("click", () => {
    if ($cur && data($cur).folder === "trash") { $cur.remove(); $cur = null; counts(); apply(); return toast("Message deleted forever."); }
    update((d) => (d.folder = "trash"), "Moved to trash.", true);
  });
  $("#leadStatus").on("change", function () { update((d) => (d.status = this.value), "Lead marked as " + this.value + "."); });
  $(".js-mark-all").on("click", () => { $(".mail-item").each(function () { const d = data($(this)); d.unread = false; save($(this), d); }); counts(); toast("All messages marked as read."); });

  /* reply */
  $(".tpl-chip").on("click", function () { if (!$cur) return; $("#replyText").val($(this).data("tpl").replace("{first}", data($cur).name.split(" ")[0])).trigger("focus"); });
  $("#replyAttach").on("change", function () { $("#attachName").text(this.files[0] ? this.files[0].name : "Attach"); });
  $("#replyForm").on("submit", function (e) {
    e.preventDefault();
    const t = $.trim($("#replyText").val());
    if (!t) return toast("Please write a reply first.");
    const at = new Date().toLocaleString("en-GB", { day: "2-digit", month: "short", hour: "2-digit", minute: "2-digit" });
    update((d) => { d.replies = (d.replies || []).concat({ text: t, at }); if (d.status === "New") d.status = "In progress"; }, "Reply sent to " + data($cur).email);
    open($cur, false); $("#attachName").text("Attach");
    // Laravel: $.post("/admin/messages/" + id + "/reply", { body: t })
  });

  counts(); apply();
  const $first = $(".mail-item:not(.hide)").first(); if ($first.length) open($first, false, window.innerWidth >= 1200);
});

/* =========================================================
   SUBSCRIBERS
========================================================= */
$(function () {
  const $table = $("#subTable");
  if (!$table.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  const PER = 10; let page = 1, f = "all";
  const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const ST = { active: ["ok", "Active"], unsub: ["muted", "Unsubscribed"], bounced: ["bad", "Bounced"] };

  const stats = () => {
    const $r = $table.find("tbody tr");
    $("#statTotal").text($r.length);
    const a = $r.filter('[data-status="active"]').length;
    $("#statActive, #newsCount").text(a);
  };
  const render = () => {
    const q = $.trim($("#subSearch").val()).toLowerCase();
    const $all = $table.find("tbody tr");
    const $m = $all.filter(function () { return (f === "all" || $(this).attr("data-status") === f) && (!q || $(this).text().toLowerCase().includes(q)); });
    const pages = Math.max(1, Math.ceil($m.length / PER)); page = Math.min(page, pages);
    $all.addClass("hide"); $m.slice((page - 1) * PER, page * PER).removeClass("hide");
    $("#subEmpty").toggleClass("show", $m.length === 0);
    const from = $m.length ? (page - 1) * PER + 1 : 0, to = Math.min(page * PER, $m.length);
    $("#subShowing").text(`${from}–${to} of ${$m.length} subscribers`);
    const $p = $("#subPager").empty();
    if (pages > 1) {
      $p.append(`<button type="button" data-p="${page - 1}" ${page === 1 ? "disabled" : ""} aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>`);
      for (let i = 1; i <= pages; i++) $p.append(`<button type="button" data-p="${i}" class="${i === page ? "active" : ""}">${i}</button>`);
      $p.append(`<button type="button" data-p="${page + 1}" ${page === pages ? "disabled" : ""} aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>`);
    }
    bulk();
  };
  $("#subPager").on("click", "button", function () { page = +$(this).data("p"); render(); });
  $("#subSearch").on("input", () => { page = 1; render(); });
  $("#subFilter button").on("click", function () { $("#subFilter button").removeClass("active"); $(this).addClass("active"); f = $(this).data("f"); page = 1; render(); });

  /* selection */
  const bulk = () => {
    const n = $table.find(".row-check:checked").length;
    $("#subBulkCount").text(n); $("#subBulk").toggleClass("show", n > 0);
    $("#subAll").prop("checked", n > 0 && n === $table.find("tbody tr:not(.hide) .row-check").length);
  };
  $("#subAll").on("change", function () { $table.find("tbody tr:not(.hide) .row-check").prop("checked", this.checked); bulk(); });
  $table.on("change", ".row-check", bulk);
  const setStatus = ($tr, st) => { $tr.attr("data-status", st).find("td[data-label=Status]").html(`<span class="badge-s ${ST[st][0]}">${ST[st][1]}</span>`); };
  $table.on("click", ".js-unsub", function () { setStatus($(this).closest("tr"), "unsub"); stats(); render(); toast("Subscriber unsubscribed."); })
        .on("click", ".js-sub-del", function () { $(this).closest("tr").remove(); stats(); render(); toast("Subscriber deleted."); });
  $(".js-bulk-unsub").on("click", () => { const $s = $table.find(".row-check:checked").closest("tr"); $s.each(function () { setStatus($(this), "unsub"); }); $table.find(".row-check").prop("checked", false); stats(); render(); toast($s.length + " unsubscribed."); });
  $(".js-bulk-del").on("click", () => { const $s = $table.find(".row-check:checked").closest("tr"); const n = $s.length; $s.remove(); stats(); render(); toast(n + " subscribers deleted."); });

  /* export CSV (real download) */
  const csv = ($rows) => {
    const lines = [["name", "email", "source", "status", "subscribed"]];
    $rows.each(function () {
      const $r = $(this);
      lines.push([$r.find(".s-name").text(), $r.find(".s-email").text(), $r.find("td[data-label=Source]").text(), $r.find("td[data-label=Status]").text(), $r.find(".s-date").text()]);
    });
    const body = lines.map((l) => l.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(",")).join("\n");
    const a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob([body], { type: "text/csv" }));
    a.download = "subscribers-" + new Date().toISOString().slice(0, 10) + ".csv";
    document.body.appendChild(a); a.click(); a.remove();
    toast(($rows.length) + " subscribers exported.");
  };
  $(".js-export").on("click", () => csv($table.find("tbody tr")));
  $(".js-bulk-export").on("click", () => csv($table.find(".row-check:checked").closest("tr")));

  /* add */
  const ini = (s) => s.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0]).join("").toUpperCase() || "?";
  const exists = (email) => $table.find(".s-email").filter(function () { return $(this).text().toLowerCase() === email.toLowerCase(); }).length > 0;
  const addRow = (email, name, src) => {
    const $r = $table.find("tbody tr").first().clone();
    $r.find(".row-check").prop("checked", false);
    $r.find(".avatar-i").text(ini(name || email));
    $r.find(".s-name").text(name || email.split("@")[0]); $r.find(".s-email").text(email);
    $r.find("td[data-label=Source]").text(src);
    $r.find(".open-rate i").css("width", "0%"); $r.find(".open-rate b").text("0%");
    $r.find(".s-date").text(new Date().toISOString().slice(0, 10));
    $r.find('a[href^="mailto:"]').attr("href", "mailto:" + email);
    setStatus($r, "active");
    $table.find("tbody").prepend($r);
  };
  $("#addSubForm").on("submit", function (e) {
    e.preventDefault();
    const email = $.trim(this.email.value), name = $.trim(this.name.value);
    $(this.email).toggleClass("is-invalid", !EMAIL.test(email));
    if (!EMAIL.test(email)) return toast("Please enter a valid email.");
    if (exists(email)) return toast("This email is already subscribed.");
    addRow(email, name, "Manual"); this.reset(); bootstrap.Modal.getInstance(document.getElementById("addSubModal")).hide();
    page = 1; stats(); render(); toast("Subscriber added.");
  });

  /* import CSV */
  let parsed = [];
  $("#csvInput").on("change", function () {
    const file = this.files[0]; if (!file) return;
    const r = new FileReader();
    r.onload = () => {
      const rows = String(r.result).split(/\r?\n/).map((l) => l.split(",").map((c) => c.trim().replace(/^"|"$/g, ""))).filter((c) => c[0]);
      const valid = [], bad = []; let dup = 0;
      rows.forEach((c) => {
        const em = c.find((x) => EMAIL.test(x)); if (!em) { if (!/email/i.test(c.join())) bad.push(c[0]); return; }
        if (exists(em) || valid.some((v) => v.email === em)) { dup++; return; }
        valid.push({ email: em, name: c.find((x) => x && x !== em) || "" });
      });
      parsed = valid;
      $("#importResult").html(`<div class="ir"><i class="fa-solid fa-file-csv me-2"></i><b>${valid.length}</b> new subscribers found in <span class="mono">${$("<span>").text(file.name).html()}</span>${dup ? ` · ${dup} already exist` : ""}${bad.length ? ` · ${bad.length} invalid rows skipped` : ""}</div>`);
      $("#importBtn").prop("disabled", !valid.length);
    };
    r.readAsText(file);
  });
  $("#importBtn").on("click", () => {
    parsed.forEach((p) => addRow(p.email, p.name, "Import"));
    toast(parsed.length + " subscribers imported."); parsed = [];
    $("#importBtn").prop("disabled", true); $("#importResult").empty(); $("#csvInput").val("");
    bootstrap.Modal.getInstance(document.getElementById("importModal")).hide(); page = 1; stats(); render();
  });

  /* newsletter */
  $("#newsForm").on("submit", function (e) {
    e.preventDefault();
    const okS = !!$.trim(this.subject.value), okB = !!$.trim(this.body.value);
    $(this.subject).toggleClass("is-invalid", !okS); $(this.body).toggleClass("is-invalid", !okB);
    if (!okS || !okB) return toast("Subject and message are required.");
    const when = this.when.value, n = $("#newsCount").text();
    bootstrap.Modal.getInstance(document.getElementById("newsModal")).hide(); this.reset();
    toast(when === "Now" ? `Newsletter is sending to ${n} subscribers.` : `Newsletter scheduled for ${when}.`);
    // Laravel: $.post("/admin/newsletter", $(this).serialize())
  }).on("input", ".is-invalid", function () { $(this).removeClass("is-invalid"); });

  stats(); render();
});

/* =========================================================
   COMMENTS
========================================================= */
$(function () {
  const $list = $("#cmList");
  if (!$list.length) return;
  const toast = (m) => window.adminToast && window.adminToast(m);
  const esc = (s) => $("<span>").text(s).html();
  const LABEL = { pending: ["warn", "Pending"], approved: ["ok", "Approved"], spam: ["bad", "Spam"], trash: ["muted", "Trash"] };
  let tab = "pending";

  const counts = () => {
    const c = { all: 0, pending: 0, approved: 0, spam: 0, trash: 0 };
    $list.children(".cm").each(function () { const s = $(this).attr("data-status"); c[s]++; if (s !== "trash") c.all++; });
    Object.keys(c).forEach((k) => { $(`[data-cnt="${k}"]`).text(c[k]); $(`[data-stat="${k}"]`).text(c[k]); });
    $('.side-link[href="comments.html"] .nav-badge').text(c.pending || "").toggle(!!c.pending);
  };
  const apply = () => {
    const q = $.trim($("#cmSearch").val()).toLowerCase(), post = $("#cmPost").val(); let n = 0;
    $list.children(".cm").each(function () {
      const s = $(this).attr("data-status");
      const ok = (tab === "all" ? s !== "trash" : s === tab) && (post === "all" || $(this).attr("data-post") === post) && (!q || $(this).text().toLowerCase().includes(q));
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#cmEmpty").toggle(n === 0).toggleClass("show", n === 0);
    $("#cmEmptyText").text(tab === "pending" && !q ? "All caught up — no comments waiting for review. 🎉" : "No comments here.");
    bulk();
  };
  const setStatus = ($c, s) => {
    $c.attr("data-status", s).toggleClass("cm-pending", s === "pending");
    $c.find(".cm-status").attr("class", "badge-s cm-status " + LABEL[s][0]).text(LABEL[s][1]);
  };
  const change = ($c, s, msg) => { setStatus($c, s); counts(); apply(); toast(msg); /* Laravel: $.post("/admin/comments/" + id + "/status", { status: s }) */ };

  $("#cmTabs button").on("click", function () { $("#cmTabs button").removeClass("active"); $(this).addClass("active"); tab = $(this).data("f"); apply(); });
  $("#cmSearch").on("input", apply);
  $("#cmPost").on("change", apply);

  /* single actions */
  $list.on("click", ".js-approve", function () { change($(this).closest(".cm"), "approved", "Comment approved."); })
    .on("click", ".js-unapprove", function () { change($(this).closest(".cm"), "pending", "Comment moved back to pending."); })
    .on("click", ".js-spam", function () { change($(this).closest(".cm"), "spam", "Marked as spam."); })
    .on("click", ".js-notspam", function () { change($(this).closest(".cm"), "pending", "Moved back to pending."); })
    .on("click", ".js-trash", function () { change($(this).closest(".cm"), "trash", "Moved to trash."); })
    .on("click", ".js-restore", function () { change($(this).closest(".cm"), "pending", "Comment restored."); })
    .on("click", ".js-delete", function () { $(this).closest(".cm").remove(); counts(); apply(); toast("Comment deleted forever."); });

  /* reply inline */
  $list.on("click", ".js-reply", function () {
    const $c = $(this).closest(".cm");
    if ($c.find(".cm-box.reply").length) return $c.find(".cm-box.reply textarea").trigger("focus");
    $c.find(".cm-box").remove();
    const name = $c.find(".cm-who b").text().split(" ")[0];
    $(`<div class="cm-box reply"><textarea class="form-control" placeholder="Reply to ${esc(name)}…"></textarea><div class="cm-box-foot"><button type="button" class="btn btn-ghost btn-sm js-cancel">Cancel</button><button type="button" class="btn btn-accent btn-sm js-send"><i class="fa-solid fa-reply me-2"></i>Reply${$c.attr("data-status") === "pending" ? " &amp; approve" : ""}</button></div></div>`)
      .insertBefore($c.find(".cm-actions")).find("textarea").trigger("focus");
  }).on("click", ".js-cancel", function () { $(this).closest(".cm-box").remove(); })
    .on("click", ".cm-box.reply .js-send", function () {
      const $c = $(this).closest(".cm"), t = $.trim($c.find(".cm-box textarea").val());
      if (!t) return toast("Please write a reply.");
      const at = new Date().toLocaleString("en-GB", { day: "2-digit", month: "short", hour: "2-digit", minute: "2-digit" });
      $c.find(".cm-thread").append(`<div class="cm-reply"><span class="avatar-i lime sm"><img src="../assets/img/profile.svg" alt=""></span><div><b>Khayrul Islam <span class="badge-s ok ms-1">Author</span></b><small class="mono">${esc(at)}</small><p>${esc(t)}</p></div></div>`);
      $c.find(".cm-box").remove();
      if ($c.attr("data-status") === "pending") { setStatus($c, "approved"); counts(); apply(); }
      toast("Reply published.");
    });

  /* edit inline */
  $list.on("click", ".js-edit", function () {
    const $c = $(this).closest(".cm"), $t = $c.find(".cm-text");
    if ($c.find(".cm-box.edit").length) return;
    $c.find(".cm-box").remove();
    $t.hide();
    $(`<div class="cm-box edit"><textarea class="form-control"></textarea><div class="cm-box-foot"><button type="button" class="btn btn-ghost btn-sm js-cancel-edit">Cancel</button><button type="button" class="btn btn-accent btn-sm js-save-edit"><i class="fa-solid fa-floppy-disk me-2"></i>Save</button></div></div>`)
      .insertAfter($t).find("textarea").val($t.text()).trigger("focus");
  }).on("click", ".js-cancel-edit", function () { const $c = $(this).closest(".cm"); $c.find(".cm-box").remove(); $c.find(".cm-text").show(); })
    .on("click", ".js-save-edit", function () {
      const $c = $(this).closest(".cm"), t = $.trim($c.find(".cm-box textarea").val());
      if (!t) return toast("Comment cannot be empty.");
      $c.find(".cm-text").text(t).show(); $c.find(".cm-box").remove(); toast("Comment updated.");
    });

  /* selection + bulk */
  const bulk = () => {
    const n = $list.find(".cm:not(.hide) .cm-sel:checked").length;
    $list.find(".cm").each(function () { $(this).toggleClass("selected", $(this).find(".cm-sel").is(":checked")); });
    $("#cmBulkCount").text(n); $("#cmBulk").toggleClass("show", n > 0);
  };
  $list.on("change", ".cm-sel", bulk);
  $("#cmSelAll").on("click", () => { $list.find(".cm:not(.hide) .cm-sel").prop("checked", true); bulk(); });
  $("#cmBulk [data-bulk]").on("click", function () {
    const s = $(this).data("bulk"), $sel = $list.find(".cm:not(.hide) .cm-sel:checked").closest(".cm");
    $sel.each(function () { setStatus($(this), s); }); $list.find(".cm-sel").prop("checked", false);
    counts(); apply(); toast($sel.length + " comment(s) " + ({ approved: "approved.", spam: "marked as spam.", trash: "moved to trash." }[s]));
  });
  $(".js-approve-all").on("click", () => {
    const $p = $list.find('.cm[data-status="pending"]'); if (!$p.length) return toast("No pending comments.");
    $p.each(function () { setStatus($(this), "approved"); }); counts(); apply(); toast($p.length + " comments approved.");
  });
  $(".js-empty-spam").on("click", () => { const n = $list.find('.cm[data-status="spam"]').remove().length; counts(); apply(); toast(n ? n + " spam comments deleted." : "Spam folder is already empty."); });
  $("#cmSettings").on("submit", (e) => { e.preventDefault(); toast("Comment settings saved."); });

  counts(); apply();
});

/* =========================================================
   SHARED: item modal helpers for simple CRUD pages
   (products, skills, experience) — data lives in data-item JSON
========================================================= */
window.itemModal = (onFill, onSave) => {
  const el = document.getElementById("itemModal");
  if (!el) return null;
  const modal = new bootstrap.Modal(el), form = el.querySelector("form");
  let target = null;
  const api = {
    open($target, preset) {
      target = $target;
      form.reset(); $(form).find(".is-invalid").removeClass("is-invalid");
      const d = $target ? JSON.parse($target.attr("data-item")) : (preset || {});
      $(el).find(".js-modal-title").text($target ? "Edit" : "Add new");
      onFill(form, d, !!$target);
      modal.show();
    }
  };
  $(form).on("submit", function (e) {
    e.preventDefault();
    let ok = true;
    $(form).find("[required]").each(function () { const bad = !$.trim(this.value); $(this).toggleClass("is-invalid", bad); if (bad) ok = false; });
    if (!ok) return window.adminToast("Please fill in the required fields.");
    if (onSave(form, target) !== false) modal.hide();
  }).on("input", ".is-invalid", function () { $(this).removeClass("is-invalid"); });
  return api;
};

/* =========================================================
   DIGITAL PRODUCTS
========================================================= */
$(function () {
  const $grid = $('#itemGrid[data-kind="product"]');
  if (!$grid.length) return;
  const toast = window.adminToast, esc = (s) => $("<span>").text(s ?? "").html();
  const ST = { published: ["ok", "Published"], coming: ["warn", "Coming soon"], draft: ["muted", "Draft"] };
  let f = "all";
  const apply = () => {
    const q = $.trim($("#prodSearch").val()).toLowerCase(); let n = 0;
    $grid.children(".prod-col").each(function () {
      const d = JSON.parse($(this).find(".prod-card").attr("data-item"));
      const ok = (f === "all" || d.status === f) && (!q || (d.name + d.type + d.short).toLowerCase().includes(q));
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#itemEmpty").toggleClass("show", n === 0);
    $("[data-count-items]").text($grid.children(".prod-col").length);
  };
  $("#prodFilter button").on("click", function () { $("#prodFilter button").removeClass("active"); $(this).addClass("active"); f = $(this).data("f"); apply(); });
  $("#prodSearch").on("input", apply);

  const render = ($card, d) => {
    $card.attr("data-item", JSON.stringify(d));
    $card.find(".prod-thumb img").attr("src", d.img);
    $card.find(".prod-status").attr("class", "badge-s prod-status " + ST[d.status][0]).text(ST[d.status][1]);
    $card.find(".lab").text(d.type); $card.find(".prod-body .mono").first().text("v" + (d.version || "1.0.0"));
    $card.find("h5").text(d.name); $card.find("p").text(d.short);
    $card.find(".prod-price").html(d.sale ? `<b>$${esc(d.sale)}</b><del>$${esc(d.price)}</del>` : `<b>$${esc(d.price)}</b>`);
  };
  const m = window.itemModal((form, d) => {
    ["name", "type", "short", "price", "sale", "version", "status", "demo", "img"].forEach((k) => { if (form[k]) form[k].value = d[k] ?? (k === "status" ? "draft" : ""); });
    $(form).find(".pick-img").removeClass("active").filter(`[data-src="${d.img}"]`).addClass("active");
    if (!d.img) { const $first = $(form).find(".pick-img").first().addClass("active"); form.img.value = $first.data("src"); }
    $(form).find(".js-file-name").text("No file uploaded");
  }, (form, $t) => {
    if (form.sale.value && +form.sale.value >= +form.price.value) { $(form.sale).addClass("is-invalid"); toast("Sale price must be lower than the price."); return false; }
    const d = $t ? JSON.parse($t.attr("data-item")) : { id: Date.now(), sales: 0 };
    ["name", "type", "short", "price", "sale", "version", "status", "demo", "img"].forEach((k) => (d[k] = $.trim(form[k].value)));
    if (!$t) { const $col = $grid.children(".prod-col").first().clone(); $grid.prepend($col); $t = $col.find(".prod-card"); $t.find(".mono.small").last().html('<i class="fa-solid fa-download me-1"></i>0 sales'); }
    render($t, d); apply(); toast("Product saved.");
  });
  $(document).on("click", "#itemModal .pick-img", function () { $("#itemModal .pick-img").removeClass("active"); $(this).addClass("active"); $("#itemModal [name=img]").val($(this).data("src")); });
  $(document).on("change", "#itemModal .js-file", function () { if (this.files[0]) $("#itemModal .js-file-name").text(this.files[0].name); });
  $(".js-add-item").on("click", () => m.open(null));
  $grid.on("click", ".js-edit-item", function () { m.open($(this).closest(".prod-card")); })
       .on("click", ".js-del-item", function () { $(this).closest(".prod-col").fadeOut(200, function () { $(this).remove(); apply(); }); toast("Product deleted."); });
  $("#shopToggle").on("change", function () {
    $(".shop-banner").toggleClass("open", this.checked);
    $("#shopState").text(this.checked ? "Shop open" : "Shop closed");
    $(".shop-banner > div b").text(this.checked ? "Shop is live" : "Shop is in preview mode");
    toast(this.checked ? "Shop is now open — published products can be bought." : "Shop closed. Products show as coming soon.");
  });
  $("#payForm").on("submit", (e) => { e.preventDefault(); toast("Payment settings saved."); });
  apply();
});

/* =========================================================
   GITHUB REPOSITORIES (live fetch from the public GitHub API)
========================================================= */
$(function () {
  const $list = $("#repoList");
  if (!$list.length) return;
  const toast = window.adminToast, esc = (s) => $("<span>").text(s ?? "").html();
  const LANG = { PHP: "#777bb4", JavaScript: "#f1e05a", TypeScript: "#3178c6", Vue: "#42b883", Shell: "#89e051", HTML: "#e34c26", CSS: "#563d7c", Blade: "#f7523f", Python: "#3572a5" };
  let f = "all";
  const max = () => +$("#ghMax").val();
  const count = () => {
    const n = $list.find(".js-show:checked").length;
    $("#shownCount").text(n); $("#maxCount").text(max()); $(".shown-count").toggleClass("full", n >= max());
  };
  const apply = () => {
    const q = $.trim($("#repoSearch").val()).toLowerCase(); let n = 0;
    $list.children(".repo-row").each(function () {
      const on = $(this).find(".js-show").is(":checked");
      const ok = (f === "all" || (f === "shown" ? on : !on)) && (!q || $(this).text().toLowerCase().includes(q));
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#repoEmpty").toggleClass("show", n === 0); count();
  };
  $("#repoSearch").on("input", apply);
  $("#repoFilter button").on("click", function () { $("#repoFilter button").removeClass("active"); $(this).addClass("active"); f = $(this).data("f"); apply(); });
  $("#ghMax").on("change", count);
  $list.on("change", ".js-show", function () {
    if (this.checked && $list.find(".js-show:checked").length > max()) { this.checked = false; return toast(`You can show up to ${max()} repositories. Hide one first or raise "Max repos".`); }
    $(this).closest(".repo-row").toggleClass("off", !this.checked); apply();
  }).on("click", ".feat-btn", function () {
    $(this).toggleClass("on").find("i").toggleClass("fa-solid fa-regular");
    toast($(this).hasClass("on") ? "Pinned — shown first on your site." : "Unpinned.");
  });
  window.makeSortable($list, ".repo-row", () => toast("Order updated."));

  const ago = (iso) => { const d = (Date.now() - new Date(iso)) / 864e5; return d < 1 ? "today" : d < 30 ? Math.round(d) + " days ago" : d < 365 ? Math.round(d / 30) + " months ago" : Math.round(d / 365) + " years ago"; };
  $("#ghForm").on("submit", function (e) {
    e.preventDefault();
    const user = $.trim($("#ghUser").val()).replace(/^@/, "");
    if (!/^[a-z\d](?:[a-z\d]|-(?=[a-z\d])){0,38}$/i.test(user)) { $("#ghUser").addClass("is-invalid"); return toast("Please enter a valid GitHub username."); }
    $("#ghUser").removeClass("is-invalid");
    const $b = $(this).find("button[type=submit]").prop("disabled", true).html('<span class="spinner-border spinner-border-sm me-2"></span>Fetching…');
    const keep = new Set($list.find(".js-show:checked").closest(".repo-row").map(function () { return $(this).data("name"); }).get());
    fetch(`https://api.github.com/users/${encodeURIComponent(user)}/repos?per_page=100&sort=updated`)
      .then((r) => { if (r.status === 404) throw new Error("User not found"); if (!r.ok) throw new Error("GitHub API error " + r.status); return r.json(); })
      .then((repos) => {
        repos = repos.filter((r) => !r.fork).sort((a, b) => b.stargazers_count - a.stargazers_count);
        if (!repos.length) return toast("No public repositories found for @" + user + ".");
        const tpl = $list.children(".repo-row").first().clone();
        const overlap = repos.some((r) => keep.has(r.name)); // same account → keep choices, new account → top starred
        $list.empty();
        repos.forEach((r, i) => {
          const on = overlap ? keep.has(r.name) : i < max();
          const $r = tpl.clone().attr("data-name", r.name).toggleClass("off", !on).removeClass("hide drag-over");
          $r.find(".repo-name").text(r.name).attr("href", r.html_url);
          $r.find(".repo-info p").text(r.description || "No description");
          $r.find(".repo-meta").html(`<span><i class="lang-dot" style="background:${LANG[r.language] || "#8b9ab4"}"></i>${esc(r.language || "—")}</span><span><i class="fa-regular fa-star"></i>${r.stargazers_count}</span><span><i class="fa-solid fa-code-fork"></i>${r.forks_count}</span><span>Updated ${ago(r.pushed_at)}</span>`);
          $r.find(".js-show").prop("checked", on);
          $r.find(".feat-btn").removeClass("on").find("i").attr("class", "fa-regular fa-star");
          $list.append($r);
        });
        $("#ghStatus").html(`Connected as <b class="text-accent">@${esc(user)}</b> · synced just now`);
        toast(repos.length + " repositories loaded from GitHub.");
        apply();
      })
      .catch((err) => toast(err.message === "User not found" ? "GitHub user @" + user + " was not found." : "Could not reach GitHub — check your connection and try again."))
      .finally(() => $b.prop("disabled", false).html('<i class="fa-solid fa-rotate me-2"></i>Fetch repositories'));
    // Laravel: save the username + selected repo names via $.post("/admin/repositories", {...})
  });
  $("#ghDisplay").on("submit", (e) => { e.preventDefault(); toast("Display settings saved."); });
  apply();
});

/* =========================================================
   SKILLS
========================================================= */
$(function () {
  const $groups = $("#skillGroups");
  if (!$groups.length) return;
  const toast = window.adminToast;
  const stats = () => {
    const all = $groups.find(".skill-row").map(function () { return JSON.parse($(this).attr("data-item")); }).get();
    $("[data-total-skills]").text(all.length);
    $("[data-primary-skills]").text(all.filter((s) => s.primary).length);
    $("[data-avg-skills]").text(all.length ? Math.round(all.reduce((a, s) => a + +s.level, 0) / all.length) + "%" : "—");
    $groups.find(".skill-group-c").each(function () { $(this).find(".js-g-count").text($(this).find(".skill-row").length); });
  };
  const render = ($r, d) => {
    $r.attr("data-item", JSON.stringify(d));
    $r.find(".sk-ico").css("--c", d.color).html(`<i class="${d.icon}"></i>`);
    $r.find(".sk-top").html(`<b></b>${d.primary ? '<i class="fa-solid fa-star sk-prim" title="Primary skill"></i>' : ""}<span class="mono">${+d.level}%</span>`).find("b").text(d.name);
    $r.find(".sk-bar span").css("width", d.level + "%");
  };
  const preview = (form) => { $("#lvlOut").text(form.level.value + "%"); $("#skPreview").css("color", form.color.value).html(`<i class="${$(form).find("[name=icon]:checked").val() || "fa-solid fa-code"}"></i>`); };
  const m = window.itemModal((form, d) => {
    form.name.value = d.name || ""; form.group.value = d.group || "Frontend"; form.level.value = d.level || 80;
    form.color.value = d.color || "#c6f432"; form.primary.checked = !!d.primary;
    $(form).find(`[name=icon][value="${d.icon || "fa-solid fa-code"}"]`).prop("checked", true);
    preview(form);
  }, (form, $t) => {
    const d = { name: $.trim(form.name.value), level: +form.level.value, color: form.color.value, primary: form.primary.checked, icon: $(form).find("[name=icon]:checked").val() || "fa-solid fa-code" };
    const $target = $groups.find(`.skill-group-c[data-group="${form.group.value}"] .skill-list`);
    if (!$t) { $t = $groups.find(".skill-row").first().clone(); $target.append($t); }
    else if (!$t.closest(`[data-group="${form.group.value}"]`).length) $target.append($t);
    render($t, d); stats(); toast("Skill saved.");
  });
  $("#itemModal").on("input change", "input", function () { preview(this.form); });
  $(document).on("click", ".js-add-item", function () { m.open(null, { group: $(this).data("group") }); });
  $groups.on("click", ".js-edit-item", function () {
    const $r = $(this).closest(".skill-row");
    const d = JSON.parse($r.attr("data-item")); d.group = $r.closest(".skill-group-c").data("group");
    $r.attr("data-item", JSON.stringify(d)); m.open($r);
  }).on("click", ".js-del-item", function () { $(this).closest(".skill-row").remove(); stats(); toast("Skill deleted."); });
  $groups.find(".skill-list").each(function () { window.makeSortable(this, ".skill-row", () => toast("Order updated.")); });
  stats();
});

/* =========================================================
   EXPERIENCE
========================================================= */
$(function () {
  const $list = $("#jobList");
  if (!$list.length) return;
  const toast = window.adminToast, esc = (s) => $("<span>").text(s ?? "").html();
  const MON = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  const fmt = (ym) => { if (!ym) return "Present"; const [y, m] = ym.split("-"); return MON[+m - 1] + " " + y; };
  const render = ($j, d) => {
    $j.attr("data-item", JSON.stringify(d)).toggleClass("current", d.current);
    $j.find(".job-date").html(`${fmt(d.start)} — ${d.current ? "Present" : fmt(d.end)}${d.current ? ' <span class="badge-now">CURRENT</span>' : ""}`);
    $j.find("h5").text(d.role);
    $j.find(".job-co").html(`<i class="fa-regular fa-building me-1"></i>${esc(d.company)} <span>· ${esc(d.location || "—")} · ${esc(d.type)}</span>`);
    $j.find(".job-desc").text(d.desc);
    $j.find(".job-pts").html(d.points.split("\n").filter(Boolean).map((p) => `<li>${esc(p)}</li>`).join(""));
    $j.find(".job-pts").next().html(d.tags.split(",").map((t) => t.trim()).filter(Boolean).map((t) => `<span class="chip-s">${esc(t)}</span>`).join(""));
  };
  const syncCurrent = (form) => { form.end.disabled = form.current.checked; if (form.current.checked) form.end.value = ""; };
  const m = window.itemModal((form, d) => {
    ["role", "company", "location", "type", "start", "end", "desc", "points", "tags"].forEach((k) => (form[k].value = d[k] ?? (k === "type" ? "Full-time" : "")));
    form.current.checked = !!d.current; syncCurrent(form);
  }, (form, $t) => {
    if (!form.current.checked && form.end.value && form.end.value < form.start.value) { $(form.end).addClass("is-invalid"); toast("End date must be after the start date."); return false; }
    if (!form.current.checked && !form.end.value) { $(form.end).addClass("is-invalid"); toast('Add an end date or turn on "I currently work here".'); return false; }
    const d = {}; ["role", "company", "location", "type", "start", "end", "desc", "points", "tags"].forEach((k) => (d[k] = $.trim(form[k].value)));
    d.current = form.current.checked;
    if (d.current) $list.find(".job").each(function () { const o = JSON.parse($(this).attr("data-item")); if (o.current && this !== ($t && $t[0])) { o.current = false; o.end = o.end || d.start; render($(this), o); } });
    if (!$t) { $t = $list.children(".job").first().clone(); $list.prepend($t); }
    render($t, d); $("[data-count-items]").text($list.children(".job").length); toast("Experience saved.");
  });
  $("#itemModal [name=current]").on("change", function () { syncCurrent(this.form); });
  $(".js-add-item").on("click", () => m.open(null));
  $list.on("click", ".js-edit-item", function () { m.open($(this).closest(".job")); })
       .on("click", ".js-del-item", function () { $(this).closest(".job").fadeOut(200, function () { $(this).remove(); $("[data-count-items]").text($list.children(".job").length); }); toast("Experience deleted."); });
  window.makeSortable($list, ".job", () => toast("Timeline order updated."));
});

/* =========================================================
   CATEGORIES & TAGS
========================================================= */
$(function () {
  if (!$(".cat-form").length) return;
  const toast = window.adminToast, esc = (s) => $("<span>").text(s ?? "").html();
  const slugify = (s) => s.toLowerCase().replace(/&/g, "and").replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");

  $(".cat-form").each(function () {
    const form = this, kind = $(form).data("kind"), $table = $(`.cat-table[data-kind="${kind}"]`);
    let $editing = null, slugTouched = false;
    const reset = () => {
      form.reset(); $editing = null; slugTouched = false;
      $(form).removeClass("editing").find(".js-cancel-cat").prop("hidden", true);
      $(form).find(".js-form-title").text(`Add ${kind} category`); $(form).find(".js-submit-text").text("Add category");
      $table.find("tr").removeClass("editing");
    };
    $(form).find(".js-cat-slug").on("input", () => (slugTouched = true));
    $(form).find(".js-cat-name").on("input", function () { $(this).removeClass("is-invalid"); if (!slugTouched) $(form).find(".js-cat-slug").val(slugify(this.value)); });
    $(form).find(".js-cancel-cat").on("click", reset);
    $table.on("click", ".js-edit-item", function () {
      $editing = $(this).closest("tr"); const d = JSON.parse($editing.attr("data-item"));
      form.name.value = d.name; form.slug.value = d.slug; form.desc.value = d.desc; slugTouched = true;
      $(form).find(`[name=color][value="${d.color}"]`).prop("checked", true);
      $(form).addClass("editing").find(".js-cancel-cat").prop("hidden", false);
      $(form).find(".js-form-title").text("Edit " + d.name); $(form).find(".js-submit-text").text("Update");
      $table.find("tr").removeClass("editing"); $editing.addClass("editing");
      form.scrollIntoView({ behavior: "smooth", block: "center" }); form.name.focus();
    }).on("click", ".js-del-item", function () {
      const $tr = $(this).closest("tr"), d = JSON.parse($tr.attr("data-item"));
      if (+d.count > 0) return toast(`"${d.name}" is used by ${d.count} item(s) — move them to another category first.`);
      $tr.remove(); toast("Category deleted.");
    });
    $(form).on("submit", function (e) {
      e.preventDefault();
      const name = $.trim(form.name.value), slug = slugify(form.slug.value || name);
      if (!name) { $(form.name).addClass("is-invalid"); return toast("Category name is required."); }
      const dup = $table.find("tr[data-item]").filter(function () { return this !== ($editing && $editing[0]) && JSON.parse($(this).attr("data-item")).slug === slug; }).length;
      if (dup) return toast("A category with this slug already exists.");
      const d = $editing ? JSON.parse($editing.attr("data-item")) : { count: 0 };
      Object.assign(d, { name, slug, desc: $.trim(form.desc.value), color: $(form).find("[name=color]:checked").val() });
      const $tr = $editing || $table.find("tbody tr").first().clone().appendTo($table.find("tbody"));
      $tr.attr("data-item", JSON.stringify(d));
      $tr.find(".cat-dot").css("background", d.color); $tr.find(".cat-name").text(d.name); $tr.find(".cat-slug").text("/" + d.slug);
      $tr.find(".cat-desc").text(d.desc); $tr.find(".cat-count").text(d.count);
      toast($editing ? "Category updated." : "Category added."); reset();
    });
    window.makeSortable($table.find("tbody"), "tr", () => toast("Order updated."));
  });

  /* tags */
  const $cloud = $("#tagCloud");
  const tagCount = () => $("#tagCnt").text($cloud.children(".tag-pill").length);
  const exists = (t) => $cloud.children(".tag-pill").filter(function () { return $(this).data("tag").toString().toLowerCase() === t.toLowerCase(); }).length > 0;
  $("#tagForm").on("submit", function (e) {
    e.preventDefault();
    const tags = this.tag.value.split(",").map((t) => t.trim().replace(/^#/, "").replace(/\s+/g, "")).filter(Boolean);
    let added = 0;
    tags.forEach((t) => {
      if (exists(t)) return;
      $(`<span class="tag-pill" style="--w:.82rem"><span class="tp-name"></span><em>0</em><button type="button" class="js-tag-edit" title="Rename"><i class="fa-solid fa-pen"></i></button><button type="button" class="js-tag-del" title="Delete">×</button></span>`)
        .attr("data-tag", t).find(".tp-name").text("#" + t).end().prependTo($cloud); added++;
    });
    this.reset(); tagCount();
    toast(added ? added + " tag(s) added." : "Those tags already exist.");
  });
  $cloud.on("click", ".js-tag-del", function () { $(this).closest(".tag-pill").remove(); tagCount(); toast("Tag deleted."); })
    .on("click", ".js-tag-edit", function () {
      const $p = $(this).closest(".tag-pill"), $n = $p.find(".tp-name");
      if ($p.find("input").length) return;
      const $in = $("<input>").val($p.data("tag")); $n.replaceWith($in); $in.trigger("focus").select();
      const done = (save) => {
        const v = $.trim($in.val()).replace(/^#/, "").replace(/\s+/g, "");
        const ok = save && v && (v.toLowerCase() === String($p.data("tag")).toLowerCase() || !exists(v));
        if (save && v && !ok) toast("A tag with that name already exists.");
        if (ok) { $p.attr("data-tag", v).data("tag", v); toast("Tag renamed."); }
        $in.replaceWith($('<span class="tp-name"></span>').text("#" + $p.data("tag")));
      };
      $in.on("keydown", (e) => { if (e.key === "Enter") { e.preventDefault(); done(true); } if (e.key === "Escape") done(false); }).on("blur", () => $in.parent().length && done(true));
    });
  $("#tagSearch").on("input", function () { const q = this.value.toLowerCase().replace(/^#/, ""); $cloud.children(".tag-pill").each(function () { $(this).toggleClass("hide", !!q && !String($(this).data("tag")).toLowerCase().includes(q)); }); });
});

/* =========================================================
   GENERIC FORM WIDGETS (pages without the service form)
   tag inputs · repeater lists (data-for) · cover image
========================================================= */
$(function () {
  if ($("#serviceForm").length) return; // the service form wires its own widgets
  const $f = $("#contentForm");
  const changed = () => $f.trigger("content-changed");

  /* tag inputs */
  $(".tag-input").each(function () {
    const $box = $(this), name = $box.data("name"), $in = $box.children("input[type=text]");
    const add = (t) => {
      t = t.trim().replace(/,$/, ""); if (!t) return;
      if ($box.find("input[type=hidden]").filter(function () { return this.value.toLowerCase() === t.toLowerCase(); }).length) return;
      $('<span class="tag-chip"></span>').text(t).append($('<input type="hidden">').attr({ name: name + "[]", value: t }), '<button type="button" aria-label="Remove">×</button>').insertBefore($in);
      changed();
    };
    $box.on("click", (e) => { if (e.target === $box[0]) $in.trigger("focus"); });
    $box.on("click", ".tag-chip button", function () { $(this).parent().remove(); changed(); });
    $in.on("keydown", function (e) {
      if (e.key === "Enter" || e.key === ",") { e.preventDefault(); add(this.value); this.value = ""; }
      else if (e.key === "Backspace" && !this.value) { $box.find(".tag-chip").last().remove(); changed(); }
    }).on("blur", function () { add(this.value); this.value = ""; });
  });

  /* repeater lists: <button class="js-rep-add" data-for="listId"> */
  $(".js-rep-add[data-for]").each(function () {
    const $list = $("#" + $(this).data("for"));
    const count = () => { if ($list.is("#repList")) $("#repCount").text($list.children().length); };
    $(this).on("click", () => {
      const $i = $list.children().first().clone().removeClass("drag-over dragging");
      $i.find("input").val(""); $list.append($i); $i.find("input").first().trigger("focus"); count(); changed();
    });
    $list.on("click", ".js-rep-del", function () {
      if ($list.children().length === 1) { $(this).siblings("input").val(""); return changed(); }
      $(this).closest(".rep-item, .res-item").remove(); count(); changed();
    }).on("keydown", "input", function (e) {
      if (e.key === "Enter" && $(this).is(":last-of-type")) { e.preventDefault(); $(`.js-rep-add[data-for="${$list.attr("id")}"]`).trigger("click"); }
    });
    window.makeSortable($list, ".rep-item, .res-item", changed);
  });

  /* cover image */
  const $drop = $("#coverDrop");
  if ($drop.length) {
    const setCover = (src) => { $("#coverImg").attr("src", src || ""); $drop.toggleClass("has-img", !!src); changed(); };
    $("#coverInput").on("change", function () { if (this.files[0]) setCover(URL.createObjectURL(this.files[0])); $drop.siblings(".pick-grid").find(".pick-img").removeClass("active"); });
    $drop.on("dragover", (e) => { e.preventDefault(); $drop.addClass("over"); }).on("dragleave drop", () => $drop.removeClass("over"));
    $("#coverRemove").on("click", (e) => { e.preventDefault(); setCover(""); $("#coverInput").val(""); $drop.siblings(".pick-grid").find(".pick-img").removeClass("active"); });
    $drop.siblings(".pick-grid").on("click", ".pick-img", function () { $(this).addClass("active").siblings().removeClass("active"); setCover($(this).data("src")); });
  }
});

/* =========================================================
   POSTS & PROJECTS LIST (.js-list-table)
========================================================= */
$(function () {
  const $table = $(".js-list-table");
  if (!$table.length) return;
  const toast = window.adminToast, kind = $table.data("kind");
  const ST = { published: ["ok", "Published"], draft: ["muted", "Draft"], scheduled: ["warn", "Scheduled"], trash: ["bad", "Trash"] };
  let tab = "all";
  const $rows = () => $table.find("tbody tr");
  const counts = () => {
    const c = { all: 0, published: 0, draft: 0, scheduled: 0, trash: 0 };
    $rows().each(function () { const s = $(this).attr("data-status"); c[s]++; if (s !== "trash") c.all++; });
    Object.keys(c).forEach((k) => $(`[data-cnt="${k}"]`).text(c[k]));
    $("[data-home-count]").text($table.find(".js-home:checked").closest("tr").not('[data-status="trash"]').length);
  };
  const apply = () => {
    const q = $.trim($("#listSearch").val()).toLowerCase(), cat = $("#listCat").val(); let n = 0;
    $rows().each(function () {
      const s = $(this).attr("data-status");
      const ok = (tab === "all" ? s !== "trash" : s === tab) && (cat === "all" || $(this).attr("data-cat") === cat) && (!q || $(this).text().toLowerCase().includes(q));
      $(this).toggleClass("hide", !ok); if (ok) n++;
    });
    $("#listEmpty").toggleClass("show", n === 0);
    $("#listShowing").text(n + " " + kind + (n === 1 ? "" : "s"));
    $table.find(".js-trash").attr("title", tab === "trash" ? "Delete forever" : "Move to trash");
    bulk(); counts();
  };
  const setStatus = ($tr, s) => { $tr.attr("data-status", s).find(".p-status").attr("class", "badge-s p-status " + ST[s][0]).text(ST[s][1]); };
  const bulk = () => {
    const n = $table.find("tbody tr:not(.hide) .row-check:checked").length;
    $("#listBulkCount").text(n); $("#listBulk").toggleClass("show", n > 0);
    $table.find(".js-check-all").prop("checked", n > 0 && n === $table.find("tbody tr:not(.hide) .row-check").length);
  };
  $("#postTabs button").on("click", function () { $("#postTabs button").removeClass("active"); $(this).addClass("active"); tab = $(this).data("f"); apply(); });
  $("#listSearch").on("input", apply); $("#listCat").on("change", apply);
  $table.on("change", ".js-check-all", function () { $table.find("tbody tr:not(.hide) .row-check").prop("checked", this.checked); bulk(); })
        .on("change", ".row-check", bulk);
  $("#listBulk [data-bulk]").on("click", function () {
    const s = $(this).data("bulk"), $sel = $table.find("tbody tr:not(.hide) .row-check:checked").closest("tr");
    $sel.each(function () { setStatus($(this), s); }); $table.find(".row-check").prop("checked", false);
    apply(); toast(`${$sel.length} ${kind}(s) ${s === "trash" ? "moved to trash" : s === "published" ? "published" : "moved to drafts"}.`);
  });
  $table.on("click", ".js-trash", function () {
    const $tr = $(this).closest("tr");
    if ($tr.attr("data-status") === "trash") { $tr.remove(); toast(`${kind[0].toUpperCase() + kind.slice(1)} deleted forever.`); }
    else { setStatus($tr, "trash"); toast(`Moved to trash.`); }
    apply();
  }).on("click", ".js-duplicate", function () {
    const $tr = $(this).closest("tr"), $c = $tr.clone().removeClass("hide");
    $c.find(".p-title").text($tr.find(".p-title").text() + " (copy)"); $c.find(".row-check").prop("checked", false);
    $c.find(".js-feature").removeClass("on").find("i").attr("class", "fa-regular fa-star");
    setStatus($c, "draft"); $tr.after($c); apply(); toast("Duplicated as a draft.");
  }).on("click", ".js-feature", function () {
    const on = !$(this).hasClass("on");
    $table.find(".js-feature").removeClass("on").find("i").attr("class", "fa-regular fa-star");
    if (on) $(this).addClass("on").find("i").attr("class", "fa-solid fa-star");
    toast(on ? "Set as the featured case study." : "Featured case study removed.");
  }).on("change", ".js-home", function () { counts(); toast(this.checked ? "Shown on the home page." : "Removed from the home page."); });
  if ($table.find(".drag-h").length) window.makeSortable($table.find("tbody"), "tr", () => toast("Order updated."));
  apply();
});

/* =========================================================
   CONTENT EDITOR (#contentForm): posts · projects · pages
========================================================= */
$(function () {
  const $form = $("#contentForm");
  if (!$form.length) return;
  const toast = window.adminToast, esc = (s) => $("<span>").text(s ?? "").html();
  const kind = $form.data("kind"), mode = $form.data("mode");

  /* title + slug */
  const slugify = (s) => s.toLowerCase().replace(/&/g, " and ").replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
  let slugTouched = mode === "edit";
  $("#cSlug").on("input", function () { slugTouched = true; this.value = slugify(this.value); });
  $("#cTitle").on("input", function () { $(this).removeClass("is-invalid"); if (!slugTouched) $("#cSlug").val(slugify(this.value)); seo(); });

  /* markdown editor */
  const $ta = $form.find(".md-input"), ta = $ta[0];
  const mdToHtml = (md) => {
    const blocks = []; let s = md.replace(/```(\w*)\n([\s\S]*?)```/g, (m, l, code) => { blocks.push(`<pre><code>${esc(code.replace(/\n$/, ""))}</code></pre>`); return `\u0000${blocks.length - 1}\u0000`; });
    const inline = (t) => esc(t).replace(/!\[([^\]]*)\]\(([^)\s]+)\)/g, '<img src="$2" alt="$1">').replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>')
      .replace(/`([^`]+)`/g, "<code>$1</code>").replace(/\*\*([^*]+)\*\*/g, "<strong>$1</strong>").replace(/(^|[\s(])_([^_]+)_(?=[\s).,!?]|$)/g, "$1<em>$2</em>");
    return s.split(/\n{2,}/).map((b) => {
      b = b.trim(); if (!b) return "";
      if (/^\u0000\d+\u0000$/.test(b)) return blocks[+b.slice(1, -1)];
      if (/^### /.test(b)) return `<h3>${inline(b.slice(4))}</h3>`;
      if (/^## /.test(b)) return `<h2>${inline(b.slice(3))}</h2>`;
      if (/^> /.test(b)) return `<blockquote>${inline(b.replace(/^> ?/gm, ""))}</blockquote>`;
      if (/^(- |\* )/.test(b)) return `<ul>${b.split("\n").map((l) => `<li>${inline(l.replace(/^(- |\* )/, ""))}</li>`).join("")}</ul>`;
      if (/^\d+\. /.test(b)) return `<ol>${b.split("\n").map((l) => `<li>${inline(l.replace(/^\d+\. /, ""))}</li>`).join("")}</ol>`;
      return `<p>${inline(b).replace(/\n/g, "<br>")}</p>`;
    }).join("\n").replace(/\u0000(\d+)\u0000/g, (m, i) => blocks[+i]);
  };
  const stats = () => {
    if (!ta) return;
    const words = (ta.value.replace(/```[\s\S]*?```/g, " ").match(/[A-Za-z0-9ঀ-৿'’-]+/g) || []).length;
    $(".js-words").text(words.toLocaleString() + " words"); $(".js-read").text(Math.max(1, Math.round(words / 200)) + " min read");
  };
  const wrap = (before, after = before, ph = "text") => {
    const s = ta.selectionStart, e = ta.selectionEnd, sel = ta.value.slice(s, e) || ph;
    ta.setRangeText(before + sel + after, s, e, "end"); ta.focus(); $ta.trigger("input");
  };
  const linePrefix = (fn) => {
    let s = ta.selectionStart; const e = ta.selectionEnd;
    s = ta.value.lastIndexOf("\n", s - 1) + 1;
    const lines = ta.value.slice(s, e || s).split("\n");
    ta.setRangeText(lines.map(fn).join("\n"), s, Math.max(e, s), "end"); ta.focus(); $ta.trigger("input");
  };
  $form.on("click", ".editor-bar [data-md]", function () {
    switch ($(this).data("md")) {
      case "h2": return linePrefix((l) => "## " + l.replace(/^#+\s*/, ""));
      case "h3": return linePrefix((l) => "### " + l.replace(/^#+\s*/, ""));
      case "bold": return wrap("**");
      case "italic": return wrap("_");
      case "code": return wrap("`", "`", "code");
      case "ul": return linePrefix((l) => "- " + l);
      case "ol": return linePrefix((l, i) => i + 1 + ". " + l);
      case "quote": return linePrefix((l) => "> " + l);
      case "codeblock": return wrap("\n```php\n", "\n```\n", "// code");
      case "link": return wrap("[", "](https://)", "link text");
      case "image": return wrap("![", "](../assets/img/your-image.jpg)", "alt text");
    }
  });
  $form.on("click", ".ed-tabs button", function () {
    $(this).addClass("active").siblings().removeClass("active");
    const preview = $(this).data("ed") === "preview";
    $form.find(".md-preview").prop("hidden", !preview).html(preview ? mdToHtml(ta.value) || '<p class="text-muted-c">Nothing to preview yet.</p>' : "");
    $ta.prop("hidden", preview); $form.find(".editor-bar [data-md]").prop("disabled", preview);
  });
  $ta.on("keydown", function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "b") { e.preventDefault(); wrap("**"); }
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "i") { e.preventDefault(); wrap("_"); }
    if (e.key === "Tab") { e.preventDefault(); ta.setRangeText("    ", ta.selectionStart, ta.selectionEnd, "end"); }
  });

  /* autosave indicator (demo) */
  let t;
  const autosave = () => {
    $(".js-autosave").addClass("saving").html('<i class="fa-solid fa-rotate fa-spin me-1"></i>Saving…');
    clearTimeout(t);
    t = setTimeout(() => $(".js-autosave").removeClass("saving").html(`<i class="fa-regular fa-circle-check me-1"></i>Draft saved at ${new Date().toLocaleTimeString("en-GB", { hour: "2-digit", minute: "2-digit" })}`), 900);
    // Laravel: debounce + $.post("/admin/" + kind + "s/autosave", $form.serialize())
  };
  $ta.on("input", () => { stats(); autosave(); });

  /* SEO preview (falls back to title / excerpt) */
  const seo = () => {
    const t = $.trim($(".js-seo-t").val()) || $.trim($("#cTitle").val()) || "Page title";
    const d = $.trim($(".js-seo-d").val()) || $.trim($("#cExcerpt, #cShort").first().val()) || "Description";
    $(".js-serp-t").text(t); $(".js-serp-d").text(d);
    const slug = $("#cSlug").val();
    if (slug !== undefined) $(".js-serp-url").text("khayrul.dev › " + (kind === "post" ? "blog" : "projects") + " › " + (slug || "slug"));
  };
  $form.on("input", ".js-seo-t, .js-seo-d, #cExcerpt, #cShort, #cSlug", seo);

  /* status → schedule */
  const status = () => {
    const s = $("#cStatus").val();
    $(".js-schedule").prop("hidden", s !== "scheduled");
    $(".js-submit-label").text(s === "scheduled" ? "Schedule" : s === "draft" ? "Save" : mode === "edit" ? "Update" : "Publish");
  };
  $("#cStatus").on("change", status);
  if ($("#cPublishAt").length && !$("#cPublishAt").val()) { const d = new Date(Date.now() + 864e5); d.setHours(10, 0, 0, 0); $("#cPublishAt").val(new Date(d - d.getTimezoneOffset() * 6e4).toISOString().slice(0, 16)); }

  /* project gallery */
  const $gal = $("#galGrid");
  if ($gal.length) {
    const galUpd = () => { $gal.find(".gal-cover").remove(); $gal.find(".gal-item").first().append('<span class="gal-cover">COVER</span>'); $("#galCount").text($gal.find(".gal-item").length); };
    const addImg = (src, val) => {
      const $i = $(`<div class="gal-item" draggable="false"><img alt=""><span class="drag-h"><i class="fa-solid fa-grip-vertical"></i></span><button type="button" class="gal-del" aria-label="Remove"><i class="fa-solid fa-xmark"></i></button><input type="hidden" name="gallery[]"></div>`);
      $i.find("img").attr("src", src); $i.find("input").val(val); $i.insertBefore($gal.find(".gal-add")); galUpd();
    };
    $(".js-gal-pick").on("click", ".pick-img", function () {
      if ($gal.find(`input[value="${$(this).data("name")}"]`).length) return toast("That image is already in the gallery.");
      addImg($(this).data("src"), $(this).data("name")); toast("Image added to gallery.");
    });
    $gal.on("click", ".gal-del", function () { $(this).closest(".gal-item").remove(); galUpd(); });
    $("#galUpload").on("change", function () { [...this.files].forEach((f) => addImg(URL.createObjectURL(f), f.name)); this.value = ""; });
    window.makeSortable($gal, ".gal-item", () => { galUpd(); toast("Gallery order updated."); });
  }

  /* page section builder */
  const $secs = $("#secList");
  if ($secs.length) {
    const outline = () => {
      const on = $secs.children(".sec-card").filter(function () { return $(this).find(".js-sec-show").is(":checked"); });
      $("#secOn").text(on.length);
      $("#outline").html(on.map(function () { return `<li>${esc($(this).find(".sec-toggle-btn b").text())}</li>`; }).get().join(""));
    };
    $secs.on("click", ".sec-toggle-btn, .sec-chev", function () { $(this).closest(".sec-card").toggleClass("open"); })
      .on("change", ".js-sec-show", function () { $(this).closest(".sec-card").toggleClass("off", !this.checked); outline(); toast((this.checked ? "Showing " : "Hiding ") + $(this).closest(".sec-card").find(".sec-toggle-btn b").text() + " section."); });
    $(".js-expand-all").on("click", () => $secs.children().addClass("open"));
    $(".js-collapse-all").on("click", () => $secs.children().removeClass("open"));
    window.makeSortable($secs, ".sec-card", () => { outline(); toast("Section order updated."); });
    outline();
  }

  /* save */
  const save = (draft) => {
    const $t = $("#cTitle");
    if ($t.length && !$.trim($t.val())) { $t.addClass("is-invalid").trigger("focus"); window.scrollTo({ top: 0, behavior: "smooth" }); return toast("Please add a title first."); }
    if (draft) $("#cStatus").val("draft").trigger("change");
    const s = $("#cStatus").val();
    // Laravel: $.ajax({ url: form action, method: "POST", data: new FormData($form[0]), processData: false, contentType: false })
    const msg = kind === "page" ? "Page saved." : draft || s === "draft" ? "Saved as draft." : s === "scheduled" ? `Scheduled for ${new Date($("#cPublishAt").val()).toLocaleString("en-GB", { day: "2-digit", month: "short", hour: "2-digit", minute: "2-digit" })}.` : mode === "edit" ? "Changes published." : `${kind === "post" ? "Post" : "Project"} published!`;
    toast(msg);
    if (mode === "create" && !draft && s !== "draft") setTimeout(() => (window.location.href = $form.data("back")), 1100);
  };
  $form.on("submit", (e) => { e.preventDefault(); save(false); });
  $(".js-save-draft").on("click", () => save(true));
  $(".js-delete-content").on("click", function () { toast("Moved to trash."); setTimeout(() => (window.location.href = $(this).data("back")), 900); });

  stats(); seo(); status();
});

/* =========================================================
   PAGES LIST
========================================================= */
$(function () {
  const $list = $("#pageList");
  if (!$list.length) return;
  const toast = window.adminToast;
  let f = "all";
  const apply = () => {
    const q = $.trim($("#pageSearch").val()).toLowerCase();
    $list.children(".page-row").each(function () { $(this).toggleClass("hide", !((f === "all" || $(this).attr("data-status") === f) && (!q || $(this).text().toLowerCase().includes(q)))); });
  };
  $("#pageSearch").on("input", apply);
  $("#pageFilter button").on("click", function () { $("#pageFilter button").removeClass("active"); $(this).addClass("active"); f = $(this).data("f"); apply(); });
  $("#newPageForm").on("submit", function (e) {
    e.preventDefault();
    const title = $.trim(this.title.value); if (!title) { $(this.title).addClass("is-invalid"); return toast("Please enter a page title."); }
    const slug = title.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
    if ($list.find(".mono").filter(function () { return $(this).text() === "/" + slug; }).length) return toast("A page with that address already exists.");
    const $r = $list.children(".page-row").last().clone().attr("data-status", "draft").removeClass("hide");
    $r.find(".pr-name").text(title); $r.find(".mono.text-muted-c").first().text("/" + slug);
    $r.find(".badge-s").attr("class", "badge-s muted").text("Draft"); $r.find(".lab").remove();
    $r.find(".pr-sec").text(this.tpl.value === "text" ? "1 section · Text" : "0 sections · Landing page — add sections");
    $r.find(".pr-date").text("Edited just now");
    $list.append($r); this.reset(); bootstrap.Modal.getInstance(document.getElementById("newPageModal")).hide();
    toast(`"${title}" created as a draft.`); apply();
  }).on("input", ".is-invalid", function () { $(this).removeClass("is-invalid"); });
  $("#navForm").on("submit", (e) => { e.preventDefault(); toast("Header menu saved."); });
  $("#footerForm").on("submit", (e) => { e.preventDefault(); toast("Footer saved."); });
});
