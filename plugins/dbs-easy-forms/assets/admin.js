/* DBS Easy Forms admin: settings test, loading forms from the CRM, copy shortcode, confirm deletes. */
(function () {
  "use strict";
  var D = window.DBSEF || {};
  function api(path, method, body) {
    return fetch(D.rest + path, { method: method || "GET", headers: { "X-WP-Nonce": D.nonce, "Content-Type": "application/json" }, body: body ? JSON.stringify(body) : undefined, credentials: "same-origin" })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.error || j.message || "Failed (" + r.status + ")"); return j; }); });
  }
  document.addEventListener("click", function (e) {
    var c = e.target.closest(".dbsef-copy");
    if (c && !document.getElementById("dbsef-builder")) {
      navigator.clipboard && navigator.clipboard.writeText(c.textContent).then(function () { var t = c.textContent; c.textContent = "Copied"; setTimeout(function () { c.textContent = t; }, 1200); });
    }
    var k = e.target.closest(".dbsef-confirm");
    if (k && !confirm(k.getAttribute("data-confirm"))) e.preventDefault();
  });

  // Settings: test the connection (saves first if the boxes changed? no: tests what's saved)
  var test = document.getElementById("dbsef-test"), out = document.getElementById("dbsef-test-result");
  if (test) test.addEventListener("click", function () {
    test.disabled = true; out.textContent = "Checking… (save first if you just changed the address or key)"; out.className = "dbsef-status";
    api("/crm/meta?refresh=1").then(function (m) {
      out.textContent = "Connected to " + m.brand + " · " + m.customFields.length + " custom fields · " + m.stages.length + " stages · " + m.team.length + " teammates";
      out.className = "dbsef-status is-ok";
    }).catch(function (err) { out.textContent = err.message; out.className = "dbsef-status is-bad"; }).finally(function () { test.disabled = false; });
  });

  // Forms list: load a form saved in the CRM
  var open = document.getElementById("dbsef-import-open"), box = document.getElementById("dbsef-import"), list = document.getElementById("dbsef-import-list");
  if (open) open.addEventListener("click", function () {
    box.hidden = !box.hidden; if (box.hidden) return;
    list.textContent = "Loading…";
    api("/crm/forms").then(function (forms) {
      list.innerHTML = "";
      if (!forms.length) { list.textContent = "No forms are saved in the CRM yet. Open a form here and click “Save to CRM”."; return; }
      var ul = document.createElement("ul"); ul.className = "dbsef-import-list";
      forms.forEach(function (f) {
        var li = document.createElement("li"), b = document.createElement("button");
        li.innerHTML = "<strong></strong> <span class='description'></span> ";
        li.querySelector("strong").textContent = f.name;
        li.querySelector("span").textContent = "version " + f.version + (f.updatedBy ? " · last saved from " + f.updatedBy : "") + (f.localId ? " · already on this site" : "");
        b.type = "button"; b.className = "button"; b.textContent = f.localId ? "Update from CRM" : "Load";
        b.addEventListener("click", function () {
          b.disabled = true;
          api("/crm/forms", "POST", { crmId: f.id }).then(function (local) { location.href = D.edit + local.id; }).catch(function (err) { alert(err.message); b.disabled = false; });
        });
        li.appendChild(b); ul.appendChild(li);
      });
      list.appendChild(ul);
    }).catch(function (err) { list.textContent = err.message; });
  });
})();
