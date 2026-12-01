// Deterministic frame-by-frame render of a time range, piped to ffmpeg.
const { chromium } = require('playwright');
const { spawn } = require('child_process');
const [, , DIR, FROM, TO, OUT, HTML = 'video.html', W = '1920', H = '1080'] = process.argv;
const FPS = 30;
(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: +W, height: +H } });
  await p.goto('file://' + DIR + '/' + HTML, { waitUntil: 'networkidle' });
  await p.evaluate(() => document.fonts.ready);
  await p.waitForTimeout(500);
  const ff = spawn('ffmpeg', ['-y', '-v', 'error', '-f', 'image2pipe', '-framerate', String(FPS), '-c:v', 'mjpeg', '-i', '-', '-c:v', 'libx264', '-preset', 'medium', '-crf', '17', '-pix_fmt', 'yuv420p', OUT]);
  const first = Math.round(+FROM * FPS), last = Math.round(+TO * FPS);
  for (let f = first; f < last; f++) {
    await p.evaluate(t => window.seek(t), f / FPS);
    const buf = await p.screenshot({ type: 'jpeg', quality: 95 });
    if (!ff.stdin.write(buf)) { await new Promise(r => ff.stdin.once('drain', r)); }
    if ((f - first) % 150 === 0) { console.log(OUT.split('/').pop(), f - first, '/', last - first); }
  }
  ff.stdin.end();
  await new Promise(r => ff.on('close', r));
  await b.close();
})();
