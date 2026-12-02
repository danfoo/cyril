// Exporte la plaquette en PDF A4 et en images PNG (une par page) pour WhatsApp / Instagram.
// Usage : node render.js
const { chromium } = require('playwright');
const path = require('path');
(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 900, height: 1200 }, deviceScaleFactor: 2 });
  await p.goto('file://' + path.join(__dirname, 'plaquette.html'), { waitUntil: 'networkidle' });
  await p.evaluate(() => document.fonts.ready);
  await p.waitForTimeout(800);
  const pages = await p.$$('.page');
  for (let i = 0; i < pages.length; i++) {
    await pages[i].screenshot({ path: path.join(__dirname, 'plaquette-page-' + (i + 1) + '.png') });
  }
  await p.pdf({ path: path.join(__dirname, 'wedding-rsvp-pass-plaquette-tarifaire.pdf'), format: 'A4', printBackground: true, preferCSSPageSize: true });
  await b.close();
  console.log(pages.length + ' pages');
})();
