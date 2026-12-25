// Screenshots for the /telegram-bots pages, one set per salon type (config/bots-trades.json).
// Needs the product repo's demo running: in its miniapp/ folder `npx vite --port 5199`.
// Usage: MINIAPP=/path/to/miniapp node scripts/capture-bot-screens.mjs [trade ...]
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';

const root = new URL('..', import.meta.url).pathname;
const app = process.env.MINIAPP;
if (!app) throw new Error('set MINIAPP to the product miniapp folder (it provides Playwright and the demo)');
const { chromium } = await import(`${app}/node_modules/@playwright/test/index.mjs`);
const URL_ = 'http://localhost:5199/?mock=1';
const trades = JSON.parse(readFileSync(`${root}config/bots-trades.json`, 'utf8'));
const lash = trades.lashes;
const only = process.argv.slice(2);
const browser = await chromium.launch();
const encoder = await browser.newPage();

async function webp(png, w, h, path) {
  const url = await encoder.evaluate(async ([d, w, h]) => {
    const i = new Image(); i.src = d; await i.decode();
    const c = document.createElement('canvas'); c.width = w; c.height = h; c.getContext('2d').drawImage(i, 0, 0, w, h);
    return c.toDataURL('image/webp', 0.86);
  }, ['data:image/png;base64,' + png.toString('base64'), w, h]);
  writeFileSync(path, Buffer.from(url.split(',')[1], 'base64'));
}

