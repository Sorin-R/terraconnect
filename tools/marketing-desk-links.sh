#!/usr/bin/env bash
# One-time task, run from public_html by .github/workflows/marketing-desk-links.yml.
#   check    stage the edited copies outside the web root and show the differences
#   apply    the same, then back up the live files and replace them
#   restore  put the backed-up files back
set -euo pipefail

mode="${1:-check}"
site="${SITE:-https://terraconnect.co.uk}"
backup='../marketing-desk-backup-20261228'
staged="../marketing-desk-staged-$(date +%Y%m%d%H%M%S)"
files=(free-tools/index.php terra-desk/index.php terra-forms/index.php terra-chat/index.php llms.txt content/catalog.json)

test -f includes/cms/bootstrap.php || { echo 'Run this from public_html.'; exit 1; }

put() { # source, live path: replace in one step and keep the file mode
  cp "$1" "$2.md-new"
  chmod --reference="$2" "$2.md-new"
  mv -f "$2.md-new" "$2"
}

restore() {
  for f in "${files[@]}"; do
    if [ -f "$backup/$f" ]; then put "$backup/$f" "$f"; echo "restored $f"; fi
  done
}

if [ "$mode" = restore ]; then
  test -d "$backup" || { echo 'No backup to restore.'; exit 1; }
  restore
  exit 0
fi

echo "Files with local changes on the server: $(git status --short | wc -l)"
for f in content/migrations.json content/scopes/free-tools.json content/catalog.json sitemap.php build-tools/assets.json; do
  if git diff --quiet -- "$f"; then echo "clean   $f"; else echo "changed $f"; fi
done

rm -rf ../marketing-desk-staged-* # left behind by an earlier run of this script
echo "Where the Free tools title and intro come from:"
grep -n '<title>\|name="description"\|og:title\|class="hero-p"' free-tools/index.php | cut -c1-200

python3 tools/stage-marketing-desk-links.py "$staged"
for f in "${files[@]}"; do
  [ -f "$staged/$f" ] || continue
  case "$f" in
    *.php) php -l "$staged/$f" >/dev/null && echo "syntax ok $f" ;;
    *.json) php -r 'json_decode(file_get_contents($argv[1]), true, 64, JSON_THROW_ON_ERROR);' "$staged/$f" && echo "json ok $f" ;;
  esac
  [ "$f" = content/catalog.json ] || diff -u "$f" "$staged/$f" | cut -c1-240 || true
done

if [ "$mode" != apply ]; then
  rm -rf "$staged"
  echo 'Check only: nothing was changed.'
  exit 0
fi

for f in "${files[@]}"; do
  [ -f "$staged/$f" ] || continue
  mkdir -p "$backup/$(dirname "$f")"
  [ -f "$backup/$f" ] || cp -p "$f" "$backup/$f"
  cmp -s "$f" "$backup/$f" || { echo "$f changed since the backup, stopping."; exit 1; }
done
for f in "${files[@]}"; do
  [ -f "$staged/$f" ] || continue
  put "$staged/$f" "$f"
  echo "updated $f"
done
rm -rf "$staged"

sleep 3
for path in free-tools/ terra-desk/ terra-forms/ terra-chat/ marketing-desk/ llms.txt sitemap.xml; do
  body="$(curl -fsS --max-time 30 -H 'Cache-Control: no-cache' "$site/$path?check=$(date +%s)" || true)"
  if ! grep -q 'marketing-desk/' <<<"$body"; then
    echo "$path does not show the new link. Putting the old files back."
    restore
    exit 1
  fi
  echo "live ok $path"
done
echo "Done. Backup: $backup"
