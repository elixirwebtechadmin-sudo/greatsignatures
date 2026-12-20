<?php // Shared by every public page: header, menu, footer and screen-size rules. Load it after the page's own <style>. ?>
<style>
  :root { --text-soft:#555b6e; --promo-bg:#fdeaec; --side:32px; }
  body { overflow-wrap:break-word; -webkit-text-size-adjust:100%; }
  a:focus-visible, button:focus-visible { outline:3px solid #7a9cff; outline-offset:2px; border-radius:6px; }

  /* ============ HEADER ============ */
  .navbar { display:flex; align-items:center; justify-content:space-between; gap:20px; padding:10px var(--side); background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.06); position:relative; z-index:70; min-height:64px; }
  .logo-link { display:flex; align-items:center; gap:12px; flex-shrink:0; }
  .logo-badge { width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,var(--navy),var(--navy-light)); display:flex; align-items:center; justify-content:center; color:var(--gold); font-weight:800; font-size:16px; flex-shrink:0; }
  .logo-text { font-weight:800; font-size:19px; color:var(--navy); letter-spacing:.2px; white-space:nowrap; }
  .logo-text span { color:var(--red-dark); }

  /* Three-line menu button: phones and tablets only */
  .menu-btn { display:none; width:44px; height:44px; padding:11px; margin-right:-8px; flex-direction:column; justify-content:center; gap:5px; background:none; border:0; border-radius:10px; cursor:pointer; }
  .menu-btn span { display:block; height:2.5px; width:22px; background:var(--navy); border-radius:2px; transition:transform .2s, opacity .2s; }
  .menu-btn[aria-expanded="true"] span:nth-child(1) { transform:translateY(7.5px) rotate(45deg); }
  .menu-btn[aria-expanded="true"] span:nth-child(2) { opacity:0; }
  .menu-btn[aria-expanded="true"] span:nth-child(3) { transform:translateY(-7.5px) rotate(-45deg); }

  .nav-menu { display:flex; align-items:center; flex-wrap:wrap; column-gap:30px; flex:1; margin-left:14px; }
  .nav-item { position:relative; }
  .nav-item > a { display:flex; align-items:center; gap:6px; font-size:15px; font-weight:600; color:#2b2f45; padding:10px 0; }
  .nav-item.has-children > a::after { content:'▾'; font-size:11px; color:#777; transition:transform .2s; }
  .dropdown-panel { background:#fff; }
  .dd-item { display:flex; align-items:center; gap:14px; padding:9px 10px; border-radius:9px; color:inherit; transition:background .15s; }
  .dd-item:hover { background:var(--bg-soft); }
  .dd-icon { width:34px; height:34px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
  .dd-label { flex:1; min-width:0; font-size:14px; font-weight:600; line-height:1.4; color:#2b2f45; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:3; overflow:hidden; }
  .dd-badge { display:inline-block; background:var(--promo-bg); color:var(--red-dark); font-size:10px; font-weight:800; padding:2px 8px; border-radius:10px; border:1px solid #f3c3c6; margin-left:6px; }

  @media (min-width:1101px) {
    .dropdown-panel { position:absolute; top:100%; left:0; margin-top:12px; border-radius:14px; box-shadow:0 16px 40px rgba(20,25,60,.16); padding:12px; width:310px; opacity:0; visibility:hidden; transform:translateY(8px); transition:opacity .2s, transform .2s, visibility .2s; }
    .dropdown-panel::before { content:''; position:absolute; top:-7px; left:28px; width:14px; height:14px; background:#fff; transform:rotate(45deg); }
    /* keeps the dropdown open while the mouse crosses the gap above it */
    .dropdown-panel::after { content:''; position:absolute; top:-16px; left:0; right:0; height:16px; }
    .nav-item:hover > a, .nav-item:focus-within > a { color:var(--red-dark); }
    .nav-item:hover .dropdown-panel, .nav-item:focus-within .dropdown-panel { opacity:1; visibility:visible; transform:none; }
    .dd-item.small-only { display:none; }
  }
  @media (max-width:1100px) {
    .menu-btn { display:flex; }
    .nav-menu { display:none; }
    .nav-menu.open { display:block; position:absolute; top:100%; left:0; right:0; margin:0; background:#fff; padding:8px var(--side) 18px; border-top:1px solid #eee; box-shadow:0 14px 24px rgba(0,0,0,.12); max-height:calc(100vh - 64px); max-height:calc(100dvh - 64px); overflow-y:auto; }
    .nav-item { border-bottom:1px solid #eef0f5; }
    .nav-item:last-child { border-bottom:0; }
    .nav-item > a { justify-content:space-between; padding:14px 2px; font-size:16px; }
    .nav-item.has-children > a::after { font-size:15px; }
    .nav-item.open > a { color:var(--red-dark); }
    .nav-item.open > a::after { transform:rotate(180deg); }
    .dropdown-panel { display:none; padding-bottom:10px; }
    .nav-item.open .dropdown-panel { display:block; }
  }

  /* ============ FOOTER ============ */
  .site-footer { background:#fff; border-top:1px solid #e9ebf2; margin-top:40px; padding:0; color:#2b2f45; }
  .footer-news { background:var(--promo-bg); }
  .footer-news-in { max-width:1240px; margin:0 auto; padding:16px var(--side); display:flex; align-items:center; justify-content:space-between; gap:14px 24px; flex-wrap:wrap; font-size:15px; font-weight:600; color:#5a2027; line-height:1.5; }
  .footer-news-in > span { flex:1 1 280px; }
  .footer-news a { background:var(--red-dark); color:#fff; padding:12px 22px; border-radius:24px; font-size:14px; font-weight:700; }
  .footer-news a:hover { background:#a50f0f; }
  .footer-main { max-width:1240px; margin:0 auto; padding:44px var(--side) 34px; display:grid; grid-template-columns:250px 1fr; gap:36px 48px; }
  .footer-tagline { font-size:14px; color:var(--text-soft); margin:14px 0 10px; line-height:1.6; }
  .footer-mail { display:inline-block; padding:8px 0; font-size:14.5px; font-weight:700; color:var(--navy); text-decoration:underline; text-underline-offset:3px; overflow-wrap:anywhere; }
  .footer-social { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }
  .footer-social a { padding:9px 14px; border-radius:20px; background:var(--bg-soft); font-size:13px; font-weight:600; color:var(--navy); }
  .footer-social a[href]:hover { background:var(--navy); color:#fff; }
  .footer-groups { display:grid; grid-template-columns:repeat(auto-fit, minmax(118px, 1fr)); gap:28px 22px; align-content:start; }
  .footer-toggle { display:block; width:100%; padding:0 0 8px; background:none; border:0; text-align:left; font:800 15px/1.4 'Inter',Arial,sans-serif; color:var(--navy); }
  .footer-toggle:disabled { cursor:default; }
  .footer-group ul { list-style:none; }
  .footer-group li a { display:block; padding:7px 0; font-size:14px; line-height:1.4; color:var(--text-soft); }
  .footer-group li a[href]:hover { color:var(--red-dark); text-decoration:underline; text-underline-offset:3px; }
  .footer-bottom { border-top:1px solid #e9ebf2; }
  .footer-bottom-in { max-width:1240px; margin:0 auto; padding:14px var(--side); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px 24px; font-size:13.5px; color:var(--text-soft); }
  .footer-bottom-in nav { display:flex; flex-wrap:wrap; gap:0 20px; }
  .footer-bottom-in a { padding:9px 0; }
  .footer-bottom-in a:hover { color:var(--red-dark); text-decoration:underline; }

  @media (max-width:1100px) {
    .footer-main { grid-template-columns:1fr; }
  }
  @media (max-width:700px) {
    .footer-main { padding-top:30px; padding-bottom:18px; gap:22px; }
    .footer-groups { display:block; border-top:1px solid #e9ebf2; }
    .footer-group { border-bottom:1px solid #e9ebf2; }
    .footer-toggle { display:flex; justify-content:space-between; align-items:center; padding:15px 2px; font-size:16px; cursor:pointer; }
    .js-footer .footer-toggle::after { content:'+'; font-size:22px; line-height:1; font-weight:500; color:var(--red-dark); }
    .js-footer .footer-group.open .footer-toggle::after { content:'−'; }
    .js-footer .footer-group ul { display:none; }
    .js-footer .footer-group.open ul, .footer-group ul { padding:0 2px 12px; }
    .js-footer .footer-group.open ul { display:block; }
    .footer-group li a { padding:10px 0; font-size:15px; }
    .footer-news a { flex:1 1 100%; text-align:center; }
    .footer-bottom-in { flex-direction:column; align-items:flex-start; }
  }

  /* ============ PAGE CONTENT ON SMALLER SCREENS ============ */
  .wrap.section { padding-left:20px; padding-right:20px; }
  .read-more { padding:8px 0; }
  .promo-close, .float-call-widget .call-close { min-width:36px; min-height:36px; }
  .float-call-widget .call-close { top:0; right:0; }
  .field-value, .contact-chips span, .caption { min-width:0; overflow-wrap:anywhere; }
  .special { grid-template-columns:minmax(0,38fr) minmax(0,62fr); }
  .profile-cols { display:grid; gap:20px; }

  @media (max-width:1100px) { :root { --side:24px; } }
  @media (max-width:900px) {
    .special { grid-template-columns:1fr; }
    .special .img-box { max-height:340px; }
  }
  @media (max-width:700px) {
    :root { --side:16px; }
    .logo-text { font-size:17px; padding:0; }
    .promo-strip { flex-wrap:wrap; gap:8px 10px; padding:10px 16px; }
    .promo-text { flex:1 1 60%; font-size:14px; line-height:1.45; }
    .promo-btn { order:3; flex:1 1 100%; padding:11px 18px; }
    .page-hero { padding:34px 16px; }
    .page-hero h1 { font-size:27px; }
    .hero-inner { padding:30px 18px 52px; }
    .hero-headline { font-size:clamp(23px, 7vw, 30px); }
    .hero-right { flex-direction:column; width:100%; }
    .hero-right img { width:100%; max-width:320px; height:auto; aspect-ratio:4/3; }
    .hero-badge-card { position:static; width:100%; max-width:320px; margin-top:12px; }
    .section-pad { padding:26px 16px; }
    .wrap.section { padding:26px 16px; }
    .banner-full, .double-banner { padding:0 16px; }
    .card p { font-size:14.5px; }
    .read-more { font-size:13px; }
    .profile-hero { padding:38px 16px; }
    .profile-hero-inner > div { max-width:100%; }
    .bg-alt { padding:20px 14px !important; }
    .card-box { padding:18px 16px; }
    .gallery-grid .g-item { height:130px; }
    .badge-grid, .people-grid, .gallery-grid { grid-template-columns:repeat(2, minmax(0,1fr)); gap:12px; }
    .badge-card { padding:18px 10px; }
    .people-card img { width:84px; height:84px; }
  }
</style>
