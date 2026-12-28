"""Read-only WordPress malware scan of a downloaded public_html copy.

Never prints secrets: wp-config.php is only checked for patterns, and
only line numbers are reported for it.
"""
import hashlib
import json
import os
import re
import sys
import time
import urllib.request

ROOT = os.path.abspath(sys.argv[1])
NOW = time.time()
out = []


def p(line=""):
    out.append(line)


def rel(path):
    return os.path.relpath(path, ROOT).replace(os.sep, "/")


def md5(path):
    h = hashlib.md5()
    with open(path, "rb") as f:
        for chunk in iter(lambda: f.read(65536), b""):
            h.update(chunk)
    return h.hexdigest()


def get_json(url):
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "site-scan/1.0"})
        with urllib.request.urlopen(req, timeout=30) as r:
            return json.loads(r.read().decode("utf-8"))
    except Exception:
        return None


def read(path, limit=2_000_000):
    try:
        with open(path, "rb") as f:
            return f.read(limit).decode("utf-8", "replace")
    except Exception:
        return ""


def header(text, field):
    m = re.search(r"^[ \t/*#@]*" + re.escape(field) + r":\s*(.+)$", text, re.M | re.I)
    return re.sub(r"\s*\*/.*$", "", m.group(1)).strip() if m else ""


all_files = []
for d, dirs, files in os.walk(ROOT):
    for name in files:
        all_files.append(os.path.join(d, name))

verified = set()  # files whose checksum matches the official release

p("# Site malware scan")
p()
p(f"Files scanned: {len(all_files)}")
if not os.path.isfile(os.path.join(ROOT, "wp-includes", "version.php")):
    p()
    p("**WordPress not found in the downloaded folder. The FTP account can only see part of the site; it needs access to public_html.**")
p()

# ---------- WordPress core ----------
p("## WordPress core")
ver_text = read(os.path.join(ROOT, "wp-includes", "version.php"))
m = re.search(r"\$wp_version\s*=\s*'([^']+)'", ver_text)
wp_version = m.group(1) if m else None
latest = get_json("https://api.wordpress.org/core/version-check/1.7/")
latest_v = latest["offers"][0]["current"] if latest and latest.get("offers") else "?"
p(f"Installed: **{wp_version or 'not found'}**, latest: {latest_v}")
core = None
if wp_version:
    data = get_json(f"https://api.wordpress.org/core/checksums/1.0/?version={wp_version}&locale=en_US")
    core = (data or {}).get("checksums") or None
if core:
    modified, missing = [], []
    for path, sum_ in core.items():
        if path.startswith("wp-content/"):
            continue
        full = os.path.join(ROOT, path)
        if not os.path.exists(full):
            if path.endswith(".php"):
                missing.append(path)
            continue
        if md5(full) == sum_:
            verified.add(full)
        else:
            modified.append(path)
    extra = []
    for f in all_files:
        r = rel(f)
        if r in core:
            continue
        if r.startswith(("wp-admin/", "wp-includes/")) or ("/" not in r and r.endswith(".php") and r != "wp-config.php"):
            extra.append(r)
    p(f"- Modified core files: **{len(modified)}**")
    for x in modified[:100]:
        p(f"  - `{x}`")
    p(f"- Unknown files inside core folders / site root: **{len(extra)}**")
    for x in sorted(extra)[:200]:
        p(f"  - `{x}`")
    if missing:
        p(f"- Missing core PHP files: {len(missing)}")
else:
    p("- Could not fetch core checksums.")
p()

