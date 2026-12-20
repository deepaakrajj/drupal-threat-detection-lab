// Headless browser check: console/CSP errors on key pages, then an editor login + save.
const puppeteer = require('puppeteer');
(async () => {
  const base = 'http://ddev-research-center-site-web';
  const b = await puppeteer.launch({ args: ['--no-sandbox'] });
  const p = await b.newPage();
  let errors = [];
  p.on('console', m => { if (m.type() === 'error') errors.push(m.text()); });
  p.on('pageerror', e => errors.push('JS: ' + e.message));
  let total = 0;
  for (const path of ['/', '/research', '/research/electrolysis', '/people', '/updates', '/lectures', '/search?keys=hydrogen', '/contact']) {
    errors = [];
    await p.goto(base + path, { waitUntil: 'networkidle0' });
    const csp = errors.filter(e => /Refused to|Content Security Policy/i.test(e));
    total += csp.length;
    console.log(`${path.padEnd(26)} console errors: ${errors.length}  CSP violations: ${csp.length}`);
    errors.forEach(e => console.log('    ' + e.slice(0, 160)));
  }
  console.log(`CSP violations total: ${total}`);
  await p.goto(process.env.ULI, { waitUntil: 'networkidle0' });
  await p.goto(base + '/node/' + process.env.NID + '/edit', { waitUntil: 'networkidle0' });
  await Promise.all([p.waitForNavigation({ waitUntil: 'networkidle0' }), p.click('#edit-submit')]);
  const ok = await p.$eval('body', el => /has been updated/i.test(el.innerText));
  console.log('Editor save test: ' + (ok ? 'PASS' : 'FAIL'));
  await b.close();
})();
