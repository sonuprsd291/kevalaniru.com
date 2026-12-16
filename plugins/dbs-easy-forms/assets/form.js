/* DBS Easy Forms: steps, show/hide rules, checks, ad tracking and sending. No libraries. */
(function () {
  "use strict";

  // ── Ad and visit tracking: kept for 90 days from the first visit with a form, updated by later ad clicks ──
  var TRACK = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term", "utm_id", "utm_adgroup", "utm_ad", "adgroup_id", "ad_id", "placement", "network", "device", "matchtype",
    "gclid", "gbraid", "wbraid", "fbclid", "ttclid", "msclkid"];
  var STORE = "dbsef_track";
  function readStore() {
    try { var v = JSON.parse(localStorage.getItem(STORE) || "null"); if (v && v.exp > Date.now()) return v; } catch (e) { /* private mode */ }
    return null;
  }
  function cookie(n) { var m = document.cookie.match(new RegExp("(?:^|; )" + n + "=([^;]*)")); return m ? decodeURIComponent(m[1]) : ""; }
  function track() {
    var params = new URLSearchParams(location.search), now = {}, any = false;
    TRACK.forEach(function (k) { var v = params.get(k); if (v) { now[k] = v.slice(0, 500); any = true; } });
    var s = readStore();
    if (!s) s = { exp: Date.now() + 90 * 864e5, first: null, last: {}, landing: location.href, referrer: document.referrer || "" };
    if (any) { if (!s.first) s.first = Object.assign({ landing_page: location.href, at: new Date().toISOString() }, now); s.last = now; s.landing = location.href; }
    try { localStorage.setItem(STORE, JSON.stringify(s)); } catch (e) { /* private mode */ }
    var out = Object.assign({}, s.last || {});
    out.landing_page = s.landing || location.href;
    out.referrer = s.referrer || document.referrer || "";
    out.page_url = location.href;
    if (cookie("_fbp")) out.fbp = cookie("_fbp");
    if (cookie("_fbc")) out.fbc = cookie("_fbc");
    if (s.first) out.first_touch = JSON.stringify(s.first);
    return out;
  }
  var tracking = track();

  function dynamic(v) {
    return String(v || "").replace(/\{page_url\}/g, location.href).replace(/\{page_title\}/g, document.title).replace(/\{referrer\}/g, document.referrer || "")
      .replace(/\{query:([\w-]+)\}/g, function (_, k) { return new URLSearchParams(location.search).get(k) || tracking[k] || ""; });
  }

  // ── Captcha scripts, loaded once ──
  var loading = {};
  function loadScript(src, cb) {
    if (loading[src]) { loading[src].push(cb); return; }
    loading[src] = [cb];
    var s = document.createElement("script"); s.src = src; s.async = true; s.defer = true;
    s.onload = function () { loading[src].forEach(function (f) { f(); }); loading[src] = { push: function (f) { f(); } }; };
    document.head.appendChild(s);
  }

  function setup(form) {
    var cfg;
    try { cfg = JSON.parse(form.getAttribute("data-config")); } catch (e) { return; }
    var root = form.closest(".dbsef"), started = Date.now(), step = 0, busy = false, widget = null;
    var steps = [].slice.call(form.querySelectorAll(".dbsef-step"));
    var byId = {}; cfg.fields.forEach(function (f) { byId[f.id] = f; });
    var msg = form.querySelector(".dbsef-message");
    var btnNext = form.querySelector(".dbsef-next"), btnBack = form.querySelector(".dbsef-back"), btnSubmit = form.querySelector(".dbsef-submit");

    function wrap(id) { return form.querySelector('[data-field="' + id + '"]'); }
    function inputs(id) { var w = wrap(id); return w ? [].slice.call(w.matches("input") ? [w] : w.querySelectorAll("input,select,textarea")) : []; }
    function value(f) {
      var els = inputs(f.id).filter(function (e) { return !/__cc$/.test(e.name); });
      if (f.type === "checkbox") return els.filter(function (e) { return e.checked; }).map(function (e) { return e.value; }).join(", ");
      if (f.type === "radio" || f.type === "rating") { var c = els.filter(function (e) { return e.checked; })[0]; return c ? c.value : ""; }
      if (f.type === "consent") return els[0] && els[0].checked ? "yes" : "";
      if (f.type === "file") return els[0] && els[0].files && els[0].files.length ? els[0].files[0].name : "";
      return els[0] ? String(els[0].value || "") : "";
    }

    // Hidden values that come from the page
    cfg.fields.forEach(function (f) { if (f.type === "hidden") { var el = inputs(f.id)[0]; if (el) el.value = dynamic(el.getAttribute("data-dynamic") || el.value); } });

    // ── Show/hide rules (the server checks the same rules) ──
    function test(val, op, want) {
      var v = String(val).toLowerCase().trim(), w = String(want || "").toLowerCase().trim(), list = v.split(",").map(function (x) { return x.trim(); });
      switch (op) {
        case "is": return list.indexOf(w) >= 0 || v === w;
        case "is_not": return !(list.indexOf(w) >= 0 || v === w);
        case "contains": return w !== "" && v.indexOf(w) >= 0;
        case "not_contains": return w === "" || v.indexOf(w) < 0;
        case "empty": return v === "";
        case "not_empty": return v !== "";
        case "gt": return v !== "" && parseFloat(v) > parseFloat(w);
        case "lt": return v !== "" && parseFloat(v) < parseFloat(w);
      }
      return false;
    }
    function visible(f, depth) {
      var c = f.conditions; if (!c || (depth || 0) > 10) return true;
      var hits = c.rules.map(function (r) { var o = byId[r.field]; return o ? test(visible(o, (depth || 0) + 1) ? value(o) : "", r.op, r.value) : false; });
      var ok = c.match === "any" ? hits.indexOf(true) >= 0 : hits.indexOf(false) < 0;
      return c.action === "show" ? ok : !ok;
    }
    function applyRules() {
      cfg.fields.forEach(function (f) {
        if (!f.conditions) return;
        var w = wrap(f.id), show = visible(f);
        if (!w) return;
        if (w.hidden === !show) return;
        w.hidden = !show;
        inputs(f.id).forEach(function (e) { e.disabled = !show; });
        if (show) { w.classList.add("dbsef-appear"); setTimeout(function () { w.classList.remove("dbsef-appear"); }, 300); }
      });
    }
    form.addEventListener("input", applyRules);
    form.addEventListener("change", applyRules);
    applyRules();

    // ── Checks ──
    function check(f) {
      var w = wrap(f.id); if (!w || w.hidden || f.type === "hidden") return "";
      var v = value(f), t = cfg.text;
      if (!v) return f.required ? t.required : "";
      if (f.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return t.email;
      if (f.type === "phone") {
        var cc = (form.querySelector('[name="' + f.name + '__cc"]') || {}).value || f.country, d = v.replace(/\D/g, "").replace(/^0+/, "");
        if (cc === "91" ? !/^[6-9]\d{9}$/.test(d) : (d.length + cc.length < 8 || d.length + cc.length > 15)) return t.phone;
      }
      if (f.type === "url" && !/^(https?:\/\/)?[^\s.]+\.[^\s]{2,}$/i.test(v)) return t.url;
      if (f.type === "number") { var el = inputs(f.id)[0], n = parseFloat(v); if (isNaN(n) || (el.min !== "" && n < +el.min) || (el.max !== "" && n > +el.max)) return t.number; }
      if (f.type === "file" && f.maxsize) { var fl = inputs(f.id)[0].files; for (var i = 0; i < fl.length; i++) if (fl[i].size > f.maxsize * 1048576) return t.file; }
      return "";
    }
    function showError(id, text) {
      var w = wrap(id); if (!w) return;
      var e = w.querySelector(".dbsef-error");
      w.classList.toggle("dbsef-invalid", !!text);
      inputs(id).forEach(function (x) { if (text) x.setAttribute("aria-invalid", "true"); else x.removeAttribute("aria-invalid"); });
      if (e) { e.textContent = text || ""; e.hidden = !text; }
    }
    function validate(stepIndex) {
      var first = null;
      cfg.fields.forEach(function (f) {
        var w = wrap(f.id); if (!w) return;
        if (stepIndex !== undefined) { var s = w.closest(".dbsef-step"); if (!s || +s.getAttribute("data-step") !== stepIndex) return; }
        var err = check(f); showError(f.id, err);
        if (err && !first) first = f.id;
      });
      return first;
    }
    // Fixing a highlighted answer clears its message as you go (and the summary once nothing is left)
    function recheck(e) {
      var w = e.target.closest && e.target.closest("[data-field]");
      if (w && w.classList.contains("dbsef-invalid") && byId[w.getAttribute("data-field")]) showError(w.getAttribute("data-field"), check(byId[w.getAttribute("data-field")]));
      if (!form.querySelector(".dbsef-invalid") && !msg.hidden && /dbsef-bad/.test(msg.className)) msg.hidden = true;
    }
    form.addEventListener("change", recheck);
    form.addEventListener("input", recheck);
    function focusField(id) { var el = inputs(id).filter(function (x) { return !x.disabled && x.type !== "hidden"; })[0]; if (el) { el.focus({ preventScroll: true }); wrap(id).scrollIntoView({ behavior: "smooth", block: "center" }); } }

    // ── Steps ──
    function go(i) {
      step = Math.max(0, Math.min(steps.length - 1, i));
      steps.forEach(function (s, k) { s.hidden = k !== step; if (k === step) { s.classList.remove("dbsef-step-in"); void s.offsetWidth; s.classList.add("dbsef-step-in"); } });
      if (btnBack) btnBack.hidden = step === 0;
      if (btnNext) btnNext.hidden = step >= steps.length - 1;
      if (btnSubmit) btnSubmit.hidden = step < steps.length - 1;
      var bar = form.querySelector(".dbsef-progress-bar span"), txt = form.querySelector(".dbsef-progress-text b");
      if (bar) bar.style.width = Math.round(((step + 1) / steps.length) * 100) + "%";
      if (txt) txt.textContent = String(step + 1);
      var top = root.getBoundingClientRect().top; if (top < 0) root.scrollIntoView({ behavior: "smooth", block: "start" });
    }
    if (btnNext) btnNext.addEventListener("click", function () { var bad = validate(step); if (bad) { focusField(bad); return; } go(step + 1); var f = steps[step].querySelector("input:not([type=hidden]),select,textarea"); if (f) f.focus({ preventScroll: true }); });
    if (btnBack) btnBack.addEventListener("click", function () { go(step - 1); });
    // Enter in a field moves to the next step instead of sending early
    form.addEventListener("keydown", function (e) { if (e.key === "Enter" && e.target.tagName === "INPUT" && step < steps.length - 1) { e.preventDefault(); btnNext.click(); } });

    // ── Captcha ──
    if (cfg.captcha === "turnstile") {
      loadScript("https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit", function () {
        widget = window.turnstile.render(form.querySelector(".dbsef-captcha"), { sitekey: cfg.sitekey, size: "flexible" });
      });
    } else if (cfg.captcha === "recaptcha") {
      loadScript("https://www.google.com/recaptcha/api.js?render=" + encodeURIComponent(cfg.sitekey), function () {});
    }
    function captchaToken() {
      return new Promise(function (resolve) {
        if (cfg.captcha === "turnstile" && window.turnstile) return resolve(window.turnstile.getResponse(widget) || "");
        if (cfg.captcha === "recaptcha" && window.grecaptcha) return window.grecaptcha.ready(function () { window.grecaptcha.execute(cfg.sitekey, { action: "submit" }).then(resolve, function () { resolve(""); }); });
        resolve("");
      });
    }

    function say(text, ok) { msg.textContent = text; msg.hidden = !text; msg.className = "dbsef-message" + (ok ? " dbsef-ok" : " dbsef-bad"); }

    // ── Send ──
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (busy) return;
      say("");
      var bad = validate();
      if (bad) { var s = wrap(bad).closest(".dbsef-step"); if (s) go(+s.getAttribute("data-step")); focusField(bad); say(cfg.text.fix, false); return; }
      busy = true; form.classList.add("dbsef-busy");
      var label = btnSubmit.textContent; btnSubmit.textContent = cfg.text.sending; btnSubmit.disabled = true;
      captchaToken().then(function (token) {
        var fd = new FormData(form);
        fd.append("_dbsef_t", String((Date.now() - started) / 1000));
        fd.append("_dbsef_track", JSON.stringify(tracking));
        if (token) fd.append("_dbsef_captcha", token);
        return fetch(cfg.endpoint, { method: "POST", body: fd, credentials: "same-origin" }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, j: j }; }); });
      }).then(function (res) {
        var j = res.j || {};
        if (j.ok) {
          try { (window.dataLayer = window.dataLayer || []).push({ event: "dbsef_submit", form_id: cfg.id }); } catch (x) { /* no tag manager */ }
          root.dispatchEvent(new CustomEvent("dbsef:submitted", { bubbles: true, detail: { formId: cfg.id } }));
          if (j.redirect) { location.href = j.redirect; return; }
          var ok = root.querySelector(".dbsef-success");
          form.hidden = true; ok.hidden = false; ok.classList.add("dbsef-step-in"); ok.focus({ preventScroll: true });
          ok.scrollIntoView({ behavior: "smooth", block: "center" });
          return;
        }
        if (j.errors) { var firstErr = null; Object.keys(j.errors).forEach(function (id) { showError(id, j.errors[id]); if (!firstErr) firstErr = id; }); if (firstErr) { var st = wrap(firstErr) && wrap(firstErr).closest(".dbsef-step"); if (st) go(+st.getAttribute("data-step")); focusField(firstErr); } }
        say(j.message || cfg.text.failed, false);
        if (cfg.captcha === "turnstile" && window.turnstile && widget !== null) window.turnstile.reset(widget);
      }).catch(function () { say(cfg.text.failed, false); })
        .then(function () { busy = false; form.classList.remove("dbsef-busy"); btnSubmit.textContent = label; btnSubmit.disabled = false; });
    });
  }

  function boot() { [].forEach.call(document.querySelectorAll("form.dbsef-form:not([data-ready])"), function (f) { f.setAttribute("data-ready", "1"); setup(f); }); }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot); else boot();
  // Forms added later (popups, Elementor editor, tabs)
  var queued = false;
  if (window.MutationObserver) new MutationObserver(function () { if (queued) return; queued = true; requestAnimationFrame(function () { queued = false; boot(); }); }).observe(document.documentElement, { childList: true, subtree: true });
  window.DBSEasyForms = { init: boot };
})();
