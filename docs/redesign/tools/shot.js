// Card screenshot of a live site at the card ratio (1440x846 ≈ 1200x705).
//   node docs/redesign/tools/shot.js <puppeteer-core path> <out.png> <url>
const puppeteer = require(process.argv[2]);
(async () => {
  const b = await puppeteer.launch({ executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome', headless: 'new' });
  const p = await b.newPage();
  await p.setViewport({ width: 1440, height: 846 });
  await p.goto(process.argv[4], { waitUntil: 'networkidle2', timeout: 45000 }).catch(e => console.log('goto', e.message));
  await new Promise(r => setTimeout(r, 2500));
  // Close an age gate or cookie banner if one is showing.
  await p.evaluate(() => {
    const b = [...document.querySelectorAll('button, a')].find(el => /^(yes,? enter|i am 18|enter site|accept)/i.test((el.innerText || '').trim()) && el.offsetParent);
    if (b) b.click();
  });
  await new Promise(r => setTimeout(r, 2500));
  await p.screenshot({ path: process.argv[3] });
  await b.close();
})();
