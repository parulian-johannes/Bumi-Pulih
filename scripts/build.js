const fs = require('fs');
const path = require('path');

function findFile(dir, name) {
  const files = fs.readdirSync(dir, { withFileTypes: true });
  for (const f of files) {
    try {
      const full = path.join(dir, f.name);
      if (f.isFile() && f.name === name) return full;
      if (f.isDirectory() && !['node_modules', '.git', 'build'].includes(f.name)) {
        const found = findFile(full, name);
        if (found) return found;
      }
    } catch (e) {
      // ignore permissions
    }
  }
  return null;
}

function copyIfFound(src, dest) {
  if (!src) {
    console.warn('Source not found for', dest);
    return false;
  }
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.copyFileSync(src, dest);
  console.log('Copied', src, '->', dest);
  return true;
}

(function main() {
  const cwd = process.cwd();
  console.log('Working dir:', cwd);
  const js = findFile(cwd, 'main.js');
  const css = findFile(cwd, 'main.css');
  const outDir = path.join(cwd, 'build');
  let any = false;
  if (js) { any = copyIfFound(js, path.join(outDir, 'main.js')) || any; }
  if (css) { any = copyIfFound(css, path.join(outDir, 'main.css')) || any; }
  if (!any) console.warn('No assets copied. Ensure your theme assets exist under the workspace.');
  else console.log('Build complete.');
})();