/** Swap the demo's lash studio for this trade's sample studio, in the mock modules only. */
function rewrite(src, t, lang) {
  const L = lang === 'cs' ? 'cs' : 'en';
  const esc = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  // long service first: ids 1, 2, 3 of the demo
  lash.services.forEach((s, i) => {
    const n = t.services[i];
    src = src.replace(new RegExp(`(name: ['"]${esc(s.en)}['"][\\s\\S]{0,160}?duration_min: )[\\d_.e]+`, 'g'), `$1${n.min}`);
    src = src.replace(new RegExp(`(name: ['"]${esc(s.en)}['"][\\s\\S]{0,200}?price: )[\\d_.e]+`, 'g'), `$1${n.price}`);
  });
  const map = [
    [lash.note.en, t.note[L]],
    ['Doplnění vyžaduje už nalepené řasy. Bez nich může být potřeba nové nalepení; rozhodne mistrová.', t.note.cs],
    ['Lash Studio Praha', `${t.studio} Praha`], ['Lash Studio', t.studio], [lash.desc.en, t.desc[L]],
    ...lash.services.map((s, i) => [s.en, t.services[i][L]]),
    ['Classic lashes', t.services[0][L]], ['Volume lashes', t.services[1][L]], ['Lifting', t.services[2][L]],
    ['Ask the master', L === 'cs' ? 'Zeptejte se nás' : 'Ask us'],
  ];
  for (const [from, to] of map) src = src.split(from).join(to.replace(/'/g, '’'));
  return src;
}

async function page(t, lang, viewport, scale, dark) {
  const p = await browser.newPage({ viewport, deviceScaleFactor: scale, colorScheme: dark ? 'dark' : 'light' });
  p.shotSuffix = dark ? '-dark' : '';
  await p.route('**/telegram-web-app.js', (r) => r.fulfill({ body: '' }));
  // brand blue instead of Telegram's default purple
  await p.route(/\/src\/theme\.ts/, async (route) => {
    const res = await route.fetch();
    await route.fulfill({ response: res, body: (await res.text()).replace(/#8774e1|#50a8eb/gi, '#2f6bff').replace(/#2678b6/gi, '#2459d6') });
  });
  if (t !== lash || lang === 'cs') {
    await p.route(/\/dev\/mock[A-Za-z]*\.ts/, async (route) => {
      const res = await route.fetch();
      await route.fulfill({ response: res, body: rewrite(await res.text(), t, lang) });
    });
  }
  return p;
}

for (const [slug, t] of Object.entries(trades)) {
  if (only.length && !only.includes(slug)) continue;
  for (const lang of ['en', 'cs']) {
    const out = `${root}public/assets/bots-tm/t/${slug}/${lang}`;
    mkdirSync(out, { recursive: true });
    const wait = (p) => p.waitForTimeout(900);
    const stale = [];
    const shot = async (p, name, w, h) => {
      await wait(p);
      // the lash preset's own booking warning does not belong on another trade's screen (it is compiled into the app, so swap it on the page)
      if (t !== lash) {
        await p.evaluate(([from, to]) => {
          const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
          for (let n = w.nextNode(); n; n = w.nextNode()) if (from.some((f) => n.nodeValue.includes(f))) n.nodeValue = to;
        }, [['A fill needs existing', 'Doplnění vyžaduje'], t.note[lang]]);
      }
      const text = await p.locator('body').innerText();
      if (slug !== 'lashes' && /lash|řas|fill needs|nalep/i.test(text)) stale.push(`${name}: ${text.split('\n').find((l) => /lash|řas|fill needs|nalep/i.test(l))}`);
      await webp(await p.screenshot(), w, h, `${out}/${name}${p.shotSuffix}.webp`);
    };

    for (const theme of ['light', 'dark']) {   // the site shows <name>.webp in the light theme and <name>-dark.webp in the dark one
      const dark = theme === 'dark';
      // phone: 390x844 @2x, the top 54 pt stay empty for the drawn status bar
      let p = await page(t, lang, { width: 390, height: 844 }, 2, dark);
      const phone = `${URL_}&theme=${theme}&safe=54,0&lang=${lang}`;
      await p.goto(phone); await p.waitForTimeout(1500);
      await shot(p, 'c-home', 780, 1688);
      await p.getByText(t.services[1][lang]).first().click(); await shot(p, 'c-slots', 780, 1688);
      await p.getByText('11:00', { exact: true }).first().click();
      await p.locator('button', { hasText: /^(Continue|Pokračovat)$/ }).click(); await shot(p, 'c-summary', 780, 1688);
      await p.goto(phone); await p.waitForTimeout(1200);
      await p.getByText(lang === 'cs' ? /^(Karta)$/ : /^Card$/).last().click(); await shot(p, 'c-card', 780, 1688);
      await p.goto(`${phone}&role=owner&staff=2`); await p.waitForTimeout(1500);
      await shot(p, 'a-today', 780, 1688);
      await p.getByText(lang === 'cs' ? 'Kalendář' : 'Calendar', { exact: true }).last().click(); await shot(p, 'a-calendar', 780, 1688);
      await p.goto(`${phone}&role=owner&staff=2`); await p.waitForTimeout(1500);
      await p.getByText(/300\s*(Kč|CZK)[^·]*·/).first().click(); await shot(p, 'a-payments', 780, 1688);
      await p.close();

      // computer: 1440x900
      p = await page(t, lang, { width: 1440, height: 900 }, 2, dark);
      await p.goto(`${URL_}&role=owner&staff=2&theme=${theme}&lang=${lang}`); await p.waitForTimeout(1500);
      await shot(p, 'd-today', 1440, 900);
      const side = p.getByTestId('adm-side').locator('button');
      await side.filter({ hasText: lang === 'cs' ? 'Kalendář' : 'Calendar' }).first().click(); await shot(p, 'd-calendar', 1440, 900);
      await side.filter({ hasText: lang === 'cs' ? 'Objednávky' : 'Orders' }).first().click(); await shot(p, 'd-orders', 1440, 900);
      await side.filter({ hasText: lang === 'cs' ? /^Klienti$/ : /^Clients$/ }).last().click(); await shot(p, 'd-clients', 1440, 900);   // last: the menu's section header has the same name
      await p.close();
    }
    console.log(slug, lang, stale.length ? 'STALE ' + stale.join(' | ') : 'ok');
  }
}
// dark versions of the lash demo's computer screens shown on /telegram-bots/features (the light ones were captured by hand)
if (!only.length || only.includes('features')) {
  const p = await page(lash, 'en', { width: 1440, height: 900 }, 2, true);
  await p.goto(`${URL_}&role=owner&staff=2&theme=dark&lang=en`); await p.waitForTimeout(1500);
  const side = p.getByTestId('adm-side').locator('button');
  const open = async (label) => { await side.filter({ hasText: label }).last().click(); await p.waitForTimeout(900); };
  const save = async (name) => { await p.waitForTimeout(900); await webp(await p.screenshot(), 1440, 900, `${root}public/assets/bots-tm/${name}-dark.webp`); };
  await save('d-today');
  for (const [label, name] of [['Calendar', 'd-calendar'], ['Settings', 'd-settings'], ['Orders', 'l-orders'], [/^Clients$/, 'l-clients'], ['Tasks', 'd-tasks'], ['Checklists', 'd-checklists'], ['Approvals', 'd-approvals'], ['Inventory', 'l-equipment']]) {
    await open(label);
    if (name === 'l-equipment') await p.getByText('Equipment', { exact: true }).first().click();
    await save(name);
  }
  console.log('features dark ok');
  await p.close();
}
await browser.close();
