#!/usr/bin/env bash
# Called from the web root with the exact commit that passed CI.
set -euo pipefail
target=$1
[[ $target =~ ^[0-9a-f]{40}$ ]]
git merge-base --is-ancestor HEAD "$target"
git diff --cached --quiet
# Ordinary releases need only a fast-forward. This base has a known set of
# uncommitted Hostinger edits. Never guess how to merge different live edits.
if [[ $(git rev-parse HEAD) != 0bfa7f4bc13b93b5b35cc49058fdab8765857d46 ]] ||
   git diff --quiet -- blog/index.php build-tools/assets.json free-tools/index.php get-a-quote/index.php sitemap.php; then
    git merge --ff-only "$target"
    exit
fi

backup=$(mktemp -d ../tc-before-release.XXXXXXXX)
echo "Preserving local templates outside the web root in $backup"
mkdir "$backup/original" "$backup/merged"
paths=(blog/index.php build-tools/assets.json free-tools/index.php get-a-quote/index.php sitemap.php img_converter/run_converter.sh)
for path in "${paths[@]}"; do
    [[ -f $path && ! -L $path ]]
    mkdir -p "$backup/original/$(dirname "$path")" "$backup/merged/$(dirname "$path")"
    cp -p "$path" "$backup/original/$path"
done
# Reject concurrent changes or a different deployment environment before writing.
cat > "$backup/checksums" <<'SUMS'
e6619a62e0072f3573da0c6b1a980704a1e49c63e058b49fda65a40e2b6a801c  blog/index.php
bacb0d52263030cc949ec27473e3b99f5b5ad24e41c26a0f1372dd9b55006ace  build-tools/assets.json
b17d0455d7e5f7b4f2ac9e91efd86825dc0b9392eb1a4de283e3c52152ea7d95  free-tools/index.php
dd41dde86dc71c02b11ba2ea4450a1eee503c73968d105aad56c144fb1602f6e  get-a-quote/index.php
cc9d2c6d084c28e926a0893cc600d07cb6a3ec4657809b13ff66a4f8f1f9c261  sitemap.php
5c1d301e6ff51f7e1cff71db78f974141d5803fb4852c998da7e218c17797363  img_converter/run_converter.sh
SUMS
(cd "$backup/original" && sha256sum -c ../checksums)
for path in blog/index.php build-tools/assets.json sitemap.php; do
    git show "HEAD:$path" > "$backup/base"
    git show "$target:$path" > "$backup/incoming"
    git merge-file -p "$path" "$backup/base" "$backup/incoming" > "$backup/merged/$path"
done

# The product directory replaces the old free-chat form. Keep its markup,
# styles and links, updating only the shared scripts and their source policy.
version=$(php -r 'echo json_decode(file_get_contents($argv[1]), true, 32, JSON_THROW_ON_ERROR)["version"];' "$backup/merged/build-tools/assets.json")
[[ $version =~ ^[a-zA-Z0-9.-]+$ ]]
sed -E "s#(/scripts/[a-z-]+\\.min\\.js\\?v=)[a-zA-Z0-9.-]+#\\1$version#g; s#https://cdn.jsdelivr.net ##g" free-tools/index.php > "$backup/merged/free-tools/index.php"
grep -Fq "/scripts/scripts.min.js?v=$version" "$backup/merged/free-tools/index.php"
# The incoming quote template selects the installed proof receiver itself.
git show "$target:get-a-quote/index.php" > "$backup/merged/get-a-quote/index.php"
grep -Fq 'website-quote/submit.php' "$backup/merged/get-a-quote/index.php"
grep -Fq 'website_check' "$backup/merged/get-a-quote/index.php"
test -f website-quote/submit.php
for path in blog/index.php sitemap.php get-a-quote/index.php free-tools/index.php; do
    php -l "$backup/merged/$path"
done
sha256sum -c "$backup/checksums"
restore_templates() {
    local source=original
    if [[ $(git rev-parse HEAD) == "$target" ]]; then source=merged; fi
    for path in "${paths[@]}"; do
        if [[ -f "$backup/$source/$path" ]]; then
            cp -p "$backup/$source/$path" "$backup/next"
            mv -f "$backup/next" "$path"
        fi
    done
}
trap restore_templates EXIT
git checkout HEAD -- "${paths[@]}"
git merge --ff-only "$target"
