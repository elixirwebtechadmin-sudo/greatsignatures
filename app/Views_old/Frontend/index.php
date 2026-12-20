<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Business Times UK</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:#0b1440;
    --navy-light:#152363;
    --navy-mid:#1a2d70;
    --red:#e8232a;
    --red-dark:#c81212;
    --gold:#f5c400;
    --gray-text:#5a6072;
    --bg-soft:#f5f6fa;
    --promo-bg:#fdeaec;
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  html { scroll-behavior:smooth; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1,h2,h3 { font-family:'Playfair Display', serif; }
  button { font-family:inherit; cursor:pointer; }

  /* ============ NAVBAR (Tata AIA style) ============ */
  .navbar { display:flex; align-items:center; justify-content:space-between; padding:14px 32px; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.06); position:relative; z-index:50; }
  .nav-left { display:flex; align-items:center; gap:14px; }
  .logo-badge { width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--navy),var(--navy-light)); display:flex; align-items:center; justify-content:center; color:var(--gold); font-weight:800; font-size:16px; flex-shrink:0; }
  .logo-text { font-weight:800; font-size:19px; color:var(--navy); letter-spacing:.2px; white-space:nowrap; }
  .logo-text span { color:var(--red-dark); }

  .nav-menu { display:flex; align-items:center; gap:30px; margin-left:26px; }
  .nav-item { position:relative; }
  .nav-item > a { display:flex; align-items:center; gap:5px; font-size:14.5px; font-weight:600; color:#2b2f45; padding:8px 0; }
  .nav-item > a::after { content:'▾'; font-size:10px; color:#888; transition:transform .2s; }
  .nav-item:hover > a { color:var(--red-dark); }
  .nav-item:hover > a::after { transform:rotate(180deg); color:var(--red-dark); }

  /* Dropdown panel */
  .dropdown-panel { position:absolute; top:100%; left:0; margin-top:14px; background:#fff; border-radius:14px; box-shadow:0 16px 40px rgba(20,25,60,.16); padding:14px; width:290px; opacity:0; visibility:hidden; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease, visibility .2s; z-index:80; }
  .nav-item:hover .dropdown-panel { opacity:1; visibility:visible; transform:translateY(0); }
  .dropdown-panel::before { content:''; position:absolute; top:-7px; left:28px; width:14px; height:14px; background:#fff; transform:rotate(45deg); }
  .dd-item { display:flex; align-items:center; gap:14px; padding:11px 10px; border-radius:9px; transition:background .15s; }
  .dd-item:hover { background:var(--bg-soft); }
  .dd-icon { width:36px; height:36px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
  .dd-label { font-size:13.5px; font-weight:600; color:#2b2f45; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .dd-badge { background:var(--promo-bg); color:var(--red-dark); font-size:9.5px; font-weight:800; padding:3px 8px; border-radius:10px; border:1px solid #f3c3c6; letter-spacing:.3px; }

  .nav-right { display:flex; align-items:center; gap:18px; }
  .btn-solid { background:var(--red-dark); color:#fff; border:none; padding:11px 22px; border-radius:24px; font-weight:700; font-size:14px; transition:background .2s; }
  .btn-solid:hover { background:var(--red); }
  .btn-outline { background:#fff; color:var(--red-dark); border:1.5px solid var(--red-dark); padding:10px 20px; border-radius:24px; font-weight:700; font-size:14px; transition:.2s; }
  .btn-outline:hover { background:var(--promo-bg); }
  .icon-btn { width:22px; height:22px; display:flex; align-items:center; justify-content:center; color:var(--navy); font-size:17px; background:none; border:none; }
  .nav-icons { display:flex; align-items:center; gap:16px; }
  .hamburger-icon { display:flex; flex-direction:column; gap:4px; background:none; border:none; cursor:pointer; }
  .hamburger-icon span { width:22px; height:2.5px; background:var(--navy); border-radius:2px; }

  .mobile-nav-toggle { display:none; }

  /* ============ Promo strip ============ */
  .promo-strip { display:flex; align-items:center; gap:14px; background:var(--promo-bg); padding:13px 32px; }
  .promo-icon { font-size:16px; flex-shrink:0; }
  .promo-text { flex:1; font-size:14px; color:#5a2027; font-weight:500; }
  .promo-btn { background:var(--navy); color:#fff; border:none; padding:9px 18px; border-radius:20px; font-size:12.5px; font-weight:700; letter-spacing:.4px; white-space:nowrap; flex-shrink:0; }
  .promo-close { background:none; border:none; font-size:16px; color:#8a5a60; flex-shrink:0; }

  /* ============ HERO (Tata AIA style banner) ============ */
  .hero-banner { position:relative; margin:18px 32px; border-radius:20px; overflow:hidden; background:linear-gradient(120deg, var(--navy) 0%, var(--navy-mid) 55%, #3a2a72 100%); min-height:460px; display:flex; align-items:center; }
  .hero-inner { display:flex; align-items:center; justify-content:space-between; width:100%; padding:50px 56px; gap:30px; }
  .hero-left { max-width:520px; color:#fff; flex-shrink:0; }
  .hero-tag { font-size:19px; font-style:italic; font-weight:600; margin-bottom:10px; color:#e8ecff; font-family:'Playfair Display',serif; }
  .hero-headline { font-size:38px; font-weight:800; line-height:1.25; margin-bottom:26px; font-family:'Inter',sans-serif; }
  .hero-headline sup { font-size:16px; }
  .hero-stats { display:flex; border:1px solid rgba(255,255,255,.35); border-radius:12px; overflow:hidden; margin-bottom:26px; }
  .hero-stats > div { flex:1; padding:16px 18px; font-size:14.5px; font-weight:700; }
  .hero-stats > div:first-child { border-right:1px solid rgba(255,255,255,.35); }
  .hero-cta-row { display:flex; align-items:center; gap:22px; margin-bottom:22px; flex-wrap:wrap; }
  .hero-know-btn { background:#fff; color:var(--red-dark); border:none; padding:14px 28px; border-radius:8px; font-weight:800; font-size:15px; }
  .hero-hashtag { font-style:italic; font-size:15px; color:#e8ecff; font-weight:600; }
  .hero-footnote { font-size:11px; color:#b9c0e8; line-height:1.6; max-width:600px; }

  .hero-right { position:relative; flex-shrink:0; display:flex; align-items:center; justify-content:center; }
  .hero-right img { width:340px; height:340px; object-fit:cover; border-radius:16px; }
  .hero-badge-card { position:absolute; top:-14px; right:-24px; background:#fff; border-radius:10px; padding:14px 18px; box-shadow:0 10px 26px rgba(0,0,0,.25); width:200px; }
  .hero-badge-card .b-eyebrow { font-size:9px; color:#999; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
  .hero-badge-card .b-name { font-size:13px; font-weight:800; color:var(--navy); }
  .hero-badge-card .b-name2 { font-size:13px; font-weight:800; color:var(--red-dark); margin-bottom:2px; }

  .hero-dots { position:absolute; bottom:20px; left:56px; display:flex; gap:6px; }
  .hero-dots span { width:22px; height:5px; border-radius:3px; background:rgba(255,255,255,.35); }
  .hero-dots span:first-child { background:#fff; }

  .float-call-widget { position:fixed; right:24px; top:50%; transform:translateY(-50%); background:#fff; border-radius:14px; box-shadow:0 8px 24px rgba(0,0,0,.18); padding:16px 18px; display:flex; align-items:center; gap:12px; z-index:60; max-width:230px; }
  .float-call-widget .call-icon { width:38px; height:38px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  .float-call-widget .call-text { font-size:12px; color:#444; line-height:1.4; }
  .float-call-widget .call-text b { color:var(--navy); font-size:14px; display:block; }
  .float-call-widget .call-close { position:absolute; top:6px; right:8px; font-size:12px; color:#999; background:none; border:none; }

  /* ============ Sections below hero (existing content) ============ */
  .section-pad { padding:44px 20px; max-width:1240px; margin:0 auto; }
  .section-title { font-size:24px; color:var(--navy); border-left:5px solid var(--red); padding-left:14px; margin-bottom:26px; font-weight:800; }

  .grid3 { display:grid; grid-template-columns:repeat(3,1fr); gap:26px; }
  .card { background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 14px rgba(20,25,60,.06); border:1px solid #f0f0f3; transition:transform .25s ease, box-shadow .25s ease; }
  .card:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(20,25,60,.13); }
  .card .img-wrap { overflow:hidden; height:190px; }
  .card img { width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
  .card:hover img { transform:scale(1.07); }
  .card-body { padding:18px 20px 22px; }
  .card h3 { font-size:18px; line-height:1.35; margin-bottom:10px; color:var(--navy); }
  .card p { font-size:13.5px; color:var(--gray-text); line-height:1.6; margin-bottom:14px; }
  .read-more { color:var(--red-dark); font-size:12px; font-weight:800; letter-spacing:.6px; display:inline-flex; align-items:center; gap:6px; }
  .read-more::after { content:'→'; transition:transform .2s; }
  .read-more:hover::after { transform:translateX(4px); }

  .banner-full { max-width:1240px; margin:10px auto; padding:0 20px; }
  .banner-full img { width:100%; border-radius:10px; }

  .special { display:grid; grid-template-columns:38% 62%; gap:30px; align-items:stretch; }
  .special .img-box { border-radius:10px; overflow:hidden; }
  .special img { width:100%; height:100%; min-height:300px; object-fit:cover; }
  .special .tag { color:#999; font-size:12px; margin-bottom:8px; font-weight:600; letter-spacing:.4px; }
  .special h2 { color:var(--navy); font-size:24px; margin-bottom:18px; line-height:1.35; }
  .special ul { list-style:none; }
  .special li { display:flex; gap:12px; padding:13px 0; border-top:1px solid #eee; font-size:13.5px; color:#4a4f63; line-height:1.55; }
  .special li:first-child { border-top:none; }
  .special li:before { content:"→"; color:var(--red-dark); font-weight:800; flex-shrink:0; }

  .double-banner { display:grid; grid-template-columns:1fr 1fr; gap:20px; max-width:1240px; margin:10px auto; padding:0 20px; }
  .double-banner img { width:100%; height:150px; object-fit:cover; border-radius:10px; }

  footer { background:linear-gradient(160deg, var(--navy) 0%, #060c30 100%); color:#c7ceec; padding:50px 24px 24px; margin-top:20px; }
  .footer-cols { display:flex; justify-content:space-between; max-width:1240px; margin:0 auto; flex-wrap:wrap; gap:28px; }
  .footer-cols div { display:flex; flex-direction:column; gap:9px; font-size:13.5px; min-width:150px; }
  .footer-cols div a:hover { color:var(--gold); }
  .footer-bottom { background:linear-gradient(90deg,var(--red),var(--red-dark)); color:#fff; text-align:center; padding:18px; font-size:13px; margin-top:34px; }
  .footer-bottom .socials { margin-top:12px; display:flex; justify-content:center; gap:12px; }
  .footer-bottom .socials span { width:28px; height:28px; border-radius:50%; background:#fff; color:var(--red-dark); display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:800; }

  /* ================= RESPONSIVE ================= */
  @media (max-width: 1100px) {
    .nav-menu { display:none; }
    .mobile-nav-toggle { display:flex; }
    .hero-right img { width:260px; height:260px; }
    .hero-badge-card { width:170px; padding:10px 14px; right:-10px; }
  }

  @media (max-width: 1100px) {
    .nav-menu.mobile-open { display:flex; flex-direction:column; align-items:flex-start; position:absolute; top:64px; left:0; right:0; background:#fff; padding:16px 24px; box-shadow:0 8px 20px rgba(0,0,0,.1); gap:6px; margin-left:0; z-index:90; max-height:75vh; overflow-y:auto; }
    .nav-menu.mobile-open .nav-item { width:100%; }
    .nav-menu.mobile-open .dropdown-panel { position:static; opacity:1; visibility:visible; transform:none; box-shadow:none; width:100%; margin-top:4px; display:none; }
    .nav-menu.mobile-open .dropdown-panel::before { display:none; }
    .nav-menu.mobile-open .nav-item.open .dropdown-panel { display:block; }
  }

  @media (max-width: 960px) {
    .grid3 { grid-template-columns:repeat(2,1fr); }
    .special { grid-template-columns:1fr; }
    .special .img-box img { min-height:220px; }
    .hero-inner { flex-direction:column; text-align:center; padding:36px 26px; }
    .hero-left { max-width:100%; }
    .hero-stats { justify-content:center; }
    .hero-cta-row { justify-content:center; }
    .hero-dots { left:50%; transform:translateX(-50%); }
    .float-call-widget { display:none; }
  }

  @media (max-width: 700px) {
    .navbar { padding:12px 16px; }
    .logo-text { font-size:15px; }
    .nav-right .btn-outline { display:none; }
    .promo-strip { padding:10px 16px; flex-wrap:wrap; }
    .promo-text { font-size:12.5px; }
    .hero-banner { margin:12px 12px; border-radius:14px; min-height:auto; }
    .hero-headline { font-size:24px; }
    .hero-tag { font-size:15px; }
    .hero-stats { flex-direction:column; }
    .hero-stats > div:first-child { border-right:none; border-bottom:1px solid rgba(255,255,255,.35); }
    .grid3 { grid-template-columns:1fr; }
    .double-banner { grid-template-columns:1fr; }
    .section-pad { padding:30px 16px; }
    .footer-cols { flex-direction:column; gap:22px; }
    .hero-right img { width:190px; height:190px; }
    .hero-badge-card { position:static; margin-top:16px; width:100%; }
  }
</style>
</head>
<body>

  <!-- ============ NAVBAR ============ -->
  <div class="navbar">
    <div class="nav-left">
      <div class="logo-badge">GS</div>
      <div class="logo-text">Great  <span>Signatures</span> </div>
      <nav class="nav-menu" id="navMenu">
        <div class="nav-item">
          <a href="#">Markets</a>
          <div class="dropdown-panel">
            <div class="dd-item">
              <div class="dd-icon">📈</div>
              <div class="dd-label">Global Markets Today <span class="dd-badge">MOST READ</span></div>
            </div>
            <div class="dd-item"><div class="dd-icon">💹</div><div class="dd-label">Stock Watch</div></div>
            <div class="dd-item"><div class="dd-icon">💱</div><div class="dd-label">Currency Rates</div></div>
            <div class="dd-item"><div class="dd-icon">🏦</div><div class="dd-label">Banking &amp; Finance</div></div>
            <div class="dd-item"><div class="dd-icon">🛢️</div><div class="dd-label">Commodities</div></div>
          </div>
        </div>
        <div class="nav-item">
          <a href="#">Investment</a>
          <div class="dropdown-panel">
            <div class="dd-item">
              <div class="dd-icon">📊</div>
              <div class="dd-label">Investment Guides <span class="dd-badge">NEW</span></div>
            </div>
            <div class="dd-item"><div class="dd-icon">🏠</div><div class="dd-label">Real Estate Investing</div></div>
            <div class="dd-item"><div class="dd-icon">🪙</div><div class="dd-label">Mutual Funds &amp; ETFs</div></div>
            <div class="dd-item"><div class="dd-icon">🌱</div><div class="dd-label">Sustainable Investing</div></div>
            <div class="dd-item"><div class="dd-icon">🌍</div><div class="dd-label">Global Opportunities</div></div>
          </div>
        </div>
        <div class="nav-item">
          <a href="#">Calculators</a>
          <div class="dropdown-panel">
            <div class="dd-item"><div class="dd-icon">🧮</div><div class="dd-label">ROI Calculator</div></div>
            <div class="dd-item"><div class="dd-icon">💰</div><div class="dd-label">Currency Converter</div></div>
            <div class="dd-item"><div class="dd-icon">📉</div><div class="dd-label">Inflation Calculator</div></div>
            <div class="dd-item"><div class="dd-icon">🏢</div><div class="dd-label">Business Valuation Tool</div></div>
          </div>
        </div>
        <div class="nav-item">
          <a href="#">All Sections</a>
          <div class="dropdown-panel">
            <div class="dd-item"><div class="dd-icon">🩺</div><div class="dd-label">Health</div></div>
            <div class="dd-item"><div class="dd-icon">🚚</div><div class="dd-label">Logistics</div></div>
            <div class="dd-item"><div class="dd-icon">🏙️</div><div class="dd-label">Real Estate</div></div>
            <div class="dd-item"><div class="dd-icon">🧵</div><div class="dd-label">Textiles</div></div>
            <div class="dd-item"><div class="dd-icon">✈️</div><div class="dd-label">Travel</div></div>
          </div>
        </div>
        <div class="nav-item">
          <a href="#">Customer Service</a>
          <div class="dropdown-panel">
            <div class="dd-item"><div class="dd-icon">📞</div><div class="dd-label">Contact Us</div></div>
            <div class="dd-item"><div class="dd-icon">❓</div><div class="dd-label">FAQs</div></div>
            <div class="dd-item"><div class="dd-icon">📰</div><div class="dd-label">Manage Subscription</div></div>
            <div class="dd-item"><div class="dd-icon">📝</div><div class="dd-label">Feedback</div></div>
          </div>
        </div>
      </nav>
    </div>
    <div class="nav-right">
      <!--<button class="btn-solid">Subscribe</button>-->
      <!--<button class="btn-outline">Sign In</button>-->
      <div class="nav-icons">
        <!--<button class="icon-btn" title="Call">📞</button>-->
        <!--<button class="icon-btn" title="Search">🔍</button>-->
        <!--<button class="icon-btn" title="Account">👤</button>-->
        <!--<button class="icon-btn" title="Accessibility">♿</button>-->
        <button class="hamburger-icon" id="menuToggle"><span></span><span></span><span></span></button>
      </div>
    </div>
  </div>

  <!-- ============ PROMO STRIP ============ -->
  <div class="promo-strip">
    <span class="promo-icon">📢</span>
    <span class="promo-text">Breaking: Markets react as UK inflation figures ease for the third straight month — full coverage inside.</span>
    <button class="promo-btn">KNOW MORE</button>
    <button class="promo-close">✕</button>
  </div>

  <!-- ============ HERO BANNER ============ -->
  <div class="hero-banner">
    <div class="hero-inner">
      <div class="hero-left">
        <div class="hero-tag">Believe in your dreams</div>
        <h1 class="hero-headline">Global business news, starting at <sup>just</sup> one read a day<sup>1b</sup></h1>
        <div class="hero-stats">
          <div>50+ Countries Covered<sup>1c</sup></div>
          <div>2M+ Monthly Readers<sup>1d</sup></div>
        </div>
        <div class="hero-cta-row">
          <button class="hero-know-btn">Know more</button>
          <span class="hero-hashtag">#StayAheadOfMarkets</span>
        </div>
        <div class="hero-footnote">1b Based on average daily briefing read time. 1d Independent readership audit, FY 2025–26. Figures illustrative.</div>
      </div>
      <div class="hero-right">
        <img src="https://placehold.co/360x360/2a3f7a/ffffff?text=Editorial+Team" alt="hero visual">
        <div class="hero-badge-card">
          <div class="b-eyebrow">Featured Report</div>
          <div class="b-name2">Global Markets</div>
          <div class="b-name">Weekly Outlook</div>
        </div>
      </div>
    </div>
    <div class="hero-dots"><span></span><span></span><span></span><span></span></div>
  </div>

  <div class="float-call-widget">
    <button class="call-close">✕</button>
    <div class="call-icon">📞</div>
    <div class="call-text">Call Now for Enquiries<b>+91 22 6984 9300</b>Timings: 8 am – 11 pm</div>
  </div>

  <!-- ============ ARTICLE GRID ============ -->
  <div class="section-pad">
    <div class="grid3">
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220?text=News+Image+1" alt=""></div>
        <div class="card-body">
          <h3>Trump used 'materially inaccurate' financials, New York says as civil fraud trial begins</h3>
          <p>Donald Trump gained more than $1 billion by lying about the value of his assets to banks and insurers, lawyers for the New York state attorney general told a judge on Monday.</p>
          <a class="read-more" href="#">READ MORE</a>
        </div>
      </div>
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220?text=News+Image+2" alt=""></div>
        <div class="card-body">
          <h3>Tesla misses estimates for quarterly deliveries; shares fall</h3>
          <p>Tesla (TSLA.O) missed market estimates for third-quarter deliveries on Monday as planned upgrades at its factories forced production halts.</p>
          <a class="read-more" href="#">READ MORE</a>
        </div>
      </div>
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220?text=Calendar+Aug+21" alt=""></div>
        <div class="card-body">
          <h3>August 21 — World Entrepreneurs Day</h3>
          <p>Each year, August 21 commemorates the achievements of entrepreneurs and celebrates innovation and the wholesome contribution of entrepreneurs to economic growth.</p>
          <a class="read-more" href="#">READ MORE</a>
        </div>
      </div>
    </div>
  </div>

  <div class="banner-full">
    <img src="https://placehold.co/1200x260/0b1440/f5c400?text=WTM+London+Event+Banner" alt="banner">
  </div>

  <div class="section-pad">
    <div class="grid3">
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220/0b1440/f5c400?text=Finalist+Award" alt=""></div>
        <div class="card-body">
          <h3>Financial Adviser of the Year</h3>
          <p>With banks offering 5% returns, financial advisers fight irrelevance. On a Tuesday evening in Huntington Beach, surfers catch the waves as the sun sets over the Pacific.</p>
          <a class="read-more" href="profile.html">READ MORE</a>
        </div>
      </div>
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220/dff5e0/2e7d32?text=Green+Products" alt=""></div>
        <div class="card-body">
          <h3>70% of consumers say they'll buy 'green' products — but only 5% actually do</h3>
          <p>Consumers say they want green products but don't respond well to traditional eco-friendly messages that overlook marketing fundamentals.</p>
          <a class="read-more" href="#">READ MORE</a>
        </div>
      </div>
      <div class="card">
        <div class="img-wrap"><img src="https://placehold.co/400x220/e8f0e8/333333?text=World+Map+Carbon" alt=""></div>
        <div class="card-body">
          <h3>How carbon prices are taking over the world</h3>
          <p>By the start of 2023, 23% of the world's emissions were covered by a carbon price, up from just 5% in 2010, per the World Bank.</p>
          <a class="read-more" href="#">READ MORE</a>
        </div>
      </div>
    </div>
  </div>

  <div class="banner-full">
    <img src="https://placehold.co/1200x220/e8232a/ffffff?text=Retail+Supply+Chain+%2B+Logistics+Expo" alt="banner">
  </div>

  <div class="section-pad">
    <div class="special">
      <div class="img-box"><img src="https://placehold.co/500x320/f5c400/333333?text=Pound+Coins" alt=""></div>
      <div>
        <div class="tag">SPECIAL REPORTS · OCTOBER 7, 2023</div>
        <h2>GBP exchange rates climb despite warnings regarding the UK economy</h2>
        <ul>
          <li>The Pound began the week in a volatile fashion, trading in over a 1-cent range against the Euro after testing the 1.1650 handle once again.</li>
          <li>Sterling has also climbed recently against the US Dollar, driven by a combination of Sterling strength and US Dollar weakness.</li>
          <li>Markets remain cautious as analysts flag broader risks to the UK economic outlook heading into Q4.</li>
          <li>Traders are watching central bank commentary closely for signals on the next rate decision.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="double-banner">
    <img src="https://placehold.co/600x150/1a1a2e/ffffff?text=Business+Directory" alt="">
    <img src="https://placehold.co/600x150/2a6f97/ffffff?text=List+Your+Business" alt="">
  </div>

  <div class="banner-full">
    <img src="https://placehold.co/1200x220/0b1e4a/f5c400?text=Business+Times+UK+Entrepreneur+Awards+2023" alt="">
  </div>

  <footer>
    <div class="footer-cols">
      <div>
        <a href="#">Africa</a><a href="#">Antarctica</a><a href="#">Asia</a><a href="#">Australia</a>
        <a href="#">Europe</a><a href="#">North America</a><a href="#">South America</a>
        <a href="#">Eurasia</a><a href="#">India</a><a href="#">United Kingdom</a><a href="#">Gulf</a>
      </div>
      <div>
        <a href="#">Health</a><a href="#">Logistics</a><a href="#">Lifestyle</a>
        <a href="#">Pharmaceuticals</a><a href="#">Real Estate</a><a href="#">Textiles</a><a href="#">Travel</a>
      </div>
      <div>
        <a href="#">Articles</a><a href="#">Books</a><a href="#">Copyright</a>
        <a href="#">Global Editions</a><a href="#">Guidelines</a><a href="#">Privacy Policy</a><a href="#">Terms Of use</a>
      </div>
      <div>
        <a href="#">About Us</a><a href="#">Advertise with Us</a><a href="#">Career</a>
        <a href="#">Contact Us</a><a href="#">CSR</a><a href="#">Information</a><a href="#">Media Inquiries</a>
      </div>
      <div>
        <a href="#">100 Best Companies</a><a href="profile.html">Entrepreneurs</a><a href="#">Must Reads</a>
        <a href="#">Small Success Stories</a><a href="#">Technology</a><a href="#">Women Entrepreneurs</a>
        <a href="#">Worlds Most Admired Companies</a>
      </div>
    </div>
  </footer>

  <div class="footer-bottom">
    Caird Gardens, Caird Street, Media Corp City, Hamilton, Scotland, ML3 0A, United Kingdom<br>
    info@businesstimesuk.co.uk &nbsp;|&nbsp; www.businesstimesuk.co.uk
    <div class="socials">
      <span>f</span><span>ig</span><span>yt</span><span>tw</span><span>in</span>
    </div>
  </div>

  <script>
    document.getElementById('menuToggle').addEventListener('click', function(){
      document.getElementById('navMenu').classList.toggle('mobile-open');
    });
    // On mobile/tablet, tapping a nav item opens its dropdown instead of hover
    document.querySelectorAll('.nav-item > a').forEach(function(link){
      link.addEventListener('click', function(e){
        if (window.innerWidth <= 1100) {
          e.preventDefault();
          const item = link.parentElement;
          document.querySelectorAll('.nav-item').forEach(function(i){ if(i !== item) i.classList.remove('open'); });
          item.classList.toggle('open');
        }
      });
    });
    document.querySelector('.promo-close').addEventListener('click', function(){
      document.querySelector('.promo-strip').style.display='none';
    });
    document.querySelector('.call-close').addEventListener('click', function(){
      document.querySelector('.float-call-widget').style.display='none';
    });
  </script>

</body>
</html>