# ---------- Plugins ----------
p("## Plugins")
p("| Plugin | Installed | Latest | Modified files | Unknown PHP files |")
p("|---|---|---|---|---|")
plugin_details = []
pdir = os.path.join(ROOT, "wp-content", "plugins")
if os.path.isdir(pdir):
    for slug in sorted(os.listdir(pdir)):
        base = os.path.join(pdir, slug)
        if not os.path.isdir(base):
            if slug.endswith(".php") and slug != "index.php":
                plugin_details.append(f"Loose plugin file `{slug}` (check it)")
            continue
        version = ""
        for name in os.listdir(base):
            if name.endswith(".php"):
                t = read(os.path.join(base, name), 8192)
                if header(t, "Plugin Name"):
                    version = header(t, "Version")
                    break
        info = get_json(f"https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request[slug]={slug}")
        latest_p = (info or {}).get("version", "not on wordpress.org") if info and not info.get("error") else "not on wordpress.org"
        sums = get_json(f"https://downloads.wordpress.org/plugin-checksums/{slug}/{version}.json") if version else None
        files = (sums or {}).get("files")
        if not files:
            p(f"| {slug} | {version or '?'} | {latest_p} | no checksums | – |")
            continue
        mod, unknown = [], []
        for d, _, names in os.walk(base):
            for name in names:
                full = os.path.join(d, name)
                r = os.path.relpath(full, base).replace(os.sep, "/")
                exp = files.get(r)
                if exp is None:
                    if name.endswith((".php", ".phtml", ".ico")) or name == ".htaccess":
                        unknown.append(r)
                    continue
                want = exp.get("md5")
                want = want if isinstance(want, list) else [want]
                if md5(full) in want:
                    verified.add(full)
                else:
                    mod.append(r)
        p(f"| {slug} | {version} | {latest_p} | {len(mod)} | {len(unknown)} |")
        for x in mod[:30]:
            plugin_details.append(f"`{slug}/{x}` modified")
        for x in unknown[:30]:
            plugin_details.append(f"`{slug}/{x}` not in official plugin")
for x in plugin_details:
    p(f"- {x}")
p()

# ---------- Themes ----------
p("## Themes")
tdir = os.path.join(ROOT, "wp-content", "themes")
if os.path.isdir(tdir):
    for slug in sorted(os.listdir(tdir)):
        css = os.path.join(tdir, slug, "style.css")
        if os.path.isfile(css):
            t = read(css, 8192)
            info = get_json(f"https://api.wordpress.org/themes/info/1.2/?action=theme_information&request[slug]={slug}")
            lv = info.get("version") if isinstance(info, dict) and info.get("version") else "not on wordpress.org"
            p(f"- {slug}: {header(t, 'Version') or '?'} (latest {lv})")
        elif os.path.isdir(os.path.join(tdir, slug)):
            p(f"- {slug}: no style.css (suspicious folder)")
p()

# ---------- PHP in uploads ----------
p("## Executable files in uploads (should be none)")
up = [rel(f) for f in all_files if rel(f).startswith("wp-content/uploads/")
      and f.lower().endswith((".php", ".phtml", ".php5", ".php7", ".phar", ".pht", ".suspected"))]
p(f"Found: **{len(up)}**")
for x in up[:200]:
    p(f"- `{x}`")
p()

