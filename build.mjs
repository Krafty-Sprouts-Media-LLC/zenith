// Zenith's build: node build.mjs. Takes comments and spare space out of the stylesheet, names the file by its
// contents so browsers fetch a changed one, and writes the manifest Teme reads. No packages needed.
import { createHash } from 'node:crypto';
import { mkdirSync, readFileSync, readdirSync, unlinkSync, writeFileSync } from 'node:fs';

const source = 'assets/css/theme.css';
const out = new URL('./public/build/', import.meta.url);
mkdirSync(new URL('assets/', out), { recursive: true });
const css =
    readFileSync(new URL(source, import.meta.url), 'utf8')
        .replace(/\/\*[\s\S]*?\*\//g, '')
        .replace(/\s+/g, ' ')
        .replace(/ ?([{};,]) ?/g, '$1')
        .replace(/;}/g, '}')
        .trim() + '\n';
const name = `theme-${createHash('sha256').update(css).digest('hex').slice(0, 8)}.css`;
for (const old of readdirSync(new URL('assets/', out)))
    if (/^theme-.+\.css$/.test(old) && old !== name) unlinkSync(new URL(`assets/${old}`, out));
writeFileSync(new URL(`assets/${name}`, out), css);
writeFileSync(
    new URL('manifest.json', out),
    JSON.stringify({ [source]: { file: `assets/${name}`, src: source, isEntry: true } }, null, 2) + '\n',
);
console.log(name, css.length, 'bytes');
