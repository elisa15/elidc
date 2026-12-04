"""Build services-preview.html: the live Services page with the new layout ideas
(service chips, alternating rows with small built-in illustrations, a marketing
tools row and a closing panel). Static preview only; nothing here is deployed.

    python3 build-services-preview.py
"""
import html
import re
from pathlib import Path

here = Path(__file__).parent
page = (here / "services-live.html").read_text()

# ---------------------------------------------------------------- content
# Exact wording from the live engagements, plus the new "connect" row.
ROWS = [
    {
        "key": "move", "chip": "Move to Shopify", "title": "Move to Shopify",
        "who": "Stores on WooCommerce, Magento, Wix, Squarespace, VinCreative or WordPress that need to move to Shopify without losing rankings or sales.",
        "inc": ["Audit of the current store, content and integrations", "Product, customer and order migration", "301 redirect map and SEO checks", "Wine club and subscription integration where needed", "DNS, launch and Search Console"],
        "runs": "Audit and plan first, then a documented migration, a staged build, testing on every device, and a launch with redirects already in place.",
        "related": [("Boat O'Craigo", "#", "Winery with wine club"), ("Enerco", "#", "US manufacturer, 100+ SKUs"), ("Grand Teton Collection", "#", "WooCommerce to Shopify"), ("Frankland Estate", "#", "VinCreative to Shopify")],
        "art": "migrate",
    },
    {
        "key": "build", "chip": "Custom builds", "title": "Custom builds",
        "who": "Brands and SaaS teams that need a Shopify or WordPress site built properly, or a feature no app can handle.",
        "inc": ["UI/UX design and design systems", "Custom Shopify themes and sections in Liquid", "Wine clubs and B2B ordering", "Custom WordPress themes and API integrations", "Marketing sites for SaaS products"],
        "runs": "From the first audit to the final handover: plan it, document it, design it, build it, test it, ship it, and train your team on it.",
        # Shown by what was built, not the app's name; links still go to each card.
        "related": [("Winehub", "#", "Wine club platform site"), ("PerkRunner", "#", "Loyalty app site"), ("Flat Stacks", "#", "B2B ordering"), ("Suubee Premium", "#", "Live market data API")],
        "art": "browser",
    },
    {
        "key": "connect", "chip": "Marketing tools", "title": "Wired into your marketing tools",
        "who": "Teams whose marketing runs on HubSpot or Klaviyo, and who need the website to feed it instead of working around it.",
        "inc": ["Website forms that send leads straight into HubSpot", "Klaviyo signup forms and Shopify customer sync", "Tracking set up so you can see which pages convert"],
        "runs": "I build the site and connect it to the tools you already use, then test that every form, signup and order lands in the right place.",
        "related": [],
        "art": "hub",
        "draft": True,
    },
    {
        "key": "rescue", "chip": "Fix and speed up", "title": "Fix, secure and speed up",
        "who": "Sites that are slow, hacked, or breaking in ways nobody can explain.",
        "inc": ["Malware cleanup, recovery and hardening", "Core Web Vitals and Lighthouse audits", "Plugin and script audits", "Technical SEO"],
        "runs": "Diagnose first: find the real problem, fix it, then document what changed and what to watch.",
        "related": [("66-site performance programme", "#", "Agency portfolio, 66 sites")],
        "art": "terminal",
    },
    {
        "key": "care", "chip": "Look after", "title": "Look after",
        "who": "Businesses that want one developer who knows their site, for the long term.",
        "inc": ["Updates, fixes and changes as the business needs them", "Conversion and performance monitoring", "New features and launches with your team", "Training and handover docs"],
        "runs": "Ongoing, with one point of contact who already knows how your site is put together.",
        "related": [("Maria Nicola", "#", "Jewellery store care"), ("Capability Partners", "#", "Consultancy, since 2020")],
        "art": "checklist",
    },
]

# Related links: reuse the live hrefs where the page has them.
live_links = dict(
    (html.unescape(re.sub(r"<[^>]+>", "", m.group(2))).replace("→", "").strip(), m.group(1))
    for m in re.finditer(r'<a class="link-arrow" href="([^"]+)">(.*?)</a>', page, re.S)
)