# ---------- Pattern scan ----------
p("## Suspicious code")
PATTERNS = [
    ("eval of decoded data", r"eval\s*\(\s*(base64_decode|gzinflate|gzuncompress|str_rot13|strrev|rawurldecode|hex2bin)"),
    ("decoder chain", r"(gzinflate|gzuncompress|str_rot13)\s*\(\s*(base64_decode|str_rot13|gzinflate)"),
    ("eval of request data", r"(eval|assert|system|shell_exec|passthru|exec|popen|proc_open)\s*\(\s*(stripslashes\s*\()?\s*\$_(GET|POST|REQUEST|COOKIE|SERVER)"),
    ("preg_replace /e", r"preg_replace\s*\(\s*['\"](.).*\1[imsx]*e[imsx]*['\"]"),
    ("create_function", r"create_function\s*\("),
    ("variable function from request", r"\$_(GET|POST|REQUEST|COOKIE)\s*\[[^\]]+\]\s*\("),
    ("hex/char obfuscation", r"(\\x[0-9a-fA-F]{2}){12,}"),
    ("long base64 blob", r"['\"][A-Za-z0-9+/=]{800,}['\"]"),
    ("include of non-PHP file", r"(include|require)(_once)?\s*\(?\s*['\"][^'\"]+\.(ico|png|jpg|gif|txt|css)['\"]"),
    ("known webshell marker", r"(FilesMan|WSO\s*\d|b374k|c99shell|r57shell|IndoXploit|alfa\s*team|Mr\.Combet)"),
    ("file write from remote", r"file_put_contents\s*\([^;]*(file_get_contents|curl_exec)\s*\(\s*['\"]https?://"),
    ("spam/redirect script", r"(String\.fromCharCode\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*,\s*\d+|document\.write\(\s*unescape|atob\(['\"][A-Za-z0-9+/=]{200,})"),
]
rx = [(n, re.compile(r, re.I)) for n, r in PATTERNS]
hits = 0
for f in sorted(all_files):
    if f in verified:
        continue
    low = f.lower()
    if not low.endswith((".php", ".phtml", ".php5", ".php7", ".inc", ".ico", ".js", ".html", ".htm", ".htaccess", ".suspected")) and os.path.basename(f) != ".htaccess":
        continue
    if low.endswith(".js") and "/node_modules/" in low:
        continue
    text = read(f)
    is_config = rel(f) == "wp-config.php"
    for i, line in enumerate(text.splitlines(), 1):
        for name, r in rx:
            if r.search(line):
                hits += 1
                if hits <= 300:
                    snippet = "(redacted: wp-config)" if is_config else line.strip()[:160].replace("`", "'")
                    p(f"- `{rel(f)}:{i}` **{name}**: `{snippet}`")
                break
p(f"Total hits: **{hits}**" + (" (first 300 shown)" if hits > 300 else ""))
p()

# ---------- .htaccess ----------
p("## .htaccess files")
for f in sorted(all_files):
    if os.path.basename(f) == ".htaccess":
        p(f"- `{rel(f)}`")
root_ht = os.path.join(ROOT, ".htaccess")
if os.path.isfile(root_ht):
    p()
    p("Root .htaccess:")
    p("```")
    p(read(root_ht, 20000)[:6000])
    p("```")
p()

# ---------- wp-config ----------
p("## wp-config.php settings")
cfg = read(os.path.join(ROOT, "wp-config.php"))
if cfg:
    for const in ["DISALLOW_FILE_EDIT", "DISALLOW_FILE_MODS", "FORCE_SSL_ADMIN", "WP_DEBUG", "WP_DEBUG_DISPLAY"]:
        mm = re.search(r"define\(\s*['\"]" + const + r"['\"]\s*,\s*([^)]+)\)", cfg)
        p(f"- {const}: {mm.group(1).strip() if mm else 'not set'}")
    default_prefix = re.search(r"\$table_prefix\s*=\s*['\"]wp_['\"]", cfg)
    p(f"- Table prefix is the default wp_: {'yes' if default_prefix else 'no'}")
else:
    p("- wp-config.php not found in this folder")
p()

# ---------- Recent changes ----------
p("## Code files changed in the last 30 days (newest first)")
recent = []
for f in all_files:
    if f.lower().endswith((".php", ".js", ".ico", ".htaccess")) or os.path.basename(f) == ".htaccess":
        mt = os.path.getmtime(f)
        if NOW - mt < 30 * 86400:
            recent.append((mt, rel(f)))
recent.sort(reverse=True)
p(f"Count: {len(recent)}")
for mt, r in recent[:80]:
    p(f"- {time.strftime('%Y-%m-%d %H:%M', time.gmtime(mt))} UTC `{r}`")
p()

# ---------- Odd names ----------
p("## Oddly named files")
odd = [rel(f) for f in all_files if re.search(r"(^|/)\.[^/]*\.(php|ico)$|\.php\.(suspected|bak|old)$|/[a-z0-9]{8,}\.php$", rel(f))
       and f not in verified and not rel(f).startswith("wp-content/plugins/")]
for x in odd[:100]:
    p(f"- `{x}`")
if not odd:
    p("None")

print("\n".join(out))
