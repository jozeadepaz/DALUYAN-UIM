<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';
daluyan_session_start();

if (daluyan_current_user() !== null) {
    header('Location: my-dashboard.php', true, 302);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#060a12">
  <title>DALUYAN | SSC-UIM - Batangas State University ARASOF-Nasugbu</title>
  <meta name="description" content="DALUYAN is the unified internal mechanism of the Supreme Student Council, Batangas State University ARASOF-Nasugbu: document tracking, duty attendance, leave filing, and council records.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="brand.css">

  <style>
    :root {
      --brand-cyan: #55CFF5;
      --brand-teal: #0088B3;
      --brand-orange: #FF6F32;
      --brand-amber: #EEA61C;
      --dark-base: #060a12;
      --dark-surface: #0b1322;
      --text: #f3f4f6;
      --muted: #94a3b8;
      --muted-dim: #64748b;
      --glass: rgba(255, 255, 255, .05);
      --glass-hover: rgba(255, 255, 255, .09);
      --panel: rgba(11, 19, 34, .62);
      --line: rgba(255, 255, 255, .12);
      --line-soft: rgba(255, 255, 255, .08);
      --sans: 'Poppins', system-ui, -apple-system, sans-serif;
      --mono: 'Poppins', system-ui, -apple-system, sans-serif;
      --maxw: 1200px;
      --shadow-glass: 0 20px 50px rgba(0, 0, 0, .45), inset 0 1px 0 rgba(255, 255, 255, .18);
    }

    * { box-sizing: border-box; }
    html { -webkit-text-size-adjust: 100%; }
    body {
      margin: 0;
      font-family: var(--sans);
      color: var(--text);
      background-color: var(--dark-base);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    ::selection { background: rgba(85, 207, 245, .3); color: #f3f4f6; }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; color: inherit; background: none; border: 0; cursor: pointer; }
    img, svg { display: block; }
    :focus-visible { outline: 2px solid var(--brand-cyan); outline-offset: 3px; border-radius: 4px; }

    .wrap { width: min(100% - 2.5rem, var(--maxw)); margin-inline: auto; position: relative; z-index: 1; }

    /* ---------- Ambient glassmorphism backdrop ---------- */
    .ambient { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .ambient span { position: absolute; display: block; border-radius: 50%; filter: blur(130px); opacity: .5; }
    .ambient span:nth-child(1) { top: -12rem; left: -10rem; width: 30rem; height: 30rem; background: rgba(85, 207, 245, .35); animation: floatA 16s ease-in-out infinite; }
    .ambient span:nth-child(2) { top: 22%; right: -12rem; width: 32rem; height: 32rem; background: rgba(0, 136, 179, .32); animation: floatB 21s ease-in-out infinite; }
    .ambient span:nth-child(3) { top: 58%; left: -8rem; width: 26rem; height: 26rem; background: rgba(255, 111, 50, .26); animation: floatA 19s ease-in-out infinite 2s; }
    .ambient span:nth-child(4) { bottom: -14rem; right: 16%; width: 28rem; height: 28rem; background: rgba(238, 166, 28, .22); animation: floatB 24s ease-in-out infinite 1s; }
    @keyframes floatA { 0%, 100% { transform: translate3d(0, 0, 0) scale(1); } 50% { transform: translate3d(1.5rem, -2rem, 0) scale(1.06); } }
    @keyframes floatB { 0%, 100% { transform: translate3d(0, 0, 0) scale(1); } 50% { transform: translate3d(-2rem, 1.5rem, 0) scale(1.08); } }

    /* ---------- Glass surfaces ---------- */
    .glass-panel {
      background: var(--panel);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid var(--line);
      box-shadow: var(--shadow-glass);
    }
    .glass-card {
      background: var(--glass);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid var(--line);
      box-shadow: 0 10px 30px rgba(0, 0, 0, .32), inset 0 1px 1px rgba(255, 255, 255, .12);
      transition: background-color .25s ease, border-color .25s ease, transform .25s ease, box-shadow .25s ease;
    }
    .glass-card:hover {
      background: var(--glass-hover);
      border-color: rgba(85, 207, 245, .45);
      transform: translateY(-3px);
      box-shadow: 0 18px 40px -10px rgba(85, 207, 245, .25), inset 0 1px 1px rgba(255, 255, 255, .22);
    }
    .glass-input {
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .16);
      color: #fff;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
    }
    .glass-input::placeholder { color: var(--muted-dim); }
    .glass-input:focus { outline: none; background: rgba(255, 255, 255, .11); border-color: var(--brand-cyan); box-shadow: 0 0 20px rgba(85, 207, 245, .28); }

    /* ---------- Type & utility ---------- */
    .mono { font-family: var(--sans); }
    .grad-brand { background: linear-gradient(120deg, var(--brand-cyan) 0%, var(--brand-orange) 56%, var(--brand-amber) 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    .grad-warm { background: linear-gradient(120deg, var(--brand-orange), var(--brand-amber)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    .grad-cyan { background: linear-gradient(120deg, var(--brand-cyan), var(--brand-teal)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    .eyebrow {
      display: inline-flex; align-items: center; gap: .5rem;
      font-family: var(--sans); font-size: .625rem; letter-spacing: .16em; text-transform: uppercase;
      color: var(--brand-cyan); font-weight: 600;
    }
    .eyebrow::before { content: ''; width: .4rem; height: .4rem; border-radius: 50%; background: var(--brand-cyan); box-shadow: 0 0 10px rgba(85, 207, 245, .9); }
    .eyebrow.is-warm { color: var(--brand-amber); }
    .eyebrow.is-warm::before { background: var(--brand-amber); box-shadow: 0 0 10px rgba(238, 166, 28, .9); }

    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
      padding: .82rem 1.25rem; border-radius: .8rem; border: 1px solid transparent;
      font-size: .75rem; font-weight: 600; letter-spacing: .01em;
      transition: transform .22s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease;
      white-space: nowrap;
    }
    .btn i { font-size: .7rem; }
    .btn-primary { background: linear-gradient(135deg, var(--brand-orange) 0%, var(--brand-amber) 100%); color: #060a12; box-shadow: 0 10px 26px rgba(255, 111, 50, .32); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(255, 111, 50, .5); }
    .btn-cyan { background: linear-gradient(135deg, var(--brand-teal), var(--brand-cyan)); color: #060a12; box-shadow: 0 10px 26px rgba(85, 207, 245, .26); }
    .btn-cyan:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(85, 207, 245, .45); }
    .btn-glass {
      background: rgba(255, 255, 255, .07); border-color: rgba(255, 255, 255, .18); color: var(--text);
      backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    }
    .btn-glass:hover { background: rgba(255, 255, 255, .14); border-color: rgba(85, 207, 245, .55); transform: translateY(-2px); box-shadow: 0 0 22px rgba(85, 207, 245, .22); }

    /* ---------- Campus brief strip ---------- */
    .brief-bar {
      position: relative; z-index: 2;
      border-bottom: 1px solid var(--line-soft);
      background: linear-gradient(90deg, rgba(6, 10, 18, .9), rgba(11, 19, 34, .8), rgba(6, 10, 18, .9));
      font-family: var(--sans); font-size: .625rem; letter-spacing: .06em; text-transform: uppercase;
      color: var(--muted);
    }
    .brief-bar .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .35rem 1.5rem; padding: .6rem 0; }
    .brief-bar strong { color: #fff; font-weight: 500; }
    .brief-links { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem 1.1rem; }
    .brief-links a { display: inline-flex; align-items: center; gap: .35rem; }
    .brief-links a:hover { color: var(--brand-cyan); }
    .brief-links i { color: var(--brand-orange); font-size: .65rem; }

    /* ---------- Sticky header ---------- */
    .site-header { position: sticky; top: 0; z-index: 40; padding: .85rem 1rem .5rem; }
    .nav-shell {
      display: flex; align-items: center; justify-content: space-between; gap: 1.25rem;
      padding: .6rem 1rem .6rem 1.1rem; border-radius: 1.15rem;
      background: rgba(11, 19, 34, .72);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--line);
      box-shadow: 0 18px 40px rgba(0, 0, 0, .4), inset 0 1px 0 rgba(255, 255, 255, .14);
    }
    .site-nav { display: flex; align-items: center; gap: 1.4rem; }
    .site-nav a {
      font-size: .7rem; font-weight: 500; color: var(--muted);
      padding: .3rem 0; border-bottom: 1px solid transparent; transition: color .2s ease, border-color .2s ease;
    }
    .site-nav a:hover { color: var(--brand-cyan); border-color: rgba(85, 207, 245, .6); }
    .nav-cta { display: flex; align-items: center; gap: .6rem; }
    .nav-cta .btn { padding: .6rem .95rem; font-size: .7rem; }
    .menu-toggle { display: none; width: 2.4rem; height: 2.4rem; border: 1px solid var(--line); border-radius: .7rem; color: var(--muted); place-items: center; background: rgba(255, 255, 255, .05); }
    .menu-toggle:hover { color: #fff; border-color: rgba(85, 207, 245, .4); }
    .mobile-nav { display: none; margin-top: .6rem; border-radius: 1.15rem; padding: .6rem 1rem 1rem; background: rgba(11, 19, 34, .92); border: 1px solid var(--line); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    .mobile-nav.is-open { display: block; }
    .mobile-nav a { display: block; padding: .7rem .2rem; border-bottom: 1px solid var(--line-soft); font-size: .8rem; color: var(--muted); }
    .mobile-nav a:last-child { border-bottom: 0; }
    .mobile-nav a:hover { color: var(--brand-cyan); }

    /* ---------- Hero ---------- */
    .hero { padding: clamp(2rem, 5vw, 3.6rem) 0 clamp(1.5rem, 3vw, 2.2rem); }
    .hero-grid { display: grid; grid-template-columns: 1fr; align-items: start; }
    .hero-content { text-align: center; }
    .hero-badges { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; margin-bottom: 1.2rem; }
    .badge {
      display: inline-flex; align-items: center; gap: .45rem;
      padding: .38rem .8rem; border-radius: 999px; font-size: .65rem; font-weight: 600;
      background: rgba(255, 255, 255, .05); border: 1px solid rgba(85, 207, 245, .32); color: var(--brand-cyan);
      backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    }
    .badge.is-warm { border-color: rgba(255, 111, 50, .35); background: rgba(255, 111, 50, .1); color: var(--brand-amber); }
    .badge i { font-size: .65rem; }
    .hero h1 {
      margin: 0; font-size: clamp(2.2rem, 5.4vw, 3.9rem); font-weight: 800;
      line-height: 1.08; letter-spacing: -.025em;
    }
    .hero h1 span { display: inline; }
    .hero-lead { margin: 1.25rem auto 0; font-size: .9rem; font-weight: 300; line-height: 1.85; color: #cbd5e1; }
    .hero-lead strong { font-weight: 500; color: #fff; }
    .hero-actions { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: .7rem; margin-top: 1.8rem; }
    /* ---------- Ticker ---------- */
    .ticker { position: relative; overflow: hidden; border-block: 1px solid var(--line-soft); background: rgba(11, 19, 34, .55); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
    .ticker-track { display: flex; width: max-content; animation: slide 40s linear infinite; }
    .ticker-track span { display: inline-flex; align-items: center; gap: 1.3rem; padding: .55rem 1.3rem; font-family: var(--sans); font-size: .6rem; letter-spacing: .16em; text-transform: uppercase; color: #cbd5e1; white-space: nowrap; }
    .ticker-track span::after { content: '◆'; color: var(--brand-orange); font-size: .5rem; letter-spacing: 0; }
    @keyframes slide { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ---------- Sections ---------- */
    .section { padding: clamp(2.6rem, 6vw, 4.4rem) 0; position: relative; }
    .section + .section { border-top: 1px solid var(--line-soft); }
    .section-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.2rem; margin-bottom: 2rem; }
    .section-head h2 { margin: .75rem 0 0; font-size: clamp(1.75rem, 3.4vw, 2.5rem); font-weight: 800; line-height: 1.1; letter-spacing: -.025em; }
    .section-head p { margin: .6rem 0 0; max-width: 36rem; font-size: .82rem; font-weight: 300; color: var(--muted); line-height: 1.75; }
    .section-meta { text-align: right; font-family: var(--sans); font-size: .55rem; letter-spacing: .13em; text-transform: uppercase; color: var(--muted-dim); }
    .section-meta b { display: block; margin-top: .35rem; font-size: .7rem; letter-spacing: .05em; color: var(--brand-cyan); font-weight: 600; }

    /* ---------- Leadership ---------- */
    .adviser {
      position: relative; overflow: hidden; border-radius: 1.4rem; padding: clamp(1.2rem, 3vw, 1.75rem);
      display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 1.2rem 1.4rem;
      background: rgba(238, 166, 28, .06);
      border: 1px solid rgba(238, 166, 28, .32);
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, .12);
    }
    .adviser::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: linear-gradient(180deg, var(--brand-orange), var(--brand-amber)); }
    .adviser-icon { width: 3.2rem; height: 3.2rem; border-radius: 1rem; display: grid; place-items: center; font-size: 1.15rem; color: var(--brand-amber); background: rgba(238, 166, 28, .16); border: 1px solid rgba(238, 166, 28, .32); }
    .adviser-role { display: inline-flex; align-items: center; gap: .4rem; font-family: var(--sans); font-size: .55rem; letter-spacing: .16em; text-transform: uppercase; color: var(--brand-amber); }
    .adviser h3 { margin: .4rem 0 0; font-size: clamp(1.2rem, 2.4vw, 1.55rem); font-weight: 700; line-height: 1.15; }
    .adviser p { margin: .3rem 0 0; font-size: .72rem; color: var(--muted); }
    .adviser-contact { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    .contact-line { font-family: var(--sans); font-size: .65rem; color: var(--brand-cyan); }
    .contact-line:hover { color: #fff; text-decoration: underline; text-underline-offset: 3px; }
    .copy-btn {
      width: 2rem; height: 2rem; border-radius: .6rem; display: inline-grid; place-items: center;
      border: 1px solid var(--line); background: rgba(255, 255, 255, .05); color: var(--muted);
      font-size: .68rem; transition: color .2s ease, border-color .2s ease, background-color .2s ease;
    }
    .copy-btn:hover { color: #fff; border-color: rgba(85, 207, 245, .5); background: rgba(85, 207, 245, .12); }

    .exec-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.1rem; margin-top: 1.1rem; }
    .exec-card {
      position: relative; overflow: hidden;
      border-radius: 1.35rem; padding: 1.3rem;
      display: flex; flex-direction: column; min-height: 14rem;
      background: var(--glass);
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
      border: 1px solid var(--line);
      box-shadow: inset 0 1px 1px rgba(255, 255, 255, .12);
      transition: border-color .25s ease, background-color .25s ease;
    }
    .exec-card::before { content: ''; position: absolute; inset: 0 0 auto; height: 2px; background: var(--accent, var(--brand-cyan)); }
    .exec-card:hover { background: var(--glass-hover); border-color: color-mix(in srgb, var(--accent, var(--brand-cyan)) 55%, transparent); }
    .exec-top { display: flex; align-items: flex-start; justify-content: space-between; gap: .8rem; }
    .exec-icon { width: 2.7rem; height: 2.7rem; border-radius: .9rem; display: grid; place-items: center; font-size: 1rem; background: color-mix(in srgb, var(--accent, var(--brand-cyan)) 16%, transparent); color: var(--accent, var(--brand-cyan)); border: 1px solid color-mix(in srgb, var(--accent, var(--brand-cyan)) 38%, transparent); }
    .role-pill { font-family: var(--sans); font-size: .5rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; padding: .3rem .55rem; border-radius: 999px; color: var(--accent, var(--brand-cyan)); background: color-mix(in srgb, var(--accent, var(--brand-cyan)) 14%, transparent); border: 1px solid color-mix(in srgb, var(--accent, var(--brand-cyan)) 34%, transparent); white-space: nowrap; }
    .exec-card h4 { margin: 1rem 0 0; font-size: 1rem; font-weight: 700; line-height: 1.3; letter-spacing: -.005em; }
    .exec-note { margin: .3rem 0 0; font-size: .68rem; color: var(--muted); }
    .exec-foot { margin-top: auto; padding-top: .9rem; border-top: 1px solid var(--line-soft); display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
    .exec-foot .mail { font-family: var(--sans); font-size: .6rem; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .exec-cyan { --accent: var(--brand-cyan); }
    .exec-orange { --accent: var(--brand-orange); }
    .exec-amber { --accent: var(--brand-amber); }

    /* ---------- Directory ---------- */
    .dir-shell {
      border-radius: 1.4rem; overflow: hidden;
      background: rgba(11, 19, 34, .55);
      border: 1px solid var(--line);
      backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 24px 60px -34px rgba(0, 0, 0, .9), inset 0 1px 0 rgba(255, 255, 255, .12);
    }
    .dir-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .9rem 1.4rem; padding: 1rem 1.15rem; border-bottom: 1px solid var(--line-soft); }
    .dir-tabs { display: flex; flex-wrap: wrap; gap: .4rem; }
    .dir-tabs button {
      padding: .46rem .85rem; border-radius: 999px; font-size: .65rem; font-weight: 600; color: var(--muted);
      border: 1px solid rgba(255, 255, 255, .1); background: rgba(255, 255, 255, .04);
      transition: color .2s ease, background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
    }
    .dir-tabs button:hover { color: #fff; border-color: rgba(85, 207, 245, .45); }
    .dir-tabs button[aria-selected="true"] { background: var(--brand-cyan); border-color: var(--brand-cyan); color: #060a12; box-shadow: 0 6px 18px rgba(85, 207, 245, .35); }
    .dir-search {
      display: flex; align-items: center; gap: .5rem; min-width: min(17rem, 100%);
      padding: .55rem .8rem; border-radius: .8rem;
      background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .16);
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    .dir-search:focus-within { border-color: var(--brand-cyan); box-shadow: 0 0 18px rgba(85, 207, 245, .25); }
    .dir-search i { color: var(--muted-dim); font-size: .72rem; }
    .dir-search input { width: 100%; border: 0; background: transparent; color: #fff; font-size: .72rem; padding: .1rem 0; }
    .dir-search input::placeholder { color: var(--muted-dim); }
    .dir-search input:focus { outline: 0; }
    .dir-search input[type="search"]::-webkit-search-cancel-button { -webkit-appearance: none; appearance: none; display: none; }
    .dir-search button { color: var(--muted); font-size: .72rem; padding: .1rem .2rem; }
    .dir-search button:hover { color: #fff; }

    .register { list-style: none; margin: 0; padding: 0; }
    .register-head {
      display: grid; grid-template-columns: 2.3rem 1.35fr 1.1fr 1.05fr 2.2rem; gap: 1rem;
      padding: .55rem 1.15rem; border-bottom: 1px solid var(--line-soft);
      font-family: var(--sans); font-size: .5rem; letter-spacing: .15em; text-transform: uppercase; color: var(--muted-dim);
      background: rgba(255, 255, 255, .03);
    }
    .register-row {
      display: grid; grid-template-columns: 2.3rem 1.35fr 1.1fr 1.05fr 2.2rem; gap: 1rem; align-items: center;
      padding: .85rem 1.15rem; border-bottom: 1px solid var(--line-soft);
      transition: background-color .2s ease;
    }
    .register-row:last-child { border-bottom: 0; }
    .register-row:hover { background: rgba(255, 255, 255, .05); }
    .reg-id { font-family: var(--sans); font-size: .55rem; color: var(--muted-dim); }
    .reg-person { display: flex; align-items: center; gap: .75rem; min-width: 0; }
    .reg-monogram {
      width: 2.1rem; height: 2.1rem; flex: 0 0 auto; border-radius: .65rem; padding: 1px;
      background: linear-gradient(135deg, rgba(85, 207, 245, .8), rgba(255, 111, 50, .55));
    }
    .reg-monogram > span { width: 100%; height: 100%; border-radius: .58rem; background: #0b1322; display: grid; place-items: center; font-size: .62rem; font-weight: 700; color: #f3f4f6; letter-spacing: .02em; }
    .reg-name { display: block; font-size: .78rem; font-weight: 600; line-height: 1.3; }
    .reg-role { display: block; font-size: .6rem; color: var(--muted-dim); margin-top: .1rem; }
    .reg-committee span {
      display: inline-block; font-family: var(--sans); font-size: .5rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
      padding: .2rem .45rem; border-radius: 999px; border: 1px solid currentColor; background: rgba(255, 255, 255, .05);
      white-space: nowrap;
    }
    .reg-email { font-family: var(--sans); font-size: .6rem; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .reg-email:hover { color: var(--brand-cyan); }
    .dir-empty { display: none; padding: 3rem 1.5rem; text-align: center; }
    .dir-empty.is-visible { display: block; }
    .dir-empty h3 { margin: 0 0 .3rem; font-size: 1.05rem; font-weight: 700; }
    .dir-empty p { margin: 0 0 1.1rem; font-size: .75rem; color: var(--muted); }
    .dir-empty .btn { padding: .6rem 1rem; font-size: .7rem; }

    /* ---------- Footer ---------- */
    .site-footer { position: relative; margin-top: clamp(1.5rem, 4vw, 3rem); padding: clamp(2.2rem, 5vw, 3.4rem) 0 1.5rem; background: rgba(6, 10, 18, .82); border-top: 1px solid var(--line-soft); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
    .footer-top { display: grid; grid-template-columns: 1.2fr .8fr .8fr; gap: 2.4rem; padding-bottom: 2rem; border-bottom: 1px solid var(--line-soft); }
    .footer-wordmark { margin: 0; font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 800; letter-spacing: -.01em; background: linear-gradient(120deg, var(--brand-cyan), var(--brand-orange) 60%, var(--brand-amber)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    .footer-wordmark span { font-family: var(--sans); font-size: .5rem; letter-spacing: .16em; -webkit-text-fill-color: var(--brand-cyan); color: var(--brand-cyan); vertical-align: super; margin-left: .4rem; }
    .footer-tagline { margin: .6rem 0 .9rem; font-size: .78rem; font-style: italic; color: #cbd5e1; }
    .footer-address { margin: 0; font-size: .65rem; line-height: 1.9; color: var(--muted-dim); }
    .footer-col h4 { margin: 0 0 .8rem; font-family: var(--sans); font-size: .5rem; font-weight: 500; letter-spacing: .16em; text-transform: uppercase; color: var(--muted-dim); }
    .footer-col ul { list-style: none; margin: 0; padding: 0; display: grid; gap: .5rem; }
    .footer-col a { display: inline-flex; align-items: center; gap: .4rem; font-size: .72rem; color: #cbd5e1; }
    .footer-col a:hover { color: var(--brand-cyan); }
    .footer-col a i { font-size: .55rem; color: var(--brand-amber); }
    .footer-bottom { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem 1.4rem; padding-top: 1.2rem; font-family: var(--sans); font-size: .55rem; letter-spacing: .05em; color: var(--muted-dim); }

    /* ---------- Toast ---------- */
    .toast {
      position: fixed; left: 1.25rem; bottom: 1.25rem; z-index: 60;
      display: flex; align-items: center; gap: .7rem; max-width: min(24rem, calc(100vw - 2.5rem));
      padding: .8rem 1rem; border-radius: .9rem;
      background: rgba(11, 19, 34, .9); border: 1px solid rgba(85, 207, 245, .45);
      backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 20px 44px -20px rgba(0, 0, 0, .9), 0 0 24px rgba(85, 207, 245, .12);
      transform: translateY(140%); opacity: 0; transition: transform .3s ease, opacity .3s ease;
      pointer-events: none;
    }
    .toast.is-visible { transform: translateY(0); opacity: 1; }
    .toast > i { color: var(--brand-cyan); font-size: .85rem; }
    .toast strong { display: block; font-size: .7rem; font-weight: 600; }
    .toast span { display: block; margin-top: .1rem; font-family: var(--sans); font-size: .55rem; color: var(--muted); word-break: break-all; }

    /* ---------- Responsive ---------- */
    @media (max-width: 1000px) {
      .exec-grid { grid-template-columns: 1fr; }
      .exec-card { min-height: 0; }
      .footer-top { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 900px) {
      .site-nav { display: none; }
      .nav-cta .btn-glass { display: none; }
      .menu-toggle { display: grid; }
      .register-head { display: none; }
      .register-row { grid-template-columns: 2rem 1fr auto; grid-template-areas: "id person copy" ". committee committee" ". email email"; row-gap: .45rem; align-items: start; }
      .register-row .reg-id { grid-area: id; padding-top: .4rem; }
      .register-row .reg-person { grid-area: person; }
      .register-row .reg-committee { grid-area: committee; padding-left: 2.85rem; }
      .register-row .reg-email { grid-area: email; padding-left: 2.85rem; }
      .register-row .reg-copy { grid-area: copy; }
      .adviser { grid-template-columns: auto 1fr; }
      .adviser-contact { grid-column: 1 / -1; }
    }
    @media (max-width: 620px) {
      .nav-cta .btn { display: none; }
      .nav-shell { padding: .5rem .7rem; }
    }
    @media (max-width: 760px) {
      .dir-toolbar { align-items: flex-start; }
      .dir-search { width: 100%; }
      .footer-top { grid-template-columns: 1fr; gap: 1.8rem; }
      .section-meta { text-align: left; }
      .site-header { padding: .7rem .6rem .4rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
      .ticker-track { animation: none; }
    }
  </style>
</head>
<body>

  <div class="ambient" aria-hidden="true"><span></span><span></span><span></span><span></span></div>

  <!-- CAMPUS BRIEF STRIP -->
  <div class="brief-bar">
    <div class="wrap">
      <span><strong>Batangas State University</strong> · The National Engineering University · ARASOF-Nasugbu</span>
      <span class="brief-links">
        <a class="portal-email" href="mailto:sscnasugbu@g.batstate-u.edu.ph"><i class="fa-solid fa-envelope"></i> sscnasugbu@g.batstate-u.edu.ph</a>
        <a href="tel:+63434160350"><i class="fa-solid fa-phone"></i> +63 43 416 0350</a>
      </span>
    </div>
  </div>

  <!-- HEADER -->
  <header class="site-header">
    <div class="wrap">
      <div class="nav-shell">
        <a href="#top" class="portal-brand" aria-label="DALUYAN SSC-UIM home">
          <span class="portal-brand-mark" aria-hidden="true"><span><i class="fa-solid fa-shield-halved"></i></span></span>
          <span>
            <span class="portal-brand-name">DALUYAN</span>
            <span class="portal-brand-sub">SSC-UIM</span>
          </span>
        </a>

        <nav class="site-nav" aria-label="Primary">
          <a href="#leadership">Leadership</a>
          <a href="#directory">Directory</a>
          <a href="council-services.php">Council services</a>
        </nav>

        <div class="nav-cta">
          <a href="login.html" class="btn btn-primary">Login <i class="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i></a>
          <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mobile-nav">
            <i class="fa-solid fa-bars" id="menu-icon" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div class="mobile-nav" id="mobile-nav">
        <a href="#leadership">Leadership</a>
        <a href="#directory">Committee Directory</a>
        <a href="council-services.php">Council services</a>
        <a href="login.html">Login</a>
        <a href="http://www.batstate-u.edu.ph" target="_blank" rel="noopener">University site ↗</a>
      </div>
    </div>
  </header>

  <main id="top">

    <!-- HERO -->
    <section class="hero">
      <div class="wrap">
        <div class="hero-grid">
          <div class="hero-content">
            <div class="hero-badges">
              <span class="badge"><i class="fa-solid fa-landmark" aria-hidden="true"></i> BatStateU ARASOF-Nasugbu</span>
              <span class="badge is-warm"><i class="fa-solid fa-heart" aria-hidden="true"></i> Puso, Dedikasyon, at Talino</span>
            </div>
            <h1>DALUYAN <span class="grad-brand">- Unified Internal Mechanism</span></h1>
            <p class="hero-lead">
              The central digital governance workspace of the Supreme Student Council — streamlining
              <strong>archival records</strong>, <strong>financial management</strong>,
              <strong>procurement logistics</strong>, and <strong>community linkages</strong> in one council register.
            </p>
            <div class="hero-actions">
              <a href="login.html" class="btn btn-glass">Login with university account</a>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- TICKER -->
    <div class="ticker" aria-hidden="true">
      <div class="ticker-track">
        <span>Puso, Dedikasyon, at Talino</span>
        <span>Leading Innovations · Transforming Lives · Building the Nation</span>
        <span>Supreme Student Council · ARASOF-Nasugbu</span>
        <span>Puso, Dedikasyon, at Talino</span>
        <span>Leading Innovations · Transforming Lives · Building the Nation</span>
        <span>Supreme Student Council · ARASOF-Nasugbu</span>
      </div>
    </div>

    <!-- LEADERSHIP -->
    <section class="section" id="leadership">
      <div class="wrap">
        <div class="section-head">
          <div>
            <span class="eyebrow">Executive guidance</span>
            <h2>Council leadership &amp; adviser</h2>
            <p>Guiding the Supreme Student Council toward innovation, integrity, and student welfare.</p>
          </div>
        </div>

        <div class="adviser">
          <span class="adviser-icon" aria-hidden="true"><i class="fa-solid fa-user-tie"></i></span>
          <div>
            <p class="adviser-role"><i class="fa-solid fa-award" aria-hidden="true"></i> SSC Faculty Adviser</p>
            <h3>Dr. Dyemnah Inasiah P. Bentir</h3>
            <p>Adviser · Supreme Student Council, ARASOF-Nasugbu</p>
          </div>
          <div class="adviser-contact">
            <a class="contact-line portal-email" href="mailto:dyemnahinasiah.bentir@g.batstate-u.edu.ph">dyemnahinasiah.bentir@g.batstate-u.edu.ph</a>
            <button type="button" class="copy-btn" data-copy="dyemnahinasiah.bentir@g.batstate-u.edu.ph" aria-label="Copy adviser email" title="Copy email"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
          </div>
        </div>

        <div class="exec-grid">
          <article class="exec-card exec-cyan">
            <div class="exec-top">
              <span class="exec-icon" aria-hidden="true"><i class="fa-solid fa-crown"></i></span>
              <span class="role-pill">President</span>
            </div>
            <h4>JC Zylene Castillo Villacrusis</h4>
            <p class="exec-note">Council President</p>
            <div class="exec-foot">
              <span class="mail" title="24-71097@g.batstate-u.edu.ph">24-71097@g.batstate-u.edu.ph</span>
              <button type="button" class="copy-btn" data-copy="24-71097@g.batstate-u.edu.ph" aria-label="Copy president email" title="Copy email"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
            </div>
          </article>

          <article class="exec-card exec-orange">
            <div class="exec-top">
              <span class="exec-icon" aria-hidden="true"><i class="fa-solid fa-building-user"></i></span>
              <span class="role-pill">VP · Internal</span>
            </div>
            <h4>Mark Regan Carandang Derain</h4>
            <p class="exec-note">Vice President for Internal Affairs</p>
            <div class="exec-foot">
              <span class="mail" title="23-70259@g.batstate-u.edu.ph">23-70259@g.batstate-u.edu.ph</span>
              <button type="button" class="copy-btn" data-copy="23-70259@g.batstate-u.edu.ph" aria-label="Copy VP internal email" title="Copy email"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
            </div>
          </article>

          <article class="exec-card exec-amber">
            <div class="exec-top">
              <span class="exec-icon" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
              <span class="role-pill">VP · External</span>
            </div>
            <h4>Saverah Jhoy H. Villafranca</h4>
            <p class="exec-note">Vice President for External Affairs</p>
            <div class="exec-foot">
              <span class="mail" title="23-74736@g.batstate-u.edu.ph">23-74736@g.batstate-u.edu.ph</span>
              <button type="button" class="copy-btn" data-copy="23-74736@g.batstate-u.edu.ph" aria-label="Copy VP external email" title="Copy email"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- DIRECTORY -->
    <section class="section" id="directory">
      <div class="wrap">
        <div class="section-head">
          <div>
            <span class="eyebrow">Council governance</span>
            <h2>Committee register</h2>
            <p>Every officer, committee, and official G-Suite contact in one searchable register.</p>
          </div>
          <div class="section-meta">Directory total<b id="directory-count">27 officers</b></div>
        </div>

        <div class="dir-shell">
          <div class="dir-toolbar">
            <div class="dir-tabs" role="tablist" aria-label="Filter by committee">
              <button type="button" role="tab" aria-selected="true" data-category="all">All</button>
              <button type="button" role="tab" aria-selected="false" data-category="Executives">Executives</button>
              <button type="button" role="tab" aria-selected="false" data-category="CommAIRS">CommAIRS</button>
              <button type="button" role="tab" aria-selected="false" data-category="CommCREL">CommCREL</button>
              <button type="button" role="tab" aria-selected="false" data-category="CommFIMA">CommFIMA</button>
              <button type="button" role="tab" aria-selected="false" data-category="CommPROL">CommPROL</button>
            </div>
            <label class="dir-search" for="directory-search">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              <input id="directory-search" type="search" placeholder="Search name, role, or email…" autocomplete="off">
              <button type="button" id="clear-search" aria-label="Clear search" hidden><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
            </label>
          </div>

          <div class="register-head" aria-hidden="true">
            <span>No.</span><span>Officer</span><span>Committee</span><span>University email</span><span></span>
          </div>

          <ul class="register" id="directory-list" aria-live="polite"></ul>

          <div class="dir-empty" id="directory-empty">
            <h3>No officers found</h3>
            <p>Try another name, committee, or email — or reset the filters.</p>
            <button type="button" class="btn btn-glass" id="reset-filters">Reset filters</button>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-top">
        <div>
          <p class="footer-wordmark">DALUYAN<span>SSC-UIM</span></p>
          <p class="footer-tagline">“Leading Innovations, Transforming Lives, Building the Nation.”</p>
          <p class="footer-address">
            Supreme Student Council · ARASOF-Nasugbu<br>
            Batangas State University — The National Engineering University<br>
            R. Martinez St., Brgy. Bucana, Nasugbu, Batangas, Philippines 4231
          </p>
        </div>

        <div class="footer-col">
          <h4>Portal</h4>
          <ul>
            <li><a href="#leadership">Leadership</a></li>
            <li><a href="#directory">Committee register</a></li>
            <li><a href="council-services.php">Council services</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="http://www.batstate-u.edu.ph" target="_blank" rel="noopener">University website <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Council contact</h4>
          <ul>
            <li><a class="portal-email" href="mailto:sscnasugbu@g.batstate-u.edu.ph"><i class="fa-solid fa-envelope" aria-hidden="true"></i> sscnasugbu@g.batstate-u.edu.ph</a></li>
            <li><a href="tel:+63434160350"><i class="fa-solid fa-phone" aria-hidden="true"></i> +63 43 416 0350 loc. 218</a></li>
          </ul>
          <p class="footer-address" style="margin-top:.9rem;">Puso, Dedikasyon, at Talino.</p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>© 2026 Supreme Student Council · ARASOF-Nasugbu · Unified Internal Mechanism</span>
      </div>
    </div>
  </footer>

  <!-- TOAST -->
  <div class="toast" id="toast" role="status" aria-live="polite">
    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
    <div>
      <strong id="toast-title">Email copied</strong>
      <span id="toast-message"></span>
    </div>
  </div>

  <script>
    /* Council roster — replaced by the secured directory API when it is reachable. */
    const councilDatabase = [
      // HIGHER EXECUTIVES
      {
        id: 1,
        name: "JC Zylene Castillo Villacrusis",
        role: "President",
        category: "Executives",
        committee: "Higher Executive",
        email: "24-71097@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-crown"
      },
      {
        id: 2,
        name: "Mark Regan Carandang Derain",
        role: "Vice President for Internal Affairs",
        category: "Executives",
        committee: "Higher Executive",
        email: "23-70259@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-building-user"
      },
      {
        id: 3,
        name: "Saverah Jhoy H. Villafranca",
        role: "Vice President for External Affairs",
        category: "Executives",
        committee: "Higher Executive",
        email: "23-74736@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-globe"
      },

      // CommAIRS
      {
        id: 4,
        name: "Carl Steven Tengco Pepino",
        role: "Secretary General (Facilitating Officer)",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "24-79599@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user-gear"
      },
      {
        id: 5,
        name: "Lhenjamin Pangindian Binauhan",
        role: "Deputy Secretary General (Facilitating Officer)",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "25-79132@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user-pen"
      },
      {
        id: 6,
        name: "Matt Jezrel Pabiran Magno",
        role: "CommAIRS Head",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "25-70745@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user-shield"
      },
      {
        id: 7,
        name: "Cyrene Mae Cabasis Salanguit",
        role: "CommAIRS Member",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "23-77983@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user"
      },
      {
        id: 8,
        name: "Mira Kristen Mendoza Tams",
        role: "CommAIRS Member",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "25-76881@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user"
      },
      {
        id: 9,
        name: "Ara Kyla Masongsong Locion",
        role: "CommAIRS Member",
        category: "CommAIRS",
        committee: "Committee on Archival Information and Records Security",
        email: "25-79279@g.batstate-u.edu.ph",
        tagColor: "brandCyan",
        icon: "fa-user"
      },

      // CommCREL
      {
        id: 10,
        name: "Lance Josef Carumba Balondo",
        role: "Finance Officer (Facilitating Officer)",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "24-73629@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-coins"
      },
      {
        id: 11,
        name: "Juliana Marie Cabasis Salanguit",
        role: "Deputy Finance Officer (Facilitating Officer)",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "25-70913@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-wallet"
      },
      {
        id: 12,
        name: "Carla Jane Ramos Ferrer",
        role: "Auditor (Facilitating Officer)",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "24-74935@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-file-invoice-dollar"
      },
      {
        id: 13,
        name: "Kristine Panaligan De Torres",
        role: "CommCREL Head",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "23-74163@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-handshake"
      },
      {
        id: 14,
        name: "Mica Grace L. Rivera",
        role: "CommCREL Member",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "24-70272@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-user"
      },
      {
        id: 15,
        name: "Alyssa Marie Barrera Collarin",
        role: "CommCREL Member",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "24-71936@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-user"
      },
      {
        id: 16,
        name: "Ma. Katrina Angeline Bautista Arada",
        role: "CommCREL Member",
        category: "CommCREL",
        committee: "Committee on Community Relations and External Linkages",
        email: "24-77395@g.batstate-u.edu.ph",
        tagColor: "brandTeal",
        icon: "fa-user"
      },

      // CommFIMA
      {
        id: 17,
        name: "Aleah Kyle Gomez Delos Santos",
        role: "CommFIMA Head",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "24-76154@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-chart-pie"
      },
      {
        id: 18,
        name: "Julie Anne Gumela Esteron",
        role: "CommFIMA Co-Head",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "24-73957@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-chart-line"
      },
      {
        id: 19,
        name: "Ann Marielle Cabingan De Roxas",
        role: "CommFIMA Member",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "23-78402@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-user"
      },
      {
        id: 20,
        name: "Dame Andrei Garcia Panoy",
        role: "CommFIMA Member",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "23-79590@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-user"
      },
      {
        id: 21,
        name: "Zeth Ramzy Anchorez Pagcaliwagan",
        role: "CommFIMA Member",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "23-78913@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-user"
      },
      {
        id: 22,
        name: "Roland Flores Rivera",
        role: "CommFIMA Member",
        category: "CommFIMA",
        committee: "Committee on Financial Management and Audit",
        email: "23-73217@g.batstate-u.edu.ph",
        tagColor: "brandOrange",
        icon: "fa-user"
      },

      // CommPROL
      {
        id: 23,
        name: "Jescelle Mae Sanchez Soriano",
        role: "Business Manager (Facilitating Officer)",
        category: "CommPROL",
        committee: "Committee on Procurement and Logistics",
        email: "23-79698@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-boxes-packing"
      },
      {
        id: 24,
        name: "Jean Clouie Mendoza Tabiolo",
        role: "CommPROL Head",
        category: "CommPROL",
        committee: "Committee on Procurement and Logistics",
        email: "24-76491@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-truck-ramp-box"
      },
      {
        id: 25,
        name: "Jilleana Gonzaga Cabadin",
        role: "CommPROL Member",
        category: "CommPROL",
        committee: "Committee on Procurement and Logistics",
        email: "25-76248@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-user"
      },
      {
        id: 26,
        name: "Dorina Reyes Cables",
        role: "CommPROL Member",
        category: "CommPROL",
        committee: "Committee on Procurement and Logistics",
        email: "23-73079@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-user"
      },
      {
        id: 27,
        name: "Aldrin Tabuena De Verla",
        role: "CommPROL Member",
        category: "CommPROL",
        committee: "Committee on Procurement and Logistics",
        email: "26-72633@g.batstate-u.edu.ph",
        tagColor: "brandAmber",
        icon: "fa-user"
      }
    ];;

    const COLORS = {
      brandCyan: 'var(--brand-cyan)',
      brandTeal: 'var(--brand-teal)',
      brandOrange: 'var(--brand-orange)',
      brandAmber: 'var(--brand-amber)'
    };

    let activeCategory = 'all';
    let searchTerm = '';

    const listEl = document.getElementById('directory-list');
    const emptyEl = document.getElementById('directory-empty');
    const countEl = document.getElementById('directory-count');
    const searchEl = document.getElementById('directory-search');
    const clearEl = document.getElementById('clear-search');

    function escapeHtml(value) {
      return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      })[character]);
    }

    function initialsOf(name) {
      return String(name).trim().split(/\s+/).map((part) => part[0]).slice(0, 2).join('').toUpperCase();
    }

    function renderDirectory() {
      const term = searchTerm.toLowerCase();
      const filtered = councilDatabase.filter((person) => {
        const inCategory = activeCategory === 'all' || person.category === activeCategory;
        const matches = [person.name, person.role, person.email, person.committee]
          .some((field) => String(field || '').toLowerCase().includes(term));
        return inCategory && matches;
      });

      countEl.textContent = filtered.length + (filtered.length === 1 ? ' officer' : ' officers');

      if (!filtered.length) {
        listEl.innerHTML = '';
        emptyEl.classList.add('is-visible');
        return;
      }

      emptyEl.classList.remove('is-visible');
      listEl.innerHTML = filtered.map((person, index) => {
        const color = COLORS[person.tagColor] || 'var(--brand-cyan)';
        const email = escapeHtml(person.email);
        return `
          <li class="register-row">
            <span class="reg-id">${String(index + 1).padStart(2, '0')}</span>
            <span class="reg-person">
              <span class="reg-monogram" aria-hidden="true"><span>${escapeHtml(initialsOf(person.name))}</span></span>
              <span>
                <span class="reg-name">${escapeHtml(person.name)}</span>
                <span class="reg-role">${escapeHtml(person.role)}</span>
              </span>
            </span>
            <span class="reg-committee" style="color:${color}"><span title="${escapeHtml(person.committee)}">${escapeHtml(person.category)}</span></span>
            <a class="reg-email" href="mailto:${email}" title="${email}">${email}</a>
            <button type="button" class="copy-btn reg-copy" data-copy="${email}" aria-label="Copy ${escapeHtml(person.name)} email" title="Copy email"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
          </li>`;
      }).join('');
    }

    /* Committee filter tabs */
    document.querySelectorAll('.dir-tabs [data-category]').forEach((tab) => {
      tab.addEventListener('click', () => {
        activeCategory = tab.dataset.category;
        document.querySelectorAll('.dir-tabs [data-category]').forEach((other) => {
          other.setAttribute('aria-selected', String(other === tab));
        });
        renderDirectory();
      });
    });

    /* Live search */
    searchEl.addEventListener('input', () => {
      searchTerm = searchEl.value.trim();
      clearEl.hidden = searchTerm.length === 0;
      renderDirectory();
    });

    clearEl.addEventListener('click', () => {
      searchEl.value = '';
      searchTerm = '';
      clearEl.hidden = true;
      renderDirectory();
      searchEl.focus();
    });

    document.getElementById('reset-filters').addEventListener('click', () => {
      searchEl.value = '';
      searchTerm = '';
      clearEl.hidden = true;
      activeCategory = 'all';
      document.querySelectorAll('.dir-tabs [data-category]').forEach((tab) => {
        tab.setAttribute('aria-selected', String(tab.dataset.category === 'all'));
      });
      renderDirectory();
    });

    /* Copy to clipboard + toast */
    let toastTimer;
    function showToast(title, message) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-title').textContent = title;
      document.getElementById('toast-message').textContent = message;
      toast.classList.add('is-visible');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2800);
    }

    async function copyEmail(email) {
      try {
        await navigator.clipboard.writeText(email);
      } catch (error) {
        const field = document.createElement('textarea');
        field.value = email;
        field.setAttribute('readonly', '');
        field.style.position = 'fixed';
        field.style.opacity = '0';
        document.body.appendChild(field);
        field.select();
        document.execCommand('copy');
        document.body.removeChild(field);
      }
      showToast('University email copied', email);
    }

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-copy]');
      if (trigger) {
        copyEmail(trigger.dataset.copy);
      }
    });

    /* Mobile navigation */
    const menuToggle = document.getElementById('menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    const menuIcon = document.getElementById('menu-icon');

    menuToggle.addEventListener('click', () => {
      const open = mobileNav.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuIcon.classList.toggle('fa-bars', !open);
      menuIcon.classList.toggle('fa-xmark', open);
    });

    mobileNav.addEventListener('click', (event) => {
      if (event.target.tagName === 'A') {
        mobileNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuIcon.classList.add('fa-bars');
        menuIcon.classList.remove('fa-xmark');
      }
    });

    /* Load the live directory, then fall back to the embedded roster */
    async function loadDirectory() {
      renderDirectory();
      try {
        const response = await fetch('api.php?action=directory', { credentials: 'same-origin' });
        if (!response.ok) return;
        const data = await response.json();
        if (Array.isArray(data.officers) && data.officers.length) {
          councilDatabase.splice(0, councilDatabase.length, ...data.officers);
          renderDirectory();
        }
      } catch (error) {
        /* Static preview: the embedded roster stays in place. */
      }
    }

    loadDirectory();
  </script>
</body>
</html>