TICK = '<i class="ok" aria-hidden="true">✓</i>'
WAIT = '<i class="wait" aria-hidden="true"></i>'

ART = {
    "migrate": f"""
<div class="mini mini-migrate" aria-hidden="true">
  <div class="mig-head">
    <span class="box">WooCommerce<br><small>Magento · Wix · WordPress</small></span>
    <span class="flow"><b></b></span>
    <span class="box to">Shopify<br><small>new store</small></span>
  </div>
  <p class="mini-label">Migration checklist</p>
  <ul class="ticks">
    <li>{TICK}Products and variants</li>
    <li>{TICK}Customers and order history</li>
    <li>{TICK}301 redirect map</li>
    <li>{TICK}SEO checks</li>
    <li class="pending">{WAIT}DNS and launch</li>
  </ul>
  <div class="bar"><span style="width:82%"></span></div>
</div>""",
    "browser": """
<div class="mini mini-browser" aria-hidden="true">
  <div class="chrome"><i></i><i></i><i></i><span>yourbrand.com</span></div>
  <div class="page">
    <div class="hero-blk"><b>Your next launch</b><s></s><s class="short"></s><em>Shop the range</em></div>
    <div class="cards"><span></span><span></span><span></span></div>
  </div>
  <div class="sections"><span>hero</span><span>collection</span><span>wine club</span><span>B2B</span></div>
</div>""",
    "hub": """
<div class="mini mini-hub" aria-hidden="true">
  <svg class="wires" viewBox="0 0 400 300" preserveAspectRatio="none">
    <path d="M200 150 L78 62"/><path d="M200 150 L322 62"/><path d="M200 150 L78 238"/><path d="M200 150 L322 238"/>
  </svg>
  <span class="core">Your site<small>Shopify · WordPress</small></span>
  <span class="node n1">HubSpot<small>leads and CRM</small></span>
  <span class="node n2">Klaviyo<small>email and SMS</small></span>
  <span class="node n3">Forms<small>enquiries</small></span>
  <span class="node n4">Orders<small>customers</small></span>
</div>""",
    "terminal": """
<div class="mini mini-term" aria-hidden="true">
  <div class="chrome"><i></i><i></i><i></i><span>~/rescue</span></div>
  <pre><span class="p">$</span> diagnose --site
<span class="g">✓</span> malware scan
<span class="g">✓</span> plugins and scripts audited
<span class="y">!</span> render-blocking scripts found
<span class="p">$</span> fix &amp;&amp; document
<span class="g">✓</span> fixed, with notes on what changed
<span class="p">$</span> <span class="cur"></span></pre>
</div>""",
    "checklist": f"""
<div class="mini mini-care" aria-hidden="true">
  <div class="care-head"><b>This month</b><span>one point of contact</span></div>
  <ul class="ticks">
    <li>{TICK}Updates applied and tested</li>
    <li>{TICK}Backups checked</li>
    <li>{TICK}Speed and conversion check</li>
    <li class="pending">{WAIT}New landing page with your team</li>
    <li class="pending">{WAIT}Handover notes updated</li>
  </ul>
</div>""",
}


def row_html(i, r):
    rel = ""
    if r["related"]:
        links = "".join(
            f'<a class="link-arrow" href="{html.escape(live_links.get(rel[0], rel[1]))}">{html.escape(rel[2] if len(rel) > 2 else rel[0])} <span class="arr" aria-hidden="true">→</span></a>'
            for rel in r["related"]
        )
        rel = f'<p class="related">{links}</p>'
    inc = "".join(f"<li>{html.escape(x)}</li>" for x in r["inc"])
    draft = '<span class="draft-flag">Draft wording: to confirm</span>' if r.get("draft") else ""
    return f"""
<article class="svc-row{' flip' if i % 2 else ''}" id="{r['key']}" data-reveal>
  <div class="svc-copy">
    <span class="svc-tag">$ {r['key']}</span>{draft}
    <h2>{html.escape(r['title'])}</h2>
    <p class="svc-who">{html.escape(r['who'])}</p>
    <details class="svc-more">
      <summary>What's included and how it runs</summary>
      <ul>{inc}</ul>
      <p>{html.escape(r['runs'])}</p>
    </details>
    {rel}
  </div>
  <div class="svc-art">{ART[r['art']]}</div>
</article>"""


