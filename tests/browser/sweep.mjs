// Every kind of page at four widths, light and dark, from a running preview (see preview.php):
//   node tests/browser/sweep.mjs [folder for screenshots]
// PAGES=front,article looks at some of them, so two runs can share the work; each needs a preview of its own (PREVIEW).
// PLANT=1 adds a fault of each kind first, to prove they are seen.
// It looks for pages that scroll sideways, anything but one main title, words too faint to read, targets too small
// for a thumb, and errors in the console. Exits with 1 when it finds any.
import { mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(process.env.TEME_ROOT ?? fileURLToPath(new URL('../../../../..', import.meta.url)));
const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const site = process.env.PREVIEW ?? 'http://127.0.0.1:8196';
const shots = process.argv[2];
if (shots) mkdirSync(shots, { recursive: true });
const article = '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/';
const pages = {
    front: '/',
    demo: '/?demo',
    pictures: `${article}?demo`,
    picture: `${article}?demo&picture=wide`,
    pictureless: `${article}?demo&bare`,
    topics: '/category/features/?demo',
    bare: '/?bare',
    second: '/page/2/',
    article,
    wide: `${article}?picture=wide&bio`,
    hidden: `${article}?picture=hidden&bare`,
    category: '/category/features/',
    author: '/author/balafama/',
    search: '/?s=fear',
    nothing: '/?s=zzqqx',
    page: '/about/',
    missing: '/no-such-page/',
    german: '/category/features/?lang=de',
    password: '/_try/wrong',
    refused: '/_try/refused',
    thread: '/_try/thread',
    error: '/_try/error',
};
const problems = new Map();
const note = (what, where) => problems.set(what, [...(problems.get(what) ?? []), where]);
const look = () => {
    const found = [];
    const wide = document.documentElement.scrollWidth - innerWidth;
    if (wide > 0) {
        const out = [...document.querySelectorAll('.site *')].filter((e) => e.getBoundingClientRect().right > innerWidth + 1);
        found.push(`scrolls sideways by ${wide}px: ${out.slice(0, 3).map((e) => `${e.tagName}.${e.className}`).join(', ')}`);
    }
    const seen = (e) => e.checkVisibility({ visibilityProperty: true, opacityProperty: true }) && e.getBoundingClientRect().width > 2;
    const titles = [...document.querySelectorAll('h1')].filter(seen).length;
    if (titles !== 1) found.push(`${titles} main titles`);
    const canvas = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const rgb = (colour) => {
        canvas.clearRect(0, 0, 1, 1);
        canvas.fillStyle = colour;
        canvas.fillRect(0, 0, 1, 1);
        return [...canvas.getImageData(0, 0, 1, 1).data];
    };
    const light = ([r, g, b]) =>
        [r, g, b].map((v) => ((v /= 255) <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4)).reduce((s, v, i) => s + v * [0.2126, 0.7152, 0.0722][i], 0);
    for (const e of document.querySelectorAll('.site *')) {
        if (!seen(e) || e.closest('[aria-hidden="true"], .card-callout, iframe')) continue;
        const box = e.getBoundingClientRect();
        if (e.matches('button, summary, input:not([type=hidden], [type=checkbox]), .button, nav a, .chips a, .tags a') && !e.closest('.trail') && box.height < 24)
            found.push(`small target ${e.tagName} "${e.textContent.trim().slice(0, 20)}" ${Math.round(box.height)}px`);
        if (![...e.childNodes].some((n) => n.nodeType === 3 && n.data.trim())) continue;
        let behind = e;
        while (behind && rgb(getComputedStyle(behind).backgroundColor)[3] < 255) behind = behind.parentElement;
        const style = getComputedStyle(e);
        const [a, b] = [light(rgb(style.color)), light(behind ? rgb(getComputedStyle(behind).backgroundColor) : [255, 255, 255])].sort((x, y) => y - x);
        const large = parseFloat(style.fontSize) >= 24 || (parseFloat(style.fontSize) >= 18.66 && style.fontWeight >= 700);
        const ratio = (a + 0.05) / (b + 0.05);
        if (ratio < (large ? 3 : 4.5)) found.push(`faint ${e.tagName}.${e.className} "${e.textContent.trim().slice(0, 20)}" ${ratio.toFixed(2)}`);
    }
    return [...new Set(found)];
};
const browser = await chromium.launch();
const only = process.env.PAGES?.split(',');
const waiting = Object.entries(pages).filter(([name]) => !only || only.includes(name));
const count = waiting.length;
await Promise.all(
    [1, 2, 3].map(async () => {
        const page = await browser.newPage();
        let at = '';
        page.on('console', (m) => m.type() === 'error' && !/status of (4|5)\d\d/.test(m.text()) && note(`console: ${m.text().slice(0, 200)}`, at));
        page.on('pageerror', (e) => note(`script: ${e.message}`, at));
        for (let next = waiting.shift(); next; next = waiting.shift()) {
            at = next[0];
            await page.setViewportSize({ width: 1366, height: 900 });
            const answer = await page.goto(site + next[1], { waitUntil: 'load', timeout: 60000 });
            const html = await page.content();
            if (!html.includes('site-header') || answer.status() === 500) note(`not drawn by Zenith (${answer.status()})`, at);
            if (process.env.PLANT) await page.evaluate(() => document.querySelector('main').insertAdjacentHTML('beforeend', '<h1>x</h1><p style="width:200vw;color:#ddd;background:#fff">faint</p><button style="height:10px;min-height:0;padding:0">x</button>'));
            for (const scheme of ['light', 'dark']) {
                await page.evaluate((s) => document.documentElement.setAttribute('data-scheme', s), scheme);
                for (const width of [320, 390, 820, 1366]) {
                    await page.setViewportSize({ width, height: 900 });
                    // Colours that ease from one scheme to the other are read once they have arrived.
                    await page.waitForTimeout(60);
                    for (const what of await page.evaluate(look)) note(what, `${at} ${width} ${scheme}`);
                    if (shots && (width === 1366 || width === 390)) await page.screenshot({ path: join(shots, `${at}-${width}-${scheme}.jpg`), type: 'jpeg', quality: 60, clip: { x: 0, y: 0, width, height: 1500 }, fullPage: true });
                }
            }
        }
    }),
);
await browser.close();
for (const [what, where] of problems) console.log(`${what}\n    ${where.length}: ${where.slice(0, 5).join('; ')}`);
console.log(problems.size ? `${problems.size} problems` : `${count} kinds of page, four widths, two schemes: nothing found.`);
process.exit(problems.size ? 1 : 0);
