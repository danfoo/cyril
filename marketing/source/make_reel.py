import os, re
D = os.path.dirname(os.path.abspath(__file__))
s = open(os.path.join(D, 'video.html')).read()

# Stage & canvas size.
s = s.replace('html,body{width:1920px;height:1080px;', 'html,body{width:1080px;height:1920px;')
s = s.replace('#stage{position:relative;width:1920px;height:1080px;', '#stage{position:relative;width:1080px;height:1920px;')
s = s.replace('canvas#fx{position:absolute;inset:0;width:1920px;height:1080px;', 'canvas#fx{position:absolute;inset:0;width:1080px;height:1920px;')
s = s.replace('<canvas id="fx" width="1920" height="1080"></canvas>', '<canvas id="fx" width="1080" height="1920"></canvas>')

# Particles: use the vertical size.
s = s.replace("const cv = document.getElementById('fx'), cx = cv.getContext('2d');", "const cv = document.getElementById('fx'), cx = cv.getContext('2d'); const W = 1080, H = 1920;")
s = s.replace("x: rnd(i) * 1920, y: rnd(i + 500) * 1080", "x: rnd(i) * W, y: rnd(i + 500) * H")
s = s.replace("x: rnd(i + 3000) * 2100 - 90, y0: rnd(i + 3100) * 1300", "x: rnd(i + 3000) * (W + 180) - 90, y0: rnd(i + 3100) * (H + 220)")
s = s.replace("cx.clearRect(0, 0, 1920, 1080);", "cx.clearRect(0, 0, W, H);")
s = s.replace("const y = ((d.y - t * d.s) % 1080 + 1080) % 1080;", "const y = ((d.y - t * d.s) % H + H) % H;")
s = s.replace("const y = ((p.y0 + t * p.v) % 1300) - 110;", "const y = ((p.y0 + t * p.v) % (H + 220)) - 110;")

# Letter split by words (so long lines wrap on a narrow screen).
s = s.replace(
    "document.querySelectorAll('.split').forEach(el => { el.innerHTML = [...el.textContent].map(c => `<span>${c === ' ' ? '&nbsp;' : c}</span>`).join(''); });",
    "document.querySelectorAll('.split').forEach(el => { el.innerHTML = el.textContent.split(' ').map(w => `<span class=\"w\" style=\"display:inline-block;white-space:nowrap\">${[...w].map(c => `<span>${c}</span>`).join('')}</span>`).join(' '); });")
s = s.replace("from('#s1a span',", "from('#s1a span span',")

# ---------- S2 (problèmes) : nouvelle mise en page verticale, centrée ----------
import re as _re
s2_html = """<section class="scene" id="s2">
		<div class="center kicker" id="s2k" style="top:420px">Sans outil adapté</div>
		<div class="center script" id="s2t" style="top:470px;font-size:120px;line-height:1.1">Le casse-tête…</div>
		<div class="pain" id="c1" style="top:720px"><i>📋</i><span>Des listes Excel<br>interminables</span><em>✕</em></div>
		<div class="pain" id="c2" style="top:920px"><i>💬</i><span>Des réponses perdues<br>dans les messages</span><em>✕</em></div>
		<div class="pain" id="c3" style="top:1120px"><i>⏳</i><span>Des relances<br>sans fin</span><em>✕</em></div>
		<div class="pain" id="c4" style="top:1320px"><i>🚪</i><span>Des files d’attente<br>à l’entrée</span><em>✕</em></div>
	</section>"""
