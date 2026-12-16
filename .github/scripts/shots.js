const { chromium } = require('playwright');
const fs = require('fs');
(async () => {
  const urls = fs.readFileSync('out/urls.txt', 'utf8').split('\n').filter(Boolean);
  fs.mkdirSync('out/shots', { recursive: true });
  const b = await chromium.launch();
  for (const [name, vp] of [['desktop', { width: 1440, height: 900 }], ['mobile', { width: 390, height: 844 }]]) {
    const p = await b.newPage({ viewport: vp });
    for (const u of urls) {
      const f = u.replace(/https?:\/\/[^/]+\//, '').replace(/\/$/, '').replace(/[^a-zA-Z0-9]+/g, '_') || 'home';
      try {
        await p.goto(u, { waitUntil: 'networkidle', timeout: 60000 });
        await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 100)); } window.scrollTo(0, 0); });
        await p.waitForTimeout(1500);
        await p.screenshot({ path: `out/shots/${f}-${name}.jpg`, fullPage: true, type: 'jpeg', quality: 60 });
      } catch (e) { console.log('fail', u, e.message); }
    }
  }
  await b.close();
})();
