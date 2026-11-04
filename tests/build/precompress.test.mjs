// Behaviour of build-precompress.mjs on a throwaway public/ tree: what it writes, keeps, rebuilds and removes.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, writeFileSync, readFileSync, existsSync, rmSync, utimesSync, renameSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { brotliDecompressSync, gunzipSync } from 'node:zlib';

const script = join(dirname(fileURLToPath(import.meta.url)), '..', '..', 'build-precompress.mjs');
const css = 'body { color: #0039cb; }\n'.repeat(200);

const run = (cwd, ...args) => {
  const result = spawnSync(process.execPath, [script, ...args], { cwd, encoding: 'utf8' });
  assert.equal(result.status, 0, result.stderr);
  return result.stdout;
};

const tree = (t) => {
  const root = mkdtempSync(join(tmpdir(), 'precompress-'));
  t.after(() => rmSync(root, { recursive: true, force: true }));
  mkdirSync(join(root, 'public', 'dl'), { recursive: true });
  writeFileSync(join(root, 'public', 'app.css'), css);
  return root;
};

test('compresses, then skips unchanged sources', (t) => {
  const root = tree(t);
  assert.match(run(root), /1 files compressed, 0 skipped/);
  const source = readFileSync(join(root, 'public', 'app.css'));
  assert.deepEqual(brotliDecompressSync(readFileSync(join(root, 'public', 'app.css.br'))), source);
  assert.deepEqual(gunzipSync(readFileSync(join(root, 'public', 'app.css.gz'))), source);
  assert.match(run(root), /0 files compressed, 1 skipped/);
});

test('rebuilds when the source mtime moves either way', (t) => {
  const root = tree(t);
  run(root);
  const file = join(root, 'public', 'app.css');
  writeFileSync(file, css.replace('#0039cb', '#000000'));
  // A copy that kept an old mtime: the source is now OLDER than its artefacts.
  utimesSync(file, new Date('2020-01-01'), new Date('2020-01-01'));
  assert.match(run(root), /1 files compressed/);
  assert.deepEqual(brotliDecompressSync(readFileSync(`${file}.br`)), readFileSync(file));
});

test('rebuilds a missing .gz even when the .br is fresh', (t) => {
  const root = tree(t);
  run(root);
  rmSync(join(root, 'public', 'app.css.gz'));
  assert.match(run(root), /1 files compressed/);
  assert.ok(existsSync(join(root, 'public', 'app.css.gz')));
});

test('removes orphan artefacts but never published archives', (t) => {
  const root = tree(t);
  writeFileSync(join(root, 'public', 'dl', 'archive.tar.gz'), Buffer.alloc(4096, 7));
  run(root);
  renameSync(join(root, 'public', 'app.css'), join(root, 'app.css.kept'));
  assert.match(run(root), /2 artefacts removed/);
  assert.ok(!existsSync(join(root, 'public', 'app.css.br')));
  assert.ok(existsSync(join(root, 'public', 'dl', 'archive.tar.gz')));
});

test('a source shrunk below the threshold loses its artefacts', (t) => {
  const root = tree(t);
  run(root);
  writeFileSync(join(root, 'public', 'app.css'), 'a{}');
  run(root);
  assert.ok(!existsSync(join(root, 'public', 'app.css.br')));
  assert.ok(!existsSync(join(root, 'public', 'app.css.gz')));
});

test('--clean removes every artefact and counts only real removals', (t) => {
  const root = tree(t);
  run(root);
  assert.match(run(root, '--clean'), /2 artefacts removed/);
  assert.match(run(root, '--clean'), /0 artefacts removed/);
});
