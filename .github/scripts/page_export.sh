#!/usr/bin/env bash
set -u
B="${WP_URL%/}/wp-json"
UA="Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/120 Safari/537.36"
mkdir -p out/rest out/html
get() { curl -sS -m 60 -A "$UA" -u "$WP_USER:$WP_PASS" "$B$1"; }
pub() { curl -sS -m 60 -A "$UA" "$B$1"; }
pages() { # $1 route, $2 outfile
  local p=1; echo '[]' > "$2"
  while :; do
    q="$1$( [[ $1 == *\?* ]] && echo '&' || echo '?')per_page=100&page=$p"
    r=$(get "$q&context=edit")
    echo "$r" | jq -e 'type=="array"' >/dev/null 2>&1 || r=$(pub "${q/status=publish,draft,private/status=publish}")
    echo "$r" | jq -e 'type=="array" and length>0' >/dev/null 2>&1 || { [ $p = 1 ] && echo "$r" | head -c 300 > "$2.err"; break; }
    jq -s '.[0]+.[1]' "$2" <(echo "$r") > "$2.tmp" && mv "$2.tmp" "$2"; p=$((p+1))
  done
  echo "$1 -> $(jq length "$2")"
}
pages "/wp/v2/pages?status=publish,draft,private" out/rest/pages.json
pages "/wp/v2/posts" out/rest/posts.json
get "/wp/v2/types?context=edit" > out/rest/types.json
for t in $(jq -r 'to_entries[]|select(.key|test("elementor|shopengine|ekit|templat|header|footer|popup";"i"))|.value.rest_base' out/rest/types.json); do
  pages "/wp/v2/$t" "out/rest/type-$t.json"
done
get "/wp/v2/menus?context=edit" > out/rest/menus.json
pages "/wp/v2/menu-items" out/rest/menu-items.json
get "/wp/v2/settings" > out/rest/settings.json
pub "/wp/v2/product_cat?per_page=100" > out/rest/product_cat.json
get "/" | jq '{name,description,url,home,routes:(.routes|keys)}' > out/rest/index.json
get "/wp/v2/media?per_page=100&context=edit" | jq '[.[]|{id,source_url,alt_text,mime_type,media_details:{width:.media_details.width,height:.media_details.height}}]' > out/rest/media-p1.json
# Summary
echo "===== PAGES ====="
jq -r '.[]|[.id,.status,.slug,.link,.template,(.meta._elementor_edit_mode // ""),((.content.raw // .content.rendered)|length)]|@tsv' out/rest/pages.json
echo "===== MENUS ====="
jq -r '.[]?|[.id,.name,(.locations|join(","))]|@tsv' out/rest/menus.json
jq -r '.[]|[.menus,.parent,.menu_order,.title.raw,.url]|@tsv' out/rest/menu-items.json
echo "===== SETTINGS ====="
jq '{title,description,show_on_front,page_on_front,page_for_posts}' out/rest/settings.json
# Rendered HTML of published pages
jq -r '.[]|select(.status=="publish")|.link' out/rest/pages.json > out/urls.txt
echo "${WP_URL%/}/" >> out/urls.txt
for u in "/shop/" "/cart/" "/checkout/" "/my-account/"; do echo "${WP_URL%/}$u" >> out/urls.txt; done
jq -r '.[].link' <(pub "/wp/v2/product?per_page=5") >> out/urls.txt
sort -u out/urls.txt -o out/urls.txt
while read -r u; do
  f=$(echo "$u" | sed -E 's#https?://[^/]+/##; s#/$##; s#[^a-zA-Z0-9]+#_#g'); f=${f:-home}
  curl -sS -L -m 60 -A "$UA" "$u" -o "out/html/$f.html"
done < out/urls.txt
# Shared CSS (Elementor kit + post css) for design tokens
grep -hoE "https?://[^\"' ]+\.css[^\"' ]*" out/html/*.html | grep -E "elementor|uploads|kevala|shopengine|ekit" | sort -u | head -80 > out/css-urls.txt
mkdir -p out/css; i=0; while read -r c; do i=$((i+1)); curl -sS -m 30 -A "$UA" "$c" -o "out/css/$i-$(basename "${c%%\?*}")"; done < out/css-urls.txt
ls -la out/html
