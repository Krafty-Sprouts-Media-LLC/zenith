// The pictures in screenshots/ and icon.png, from a running preview (see preview.php): node tests/browser/screenshots.mjs
// Every story is made up (?demo) and every picture is drawn here, so nothing of a real site is published.
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const theme = fileURLToPath(new URL('../../', import.meta.url));
const root = resolve(process.env.TEME_ROOT ?? join(theme, '../../..'));
const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const site = process.env.PREVIEW ?? 'http://127.0.0.1:8196';
const draw = (wall, floor, things) =>
    `data:image/svg+xml,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 1000" width="1200" height="1000" preserveAspectRatio="xMidYMid slice"><rect width="1200" height="1000" fill="${wall}"/><rect y="740" width="1200" height="260" fill="${floor}"/>${things}</svg>`)}`;
const leaf = (x, y, turn, size, fill) => `<path transform="translate(${x} ${y}) rotate(${turn}) scale(${size})" d="M0 0C-70-60-70-190 0-270 70-190 70-60 0 0" fill="${fill}"/>`;
const pictures = {
    'Ten Plants': draw('#d5efe3', '#a7d8c2', `<circle cx="880" cy="270" r="130" fill="#fdf6d8"/>${[[-62, '#2f8f6b'], [62, '#2f8f6b'], [-34, '#3fae83'], [34, '#3fae83'], [0, '#56c596']].map(([t, f]) => leaf(560, 620, t, 1.55, f)).join('')}<path d="M400 600h320l-40 250H440z" fill="#f08a5d"/><path d="M384 580h352v64H384z" fill="#e57848"/><path d="M880 700h150l-20 150H900z" fill="#6366f1"/>${[-40, 0, 40].map((t) => leaf(955, 710, t, 0.7, '#2f8f6b')).join('')}`),
    'How to Change': draw('#ffe9d2', '#f7c999', '<path d="M330 850V560q0-150 170-150h230q150 0 150 150v290H760V700H450v150z" fill="#b8733f"/><path d="M700 260h190q80 0 80 90l60 20q10 90-90 90H760q-80 0-80-90z" fill="#c98550"/><path d="M700 250q-80 20-70 160 60 20 90-50z" fill="#8f5527"/><circle cx="860" cy="340" r="16" fill="#3b2412"/><circle cx="1020" cy="385" r="22" fill="#3b2412"/><path d="M335 580q-110-40-110-160" stroke="#b8733f" stroke-width="44" fill="none" stroke-linecap="round"/><path d="M930 770h220l-30 90H960z" fill="#4f46e5"/><path d="M960 770q80-60 160 0z" fill="#8f5527"/>'),
    'Wi-Fi': draw('#dbe8ff', '#b4cbf5', '<g fill="none" stroke="#3b6fe0" stroke-width="34" stroke-linecap="round"><path d="M330 400q270-250 540 0" opacity=".4"/><path d="M420 490q180-160 360 0" opacity=".7"/><path d="M505 575q95-80 190 0"/></g><rect x="330" y="690" width="540" height="130" rx="36" fill="#1e2a4a"/><circle cx="420" cy="755" r="16" fill="#56c596"/><circle cx="480" cy="755" r="16" fill="#56c596"/><circle cx="540" cy="755" r="16" fill="#f7c948"/><circle cx="600" cy="640" r="20" fill="#3b6fe0"/>'),
    'A Quieter': draw('#2b2a5c', '#1f1e47', '<circle cx="860" cy="250" r="120" fill="#fdf0c4"/><circle cx="810" cy="215" r="110" fill="#2b2a5c"/><g fill="#fdf0c4"><circle cx="300" cy="180" r="8"/><circle cx="480" cy="300" r="6"/><circle cx="620" cy="140" r="8"/><circle cx="220" cy="340" r="6"/></g><rect x="170" y="500" width="860" height="180" rx="40" fill="#5650b0"/><rect x="250" y="560" width="300" height="130" rx="50" fill="#f4f1ff"/><path d="M170 660h860v210H170z" fill="#a78bfa"/><path d="M170 660q215 90 430 0t430 0v60H170z" fill="#c4b5fd"/>'),
    'The Small': draw('#d8f0ff', '#8fce8a', `<circle cx="230" cy="220" r="100" fill="#ffd75e"/>${[180, 420, 660, 900].map((x, i) => `${[-30, 0, 30].map((t) => leaf(x + 60, 760, t, 0.9, '#3d9b56')).join('')}<circle cx="${x + 60}" cy="${470 + (i % 2) * 60}" r="62" fill="${['#f472b6', '#fb923c', '#a855f7', '#f472b6'][i]}"/><circle cx="${x + 60}" cy="${470 + (i % 2) * 60}" r="24" fill="#ffe9a8"/>`).join('')}<rect x="100" y="750" width="1000" height="120" rx="20" fill="#a86a3d"/>`),
    'Coffee': draw('#fbe4ec', '#e9b9c9', '<path d="M380 470h400v230q0 150-200 150T380 700z" fill="#fff"/><path d="M780 520h50q90 0 90 90t-90 90h-60" fill="none" stroke="#fff" stroke-width="40"/><ellipse cx="580" cy="475" rx="200" ry="44" fill="#6f4226"/><rect x="300" y="850" width="560" height="36" rx="18" fill="#c026d3"/><path d="M500 380q-50-70 0-140m80 140q-50-70 0-140m80 140q-50-70 0-140" stroke="#fff" stroke-width="22" fill="none" stroke-linecap="round" opacity=".85"/>'),
};
const browser = await chromium.launch();
const article = '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/';
const shots = [
    ['front', '/', 1280, 960],
    ['article', article, 1280, 960],
    ['category', '/category/features/', 1280, 960],
    ['dark', '/', 1280, 960, 'dark'],
    ['phone', '/', 390, 844],
];
for (const [name, path, width, height, scheme = 'light'] of shots) {
    const page = await browser.newPage({ viewport: { width, height }, deviceScaleFactor: width < 500 ? 2 : 1 });
    await page.goto(`${site}${path}?demo&bare`, { waitUntil: 'load' });
    await page.evaluate(async ([pictures, scheme]) => {
        document.documentElement.setAttribute('data-scheme', scheme);
        for (const name of document.querySelectorAll('.site-title-link span:last-child, .footer-brand span:last-child')) name.textContent = 'Zenith';
        for (const image of document.querySelectorAll('.card img, .article-picture img')) {
            const title = image.closest('.card, .article-head').querySelector('.card-title, .headline').textContent.trim();
            image.removeAttribute('srcset');
            image.removeAttribute('sizes');
            image.style.background = 'none';
            image.src = Object.entries(pictures).find(([start]) => title.startsWith(start))[1];
            await image.decode();
        }
        await document.fonts.ready;
    }, [pictures, scheme]);
    await page.screenshot({ path: join(theme, `screenshots/${name}.png`) });
    await page.close();
}
const page = await browser.newPage({ viewport: { width: 512, height: 512 } });
await page.setContent(`<style>body{margin:0}svg{display:block}</style>${readFileSync(join(theme, 'icon.svg'), 'utf8')}`);
await page.screenshot({ path: join(theme, 'icon.png'), omitBackground: true });
await browser.close();
