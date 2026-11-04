#!/usr/bin/env bash
# Usage: scripts/build-release.sh <release-id> <out-dir>
# Builds a reproducible release from a clean checkout and the lockfiles: site-<id>.tar.zst plus its manifest, published
# on its own so a deployed tree can be checked against it. Nothing environment-specific (.env, storage/, var/) is inside.
set -euo pipefail

id=${1:?release id}
out=${2:?output directory}
root=$(cd "$(dirname "$0")/.." && pwd)
stage=$(mktemp -d)
trap 'rm -rf -- "$stage"' EXIT

cd "$root"
[ -z "$(git status --porcelain --untracked-files=no)" ] || { echo "working tree has tracked changes" >&2; exit 1; }
# The runtime paths are copied whole, so an untracked or ignored file there (local originals, private content,
# tooling output) would ship: only a pristine checkout may build a release.
runtime=(app config database/migrations database/import/content.sql public resources routes)
stray=$(git status --porcelain --ignored --untracked-files=all -- "${runtime[@]}")
[ -z "$stray" ] || { echo "untracked or ignored files under the runtime paths:" >&2; echo "$stray" >&2; exit 1; }

# Dependencies strictly from the lockfiles.
composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader --classmap-authoritative
npm ci --ignore-scripts --no-audit --no-fund

# Built assets: production CSS is the purged build; stale precompressed files are removed before recompressing.
node build-css.mjs --purge
node build-precompress.mjs --clean
node build-precompress.mjs

# Runtime tree only: no tooling, docs, tests, editor files, nor Composer's vendor/bin links (the deployer calls the
# framework console by its real path).
for path in "${runtime[@]}" vendor composer.json composer.lock; do
  mkdir -p "$stage/$(dirname "$path")"
  cp -a "$path" "$stage/$path"
done
rm -rf -- "$stage/vendor/bin"
find "$stage" \( -name '*.bak' -o -name '*.bak-*' -o -name '__pycache__' -o -name '.DS_Store' \) -prune -exec rm -rf -- {} +
if [ -n "$(find "$stage" -type l -print -quit)" ]; then
  echo "symlinks in the runtime tree (the release must be plain files):" >&2; find "$stage" -type l >&2; exit 1
fi

commit=$(git rev-parse HEAD)
# The commit time, not the build time: two builds of the same commit are byte-identical.
printf 'id=%s\ncommit=%s\ncommitted=%s\n' "$id" "$commit" "$(git log -1 --format=%cI)" > "$stage/RELEASE"
# Served publicly so the deployer can prove the switched release is the one answering (static file caches included).
printf '%s\n' "$id" > "$stage/public/release.txt"

# Modes independent of the builder's umask: the web server reads releases through group/other bits, and the
# parent directory is what keeps other accounts out.
find "$stage" -type d -exec chmod 0755 {} +
find "$stage" -type f -exec chmod 0644 {} +

# Written outside the staged tree, so the manifest never lists itself or a temporary file.
manifest=$(mktemp)
(cd "$stage" && find . -type f -printf '%P\0' | LC_ALL=C sort -z | xargs -0 sha256sum) > "$manifest"
chmod 0644 "$manifest"
mv "$manifest" "$stage/MANIFEST.sha256"

mkdir -p "$out"
cp "$stage/MANIFEST.sha256" "$out/site-$id.manifest"
# Reproducible archive: fixed ordering, owner, modes and mtime.
tar --sort=name --owner=0 --group=0 --numeric-owner --mtime="@$(git log -1 --format=%ct)" \
  -C "$stage" -cf - . | zstd -19 -T0 -q -o "$out/site-$id.tar.zst"
sha256sum "$out/site-$id.tar.zst" | tee "$out/site-$id.tar.zst.sha256"
