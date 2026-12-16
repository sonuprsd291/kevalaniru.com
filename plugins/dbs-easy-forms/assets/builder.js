/* DBS Easy Forms: the form builder (admin). Plain JavaScript; the design is the same JSON the CRM stores. */
(function () {
  "use strict";
  var D = window.DBSEF || {}, root = document.getElementById("dbsef-builder");
  if (!root || !D.form) return;

  var form = JSON.parse(JSON.stringify(D.form));
  var design = form.design, fields = design.fields, set = design.settings;
  var selected = fields[0] ? fields[0].id : null, tab = "field", dirty = false, meta = D.meta;

  // ── tiny helpers ──
  function h(tag, attrs, kids) {
    var el = document.createElement(tag);
    Object.keys(attrs || {}).forEach(function (k) {
      var v = attrs[k];
      if (v === null || v === undefined || v === false) return;
      if (k === "class") el.className = v;
      else if (k === "text") el.textContent = v;
      else if (k.slice(0, 2) === "on") el.addEventListener(k.slice(2), v);
      else if (k === "checked" || k === "value" || k === "selected" || k === "disabled") el[k] = v;
      else el.setAttribute(k, v === true ? "" : v);
    });
    (kids || []).forEach(function (c) { if (c !== null && c !== undefined && c !== false) el.appendChild(typeof c === "string" ? document.createTextNode(c) : c); });
    return el;
  }
  function api(path, method, body) {
    return fetch(D.rest + path, { method: method || "GET", headers: { "X-WP-Nonce": D.nonce, "Content-Type": "application/json" }, body: body ? JSON.stringify(body) : undefined, credentials: "same-origin" })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.error || j.message || "Failed (" + r.status + ")"); return j; }); });
  }
  function uid() { var id; do { id = "f" + Math.random().toString(36).slice(2, 8); } while (fields.some(function (f) { return f.id === id; })); return id; }
  function find(id) { return fields.filter(function (f) { return f.id === id; })[0]; }
  function changed() { dirty = true; status(""); renderCanvas(); }
  var typeInfo = D.types || {};
  var INPUT = function (f) { return typeInfo[f.type] && typeInfo[f.type].input; };

  // ── frame ──
  var titleInput = h("input", { class: "dbsef-title", value: form.title, "aria-label": "Form name", oninput: function () { form.title = this.value; dirty = true; status(""); } });
  var statusEl = h("span", { class: "dbsef-save-status", role: "status" });
  var saveBtn = h("button", { class: "button button-primary", type: "button", text: "Save", onclick: save });
  var crmBtn = D.crmOn ? h("button", { class: "button", type: "button", text: form.crmId ? "Save to CRM" : "Save to CRM", title: "Keep this form in the CRM so other sites (and the CRM) can use it", onclick: pushCrm }) : null;
  var pullBtn = D.crmOn && form.crmId ? h("button", { class: "button", type: "button", text: "Update from CRM", title: "Replace this form with the CRM's latest version", onclick: pullCrm }) : null;
  var shortcode = h("code", { class: "dbsef-copy", title: "Click to copy", text: '[dbs_form id="' + form.id + '"]' });
  var top = h("div", { class: "dbsef-topbar" }, [
    h("a", { href: "admin.php?page=dbsef-forms", class: "dbsef-back-link", text: "← All forms" }),
    titleInput, shortcode, statusEl,
    h("a", { class: "button", href: D.preview, target: "_blank", rel: "noopener", text: "Preview", onclick: function (e) { if (dirty) { e.preventDefault(); save().then(function () { window.open(D.preview, "_blank"); }); } } }),
    pullBtn, crmBtn, saveBtn,
  ]);
  var palette = h("aside", { class: "dbsef-palette", "aria-label": "Add a field" });
  var canvas = h("main", { class: "dbsef-canvas", "aria-label": "Form fields" });
  var panel = h("aside", { class: "dbsef-panel" });
  root.innerHTML = "";
  root.appendChild(top);
  root.appendChild(h("div", { class: "dbsef-cols" }, [palette, canvas, panel]));

  function status(t, bad) { statusEl.textContent = t || (dirty ? "Unsaved changes" : ""); statusEl.className = "dbsef-save-status" + (bad ? " is-bad" : dirty && !t ? " is-dirty" : ""); }
  window.addEventListener("beforeunload", function (e) { if (dirty) { e.preventDefault(); e.returnValue = ""; } });
  document.addEventListener("keydown", function (e) { if ((e.ctrlKey || e.metaKey) && e.key === "s") { e.preventDefault(); save(); } });

  function save() {
    saveBtn.disabled = true; status("Saving…");
    return api("/forms/" + form.id, "POST", { title: form.title, design: design }).then(function (f) {
      form.crmId = f.crmId; form.crmVersion = f.crmVersion; dirty = false;
      // The server cleans the design (ids, sizes): use its copy so both agree
      design = f.design; fields = design.fields; set = design.settings; renderAll(); status("Saved");
    }).catch(function (e) { status(e.message, true); throw e; }).finally(function () { saveBtn.disabled = false; });
  }
  function pushCrm() {
    crmBtn.disabled = true;
    (dirty ? save() : Promise.resolve()).then(function () { status("Saving to CRM…"); return api("/forms/" + form.id + "/crm", "POST"); })
      .then(function (f) { form.crmId = f.crmId; form.crmVersion = f.crmVersion; status("Saved to the CRM (version " + f.crmVersion + ")"); if (!pullBtn) location.reload(); })
      .catch(function (e) { status(e.message, true); }).finally(function () { crmBtn.disabled = false; });
  }
  function pullCrm() {
    if (dirty && !confirm("Replace your unsaved changes with the CRM's version?")) return;
    status("Loading from CRM…");
    api("/forms/" + form.id + "/crm-pull", "POST").then(function (f) { form = f; design = f.design; fields = design.fields; set = design.settings; titleInput.value = f.title; dirty = false; selected = fields[0] && fields[0].id; status("Updated from the CRM"); renderAll(); })
      .catch(function (e) { status(e.message, true); });
  }
  shortcode.addEventListener("click", function () { navigator.clipboard && navigator.clipboard.writeText(shortcode.textContent).then(function () { status("Shortcode copied"); }); });

  // ── palette ──
  function addField(type, index) {
    var f = { id: uid(), type: type, label: typeInfo[type].label, required: false, width: "full", crm: "", conditions: null, key: "", placeholder: "", help: "", default: "" };
    if (typeInfo[type].options) f.options = [{ label: "Option 1", value: "Option 1" }, { label: "Option 2", value: "Option 2" }];
    if (type === "phone") { f.country = "91"; f.crm = "phone"; f.label = "Phone / WhatsApp"; }
    if (type === "email") f.crm = "email";
    if (type === "name") { f.crm = "name"; f.label = "Your name"; }
    if (type === "file") { f.accept = ".pdf,.jpg,.jpeg,.png,.doc,.docx"; f.maxsize = 5; f.multiple = false; }
    if (type === "rating") f.max = 5;
    if (type === "consent") { f.label = "Consent"; f.text = "I agree to be contacted about my enquiry."; f.required = true; f.crm = "none"; }
    if (type === "heading") { f.label = "Section title"; f.html = ""; f.crm = "none"; }
    if (type === "step") { f.label = "Step title"; f.crm = "none"; }
    if (type === "hidden") { f.label = "Hidden value"; f.default = "{page_url}"; }
    var at = typeof index === "number" ? index : selected ? fields.indexOf(find(selected)) + 1 : fields.length;
    fields.splice(at, 0, f); selected = f.id; tab = "field"; changed(); renderPanel();
    var card = canvas.querySelector('[data-id="' + f.id + '"]'); if (card) card.scrollIntoView({ block: "nearest", behavior: "smooth" });
  }
  function renderPalette() {
    palette.innerHTML = "";
    palette.appendChild(h("h2", { text: "Add a field" }));
    var grid = h("div", { class: "dbsef-palette-grid" });
    Object.keys(typeInfo).forEach(function (t) {
      grid.appendChild(h("button", { type: "button", class: "dbsef-pal-btn", draggable: "true", text: typeInfo[t].label, onclick: function () { addField(t); },
        ondragstart: function (e) { e.dataTransfer.setData("text/dbsef-new", t); e.dataTransfer.effectAllowed = "copy"; } }));
    });
    palette.appendChild(grid);
    palette.appendChild(h("p", { class: "description", text: "Click to add below the selected field, or drag into place. “New step” splits the form into pages." }));
  }

  // ── canvas: a live sketch of the form, drag to reorder ──
  var dragId = null;
  function preview(f) {
    if (f.type === "step") return h("div", { class: "dbsef-c-step" }, [h("span", { text: "New step" }), f.label ? " · " + f.label : ""]);
    if (f.type === "heading") return h("div", { class: "dbsef-c-heading" }, [h("strong", { text: f.label || "Heading" }), f.html ? h("div", { class: "description", text: f.html.replace(/<[^>]+>/g, "").slice(0, 120) }) : null]);
    var label = h("div", { class: "dbsef-c-label" }, [f.label || "(no label)", f.required ? h("span", { class: "dbsef-req", text: " *" }) : null]);
    var box;
    if (f.type === "hidden") box = h("div", { class: "dbsef-c-hidden", text: "Hidden: " + (f.default || "(empty)") });
    else if (f.type === "radio" || f.type === "checkbox") box = h("div", { class: "dbsef-c-opts" }, (f.options || []).slice(0, 6).map(function (o) { return h("span", {}, [h("i", { class: f.type === "radio" ? "r" : "c" }), o.label]); }));
    else if (f.type === "consent") box = h("div", { class: "dbsef-c-opts" }, [h("span", {}, [h("i", { class: "c" }), (f.text || f.label).replace(/<[^>]+>/g, "")])]);
    else if (f.type === "rating") box = h("div", { class: "dbsef-c-stars", text: new Array((f.max || 5) + 1).join("★") });
    else if (f.type === "textarea") box = h("div", { class: "dbsef-c-input dbsef-c-ta", text: f.placeholder || "" });
    else if (f.type === "select") box = h("div", { class: "dbsef-c-input", text: (f.placeholder || "Choose…") + "  ▾" });
    else if (f.type === "phone") box = h("div", { class: "dbsef-c-phone" }, [h("div", { class: "dbsef-c-input", text: "+" + (f.country || "91") }), h("div", { class: "dbsef-c-input", text: f.placeholder || "" })]);
    else if (f.type === "file") box = h("div", { class: "dbsef-c-input dbsef-c-file", text: "Choose file · up to " + (f.maxsize || 5) + " MB" });
    else box = h("div", { class: "dbsef-c-input", text: f.placeholder || "" });
    var tags = [];
    if (f.conditions) tags.push(h("span", { class: "dbsef-tag", text: f.conditions.action === "show" ? "Shown when…" : "Hidden when…" }));
    if (INPUT(f) && f.crm !== "none") tags.push(h("span", { class: "dbsef-tag dbsef-tag-crm", text: "CRM: " + crmLabel(f.crm) }));
    return h("div", {}, [label, box, tags.length ? h("div", { class: "dbsef-c-tags" }, tags) : null]);
  }
  function crmLabel(v) {
    if (v && v.indexOf("custom:") === 0) { var k = v.slice(7), cf = meta && meta.customFields.filter(function (c) { return c.key === k; })[0]; return cf ? cf.label : k; }
    return (D.targets || {})[v || ""] || "Extra detail";
  }
  function move(id, to) { var i = fields.indexOf(find(id)); if (i < 0 || to < 0 || to >= fields.length) return; var f = fields.splice(i, 1)[0]; fields.splice(to, 0, f); changed(); }
  function renderCanvas() {
    canvas.innerHTML = "";
    var wrap = h("div", { class: "dbsef-c-form" });
    if (!fields.length) wrap.appendChild(h("p", { class: "dbsef-empty", text: "No fields yet. Add one from the left." }));
    fields.forEach(function (f, i) {
      var card = h("div", { class: "dbsef-card-f dbsef-cw-" + (f.width || "full") + (f.id === selected ? " is-selected" : "") + (f.type === "step" ? " is-step" : ""), "data-id": f.id, tabindex: "0", draggable: "true",
        onclick: function () { selected = f.id; tab = "field"; renderCanvas(); renderPanel(); },
        onkeydown: function (e) { if (e.key === "Enter") { selected = f.id; tab = "field"; renderCanvas(); renderPanel(); } if (e.key === "Delete") del(f.id); },
        ondragstart: function (e) { dragId = f.id; e.dataTransfer.effectAllowed = "move"; e.dataTransfer.setData("text/dbsef-move", f.id); card.classList.add("is-dragging"); },
        ondragend: function () { card.classList.remove("is-dragging"); dragId = null; },
        ondragover: function (e) { e.preventDefault(); var r = card.getBoundingClientRect(); card.classList.toggle("drop-before", e.clientY < r.top + r.height / 2); card.classList.toggle("drop-after", e.clientY >= r.top + r.height / 2); },
        ondragleave: function () { card.classList.remove("drop-before", "drop-after"); },
        ondrop: function (e) {
          e.preventDefault(); var after = card.classList.contains("drop-after"); card.classList.remove("drop-before", "drop-after");
          var t = e.dataTransfer.getData("text/dbsef-new");
          if (t) { addField(t, fields.indexOf(f) + (after ? 1 : 0)); return; }
          var from = e.dataTransfer.getData("text/dbsef-move") || dragId; if (!from || from === f.id) return;
          var fi = fields.indexOf(find(from)), ti = fields.indexOf(f) + (after ? 1 : 0); if (fi < ti) ti--; move(from, ti);
        },
      }, [
        h("div", { class: "dbsef-card-tools" }, [
          h("span", { class: "dbsef-type", text: (typeInfo[f.type] || {}).label || f.type }),
          h("button", { type: "button", class: "dbsef-icon", title: "Move up", "aria-label": "Move up", text: "↑", onclick: function (e) { e.stopPropagation(); move(f.id, i - 1); } }),
          h("button", { type: "button", class: "dbsef-icon", title: "Move down", "aria-label": "Move down", text: "↓", onclick: function (e) { e.stopPropagation(); move(f.id, i + 1); } }),
          h("button", { type: "button", class: "dbsef-icon", title: "Duplicate", "aria-label": "Duplicate", text: "⧉", onclick: function (e) { e.stopPropagation(); var c = JSON.parse(JSON.stringify(f)); c.id = uid(); c.key = ""; fields.splice(i + 1, 0, c); selected = c.id; changed(); renderPanel(); } }),
          h("button", { type: "button", class: "dbsef-icon is-del", title: "Delete", "aria-label": "Delete", text: "✕", onclick: function (e) { e.stopPropagation(); del(f.id); } }),
        ]),
        preview(f),
      ]);
      wrap.appendChild(card);
    });
    // drop at the end
    wrap.appendChild(h("div", { class: "dbsef-drop-end", text: "Drop here to add at the end", ondragover: function (e) { e.preventDefault(); this.classList.add("is-over"); }, ondragleave: function () { this.classList.remove("is-over"); },
      ondrop: function (e) { e.preventDefault(); this.classList.remove("is-over"); var t = e.dataTransfer.getData("text/dbsef-new"); if (t) { addField(t, fields.length); return; } var from = e.dataTransfer.getData("text/dbsef-move"); if (from) move(from, fields.length - 1); } }));
    wrap.appendChild(h("div", { class: "dbsef-c-submit" }, [h("span", { class: "dbsef-c-btn", text: set.submitText || "Send", style: set.accent ? "background:" + set.accent : null })]));
    canvas.appendChild(wrap);
  }
  function del(id) {
    var f = find(id); if (!f) return;
    var users = fields.filter(function (x) { return x.conditions && x.conditions.rules.some(function (r) { return r.field === id; }); });
    if (users.length && !confirm("Other fields show or hide depending on “" + f.label + "”. Delete it and remove those rules?")) return;
    users.forEach(function (x) { x.conditions.rules = x.conditions.rules.filter(function (r) { return r.field !== id; }); if (!x.conditions.rules.length) x.conditions = null; });
    var i = fields.indexOf(f); fields.splice(i, 1); selected = fields[Math.min(i, fields.length - 1)] ? fields[Math.min(i, fields.length - 1)].id : null; changed(); renderPanel();
  }

  // ── right panel ──
  function row(label, control, help) { return h("div", { class: "dbsef-row" }, [h("label", {}, [h("span", { class: "dbsef-row-label", text: label }), control]), help ? h("p", { class: "description", text: help }) : null]); }
  function text(obj, key, attrs, onChange) { return h("input", Object.assign({ type: "text", value: obj[key] == null ? "" : String(obj[key]), oninput: function () { obj[key] = this.type === "number" ? (this.value === "" ? "" : +this.value) : this.value; changed(); if (onChange) onChange(); } }, attrs || {})); }
  function area(obj, key, rows) { return h("textarea", { rows: rows || 3, value: obj[key] || "", oninput: function () { obj[key] = this.value; changed(); } }); }
  function check(obj, key, label) { return h("label", { class: "dbsef-check" }, [h("input", { type: "checkbox", checked: !!obj[key], onchange: function () { obj[key] = this.checked; changed(); } }), " " + label]); }
  function select(obj, key, options, onChange) {
    var s = h("select", { onchange: function () { obj[key] = this.value; changed(); if (onChange) onChange(); } });
    options.forEach(function (o) { s.appendChild(h("option", { value: o[0], text: o[1], selected: String(obj[key] == null ? "" : obj[key]) === String(o[0]) })); });
    return s;
  }
  function tabs() {
    return h("div", { class: "dbsef-tabs", role: "tablist" }, [["field", "Field"], ["settings", "Form"], ["crm", "CRM"]].map(function (t) {
      return h("button", { type: "button", role: "tab", "aria-selected": String(tab === t[0]), class: tab === t[0] ? "is-on" : "", text: t[1], onclick: function () { tab = t[0]; renderPanel(); } });
    }));
  }
  function crmOptions() {
    var o = Object.keys(D.targets || {}).map(function (k) { return [k, D.targets[k]]; });
    (meta && meta.customFields || []).forEach(function (c) { o.splice(o.length - 1, 0, ["custom:" + c.key, "CRM field: " + c.label]); });
    return o;
  }
  function optionsEditor(f) {
    var ta = h("textarea", { rows: 5, value: (f.options || []).map(function (o) { return o.label === o.value ? o.label : o.label + " | " + o.value; }).join("\n"),
      oninput: function () { f.options = this.value.split("\n").map(function (l) { var p = l.split("|"); var label = p[0].trim(); return label ? { label: label, value: (p[1] || label).trim() } : null; }).filter(Boolean); changed(); } });
    var fill = null;
    if (f.crm && f.crm.indexOf("custom:") === 0 && meta) {
      var cf = meta.customFields.filter(function (c) { return "custom:" + c.key === f.crm; })[0];
      if (cf && cf.options && cf.options.length) fill = h("button", { type: "button", class: "button button-small", text: "Use the CRM field’s choices", onclick: function () { f.options = cf.options.map(function (o) { return { label: o, value: o }; }); changed(); renderPanel(); } });
    }
    return h("div", {}, [row("Choices (one per line, “Label | value” if they differ)", ta), fill]);
  }
  function conditionsEditor(f) {
    var others = fields.filter(function (x) { return x.id !== f.id && INPUT(x) && x.type !== "file" && x.type !== "hidden"; });
    var box = h("div", { class: "dbsef-cond" });
    var on = h("label", { class: "dbsef-check" }, [h("input", { type: "checkbox", checked: !!f.conditions, disabled: !others.length, onchange: function () {
      f.conditions = this.checked ? { action: "show", match: "all", rules: [{ field: others[0].id, op: "is", value: "" }] } : null; changed(); renderPanel();
    } }), " Show or hide this field based on other answers"]);
    box.appendChild(on);
    if (!others.length) box.appendChild(h("p", { class: "description", text: "Add another field first." }));
    if (!f.conditions) return box;
    var c = f.conditions;
    box.appendChild(h("div", { class: "dbsef-cond-head" }, [select(c, "action", [["show", "Show"], ["hide", "Hide"]]), " this field when ", select(c, "match", [["all", "all"], ["any", "any"]]), " of these are true:"]));
    c.rules.forEach(function (r, i) {
      var other = find(r.field);
      var valueCtl;
      if (other && other.options && other.options.length && ["is", "is_not"].indexOf(r.op) >= 0) valueCtl = select(r, "value", [["", "—"]].concat(other.options.map(function (o) { return [o.value, o.label]; })));
      else if (["empty", "not_empty"].indexOf(r.op) >= 0) valueCtl = null;
      else valueCtl = text(r, "value", { placeholder: "value" });
      box.appendChild(h("div", { class: "dbsef-rule" }, [
        select(r, "field", others.map(function (o) { return [o.id, o.label || o.id]; }), function () { renderPanel(); }),
        select(r, "op", [["is", "is"], ["is_not", "is not"], ["contains", "contains"], ["not_contains", "doesn’t contain"], ["empty", "is empty"], ["not_empty", "is filled in"], ["gt", "is more than"], ["lt", "is less than"]], function () { renderPanel(); }),
        valueCtl,
        h("button", { type: "button", class: "dbsef-icon is-del", "aria-label": "Remove rule", text: "✕", onclick: function () { c.rules.splice(i, 1); if (!c.rules.length) f.conditions = null; changed(); renderPanel(); } }),
      ]));
    });
    box.appendChild(h("button", { type: "button", class: "button button-small", text: "+ Add rule", onclick: function () { c.rules.push({ field: others[0].id, op: "is", value: "" }); changed(); renderPanel(); } }));
    return box;
  }
  function fieldPanel() {
    var f = find(selected);
    if (!f) return h("p", { class: "description", text: "Select a field to edit it." });
    var t = f.type, items = [h("h3", { text: (typeInfo[t] || {}).label || t })];
    if (t === "step") {
      items.push(row("Step title (optional)", text(f, "label")));
      items.push(h("p", { class: "description", text: "Fields below this start a new page. Visitors see Next and Back buttons and a progress bar." }));
      return h("div", {}, items);
    }
    items.push(row(t === "heading" ? "Heading" : "Label", text(f, "label")));
    if (t === "heading") { items.push(row("Text (optional)", area(f, "html", 4))); items.push(conditionsEditor(f)); return h("div", {}, items); }
    if (t === "hidden") {
      items.push(row("Value", text(f, "default"), "Fixed text, or {page_url}, {page_title}, {referrer}, {query:name} (from the page address), {user_email}, {date}."));
    } else {
      if (["text", "name", "email", "phone", "textarea", "number", "url", "select", "date", "time"].indexOf(t) >= 0) items.push(row("Placeholder", text(f, "placeholder")));
      items.push(row("Help text", text(f, "help")));
      items.push(h("div", { class: "dbsef-row-inline" }, [check(f, "required", "Required"), row("Width", select(f, "width", [["full", "Full"], ["half", "Half"], ["third", "Third"]]))]));
    }
    if (typeInfo[t] && typeInfo[t].options) items.push(optionsEditor(f));
    if (t === "phone") items.push(row("Default country code", select(f, "country", Object.keys(D.countries || {}).map(function (k) { return [k, D.countries[k]]; }))));
    if (t === "number") items.push(h("div", { class: "dbsef-row-inline" }, [row("Min", text(f, "min", { type: "number" })), row("Max", text(f, "max", { type: "number" })), row("Step", text(f, "step", { type: "number" }))]));
    if (t === "text" || t === "textarea") items.push(row("Max characters (0 = no limit)", text(f, "maxlength", { type: "number", min: "0" })));
    if (t === "file") {
      items.push(row("Allowed types", text(f, "accept"), "For example .pdf,.jpg,.png"));
      items.push(h("div", { class: "dbsef-row-inline" }, [row("Max size (MB)", text(f, "maxsize", { type: "number", min: "1", max: "50" })), check(f, "multiple", "Several files")]));
    }
    if (t === "rating") items.push(row("Stars", text(f, "max", { type: "number", min: "3", max: "10" })));
    if (t === "consent") items.push(row("Text next to the tick (links allowed)", area(f, "text", 3)));
    if (t !== "hidden" && !(typeInfo[t] && typeInfo[t].options) && t !== "consent" && t !== "rating" && t !== "file") items.push(row("Default value", text(f, "default")));
    if (INPUT(f)) {
      items.push(row("Send to CRM as", select(f, "crm", crmOptions(), function () { renderPanel(); }), meta ? null : "Connect the CRM in Settings to map to its own custom fields."));
      items.push(h("details", { class: "dbsef-adv" }, [h("summary", { text: "Advanced" }), row("Field key (for developers)", text(f, "key", { placeholder: f.id }), "Name the answer is sent under. Letters, numbers and _ only.")]));
    }
    items.push(conditionsEditor(f));
    return h("div", {}, items);
  }
  function settingsPanel() {
    var notify = set.notify, spam = set.spam;
    return h("div", {}, [
      h("h3", { text: "Buttons and messages" }),
      row("Send button", text(set, "submitText")),
      h("div", { class: "dbsef-row-inline" }, [row("Next button", text(set, "nextText")), row("Back button", text(set, "backText"))]),
      row("After sending, show", area(set, "successMessage", 3)),
      row("…or go to this page instead", text(set, "redirectUrl", { type: "url", placeholder: "https://…/thank-you" }), "A thank-you page is best for tracking ad conversions."),
      check(set, "progress", "Show a progress bar on forms with steps"),
      h("h3", { text: "Look" }),
      row("Style", select(set, "style", [["modern", "Modern (clean, rounded)"], ["theme", "Your theme’s own fields and buttons"]])),
      row("Button colour", h("input", { type: "color", value: set.accent || "#2563eb", oninput: function () { set.accent = this.value; changed(); } })),
      h("h3", { text: "Email alert" }),
      check(notify, "enabled", "Email each new entry"),
      row("To (blank = the default in Settings)", text(notify, "to", { placeholder: "sales@yourcompany.com" })),
      row("Subject (optional)", text(notify, "subject")),
      h("h3", { text: "Spam protection" }),
      check(spam, "honeypot", "Hidden trap field (recommended)"),
      row("Ignore forms filled in faster than (seconds)", text(spam, "minSeconds", { type: "number", min: "0", max: "60" })),
      row("Robot check", select(spam, "captcha", [["none", "None"], ["turnstile", "Cloudflare Turnstile" + (D.captcha && D.captcha.turnstile ? "" : " (add keys in Settings)")], ["recaptcha", "Google reCAPTCHA v3" + (D.captcha && D.captcha.recaptcha ? "" : " (add keys in Settings)")]])),
      h("h3", { text: "Entries" }),
      check(set, "saveEntries", "Keep entries in WordPress (Forms → Entries)"),
    ]);
  }
  function crmPanel() {
    var c = set.crm;
    var items = [h("h3", { text: "Send to the CRM" })];
    if (!D.crmOn) items.push(h("p", { class: "notice notice-warning inline dbsef-note", text: "Connect the CRM in Forms → Settings first." }));
    items.push(check(c, "enabled", "Create a lead in the CRM for each entry"));
    items.push(row("Form name in the CRM", text(c, "formName", { placeholder: form.title }), "Shown on the lead as where it came from."));
    items.push(row("Tags", text(c, "tags", { placeholder: "Website, Enquiry" }), "Separate with commas."));
    var stages = (meta && meta.stages || []).map(function (s) { return [s.id, s.name]; });
    items.push(row("Start in stage", stages.length ? select(c, "stage", [["", "Default (first stage)"]].concat(stages)) : text(c, "stage", { placeholder: "Stage name" })));
    var team = (meta && meta.team || []).map(function (u) { return [u.id, u.name]; });
    items.push(row("Give the lead to", team.length ? select(c, "assignTo", [["", "The CRM’s assignment rules"]].concat(team)) : text(c, "assignTo", { placeholder: "Teammate email" })));
    items.push(h("p", { class: "description", text: "Ad tracking (UTM tags, Google and Meta click ids, landing page, referrer) is sent with every entry automatically." }));
    if (D.crmOn) items.push(h("button", { type: "button", class: "button", text: meta ? "Reload CRM fields, stages and team" : "Load CRM fields, stages and team", onclick: function () {
      var b = this; b.disabled = true; api("/crm/meta?refresh=1").then(function (m) { meta = m; renderPanel(); renderCanvas(); status("CRM fields loaded"); }).catch(function (e) { status(e.message, true); }).finally(function () { b.disabled = false; });
    } }));
    if (form.crmId) items.push(h("p", { class: "description", text: "This form is saved in the CRM (version " + form.crmVersion + "). Use “Save to CRM” after changes so other sites get them." }));
    return h("div", {}, items);
  }
  function renderPanel() {
    panel.innerHTML = "";
    panel.appendChild(tabs());
    panel.appendChild(h("div", { class: "dbsef-panel-body" }, [tab === "field" ? fieldPanel() : tab === "settings" ? settingsPanel() : crmPanel()]));
  }
  function renderAll() { renderPalette(); renderCanvas(); renderPanel(); status(""); }
  renderAll();
})();
