<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dapur Nusantara — Cita Rasa Asli Indonesia</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --cream: #FAF6EE;
    --warm-white: #FDF9F3;
    --brown-deep: #2C1A0E;
    --brown-mid: #5C3A1E;
    --brown-light: #9B6A3F;
    --terracotta: #C4622D;
    --terracotta-light: #E8845A;
    --gold: #D4A843;
    --gold-light: #F0C96A;
    --text-dark: #1E120A;
    --text-mid: #4A3020;
    --text-muted: #8A6E5A;
    --card-bg: #FFFDF8;
    --section-alt: #F5EDE0;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--text-dark);
    overflow-x: hidden;
  }

  /* ── NAV ── */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    padding: 1.2rem 5%;
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(250,246,238,0.92);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(196,98,45,0.12);
  }
  .nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem; font-weight: 700;
    color: var(--brown-deep);
    letter-spacing: -0.02em;
  }
  .nav-logo span { color: var(--terracotta); }
  .nav-links { display: flex; gap: 2.5rem; list-style: none; }
  .nav-links a {
    text-decoration: none;
    font-size: 0.875rem; font-weight: 500;
    color: var(--text-mid);
    letter-spacing: 0.04em;
    text-transform: uppercase;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--terracotta); }
  .auth-links {
    display: flex;
    gap: 0.75rem;
    align-items: center;
  }
  .auth-links a {
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    transition: all 0.2s;
  }
  .auth-links a:first-child {
    color: var(--brown-mid);
  }
  .auth-links a:first-child:hover {
    background: rgba(92, 58, 30, 0.08);
    color: var(--terracotta);
  }
  .auth-links a:last-child {
    background: var(--terracotta);
    color: white;
  }
  .auth-links a:last-child:hover {
    background: var(--brown-mid);
    transform: translateY(-1px);
  }
  .nav-cta {
    background: var(--terracotta);
    color: white !important;
    padding: 0.55rem 1.4rem;
    border-radius: 50px;
    font-weight: 500;
    transition: background 0.2s !important;
  }
  .nav-cta:hover { background: var(--brown-mid) !important; color: white !important; }

  /* ── HERO ── */
  .hero {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding-top: 80px;
    position: relative;
    overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 80% at 70% 50%, rgba(212,168,67,0.08) 0%, transparent 70%);
    pointer-events: none;
  }
  .hero-left {
    display: flex; flex-direction: column; justify-content: center;
    padding: 6rem 5% 6rem 8%;
    position: relative; z-index: 1;
  }
  .hero-eyebrow {
    font-size: 0.78rem; font-weight: 500;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--terracotta);
    margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 0.75rem;
  }
  .hero-eyebrow::before {
    content: ''; width: 32px; height: 1px;
    background: var(--terracotta);
  }
  .hero-headline {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 5vw, 4.2rem);
    line-height: 1.1;
    color: var(--brown-deep);
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
  }
  .hero-headline em { color: var(--terracotta); font-style: italic; }
  .hero-desc {
    font-size: 1.05rem; font-weight: 300;
    color: var(--text-mid);
    line-height: 1.8;
    max-width: 420px;
    margin-bottom: 3rem;
  }
  .hero-actions { display: flex; gap: 1rem; align-items: center; }
  .btn-primary {
    background: var(--terracotta);
    color: white;
    border: none;
    padding: 0.9rem 2.2rem;
    border-radius: 50px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem; font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.25s;
    display: inline-block;
  }
  .btn-primary:hover { background: var(--brown-mid); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(196,98,45,0.3); }
  .btn-ghost {
    color: var(--brown-mid);
    font-size: 0.9rem; font-weight: 500;
    text-decoration: none;
    display: flex; align-items: center; gap: 0.5rem;
    transition: gap 0.2s;
  }
  .btn-ghost:hover { gap: 0.8rem; }
  .btn-ghost::after { content: '→'; }

  .hero-stats {
    margin-top: 4rem;
    display: flex; gap: 2.5rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(92,58,30,0.12);
  }
  .stat-item {}
  .stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2rem; font-weight: 700;
    color: var(--brown-deep);
  }
  .stat-label {
    font-size: 0.78rem; font-weight: 400;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-top: 0.2rem;
  }

  .hero-right {
    position: relative;
    display: flex; align-items: center; justify-content: center;
  }
  .hero-visual {
    width: 85%; height: 70vh; max-height: 620px;
    background: var(--section-alt);
    border-radius: 2rem 0 2rem 2rem;
    position: relative;
    overflow: hidden;
  }
  .hero-visual-inner {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
  }
  .food-plate {
    width: 260px; height: 260px;
    border-radius: 50%;
    background: conic-gradient(
      #C4622D 0deg 60deg,
      #D4A843 60deg 120deg,
      #9B6A3F 120deg 200deg,
      #E8845A 200deg 280deg,
      #5C3A1E 280deg 360deg
    );
    box-shadow: 0 20px 60px rgba(44,26,14,0.25);
    position: relative;
  }
  .food-plate::before {
    content: '';
    position: absolute; inset: 20px;
    border-radius: 50%;
    background: rgba(253,249,243,0.15);
    border: 2px solid rgba(255,255,255,0.2);
  }
  .food-plate::after {
    content: '🍛';
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 5rem;
    filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3));
  }
  .floating-badge {
    position: absolute;
    background: white;
    border-radius: 16px;
    padding: 0.75rem 1rem;
    box-shadow: 0 8px 30px rgba(44,26,14,0.12);
    font-size: 0.82rem;
  }
  .fb-1 { top: 15%; left: -5%; }
  .fb-2 { bottom: 20%; right: -5%; }
  .fb-rating { font-size: 1.1rem; font-weight: 700; color: var(--brown-deep); }
  .fb-label { color: var(--text-muted); font-size: 0.75rem; margin-top: 2px; }
  .fb-stars { color: var(--gold); letter-spacing: 1px; }
  .hero-decor {
    position: absolute;
    width: 200px; height: 200px;
    border-radius: 50%;
    border: 1px solid rgba(196,98,45,0.15);
    top: -40px; right: -40px;
  }
  .hero-decor-2 {
    position: absolute;
    width: 100px; height: 100px;
    border-radius: 50%;
    background: rgba(212,168,67,0.08);
    bottom: 60px; left: -20px;
  }

  /* ── ABOUT / SLOGAN ── */
  .about {
    background: var(--brown-deep);
    padding: 7rem 8%;
    position: relative;
    overflow: hidden;
  }
  .about::before {
    content: '"';
    font-family: 'Playfair Display', serif;
    font-size: 30rem;
    color: rgba(255,255,255,0.025);
    position: absolute;
    top: -8rem; left: -2rem;
    line-height: 1;
    pointer-events: none;
  }
  .about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6rem;
    align-items: center;
    position: relative; z-index: 1;
  }
  .about-left {}
  .section-label {
    font-size: 0.75rem; font-weight: 500;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 0.75rem;
  }
  .section-label::before {
    content: ''; width: 32px; height: 1px;
    background: var(--gold);
  }
  .about-headline {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 3.5vw, 3rem);
    line-height: 1.2;
    color: var(--cream);
    margin-bottom: 2rem;
    letter-spacing: -0.02em;
  }
  .about-headline em { color: var(--gold-light); font-style: italic; }
  .about-slogan {
    font-size: 1.25rem;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    color: var(--gold-light);
    border-left: 3px solid var(--terracotta);
    padding-left: 1.5rem;
    line-height: 1.7;
    margin-bottom: 2rem;
  }
  .about-desc {
    font-size: 0.975rem; font-weight: 300;
    color: rgba(250,246,238,0.65);
    line-height: 1.9;
  }
  .about-right {
    display: grid;
    grid-template-rows: auto auto;
    gap: 1.5rem;
  }
  .about-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 1.25rem;
    padding: 2rem;
  }
  .about-card-icon {
    font-size: 2rem; margin-bottom: 1rem;
  }
  .about-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem; font-weight: 700;
    color: var(--cream);
    margin-bottom: 0.75rem;
  }
  .about-card-text {
    font-size: 0.875rem; font-weight: 300;
    color: rgba(250,246,238,0.55);
    line-height: 1.8;
  }
  .about-values {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  /* ── BEST SELLERS ── */
  .bestseller {
    padding: 7rem 8%;
    background: var(--warm-white);
  }
  .section-header {
    text-align: center;
    margin-bottom: 4rem;
  }
  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    color: var(--brown-deep);
    line-height: 1.2;
    letter-spacing: -0.02em;
    margin-bottom: 1rem;
  }
  .section-title em { color: var(--terracotta); font-style: italic; }
  .section-subtitle {
    font-size: 1rem; font-weight: 300;
    color: var(--text-muted);
    max-width: 500px; margin: 0 auto;
    line-height: 1.7;
  }

  .menu-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
  }
  .menu-card {
    background: var(--card-bg);
    border-radius: 1.5rem;
    overflow: hidden;
    border: 1px solid rgba(92,58,30,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
  }
  .menu-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(44,26,14,0.12);
  }
  .menu-card.featured {
    grid-column: span 1;
    border: 2px solid var(--terracotta);
    position: relative;
  }
  .menu-img {
    height: 200px;
    display: flex; align-items: center; justify-content: center;
    font-size: 5rem;
    position: relative;
    overflow: hidden;
  }
  .img-bg-1 { background: linear-gradient(135deg, #F5E6D0, #EDD5B0); }
  .img-bg-2 { background: linear-gradient(135deg, #E8D5C4, #D4B896); }
  .img-bg-3 { background: linear-gradient(135deg, #F0E8D8, #E0D0BA); }
  .img-bg-4 { background: linear-gradient(135deg, #EAD8C8, #D8C4A8); }
  .img-bg-5 { background: linear-gradient(135deg, #F2E2CC, #E2C8A4); }
  .img-bg-6 { background: linear-gradient(135deg, #EDE0D0, #DDCAB8); }
  .bestseller-badge {
    position: absolute; top: 1rem; right: 1rem;
    background: var(--terracotta);
    color: white;
    font-size: 0.68rem; font-weight: 500;
    letter-spacing: 0.08em; text-transform: uppercase;
    padding: 0.3rem 0.7rem;
    border-radius: 50px;
  }
  .new-badge {
    position: absolute; top: 1rem; right: 1rem;
    background: var(--gold);
    color: var(--brown-deep);
    font-size: 0.68rem; font-weight: 500;
    letter-spacing: 0.08em; text-transform: uppercase;
    padding: 0.3rem 0.7rem;
    border-radius: 50px;
  }
  .menu-body { padding: 1.25rem 1.5rem 1.5rem; }
  .menu-category {
    font-size: 0.72rem; font-weight: 500;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--terracotta);
    margin-bottom: 0.4rem;
  }
  .menu-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem; font-weight: 700;
    color: var(--brown-deep);
    margin-bottom: 0.5rem;
  }
  .menu-desc {
    font-size: 0.82rem; font-weight: 300;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 1rem;
  }
  .menu-footer {
    display: flex; align-items: center; justify-content: space-between;
  }
  .menu-price {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem; font-weight: 700;
    color: var(--brown-deep);
  }
  .menu-rating {
    display: flex; align-items: center; gap: 0.3rem;
    font-size: 0.8rem;
    color: var(--text-muted);
  }
  .star { color: var(--gold); }

  /* ── LOCATION ── */
  .location {
    background: var(--section-alt);
    padding: 7rem 8%;
  }
  .location-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 5rem;
    align-items: start;
  }
  .map-placeholder {
    background: white;
    border-radius: 1.5rem;
    overflow: hidden;
    border: 1px solid rgba(92,58,30,0.1);
    height: 400px;
    position: relative;
    display: flex; align-items: center; justify-content: center;
  }
  .map-inner {
    position: absolute; inset: 0;
    background:
      repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(196,98,45,0.06) 39px, rgba(196,98,45,0.06) 40px),
      repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(196,98,45,0.06) 39px, rgba(196,98,45,0.06) 40px);
    background-color: #f8f3ec;
  }
  .map-roads {
    position: absolute; inset: 0;
    overflow: hidden;
  }
  .map-roads::before {
    content: '';
    position: absolute;
    top: 50%; left: 0; right: 0; height: 3px;
    background: rgba(196,98,45,0.18);
    transform: translateY(-50%);
  }
  .map-roads::after {
    content: '';
    position: absolute;
    left: 40%; top: 0; bottom: 0; width: 3px;
    background: rgba(196,98,45,0.18);
  }
  .map-pin {
    position: relative; z-index: 2;
    text-align: center;
  }
  .map-pin-icon {
    width: 56px; height: 56px;
    background: var(--terracotta);
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 8px 24px rgba(196,98,45,0.4);
    margin: 0 auto;
  }
  .map-pin-icon span {
    transform: rotate(45deg);
    font-size: 1.5rem;
    display: block;
    margin-top: 4px;
  }
  .map-pin-label {
    margin-top: 1rem;
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.82rem; font-weight: 500;
    color: var(--brown-deep);
    box-shadow: 0 4px 16px rgba(44,26,14,0.1);
    white-space: nowrap;
  }

  .location-info {}
  .location-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 3vw, 2.5rem);
    color: var(--brown-deep);
    line-height: 1.2;
    margin-bottom: 2rem;
  }
  .location-title em { color: var(--terracotta); font-style: italic; }
  .info-list { list-style: none; display: flex; flex-direction: column; gap: 1.25rem; }
  .info-item {
    display: flex; gap: 1rem;
    align-items: flex-start;
  }
  .info-icon {
    width: 44px; height: 44px;
    background: white;
    border-radius: 12px;
    border: 1px solid rgba(92,58,30,0.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
  }
  .info-content {}
  .info-label {
    font-size: 0.72rem; font-weight: 500;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--terracotta);
    margin-bottom: 0.2rem;
  }
  .info-value {
    font-size: 0.9rem;
    color: var(--text-mid);
    line-height: 1.6;
  }
  .info-value strong { font-weight: 500; color: var(--brown-deep); }
  .location-cta {
    margin-top: 2rem;
    display: inline-flex; align-items: center; gap: 0.75rem;
    background: var(--brown-deep);
    color: var(--cream);
    text-decoration: none;
    padding: 1rem 1.8rem;
    border-radius: 50px;
    font-size: 0.9rem; font-weight: 500;
    transition: all 0.25s;
  }
  .location-cta:hover { background: var(--terracotta); transform: translateY(-2px); }

  /* ── TESTIMONIALS ── */
  .testimonials {
    padding: 7rem 8%;
    background: var(--cream);
  }
  .testi-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
  }
  .testi-card {
    background: white;
    border-radius: 1.25rem;
    padding: 2rem;
    border: 1px solid rgba(92,58,30,0.08);
  }
  .testi-stars { color: var(--gold); font-size: 1rem; letter-spacing: 2px; margin-bottom: 1rem; }
  .testi-text {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 0.95rem;
    color: var(--text-mid);
    line-height: 1.8;
    margin-bottom: 1.5rem;
  }
  .testi-author {
    display: flex; align-items: center; gap: 0.75rem;
  }
  .testi-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: var(--section-alt);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
  }
  .testi-name { font-size: 0.875rem; font-weight: 500; color: var(--brown-deep); }
  .testi-location { font-size: 0.75rem; color: var(--text-muted); }

  /* ── FOOTER ── */
  footer {
    background: var(--brown-deep);
    padding: 4rem 8% 2rem;
  }
  .footer-top {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 4rem;
    padding-bottom: 3rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    margin-bottom: 2rem;
  }
  .footer-brand {}
  .footer-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem; font-weight: 700;
    color: var(--cream);
    margin-bottom: 1rem;
  }
  .footer-logo span { color: var(--gold); }
  .footer-tagline {
    font-size: 0.875rem; font-weight: 300;
    color: rgba(250,246,238,0.5);
    line-height: 1.8;
    max-width: 260px;
  }
  .footer-col-title {
    font-size: 0.72rem; font-weight: 500;
    letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 1.25rem;
  }
  .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.75rem; }
  .footer-links a {
    font-size: 0.875rem; font-weight: 300;
    color: rgba(250,246,238,0.55);
    text-decoration: none;
    transition: color 0.2s;
  }
  .footer-links a:hover { color: var(--cream); }
  .footer-bottom {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 0.8rem;
    color: rgba(250,246,238,0.3);
  }
  .social-links { display: flex; gap: 1rem; }
  .social-link {
    width: 36px; height: 36px;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: rgba(250,246,238,0.5);
    text-decoration: none;
    font-size: 1rem;
    transition: all 0.2s;
  }
  .social-link:hover { border-color: var(--gold); color: var(--gold); }

  /* Animations */
  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
  }
  .food-plate { animation: float 4s ease-in-out infinite; }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-in { animation: fadeInUp 0.7s ease forwards; }
  .delay-1 { animation-delay: 0.1s; opacity: 0; }
  .delay-2 { animation-delay: 0.2s; opacity: 0; }
  .delay-3 { animation-delay: 0.3s; opacity: 0; }
  .delay-4 { animation-delay: 0.4s; opacity: 0; }
  .delay-5 { animation-delay: 0.5s; opacity: 0; }

  @media (max-width: 900px) {
    .hero { grid-template-columns: 1fr; }
    .hero-right { display: none; }
    .about-grid { grid-template-columns: 1fr; gap: 3rem; }
    .about-values { grid-template-columns: 1fr; }
    .menu-grid { grid-template-columns: 1fr; }
    .location-grid { grid-template-columns: 1fr; }
    .testi-grid { grid-template-columns: 1fr; }
    .footer-top { grid-template-columns: 1fr; gap: 2rem; }
    .nav-links { display: none; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo">Dapur <span>Nusantara</span></div>
  <ul class="nav-links">
    <li><a href="#about">Tentang Kami</a></li>
    <li><a href="#menu">Menu</a></li>
    <li><a href="#lokasi">Lokasi</a></li>
  </ul>
  <div class="auth-links">
    <a href="{{ route('login') }}" style="color: var(--brown-mid); text-decoration: none; font-weight: 500; padding: 0.6rem 1.2rem; border-radius: 50px; transition: all 0.2s;">Login</a>
    <a href="{{ route('register') }}" class="nav-cta" style="background: var(--terracotta); color: white; text-decoration: none; padding: 0.6rem 1.4rem; border-radius: 50px; font-weight: 500; transition: all 0.2s; display: inline-block;">Daftar</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <div class="hero-eyebrow animate-in delay-1">Restoran Masakan Nusantara</div>
    <h1 class="hero-headline animate-in delay-2">
      Cita Rasa <em>Asli</em><br>dari Dapur Kami
    </h1>
    <p class="hero-desc animate-in delay-3">
      Menyajikan hidangan autentik Indonesia dengan bahan-bahan segar pilihan, dimasak dengan resep turun-temurun yang telah terjaga selama tiga generasi.
    </p>
    <div class="hero-actions animate-in delay-4">
      <a href="#menu" class="btn-primary">Lihat Menu Kami</a>
      <a href="#about" class="btn-ghost">Cerita Kami</a>
    </div>
    <div class="hero-stats animate-in delay-5">
      <div class="stat-item">
        <div class="stat-num">15+</div>
        <div class="stat-label">Tahun Berdiri</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">50+</div>
        <div class="stat-label">Menu Pilihan</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">10K+</div>
        <div class="stat-label">Pelanggan Setia</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-visual">
      <div class="hero-decor"></div>
      <div class="hero-decor-2"></div>
      <div class="hero-visual-inner">
        <div class="food-plate"></div>
        <div class="floating-badge fb-1">
          <div class="fb-stars">★★★★★</div>
          <div class="fb-rating">4.9</div>
          <div class="fb-label">Rating Pelanggan</div>
        </div>
        <div class="floating-badge fb-2">
          <div class="fb-rating">🏆 Best Restaurant</div>
          <div class="fb-label">Medan Food Awards 2024</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT / SLOGAN -->
<section class="about" id="about">
  <div class="about-grid">
    <div class="about-left">
      <div class="section-label">Tentang Kami</div>
      <h2 class="about-headline">
        Memasak dengan <em>Cinta</em>,<br>Menyajikan dengan Bangga
      </h2>
      <p class="about-slogan">
        "Di mana setiap suapan membawa pulang kenangan, dan setiap hidangan adalah cerita yang menunggu untuk diceritakan."
      </p>
      <p class="about-desc">
        Dapur Nusantara lahir dari kerinduan akan masakan rumahan yang autentik. Sejak 2009, kami hadir di Kota Medan dengan misi sederhana namun penuh makna: menghadirkan kembali cita rasa masakan Indonesia yang kaya rempah langsung ke meja makan Anda. Setiap bahan kami pilih dengan teliti dari petani lokal, dan setiap resep kami jaga agar tetap setia pada akar budaya kuliner Nusantara.
      </p>
    </div>
    <div class="about-right">
      <div class="about-values">
        <div class="about-card">
          <div class="about-card-icon">🌿</div>
          <div class="about-card-title">Bahan Segar Lokal</div>
          <div class="about-card-text">Bekerjasama langsung dengan petani dan nelayan lokal untuk bahan berkualitas terbaik setiap harinya.</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">👨‍🍳</div>
          <div class="about-card-title">Resep Tradisional</div>
          <div class="about-card-text">Dimasak menggunakan resep warisan tiga generasi yang terjaga keaslian dan cita rasanya.</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">❤️</div>
          <div class="about-card-title">Pelayanan Tulus</div>
          <div class="about-card-text">Setiap tamu kami sambut seperti keluarga dengan kehangatan dan keramahan khas Sumatera.</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">🌍</div>
          <div class="about-card-title">Ramah Lingkungan</div>
          <div class="about-card-text">Berkomitmen pada praktik berkelanjutan demi alam yang lebih baik untuk generasi mendatang.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BEST SELLERS -->
<section class="bestseller" id="menu">
  <div class="section-header">
    <div class="section-label" style="justify-content:center;">Menu Andalan</div>
    <h2 class="section-title">Best <em>Seller</em> Kami</h2>
    <p class="section-subtitle">Hidangan pilihan yang paling dicintai pelanggan setia kami, tersaji dengan resep terbaik dari dapur kami.</p>
  </div>

  <div class="menu-grid">

    @forelse($bestSellers as $index => $menu)
    <div class="menu-card {{ $index === 0 ? 'featured' : '' }}">
      <div class="menu-img img-bg-{{ ($index % 6) + 1 }}">
        @if($menu->gambar)
          <img src="{{ asset('storage/' . $menu->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $menu->nama_menu }}">
        @else
          <span style="font-size:5rem">🍽️</span>
        @endif
        @if($index === 0)
          <span class="bestseller-badge">🔥 No. 1</span>
        @else
          <span class="bestseller-badge">Best Seller</span>
        @endif
      </div>
      <div class="menu-body">
        <div class="menu-category">{{ $menu->category->nama_kategori ?? 'Menu Pilihan' }}</div>
        <div class="menu-name">{{ $menu->nama_menu }}</div>
        <div class="menu-desc">{{ Str::limit($menu->deskripsi, 100) }}</div>
        <div class="menu-footer">
          <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
          <div class="menu-rating">
            @php
              $avgRating = $menu->reviews()->avg('rating') ?? 4.8;
              $reviewCount = $menu->reviews()->count() ?? 0;
            @endphp
            <span class="star">★</span> {{ number_format($avgRating, 1) }} ({{ $reviewCount }} ulasan)
          </div>
        </div>
      </div>
    </div>
    @empty
    <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
      <p style="color: var(--text-muted);">Menu best seller akan ditampilkan setelah ada pesanan.</p>
    </div>
    @endforelse

  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
  <div class="section-header">
    <div class="section-label" style="justify-content:center;">Ulasan Pelanggan</div>
    <h2 class="section-title">Apa Kata <em>Mereka</em></h2>
  </div>
  <div class="testi-grid">
    <div class="testi-card">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Rendang-nya luar biasa! Dagingnya empuk banget, bumbunya meresap sempurna. Sudah 3 tahun saya jadi pelanggan setia di sini."</p>
      <div class="testi-author">
        <div class="testi-avatar">👩</div>
        <div>
          <div class="testi-name">Siti Rahayu</div>
          <div class="testi-location">Medan, Sumatera Utara</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Soto Medan-nya bikin kangen kampung halaman. Kuahnya autentik, porsinya besar, harganya pun sangat ramah di kantong!"</p>
      <div class="testi-author">
        <div class="testi-avatar">👨</div>
        <div>
          <div class="testi-name">Budi Santoso</div>
          <div class="testi-location">Jakarta Selatan</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Tempat yang nyaman, pelayanan ramah, dan makanannya konsisten enak. Wajib kunjung kalau lagi di Medan!"</p>
      <div class="testi-author">
        <div class="testi-avatar">👩</div>
        <div>
          <div class="testi-name">Dewi Kusuma</div>
          <div class="testi-location">Bandung, Jawa Barat</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LOCATION -->
<section class="location" id="lokasi">
  <div class="location-grid">
    <div class="map-placeholder">
      <div class="map-inner"></div>
      <div class="map-roads"></div>
      <div class="map-pin">
        <div class="map-pin-icon"><span>📍</span></div>
        <div class="map-pin-label">Dapur Nusantara</div>
      </div>
    </div>
    <div class="location-info">
      <div class="section-label">Kunjungi Kami</div>
      <h2 class="location-title">Temukan <em>Kami</em><br>di Sini</h2>
      <ul class="info-list">
        <li class="info-item">
          <div class="info-icon">📍</div>
          <div class="info-content">
            <div class="info-label">Alamat</div>
            <div class="info-value"><strong>Jl. Imam Bonjol No. 45, Medan Barat</strong><br>Kota Medan, Sumatera Utara 20152</div>
          </div>
        </li>
        <li class="info-item">
          <div class="info-icon">🕐</div>
          <div class="info-content">
            <div class="info-label">Jam Operasional</div>
            <div class="info-value">
              <strong>Senin – Jumat</strong>: 10.00 – 22.00 WIB<br>
              <strong>Sabtu – Minggu</strong>: 09.00 – 23.00 WIB
            </div>
          </div>
        </li>
        <li class="info-item">
          <div class="info-icon">📞</div>
          <div class="info-content">
            <div class="info-label">Kontak & Reservasi</div>
            <div class="info-value">
              <strong>Telp:</strong> +62 61 4512-3456<br>
              <strong>WhatsApp:</strong> +62 812-3456-7890
            </div>
          </div>
        </li>
        <li class="info-item">
          <div class="info-icon">🚗</div>
          <div class="info-content">
            <div class="info-label">Fasilitas Parkir</div>
            <div class="info-value">Tersedia parkir luas untuk motor dan mobil. Valet parking tersedia pada akhir pekan.</div>
          </div>
        </li>
      </ul>
      <a href="#" class="location-cta">
        🗺️ Buka di Google Maps
      </a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="footer-logo">Dapur <span>Nusantara</span></div>
      <p class="footer-tagline">Menghadirkan cita rasa autentik Nusantara dengan penuh cinta dan dedikasi sejak 2009 di Kota Medan.</p>
    </div>
    <div>
      <div class="footer-col-title">Tautan Cepat</div>
      <ul class="footer-links">
        <li><a href="#about">Tentang Kami</a></li>
        <li><a href="#menu">Menu Lengkap</a></li>
        <li><a href="#lokasi">Lokasi</a></li>
        <li><a href="#">Karir</a></li>
        <li><a href="#">Hubungi Kami</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Layanan</div>
      <ul class="footer-links">
        <li><a href="#">Dine In</a></li>
        <li><a href="#">Take Away</a></li>
        <li><a href="#">Catering</a></li>
        <li><a href="#">Private Dining</a></li>
        <li><a href="#">Reservasi Online</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 Dapur Nusantara. Semua hak dilindungi.</span>
    <div class="social-links">
      <a class="social-link" href="#" title="Instagram">📸</a>
      <a class="social-link" href="#" title="Facebook">📘</a>
      <a class="social-link" href="#" title="TikTok">🎵</a>
    </div>
  </div>
</footer>

<script>
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.style.opacity = '1';
        e.target.style.transform = 'translateY(0)';
        e.target.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.menu-card, .about-card, .testi-card, .info-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    observer.observe(el);
  });
</script>
</body>
</html>