// Usage: node build-precompress.mjs [--force | --clean]  (--force ignores mtimes, --clean removes every artefact).
// An artefact is source.ext.br|gz with a compressible ext; one whose source is gone is removed on every run.
// Writes .br/.gz next to static files for a web server that serves precompressed files: quality 11 is only
// affordable ahead of time, never on the fly. No dependencies: Node ships brotli and gzip in zlib.

import { readdir, stat, readFile, writeFile, unlink, utimes } from 'node:fs/promises';
import { join, extname } from 'node:path';
import { brotliCompressSync, gzipSync, constants } from 'node:zlib';

const ROOT = 'public';
const EXTENSIONS = new Set([
  '.css', '.js', '.mjs', '.svg', '.json', '.xml', '.txt', '.webmanifest', '.ics', '.map',
]);

// Below 1 KiB a compressed copy costs a second disk lookup for a saving the packet boundary swallows anyway.
const MIN_BYTES = 1024;

const force = process.argv.includes('--force');
const clean = process.argv.includes('--clean');

async function* walk(dir) {
  for (const entry of await readdir(dir, { withFileTypes: true })) {
    const path = join(dir, entry.name);
    if (entry.isDirectory()) yield* walk(path);
    else if (entry.isFile()) yield path;
  }
}

const fmt = (n) => `${(n / 1024).toFixed(1)} KiB`;

let compressed = 0;
let skipped = 0;
let removed = 0;
let rawTotal = 0;
let brTotal = 0;
let gzTotal = 0;

// Removes an artefact; only "already absent" is not an error, since a stale one would be served.
const removeArtefact = async (path) => {
  try {
    await unlink(path);
    return true;
  } catch (error) {
    if (error.code === 'ENOENT') return false;
    throw error;
  }
};

for await (const path of walk(ROOT)) {
  const ext = extname(path).toLowerCase();

  // Only our own artefacts (source.ext.br|gz with a compressible ext) are managed; a published .tar.gz is content.
  const sourcePath = path.slice(0, -ext.length);
  if ((ext === '.br' || ext === '.gz') && EXTENSIONS.has(extname(sourcePath).toLowerCase())) {
    // An artefact whose source is gone would keep answering for a deleted file; any other stat error stops the build.
    const orphan = await stat(sourcePath).then(
      () => false,
      (error) => {
        if (error.code === 'ENOENT') return true;
        throw error;
      },
    );
    if ((clean || orphan) && (await removeArtefact(path))) {
      removed++;
    }
    continue;
  }
  if (clean || !EXTENSIONS.has(ext)) continue;

  const info = await stat(path);
  if (info.size < MIN_BYTES) {
    // Too small to compress now: an artefact left from a larger version would be served instead of it.
    for (const stale of [`${path}.br`, `${path}.gz`]) {
      if (await removeArtefact(stale)) removed++;
    }
    skipped++;
    continue;
  }

  // Incremental: artefacts at least as new as their source are still valid; both must be, or both are rebuilt.
  if (!force) {
    // Artefacts carry their source's mtime (utimes below, through a float: ~0.5 ms off), so equality within 1 ms
    // means fresh; any other gap, newer or older (a copy that kept an old mtime), means rebuild.
    const isFresh = (suffix) =>
      stat(path + suffix)
        .then((s) => Math.abs(s.mtimeMs - info.mtimeMs) <= 1)
        .catch(() => false);
    if ((await isFresh('.br')) && (await isFresh('.gz'))) {
      skipped++;
      continue;
    }
  }

  const source = await readFile(path);

  const br = brotliCompressSync(source, {
    params: {
      [constants.BROTLI_PARAM_QUALITY]: 11,
      [constants.BROTLI_PARAM_MODE]: constants.BROTLI_MODE_TEXT,
      [constants.BROTLI_PARAM_SIZE_HINT]: source.length,
    },
  });
  const gz = gzipSync(source, { level: 9 });

  // A compressed copy bigger than the source would be served anyway: drop it, and any stale one, so the web
  // server falls back to the source.
  const written = [];
  for (const [suffix, buffer] of [['.br', br], ['.gz', gz]]) {
    if (buffer.length < source.length) {
      await writeFile(path + suffix, buffer);
      // Aligned mtimes keep the incremental check above deterministic across filesystems.
      await utimes(path + suffix, new Date(), info.mtime);
      written.push(suffix);
    } else {
      await removeArtefact(path + suffix);
    }
  }

  if (written.length === 0) {
    skipped++;
    continue;
  }

  compressed++;
  rawTotal += source.length;
  brTotal += br.length;
  gzTotal += gz.length;
}

console.log(`  ${removed} artefacts removed`);
if (!clean) {
  const ratio = rawTotal ? (100 - (brTotal / rawTotal) * 100).toFixed(1) : '0';
  console.log(`  ${compressed} files compressed, ${skipped} skipped`);
  console.log(`  source ${fmt(rawTotal)} -> brotli ${fmt(brTotal)} (-${ratio} %), gzip ${fmt(gzTotal)}`);
}
