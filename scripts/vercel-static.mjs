// Copies public/ into dist/ for Vercel's static CDN, leaving out PHP files and
// server config so `/` is never served as a raw file. Every other request falls
// through to the PHP function (api/index.php) via the rewrite in vercel.json.
import { cpSync, rmSync } from 'node:fs';
import { basename } from 'node:path';

const skip = (src) => /\.php$/i.test(src) || ['.htaccess', 'web.config', 'hot', 'storage'].includes(basename(src));

rmSync('dist', { recursive: true, force: true });
cpSync('public', 'dist', { recursive: true, filter: (src) => !skip(src) });
console.log('Static files ready in dist/ (PHP files excluded).');