chips = "".join(f'<a href="#{r["key"]}">{html.escape(r["chip"])}</a>' for r in ROWS)
chips_html = f'\n    <nav class="svc-chips" aria-label="Services on this page">{chips}</nav>'

rows_html = f"""<section class="sec light page-sec svc-sec">
  <div class="wrap">
    <div class="svc-rows">{''.join(row_html(i, r) for i, r in enumerate(ROWS))}
    </div>
  </div>
</section>"""

panel_html = """<section class="sec cta-panel-sec">
  <div class="wrap">
    <div class="cta-panel" data-reveal>
      <span class="spark s1" aria-hidden="true">✦</span><span class="spark s2" aria-hidden="true">✦</span>
      <h2>Have a project in mind?</h2>
      <p>Tell me what you're working with and where it's stuck. I'll tell you how I'd approach it.</p>
      <div class="ctas">
        <a class="btn btn-primary" href="https://elisaarmas.com/contact/">Schedule a call <span class="arr" aria-hidden="true">→</span></a>
        <a class="btn btn-ghost" href="https://elisaarmas.com/projects/">See my work</a>
      </div>
    </div>
  </div>
</section>"""

CSS = """
<style id="services-preview">
/* Hero chips */
.svc-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:30px}
.svc-chips a{font:500 13px/1 var(--font-mono);color:var(--paper);text-decoration:none;padding:11px 16px;border:1px solid var(--line-strong);border-radius:var(--radius-pill);background:rgba(255,255,255,.04);transition:border-color var(--dur-ui),background var(--dur-ui)}
.svc-chips a:hover{border-color:var(--magenta);background:rgba(255,47,177,.08)}

/* Alternating rows */
.svc-rows{display:grid;gap:clamp(70px,9vw,120px)}
.svc-row{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,6vw,80px);align-items:center;scroll-margin-top:calc(var(--nav-h) + 30px)}
.svc-row.flip .svc-art{order:-1}
.svc-tag{display:inline-block;font:500 12px/1 var(--font-mono);color:var(--accent-ink);border:1px solid rgba(176,18,122,.3);background:rgba(255,47,177,.06);border-radius:var(--radius-pill);padding:7px 12px}
.draft-flag{display:inline-block;margin-left:8px;font:500 11px/1 var(--font-mono);color:#8a5a00;background:#fde9b8;border-radius:var(--radius-pill);padding:7px 10px}
.svc-copy h2{font-size:clamp(30px,3.6vw,44px);line-height:1.08;margin:18px 0 16px}
.svc-who{font-size:clamp(17px,1.6vw,19px);color:var(--fg-muted);max-width:520px;margin:0 0 18px}
.svc-more{border-top:1px solid rgba(20,20,26,.12);border-bottom:1px solid rgba(20,20,26,.12);max-width:520px}
.svc-more summary{cursor:pointer;font:500 13px var(--font-mono);padding:14px 0;list-style:none;display:flex;justify-content:space-between;min-height:var(--tap);align-items:center}
.svc-more summary::-webkit-details-marker{display:none}
.svc-more summary::after{content:"+";font-size:18px;color:var(--accent-ink)}
.svc-more[open] summary::after{content:"–"}
.svc-more ul{margin:0 0 12px;padding-left:18px;color:var(--fg-muted)}
.svc-more li{margin:4px 0}
.svc-more p{color:var(--fg-muted);margin:0 0 16px}
.svc-row .related{display:flex;flex-wrap:wrap;gap:4px 20px;font-size:15px;margin-top:10px}

/* Illustration cards: always night, on cream */
.svc-art{position:relative}
.svc-art::before{content:"";position:absolute;inset:-8% -6%;background:radial-gradient(50% 50% at 50% 50%,rgba(139,47,255,.16),transparent 70%);z-index:0}
.mini{position:relative;z-index:1;background:linear-gradient(160deg,#1a1622 0%,var(--night-800) 60%);color:var(--paper);border:1px solid rgba(255,255,255,.1);border-radius:var(--radius-2xl);padding:clamp(22px,3vw,34px);box-shadow:var(--shadow-terminal);font:400 14px/1.5 var(--font-sans)}
.mini small{display:block;font:400 11px var(--font-mono);color:var(--haze);margin-top:4px}
.mini-label{font:500 11.5px var(--font-mono);letter-spacing:.1em;text-transform:uppercase;color:var(--haze);margin:22px 0 10px}
.ticks{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.ticks li{display:flex;gap:12px;align-items:center;padding:10px 12px;border:1px solid rgba(255,255,255,.07);border-radius:var(--radius-sm);background:rgba(255,255,255,.03)}
.ticks .ok{width:20px;height:20px;border-radius:6px;background:var(--grad);color:#fff;font:700 12px/20px var(--font-sans);text-align:center;font-style:normal;flex:none}
.ticks .wait{width:20px;height:20px;border-radius:6px;border:1.5px dashed var(--haze);flex:none}
.ticks .pending{color:var(--mist)}
.bar{height:6px;border-radius:99px;background:rgba(255,255,255,.08);margin-top:18px;overflow:hidden}
.bar span{display:block;height:100%;background:var(--grad);border-radius:99px}

.mig-head{display:grid;grid-template-columns:1fr 60px 1fr;align-items:center;gap:8px}
.mig-head .box{border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-md);padding:14px;font-weight:700;background:rgba(255,255,255,.03)}
.mig-head .box.to{border-color:rgba(255,47,177,.5);box-shadow:0 0 0 4px rgba(255,47,177,.08)}
.mig-head .flow{height:2px;background:linear-gradient(90deg,transparent,var(--magenta));position:relative}
.mig-head .flow b{position:absolute;right:-2px;top:-4px;border:5px solid transparent;border-left:8px solid var(--magenta)}

.mini-browser{padding:0;overflow:hidden}
.chrome{display:flex;gap:6px;align-items:center;padding:12px 16px;background:var(--shot-bar);border-bottom:1px solid rgba(255,255,255,.06)}
.chrome i{width:10px;height:10px;border-radius:50%;background:#ff5f57}.chrome i:nth-child(2){background:#febc2e}.chrome i:nth-child(3){background:#28c840}
.chrome span{margin-left:12px;font:400 11.5px var(--font-mono);color:var(--haze);background:rgba(255,255,255,.05);padding:4px 12px;border-radius:99px}
.mini-browser .page{padding:24px}
.hero-blk{border-radius:var(--radius-md);padding:22px;background:radial-gradient(80% 120% at 100% 0,rgba(255,47,177,.25),transparent 60%),rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06)}
.hero-blk b{display:block;font:600 20px var(--font-serif);font-style:italic;margin-bottom:12px}
.hero-blk s{display:block;height:7px;border-radius:9px;background:rgba(255,255,255,.12);margin:8px 0;width:80%}
.hero-blk s.short{width:55%}
.hero-blk em{display:inline-block;margin-top:12px;font:700 12px var(--font-sans);font-style:normal;padding:8px 14px;border-radius:99px;background:var(--grad-btn)}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:12px}
.cards span{height:64px;border-radius:var(--radius-sm);background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06)}
.sections{display:flex;flex-wrap:wrap;gap:6px;padding:0 24px 22px}
.sections span{font:500 11px var(--font-mono);color:var(--mint);border:1px solid rgba(126,226,184,.3);border-radius:var(--radius-xs);padding:4px 8px}

.mini-hub{height:340px;padding:0}
.mini-hub .wires{position:absolute;inset:0;width:100%;height:100%}
.mini-hub .wires path{stroke:rgba(255,47,177,.45);stroke-width:1.5;stroke-dasharray:4 5;fill:none;vector-effect:non-scaling-stroke}
.mini-hub .core,.mini-hub .node{position:absolute;transform:translate(-50%,-50%);text-align:center;font-weight:700;border-radius:var(--radius-md);background:var(--night-700);border:1px solid rgba(255,255,255,.12);padding:10px 14px;white-space:nowrap}
.mini-hub .core{left:50%;top:50%;padding:22px 26px;border-radius:50%;border-color:rgba(255,47,177,.55);box-shadow:0 0 0 10px rgba(255,47,177,.07),0 0 60px rgba(139,47,255,.35)}
.mini-hub .n1{left:19.5%;top:20.5%}.mini-hub .n2{left:80.5%;top:20.5%}.mini-hub .n3{left:19.5%;top:79.5%}.mini-hub .n4{left:80.5%;top:79.5%}

.mini-term{padding:0;overflow:hidden}
.mini-term pre{margin:0;padding:22px 24px 26px;font:400 13.5px/1.9 var(--font-mono);color:var(--term-text);white-space:pre-wrap}
.mini-term .p{color:var(--magenta)}.mini-term .g{color:var(--mint)}.mini-term .y{color:#febc2e}
.mini-term .cur{display:inline-block;width:8px;height:15px;background:var(--paper);vertical-align:-2px;animation:blink 1.1s steps(1) infinite}
@keyframes blink{50%{opacity:0}}

.care-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:16px;gap:12px}
.care-head b{font:600 20px var(--font-serif);font-style:italic}
.care-head span{font:400 11.5px var(--font-mono);color:var(--haze)}

/* Closing panel */
.cta-panel-sec{padding-top:clamp(60px,8vw,100px)}
.cta-panel{position:relative;overflow:hidden;text-align:center;border-radius:28px;padding:clamp(48px,7vw,90px) clamp(22px,5vw,60px);background:radial-gradient(60% 90% at 15% 0,rgba(255,47,177,.22),transparent 70%),radial-gradient(60% 90% at 90% 100%,rgba(139,47,255,.28),transparent 70%),var(--night-800);border:1px solid var(--line-strong)}
.cta-panel h2{font-size:var(--fs-section-h2)}
.cta-panel p{color:var(--lede);font-size:var(--fs-lede);max-width:560px;margin:16px auto 30px}
.cta-panel .ctas{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.cta-panel .spark{position:absolute;color:#febc2e;opacity:.8}
.cta-panel .s1{top:14%;right:12%;font-size:26px}.cta-panel .s2{top:30%;right:18%;font-size:14px}

@media (max-width:900px){
  .svc-row{grid-template-columns:1fr}
  .svc-row.flip .svc-art{order:0}
  .mini-hub{height:300px}
  .mini-hub .node{font-size:13px;padding:8px 10px}
}
@media (prefers-reduced-motion:reduce){.mini-term .cur{animation:none}}
</style>
"""

# ---------------------------------------------------------------- assemble
out = page
# 1. Chips under the lede.
out = re.sub(r'(<p class="lede">.*?</p>)', lambda m: m.group(1) + chips_html, out, count=1, flags=re.S)
# 2. Replace the engagements section.
out, n = re.subn(r'<section class="sec light page-sec">\s*<div class="wrap">\s*<div class="engagements">.*?</section>', rows_html, out, count=1, flags=re.S)
assert n == 1, "engagements section not found"
# 3. Replace the CTA strip with the closing panel.
out, n = re.subn(r'<section class="contact cta-strip">.*?</section>', panel_html, out, count=1, flags=re.S)
assert n == 1, "cta strip not found"
# 4. Styles, and a visible preview banner.
out = out.replace("</head>", CSS + "</head>", 1)
out = re.sub(r"<title>(.*?)</title>", r"<title>PREVIEW · \1</title>", out, count=1)
out = re.sub(r'(<meta name=.robots. content=.)[^"\']*', r"\1noindex, nofollow", out, count=1)

(here / "services-preview.html").write_text(out)
print("wrote services-preview.html", len(out))