s, n = _re.subn(r'<section class="scene" id="s2">.*?</section>', s2_html, s, count=1, flags=_re.S)
assert n == 1
s2_css = """
.pain{position:absolute;left:110px;width:860px;height:170px;box-sizing:border-box;padding:0 36px;border-radius:30px;background:#fffdf9;color:var(--ink);display:flex;align-items:center;gap:30px;box-shadow:0 30px 60px -24px rgba(0,0,0,.7)}
.pain i{flex:none;width:100px;height:100px;border-radius:50%;background:#f5ebdd;display:flex;align-items:center;justify-content:center;font-size:50px;font-style:normal}
.pain span{flex:1;font:500 35px/1.3 Montserrat;text-align:left}
.pain em{flex:none;width:70px;height:70px;border-radius:50%;background:#c0545f;color:#fff;display:flex;align-items:center;justify-content:center;font:700 34px Montserrat;font-style:normal;box-shadow:0 10px 24px -8px rgba(192,84,95,.8)}
"""
s = s.replace('</style>', s2_css + '</style>', 1)
old_tl = s[s.index("['c1', 'c2', 'c3', 'c4'].forEach((c, i) => tl.from('#' + c, { autoAlpha: 0, scale: .6"):s.index("tl.to('#s2k', { autoAlpha: 0, duration: .4 }, 12.2);")]
new_tl = """tl.from('#s2t', { autoAlpha: 0, y: 30, filter: 'blur(10px)', duration: .9 }, 6.3);
['c1', 'c2', 'c3', 'c4'].forEach((c, i) => tl.from('#' + c, { autoAlpha: 0, x: i % 2 ? 260 : -260, duration: .8, ease: 'power3.out' }, 6.8 + i * .9));
['c1', 'c2', 'c3', 'c4'].forEach((c, i) => tl.from('#' + c + ' em', { scale: 0, rotation: -90, duration: .5, ease: 'back.out(2.6)' }, 10.2 + i * .25)
  .to('#' + c + ' span', { opacity: .38, duration: .4 }, 10.2 + i * .25)
  .to('#' + c + ' i', { filter: 'grayscale(1)', opacity: .6, duration: .4 }, 10.2 + i * .25));
tl.to(['#c1', '#c2', '#c3', '#c4'], { autoAlpha: 0, x: (i) => i % 2 ? 900 : -900, stagger: .08, duration: .6, ease: 'power3.in' }, 11.8)
  .to('#s2t', { autoAlpha: 0, y: -30, duration: .5 }, 12.0);
"""
s = s.replace(old_tl, new_tl)

# Vertical layout overrides (inline positions are overridden by id).
css = """
/* ---------- Vertical 9:16 layout ---------- */
.feature-title{font-size:84px}
.feature-text{font-size:33px;max-width:920px}
.phone{zoom:1.08}
.center{padding:0 70px}
#ring1{top:470px!important}
#s1a{top:700px!important;font-size:92px!important;line-height:1.15}
#s1b{top:1010px!important;font-size:50px!important}
#s3 > div:not(.phone){left:80px!important;top:250px!important;width:920px!important;text-align:center}
#s3t{font-size:104px!important}
#s3s{font-size:40px!important}
#p3{left:313px!important;top:880px!important}
#s4 > div:not(.phone):not(.gauge){left:80px!important;top:140px!important}
#p4{left:110px!important;top:640px!important}
#p4b{left:540px!important;top:690px!important}
#g4{left:120px!important;top:1590px!important;width:840px!important;padding:26px 34px!important}
#g4 .row{margin-bottom:14px}
#s5 > div:nth-of-type(2){left:80px!important;top:140px!important}
#x5{max-width:920px!important}
#p5{left:60px!important;top:640px!important}
#b5a{left:470px!important;top:900px!important;max-width:560px;font-size:23px}
#b5b{left:560px!important;top:1290px!important}
#ch1{left:520px!important;top:1530px!important}
#ch2{left:680px!important;top:1530px!important}
#ch3{left:840px!important;top:1530px!important}
#s6 > div:not(.phone){left:80px!important;top:140px!important}
#p6{left:313px!important;top:880px!important}
#s7 > div:not(#card3d){left:80px!important;top:140px!important}
#card3d{left:240px!important;top:760px!important}
#s8 > div:not(.phone){left:80px!important;top:120px!important}
#p8{left:313px!important;top:930px!important}
#k9{top:200px!important}
#t9{top:240px!important;font-size:76px!important}
.tile{width:460px!important;height:240px!important;padding:26px!important;gap:18px!important}
.tile .ic{width:80px;height:80px;font-size:38px}
.tile b{font-size:25px}
.tile small{font-size:20px}
#tl1{left:60px!important;top:520px!important}
#tl2{left:560px!important;top:520px!important}
#tl3{left:60px!important;top:800px!important}
#tl4{left:560px!important;top:800px!important}
#tl5{left:60px!important;top:1080px!important}
#tl6{left:560px!important;top:1080px!important}
#k10{top:420px!important}
#be1{left:330px!important;top:560px!important}
#be2{left:330px!important;top:860px!important}
#be3{left:330px!important;top:1160px!important}
#q10{top:1490px!important}
#ring2{top:470px!important}
#t11{top:740px!important;font-size:86px!important;white-space:nowrap}
#s11s{top:930px!important;font-size:42px!important}
#b11{top:1120px!important}
"""
s = s.replace('</style>', css + '</style>', 1)
open(os.path.join(D, 'video-reel.html'), 'w').write(s)
print('reel html ok')
