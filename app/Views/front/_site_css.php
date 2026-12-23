<?php // Shared by every public page: header, menu, footer and screen-size rules. Load it after the page's own <style>. ?>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500&family=Roboto:wght@300;400;500;700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
<style>
  :root { --text-soft:#555b6e; --promo-bg:#fdeaec; --side:32px; }
  body { overflow-wrap:break-word; -webkit-text-size-adjust:100%; }
  a:focus-visible, button:focus-visible { outline:3px solid #7a9cff; outline-offset:2px; border-radius:6px; }

  /* ============ HEADER (matches the Business Times UK design file) ============ */
  .navbar { position:relative; z-index:70; background:#fff; }
  .head-in { max-width:1340px; margin:0 auto; padding:0 var(--side); }
  .head-top { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:4px 20px; padding-top:7px; font:400 12.5px/1.4 'Roboto', Arial, sans-serif; color:#333; }
  .head-contact { display:flex; flex-wrap:wrap; gap:0 22px; }
  .head-contact a { padding:3px 0; color:#333; }
  .head-contact a:hover { color:var(--red-dark); text-decoration:underline; text-underline-offset:3px; }
  .head-contact span { color:var(--red-dark); }
  .head-right { display:flex; align-items:center; gap:14px; }
  .head-date { font-weight:700; color:#111; }
  .head-translate { min-height:30px; display:flex; align-items:center; gap:6px; }
  .head-translate::before { content:""; width:22px; height:22px; flex-shrink:0; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%231a73e8' d='M12.9 15.1l-2.5-2.5v-.1c1.7-1.9 3-4.2 3.7-6.5H17V4h-7V2H8v2H1v2h11.2c-.7 2-1.7 3.8-3.2 5.4-1-1.1-1.8-2.3-2.4-3.5h-2c.7 1.6 1.7 3.2 3 4.6l-5.1 5 1.4 1.4 5-5 3.1 3.1.9-2.3zm5.6-5.1h-2L12 22h2l1.1-3h4.8l1.1 3h2l-4.5-12zm-2.6 7l1.6-4.3 1.6 4.3h-3.2z'/%3E%3C/svg%3E") center/contain no-repeat; }
  .head-translate .goog-te-gadget-simple { display:inline-flex !important; align-items:center; gap:4px; background:#fff !important; border:1px solid #bbb !important; border-radius:4px; padding:5px 10px !important; font:500 14px/1.2 'Roboto', Arial, sans-serif !important; white-space:nowrap; cursor:pointer; }
  .head-translate .goog-te-gadget-simple img { display:none; }
  .head-translate .goog-te-gadget-simple a, .head-translate .goog-te-gadget-simple span { color:#111 !important; text-decoration:none !important; border:0 !important; font:inherit !important; }
  .head-translate .goog-te-gadget-simple a:hover span { color:var(--red-dark) !important; }
  /* Google Translate adds a bar at the top of the page once a language is picked: hide only that bar */
  .goog-te-banner-frame, iframe.VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-ORHb-OEVmcd { display:none !important; }
  body { top:0 !important; position:static !important; }
  .goog-tooltip, .goog-tooltip:hover, .goog-text-highlight { display:none !important; background:none !important; box-shadow:none !important; }
  .logo-link.has-logo { height:auto; }
  .logo-link.has-logo img { height:64px; width:auto; max-width:min(330px, 70vw); object-fit:contain; }
  .head-main { display:flex; align-items:center; justify-content:space-between; gap:16px; padding-top:8px; padding-bottom:20px; }
  .logo-link { display:flex; align-items:stretch; flex-shrink:0; height:51px; }
  .logo-badge { width:49px; background:var(--navy); display:flex; align-items:center; justify-content:center; color:var(--gold); font:700 19px/1 'Playfair Display', Georgia, serif; }
  .logo-text { background:#e8232a; color:#fff; display:flex; align-items:center; padding:0 14px 0 11px; font:500 21px/1 'Montserrat', Arial, sans-serif; letter-spacing:-.4px; white-space:nowrap; }

  .region-row { display:flex; align-items:center; gap:15px; padding-bottom:17px; }
  .home-link { flex-shrink:0; display:block; width:30px; height:30px; }
  .region-tabs { display:flex; overflow-x:auto; scrollbar-width:none; }
  .region-tabs::-webkit-scrollbar { display:none; }
  .region-tab { position:relative; flex:1 1 0; min-width:132px; max-width:176px; height:42px; display:flex; align-items:center; background:linear-gradient(to bottom, color-mix(in srgb, var(--tab) 80%, #000) 0 3px, var(--tab) 3px); border-radius:0 13px 13px 0; box-shadow:0 2px 2px rgba(0,0,0,.22); font:400 14.6px/1.1 'Montserrat', Arial, sans-serif; letter-spacing:-.3px; }
  .region-tab + .region-tab { margin-left:10px; }
  .region-tab img { width:42px; height:42px; object-fit:cover; flex-shrink:0; border-radius:0 0 12px 0; border-right:2px solid color-mix(in srgb, var(--tab) 75%, #000); }
  .region-tab span { flex:1; min-width:0; padding:0 6px; text-align:center; }
  .region-tabs { flex:1; min-width:0; }
  a.region-tab:hover span { text-decoration:underline; text-underline-offset:3px; }

  .sector-bar { border-top:1px solid #cdcdcd; border-bottom:13px solid #e3ebed; }
  .sector-bar.is-empty { border-bottom-width:8px; }

  /* Three-line menu button: phones and tablets only */
  .menu-btn { display:none; width:44px; height:44px; padding:11px; margin-right:-8px; flex-direction:column; justify-content:center; gap:5px; background:none; border:0; border-radius:10px; cursor:pointer; }
  .menu-btn span { display:block; height:2.5px; width:22px; background:var(--navy); border-radius:2px; transition:transform .2s, opacity .2s; }
  .menu-btn[aria-expanded="true"] span:nth-child(1) { transform:translateY(7.5px) rotate(45deg); }
  .menu-btn[aria-expanded="true"] span:nth-child(2) { opacity:0; }
  .menu-btn[aria-expanded="true"] span:nth-child(3) { transform:translateY(-7.5px) rotate(-45deg); }

  .nav-item { position:relative; }
  .nav-item.has-children > a::after { content:'▾'; font-size:11px; color:#777; transition:transform .2s; }
  .dropdown-panel { background:#fff; }
  .dd-item { display:flex; align-items:center; gap:14px; padding:9px 10px; border-radius:9px; color:inherit; transition:background .15s; }
  .dd-item:hover { background:var(--bg-soft); }
  .dd-icon { width:34px; height:34px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
  .dd-label { flex:1; min-width:0; font:600 14px/1.4 'Inter', Arial, sans-serif; text-transform:none; color:#2b2f45; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:3; overflow:hidden; }
  .dd-badge { display:inline-block; background:var(--promo-bg); color:var(--red-dark); font-size:10px; font-weight:800; padding:2px 8px; border-radius:10px; border:1px solid #f3c3c6; margin-left:6px; }

  @media (min-width:1101px) {
    .nav-menu { display:flex; justify-content:center; flex-wrap:wrap; padding:9px var(--side); }
    .nav-item { display:flex; align-items:center; }
    .nav-item + .nav-item::before { content:'|'; margin:0 24px; font:600 13px/1 'Source Sans 3', Arial, sans-serif; color:#010000; }
    .nav-item > a { display:flex; align-items:center; gap:5px; padding:6px 0; font:600 13px/1.2 'Source Sans 3', Arial, sans-serif; letter-spacing:.3px; text-transform:uppercase; color:#010000; }
    .dropdown-panel { position:absolute; top:100%; left:30px; margin-top:12px; border-radius:14px; box-shadow:0 16px 40px rgba(20,25,60,.16); padding:12px; width:310px; opacity:0; visibility:hidden; transform:translateY(8px); transition:opacity .2s, transform .2s, visibility .2s; }
    .nav-item:first-child .dropdown-panel { left:0; }
    .dropdown-panel.is-wide { width:640px; display:grid; grid-template-columns:1fr 1fr; column-gap:6px; }
    .nav-item:last-child .dropdown-panel.is-wide { left:auto; right:0; }
    .dropdown-panel::before { content:''; position:absolute; top:-7px; left:28px; width:14px; height:14px; background:#fff; transform:rotate(45deg); }
    /* keeps the dropdown open while the mouse crosses the gap above it */
    .dropdown-panel::after { content:''; position:absolute; top:-16px; left:0; right:0; height:16px; }
    .nav-item:hover > a, .nav-item:focus-within > a { color:var(--red-dark); }
    .nav-item:hover .dropdown-panel, .nav-item:focus-within .dropdown-panel { opacity:1; visibility:visible; transform:none; }
    .dd-item.small-only { display:none; }
  }
  @media (max-width:1100px) {
    .menu-btn { display:flex; }
    .head-main { padding-bottom:14px; }
    .region-row { padding-bottom:12px; }
    .sector-bar { border-bottom-width:6px; }
    .nav-menu { display:none; }
    .nav-menu.open { display:block; position:absolute; top:100%; left:0; right:0; background:#fff; padding:8px var(--side) 18px; border-top:1px solid #eee; box-shadow:0 14px 24px rgba(0,0,0,.12); max-height:calc(100vh - 64px); max-height:calc(100dvh - 64px); overflow-y:auto; }
    .nav-item { border-bottom:1px solid #eef0f5; }
    .nav-item:last-child { border-bottom:0; }
    .nav-item > a { display:flex; align-items:center; justify-content:space-between; padding:14px 2px; font:600 16px/1.3 'Inter', Arial, sans-serif; color:#2b2f45; }
    .nav-item.has-children > a::after { font-size:15px; }
    .nav-item.open > a { color:var(--red-dark); }
    .nav-item.open > a::after { transform:rotate(180deg); }
    .dropdown-panel { display:none; padding-bottom:10px; }
    .nav-item.open .dropdown-panel { display:block; }
  }
  @media (max-width:700px) {
    .head-top { font-size:12px; }
    .head-date { display:none; }
    .head-right { margin-left:auto; }
    .logo-link.has-logo img { height:48px; }
    .logo-link { height:44px; }
    .logo-badge { width:42px; font-size:16px; }
    .logo-text { font-size:18px; }
    .home-link { display:none; }
  }

  /* ============ BANNER ABOVE BUSINESS PROFILES ============ */
  .sig-banner { position:relative; overflow:hidden; background:#fff; border-bottom:4px solid var(--gold); min-height:150px; display:flex; align-items:center; justify-content:center; padding:26px var(--side); }
  .sig-banner-bg { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
  .sig-banner-text { position:relative; max-width:1000px; text-align:center; font:700 clamp(22px, 3.4vw, 40px)/1.2 'Playfair Display', Georgia, serif; color:var(--navy); text-wrap:balance; text-shadow:0 0 18px rgba(255,255,255,.9); }
  @media (max-width:700px) { .sig-banner { min-height:112px; padding:20px 16px; } }

  /* ============ FOOTER ============ */
  .site-footer { margin-top:70px; background:#001137; color:#fafafa; font-family:'Roboto', Arial, sans-serif; }
  .footer-main { max-width:1340px; margin:0 auto; padding:44px var(--side) 40px; display:grid; grid-template-columns:239px 269px 241px 245px minmax(0,1fr); }
  .footer-toggle { position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap; border:0; padding:0; background:none; }
  .footer-group ul { list-style:none; }
  .footer-group li a { display:inline-block; font:300 16.7px/25px 'Roboto', Arial, sans-serif; color:#fafafa; }
  .footer-group li a[href]:hover { text-decoration:underline; text-underline-offset:3px; }
  .footer-red { background:#9d0b0e; text-align:center; padding:22px var(--side) 15px; font:400 18.75px/26px 'Roboto', Arial, sans-serif; color:#fafafa; }
  .footer-red a:hover { text-decoration:underline; text-underline-offset:3px; }
  .footer-red .sep { margin:0 9px; }
  .footer-social { display:flex; justify-content:center; gap:8px; margin-top:13px; }
  .footer-social a, .footer-social span { display:block; width:32px; height:32px; }
  .footer-social img { width:32px; height:32px; }
  .footer-bottom { background:#002157; }
  .footer-bottom-in { max-width:1340px; margin:0 auto; padding:6px var(--side); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0 24px; font:300 13px/1.4 'Roboto', Arial, sans-serif; color:#c9d3ea; }
  .footer-bottom-in nav { display:flex; flex-wrap:wrap; gap:0 20px; }
  .footer-bottom-in a { padding:8px 0; }
  .footer-bottom-in a[href]:hover { color:#fff; text-decoration:underline; }

  @media (max-width:1100px) {
    .footer-main { grid-template-columns:repeat(3, minmax(0,1fr)); gap:30px 24px; }
  }
  @media (max-width:700px) {
    .footer-main { display:block; padding-top:12px; padding-bottom:12px; }
    .footer-group { border-bottom:1px solid rgba(255,255,255,.16); }
    .footer-toggle { position:static; width:100%; height:auto; clip:auto; overflow:visible; white-space:normal; display:flex; justify-content:space-between; align-items:center; padding:15px 2px; font:500 16px/1.3 'Roboto', Arial, sans-serif; color:#fff; text-align:left; cursor:pointer; }
    .js-footer .footer-toggle::after { content:'+'; font-size:22px; line-height:1; color:#ff8b8e; }
    .js-footer .footer-group.open .footer-toggle::after { content:'−'; }
    .js-footer .footer-group ul { display:none; }
    .footer-group ul { padding:0 2px 12px; }
    .js-footer .footer-group.open ul { display:block; }
    .footer-group li a { padding:8px 0; }
    .footer-red { font-size:16px; line-height:24px; }
    .footer-red .sep { display:none; }
    .footer-red .footer-web { display:block; }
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
