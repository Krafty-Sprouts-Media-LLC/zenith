// The version is the same everywhere, and the stylesheet is within Teme's budget: node tests/version.mjs
// With a tag, as the release does it: node tests/version.mjs v1.2.3 > notes.md
// That also prints the version's changelog, for the release's notes.
import { gzipSync } from 'node:zlib';
import { existsSync, readdirSync, readFileSync } from 'node:fs';

const at = (path) => new URL(`../${path}`, import.meta.url);
const read = (path) => readFileSync(at(path), 'utf8').replace(/\r\n/g, '\n');
const problems = [];
const manifest = JSON.parse(read('teme-theme.json'));
const [, heading, rest] = read('CHANGELOG.md').match(/^## (\[.+)\n([\s\S]*?)(?=\n## |$(?![\s\S]))/m) ?? [];
if (!new RegExp(`^\\[${manifest.version.replaceAll('.', '\\.')}\\] - \\d{2}/\\d{2}/\\d{4}$`).test(heading ?? ''))
    problems.push(`teme-theme.json says ${manifest.version}; the changelog starts at "${heading}".`);
const tag = process.argv[2];
if (tag && tag !== `v${manifest.version}`) problems.push(`The tag is ${tag}; teme-theme.json says ${manifest.version}.`);
for (const path of [manifest.icon, manifest.screenshot, ...manifest.screenshots.map((s) => s.path), ...manifest.fonts.map((f) => `public/${f.file}`)])
    if (!existsSync(at(path))) problems.push(`${path} is named in teme-theme.json and isn't there.`);
const colours = read('assets/css/theme.css').replace(/\/\*[\s\S]*?\*\//g, '').match(/#[0-9a-f]{3,8}\b|\brgba?\(/gi);
if (colours) problems.push(`The stylesheet names colours of its own: ${colours.join(', ')}. They belong in teme-theme.json.`);
const words = readdirSync(at('lang/')).map((name) => [name, Object.keys(JSON.parse(read(`lang/${name}`)))]);
for (const [name, keys] of words)
    if (keys.join('\n') !== words[0][1].join('\n')) problems.push(`lang/${name} doesn't hold the same words as ${words[0][0]}.`);
const size = readdirSync(at('public/build/assets/')).reduce((sum, name) => sum + gzipSync(readFileSync(at(`public/build/assets/${name}`))).length, 0);
if (size > 15 * 1024) problems.push(`The stylesheet is ${(size / 1024).toFixed(1)} KB; the most is 15 KB.`);

if (problems.length) {
    console.error(problems.join('\n'));
    process.exit(1);
}
console.log(tag ? rest.trim() : `${manifest.version}: the manifest, the changelog, the files and the budget agree.`);
