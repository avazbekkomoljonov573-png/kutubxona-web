<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kutubxona WEP — Bilim bilan bog'langan har lahza</title>

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --ink: #171a14;
            --paper: #f6f3ea;
            --moss: #2f4a3c;
            --moss-light: #3f6350;
            --gold: #c99a3d;
            --clay: #a8532f;
            --line: rgba(23, 26, 20, 0.12);
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: 'Manrope', sans-serif;
            overflow-x: hidden;
            background-image:
                radial-gradient(circle at 12% 8%, rgba(47, 74, 60, 0.07), transparent 42%),
                radial-gradient(circle at 88% 92%, rgba(201, 154, 61, 0.10), transparent 45%);
        }

        body.menu-open { overflow: hidden; }

        h1, h2, h3, .display {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            letter-spacing: -0.01em;
            margin: 0;
        }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; }

        /* ===== Topbar ===== */
        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 6vw;
            transition: background 0.35s ease, box-shadow 0.35s ease, padding 0.35s ease;
        }
        .topbar.scrolled {
            background: rgba(246, 243, 234, 0.88);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 0 var(--line);
            padding: 14px 6vw;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 20px;
            color: var(--ink);
            z-index: 2;
        }
        .brand-mark {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: linear-gradient(155deg, var(--moss), var(--moss-light));
            display: flex; align-items: center; justify-content: center;
            color: var(--paper);
            font-size: 17px;
            box-shadow: 0 6px 14px rgba(47, 74, 60, 0.35);
            flex-shrink: 0;
        }
        .brand span { color: var(--clay); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
        }
        .nav-links a {
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ink);
            opacity: 0.7;
            position: relative;
            padding-bottom: 4px;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            left: 0; bottom: 0;
            width: 0%;
            height: 2px;
            background: var(--gold);
            transition: width 0.25s ease;
        }
        .nav-links a:hover { opacity: 1; }
        .nav-links a:hover::after { width: 100%; }

        .auth-links {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .btn-ghost {
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 10px 18px;
            border-radius: 999px;
            color: var(--ink);
            transition: background 0.2s ease;
        }
        .btn-ghost:hover { background: rgba(23, 26, 20, 0.06); }
        .btn-solid {
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 11px 22px;
            border-radius: 999px;
            background: var(--moss);
            color: var(--paper);
            box-shadow: 0 8px 20px rgba(47, 74, 60, 0.3);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            white-space: nowrap;
        }
        .btn-solid:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(47, 74, 60, 0.4); background: var(--moss-light); }

        /* ===== Hamburger (mobile nav trigger) ===== */
        .burger {
            display: none;
            width: 42px; height: 42px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: rgba(246, 243, 234, 0.9);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            flex-shrink: 0;
        }
        .burger span {
            position: relative;
            width: 18px; height: 2px;
            background: var(--ink);
            display: block;
        }
        .burger span::before, .burger span::after {
            content: '';
            position: absolute;
            left: 0;
            width: 18px; height: 2px;
            background: var(--ink);
            transition: transform 0.25s ease, top 0.25s ease, opacity 0.25s ease;
        }
        .burger span::before { top: -6px; }
        .burger span::after { top: 6px; }
        .burger.active span { background: transparent; }
        .burger.active span::before { top: 0; transform: rotate(45deg); }
        .burger.active span::after { top: 0; transform: rotate(-45deg); }

        /* ===== Mobile menu panel ===== */
        .mobile-menu {
            position: fixed;
            inset: 0;
            z-index: 95;
            background: var(--paper);
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 28px;
            padding: 90px 8vw 60px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-12px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        }
        .mobile-menu.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .mobile-menu a.mm-link {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            font-weight: 600;
            color: var(--ink);
            display: block;
        }
        .mobile-menu .mm-auth {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 12px;
        }
        .mobile-menu .mm-auth a {
            text-align: center;
            padding: 15px 20px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 15px;
        }
        .mobile-menu .mm-auth a.btn-ghost { border: 1px solid var(--line); }
        .mobile-menu .mm-auth a.btn-solid { box-shadow: none; }

        /* ===== Hero ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 140px 6vw 80px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 60px;
            align-items: center;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--moss);
            background: rgba(47, 74, 60, 0.08);
            border: 1px solid rgba(47, 74, 60, 0.18);
            padding: 7px 14px;
            border-radius: 999px;
            opacity: 0;
            animation: riseIn 0.7s ease 0.05s forwards;
        }
        .eyebrow .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--gold);
            animation: pulseDot 1.8s ease-in-out infinite;
        }

        .hero h1 {
            font-size: clamp(36px, 5.4vw, 76px);
            line-height: 1.05;
            margin: 22px 0 24px;
            opacity: 0;
            animation: riseIn 0.8s ease 0.18s forwards;
        }
        .hero h1 em {
            font-style: italic;
            color: var(--clay);
            position: relative;
        }

        .hero p.lead {
            font-size: 18px;
            line-height: 1.65;
            color: rgba(23, 26, 20, 0.72);
            max-width: 46ch;
            opacity: 0;
            animation: riseIn 0.8s ease 0.3s forwards;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
            margin-top: 36px;
            opacity: 0;
            animation: riseIn 0.8s ease 0.42s forwards;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--ink);
            color: var(--paper);
            font-weight: 700;
            font-size: 15px;
            padding: 16px 28px;
            border-radius: 999px;
            box-shadow: 0 10px 26px rgba(23, 26, 20, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
            white-space: nowrap;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(23, 26, 20, 0.34); background: var(--moss); }
        .btn-primary i { transition: transform 0.25s ease; }
        .btn-primary:hover i { transform: translateX(4px); }

        .btn-text {
            font-weight: 700;
            font-size: 14.5px;
            color: var(--ink);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 3px;
            transition: border-color 0.2s ease, color 0.2s ease;
        }
        .btn-text:hover { border-color: var(--clay); color: var(--clay); }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 34px;
            margin-top: 54px;
            opacity: 0;
            animation: riseIn 0.8s ease 0.54s forwards;
        }
        .hero-stats .stat b {
            font-family: 'Fraunces', serif;
            font-size: 30px;
            display: block;
            color: var(--ink);
        }
        .hero-stats .stat span {
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: rgba(23, 26, 20, 0.55);
        }

        /* ===== Hero visual: stacked book / shelf illustration ===== */
        .hero-visual {
            position: relative;
            height: 520px;
            opacity: 0;
            animation: riseIn 1s ease 0.3s forwards;
        }
        .shelf-card {
            position: absolute;
            border-radius: 22px;
            box-shadow: 0 30px 60px rgba(23, 26, 20, 0.22);
            overflow: hidden;
        }
        .shelf-card-main {
            width: 78%;
            height: 88%;
            top: 6%;
            left: 4%;
            background: linear-gradient(160deg, var(--moss) 0%, #24382e 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 22px;
            padding: 26px;
            animation: floatSlow 7s ease-in-out infinite;
        }
        .shelf-card-main .quote {
            font-family: 'Fraunces', serif;
            font-style: italic;
            font-size: 21px;
            line-height: 1.5;
            color: var(--paper);
            text-align: center;
        }
        .shelf-card-main .quote-by {
            margin-top: -6px;
            font-size: 12.5px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: rgba(246, 243, 234, 0.6);
        }

        /* ===== Yashil karta ichidagi ochiq kitob — sahifalari doim varaqlanadi ===== */
        .open-book {
            position: relative;
            width: 62%;
            max-width: 230px;
            height: 130px;
            perspective: 1000px;
            filter: drop-shadow(0 16px 26px rgba(0, 0, 0, 0.4));
            flex-shrink: 0;
        }
        .open-book .ob-cover-left,
        .open-book .ob-cover-right {
            position: absolute;
            top: -6px;
            width: 50%;
            height: calc(100% + 12px);
            background: linear-gradient(160deg, var(--clay) 0%, #8a4527 100%);
            box-shadow: inset 0 0 0 1px rgba(246, 243, 234, 0.12);
            z-index: 1;
        }
        .open-book .ob-cover-left { left: 0; border-radius: 8px 2px 2px 8px; transform-origin: right center; transform: rotateY(6deg); }
        .open-book .ob-cover-right { right: 0; border-radius: 2px 8px 8px 2px; transform-origin: left center; transform: rotateY(-6deg); }
        .open-book .ob-left,
        .open-book .ob-right {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(180deg, #fffdf6, #ece4cf);
        }
        .open-book .ob-left {
            left: 0;
            border-radius: 5px 1px 1px 5px;
            transform-origin: right center;
            transform: rotateY(9deg);
            box-shadow: -4px 6px 12px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }
        .open-book .ob-right {
            right: 0;
            border-radius: 1px 5px 5px 1px;
            transform-origin: left center;
            transform: rotateY(-9deg);
            box-shadow: 4px 6px 12px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }
        .open-book .ob-lines {
            position: absolute;
            inset: 14px;
            background:
                repeating-linear-gradient(180deg, rgba(23,26,20,0.14) 0 2px, transparent 2px 12px);
            opacity: 0.6;
        }
        .open-book .ob-spine {
            position: absolute;
            left: 50%;
            top: -8px;
            width: 8px;
            height: calc(100% + 16px);
            margin-left: -4px;
            background: linear-gradient(180deg, var(--gold), #9c7526);
            border-radius: 4px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
            z-index: 6;
        }
        .open-book .ob-turning {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            transform-style: preserve-3d;
            transform-origin: left center;
            z-index: 4;
            animation: pageTurn 3.6s cubic-bezier(.45,.05,.55,.95) infinite;
        }
        .open-book .ob-front,
        .open-book .ob-back {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            background: linear-gradient(180deg, #fffdf6, #ece4cf);
            box-shadow: inset 0 0 0 1px rgba(23, 26, 20, 0.08);
        }
        .open-book .ob-front { border-radius: 1px 5px 5px 1px; }
        .open-book .ob-back {
            transform: rotateY(180deg);
            border-radius: 5px 1px 1px 5px;
        }
        .open-book .p1 { animation-delay: 0s; }
        .open-book .p2 { animation-delay: 1.2s; }
        .open-book .p3 { animation-delay: 2.4s; }

        @keyframes pageTurn {
            0%   { transform: rotateY(0deg); }
            42%  { transform: rotateY(-179deg); }
            50%  { transform: rotateY(-179deg); }
            92%  { transform: rotateY(0deg); }
            100% { transform: rotateY(0deg); }
        }

        .float-chip {
            position: absolute;
            background: var(--paper);
            border-radius: 16px;
            box-shadow: 0 18px 38px rgba(23, 26, 20, 0.18);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--line);
        }
        .float-chip .chip-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .chip-titles { top: -4%; right: -2%; animation: floatSlow 6s ease-in-out infinite 0.4s; }
        .chip-titles .chip-icon { background: rgba(201, 154, 61, 0.18); color: var(--gold); }
        .chip-open { bottom: 4%; right: 6%; animation: floatSlow 8s ease-in-out infinite 1s; }
        .chip-open .chip-icon { background: rgba(168, 83, 47, 0.15); color: var(--clay); }
        .chip-titles b, .chip-open b { display: block; font-family: 'Fraunces', serif; font-size: 17px; }
        .chip-titles span, .chip-open span { font-size: 11px; color: rgba(23, 26, 20, 0.55); }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }
        @keyframes riseIn {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.6); opacity: 0.5; }
        }

        .scroll-cue {
            position: absolute;
            bottom: 36px;
            left: 6vw;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11.5px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(23, 26, 20, 0.5);
        }
        .scroll-cue .line {
            width: 34px; height: 1px;
            background: rgba(23, 26, 20, 0.35);
            position: relative;
            overflow: hidden;
        }
        .scroll-cue .line::after {
            content: '';
            position: absolute;
            left: -100%; top: 0;
            width: 100%; height: 100%;
            background: var(--gold);
            animation: lineSweep 2.2s ease-in-out infinite;
        }
        @keyframes lineSweep {
            0% { left: -100%; }
            50% { left: 100%; }
            100% { left: 100%; }
        }

        /* ===== Reveal on scroll ===== */
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.7s ease, transform 0.7s ease; }
        .reveal.in-view { opacity: 1; transform: translateY(0); }

        /* ===== Section shell ===== */
        .section { padding: 110px 6vw; max-width: 1280px; margin: 0 auto; }
        .section-head { max-width: 640px; margin-bottom: 56px; }
        .section-head .eyebrow-plain {
            font-size: 12.5px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--clay); margin-bottom: 14px; display: block;
        }
        .section-head h2 { font-size: clamp(28px, 3.4vw, 44px); line-height: 1.18; }
        .section-head p { margin-top: 16px; font-size: 16.5px; color: rgba(23, 26, 20, 0.68); line-height: 1.6; }

        /* ===== Features (shelf) ===== */
        .shelf {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: 24px;
            overflow: hidden;
        }
        .shelf-item {
            background: var(--paper);
            padding: 40px 34px;
            transition: background 0.3s ease;
        }
        .shelf-item:hover { background: #fbf9f2; }
        .shelf-item .num {
            font-family: 'Fraunces', serif;
            font-style: italic;
            font-size: 14px;
            color: var(--gold);
            margin-bottom: 22px;
            display: block;
        }
        .shelf-item .icon-wrap {
            width: 46px; height: 46px;
            border-radius: 12px;
            background: rgba(47, 74, 60, 0.09);
            color: var(--moss);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 20px;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .shelf-item:hover .icon-wrap { transform: rotate(-8deg) scale(1.06); background: var(--moss); color: var(--paper); }
        .shelf-item h3 { font-size: 20px; margin-bottom: 10px; }
        .shelf-item p { font-size: 14.5px; line-height: 1.6; color: rgba(23, 26, 20, 0.65); margin: 0; }

        /* ===== Categories strip ===== */
        .cat-strip {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 8px;
            scroll-snap-type: x proximity;
            scrollbar-width: none;
        }
        .cat-strip::-webkit-scrollbar { display: none; }
        .cat-card {
            flex: 0 0 auto;
            width: 230px;
            border-radius: 18px;
            padding: 26px 22px;
            color: var(--paper);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
            scroll-snap-align: start;
        }
        .cat-card:hover { transform: translateY(-6px); }
        .cat-card .cat-icon { font-size: 22px; margin-bottom: 40px; opacity: 0.9; }
        .cat-card h4 { font-family: 'Fraunces', serif; font-size: 19px; margin-bottom: 6px; }
        .cat-card span { font-size: 12.5px; opacity: 0.75; }
        .cat-card::after {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 85% 100%, rgba(255,255,255,0.16), transparent 60%);
        }
        .cat-1 { background: linear-gradient(150deg, #2f4a3c, #1c2e25); }
        .cat-2 { background: linear-gradient(150deg, #a8532f, #7c3a1f); }
        .cat-3 { background: linear-gradient(150deg, #c99a3d, #9c7526); }
        .cat-4 { background: linear-gradient(150deg, #3f6350, #24382e); }

        /* ===== Steps (how it works) ===== */
        .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
        .step { position: relative; padding-top: 8px; }
        .step .step-index {
            font-family: 'Fraunces', serif; font-style: italic; font-size: 46px;
            color: rgba(47, 74, 60, 0.18); line-height: 1; margin-bottom: 10px; display: block;
        }
        .step h4 { font-size: 17px; margin-bottom: 8px; }
        .step p { font-size: 14px; color: rgba(23, 26, 20, 0.65); line-height: 1.55; margin: 0; }
        .step:not(:last-child)::after {
            content: '';
            position: absolute; top: 30px; right: -15px;
            width: 30px; height: 1px;
            background: repeating-linear-gradient(90deg, rgba(23,26,20,0.3) 0 6px, transparent 6px 11px);
        }

        /* ===== CTA band ===== */
        .cta-band {
            margin: 0 6vw 110px;
            border-radius: 28px;
            background: linear-gradient(150deg, var(--ink) 0%, #262b1f 100%);
            padding: 70px 6vw;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        .cta-band::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(201, 154, 61, 0.18), transparent 45%),
                        radial-gradient(circle at 82% 78%, rgba(63, 99, 80, 0.35), transparent 50%);
        }
        .cta-band h2 { position: relative; color: var(--paper); font-size: clamp(26px, 3.6vw, 46px); max-width: 720px; margin: 0 auto 18px; line-height: 1.25; }
        .cta-band p { position: relative; color: rgba(246, 243, 234, 0.68); font-size: 16px; max-width: 480px; margin: 0 auto 34px; }
        .cta-band .btn-primary { position: relative; background: var(--gold); color: var(--ink); box-shadow: 0 14px 30px rgba(201, 154, 61, 0.35); }
        .cta-band .btn-primary:hover { background: #dcae4c; }

        /* ===== Footer ===== */
        footer {
            padding: 46px 6vw;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            border-top: 1px solid var(--line);
        }
        footer .brand { font-size: 16px; }
        footer .foot-links { display: flex; gap: 26px; font-size: 13px; color: rgba(23, 26, 20, 0.6); flex-wrap: wrap; justify-content: center; }
        footer .foot-links a:hover { color: var(--clay); }
        footer .foot-copy { font-size: 12.5px; color: rgba(23, 26, 20, 0.45); text-align: center; }
        footer .foot-bottom {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
            font-size: 12.5px;
            color: rgba(23, 26, 20, 0.5);
            text-align: center;
        }
        footer .foot-bottom a {
            font-weight: 700;
            color: var(--moss);
            transition: color 0.2s ease;
        }
        footer .foot-bottom a:hover { color: var(--clay); }
        footer .foot-bottom .sep { color: rgba(23, 26, 20, 0.3); }

        /* ================= RESPONSIVE ================= */

        /* --- Planshet / kichik noutbuk: navigatsiya burgerga o'tadi --- */
        @media (max-width: 980px) {
            .hero-grid { grid-template-columns: 1fr; gap: 40px; }
            .nav-links, .auth-links { display: none; }
            .burger { display: flex; }
            .shelf { grid-template-columns: 1fr; }
            .steps { grid-template-columns: repeat(2, 1fr); }
            .step::after { display: none; }
            .scroll-cue { display: none; }
        }

        /* --- Telefon/planshet: hero-visual absolyut joylashuvdan tabiiy oqimga o'tadi --- */
        @media (max-width: 768px) {
            .section { padding: 70px 6vw; }
            .section-head { margin-bottom: 34px; }
            .hero { padding: 112px 6vw 50px; min-height: unset; }

            /* Karta endi balandligi belgilanmagan, o'z ichidagi kontentga qarab cho'ziladi */
            .hero-visual {
                height: auto;
                display: flex;
                flex-direction: column;
                gap: 14px;
            }
            .shelf-card,
            .shelf-card-main {
                position: static;
                width: 100%;
                height: auto;
            }
            .shelf-card-main {
                padding: 30px 22px;
                gap: 18px;
                border-radius: 20px;
                animation: none; /* mobil’da statik — silliqroq skroll uchun */
            }
            .shelf-card-main .quote { font-size: 17px; }
            .open-book { width: 56%; max-width: 190px; height: 104px; }

            /* Chiplar endi karta ostida, gorizontal qatorda, absolyut emas */
            .float-chip {
                position: static;
                width: 100%;
                animation: none;
                padding: 13px 15px;
            }
            .chip-titles b, .chip-open b { font-size: 14.5px; }
            .chip-titles span, .chip-open span { font-size: 10.5px; }

            .cta-band { padding: 50px 6vw; margin-bottom: 70px; border-radius: 22px; }
            .cat-card { width: 205px; padding: 22px 18px; }
        }

        /* --- Kichik telefon --- */
        @media (max-width: 560px) {
            .brand { font-size: 17px; gap: 9px; }
            .brand-mark { width: 34px; height: 34px; font-size: 14px; }
            .hero { padding-top: 102px; }
            .hero h1 { margin: 14px 0 16px; }
            .hero p.lead { font-size: 15.5px; }
            .hero-actions { gap: 12px; margin-top: 26px; }
            .btn-primary { padding: 14px 22px; font-size: 14px; width: 100%; justify-content: center; }
            .hero-actions .btn-text { width: 100%; justify-content: center; }
            .hero-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                margin-top: 32px;
                padding-top: 20px;
                border-top: 1px solid var(--line);
            }
            .hero-stats .stat b { font-size: 21px; }
            .hero-stats .stat span { font-size: 10.5px; }

            .shelf-card-main { padding: 26px 18px; }
            .open-book { width: 68%; max-width: 200px; height: 96px; }
            .shelf-card-main .quote { font-size: 15.5px; }

            .float-chip { flex-direction: row; }
            .float-chip .chip-icon { width: 34px; height: 34px; font-size: 13px; }

            .steps { grid-template-columns: 1fr; gap: 20px; }
            .cta-band h2 { font-size: 23px; }
            .cta-band p { font-size: 14.5px; }
            .cta-band .btn-primary { width: auto; }
            footer { flex-direction: column; text-align: center; padding: 34px 6vw; }
            footer .foot-links { gap: 14px 18px; }
            .mobile-menu a.mm-link { font-size: 23px; }
            .mobile-menu { gap: 22px; padding: 90px 8vw 50px; }
        }

        /* --- Juda tor ekranlar --- */
        @media (max-width: 400px) {
            .cat-card { width: 172px; }
            .shelf-item { padding: 30px 22px; }
            .hero-stats { grid-template-columns: 1fr; text-align: left; }
            .hero-stats .stat { display: flex; align-items: baseline; gap: 8px; }
        }

        /* ===== Fun ambient animation: single real flying book ===== */
        .flying-book-real {
            position: fixed;
            top: 24%;
            left: 10%;
            width: 62px;
            height: 44px;
            z-index: 70;
            pointer-events: none;
            perspective: 280px;
            animation: bookRoam 16s ease-in-out infinite;
        }
        .flying-book-real .book-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            animation: bookBank 16s ease-in-out infinite;
        }
        .flying-book-real .book-pages {
            position: absolute;
            left: 4px;
            right: 4px;
            top: 3px;
            bottom: 3px;
            background:
                repeating-linear-gradient(90deg, #fffdf6 0 2px, #ece4cf 2px 3px);
            border-radius: 2px;
            box-shadow: inset 0 0 0 1px rgba(23, 26, 20, 0.08), 0 2px 6px rgba(23, 26, 20, 0.18);
            z-index: 1;
        }
        .flying-book-real .book-spine {
            position: absolute;
            left: 50%;
            top: 1px;
            width: 5px;
            height: calc(100% - 2px);
            margin-left: -2.5px;
            background: linear-gradient(180deg, var(--gold), #9c7526);
            border-radius: 2px;
            box-shadow: 0 3px 8px rgba(23, 26, 20, 0.3);
            z-index: 3;
        }
        .book-cover {
            position: absolute;
            top: 0;
            width: 30px;
            height: 100%;
            background: linear-gradient(135deg, var(--clay) 0%, #8a4527 100%);
            box-shadow: 0 6px 14px rgba(23, 26, 20, 0.32), inset 0 0 0 1px rgba(246,243,234,0.15);
            transform-style: preserve-3d;
            z-index: 2;
        }
        .book-cover::before {
            content: '';
            position: absolute;
            inset: 4px 3px;
            border: 1px solid rgba(246, 243, 234, 0.35);
            border-radius: 1px;
        }
        .flying-book-real .book-ribbon {
            position: absolute;
            top: -3px;
            left: 50%;
            width: 6px;
            height: 18px;
            margin-left: -3px;
            background: linear-gradient(180deg, #d64536, #a8281c);
            box-shadow: 0 2px 4px rgba(23, 26, 20, 0.25);
            z-index: 4;
            clip-path: polygon(0 0, 100% 0, 100% 78%, 50% 100%, 0 78%);
        }
        .book-cover.left {
            left: 0;
            border-radius: 5px 2px 2px 5px;
            transform-origin: right center;
            animation: flapLeft 1.3s ease-in-out infinite;
        }
        .book-cover.right {
            right: 0;
            border-radius: 2px 5px 5px 2px;
            transform-origin: left center;
            animation: flapRight 1.3s ease-in-out infinite;
        }
        @keyframes flapLeft {
            0%, 100% { transform: rotateY(-10deg); }
            50% { transform: rotateY(38deg); }
        }
        @keyframes flapRight {
            0%, 100% { transform: rotateY(10deg); }
            50% { transform: rotateY(-38deg); }
        }
        /* Roams across the whole page — all corners and edges, not just one small spot */
        @keyframes bookRoam {
            0%   { left: 10%; top: 24%; }
            11%  { left: 30%; top: 14%; }
            22%  { left: 52%; top: 20%; }
            33%  { left: 74%; top: 12%; }
            44%  { left: 88%; top: 30%; }
            55%  { left: 82%; top: 52%; }
            66%  { left: 62%; top: 68%; }
            77%  { left: 40%; top: 74%; }
            88%  { left: 18%; top: 58%; }
            94%  { left: 10%; top: 40%; }
            100% { left: 10%; top: 24%; }
        }
        @keyframes bookBank {
            0%   { transform: rotate(0deg) translateY(0); }
            10%  { transform: rotate(6deg) translateY(-4px); }
            20%  { transform: rotate(-3deg) translateY(0); }
            30%  { transform: rotate(8deg) translateY(-5px); }
            42%  { transform: rotate(-6deg) translateY(3px); }
            54%  { transform: rotate(4deg) translateY(-3px); }
            66%  { transform: rotate(-8deg) translateY(2px); }
            78%  { transform: rotate(3deg) translateY(-4px); }
            88%  { transform: rotate(-4deg) translateY(0); }
            100% { transform: rotate(0deg) translateY(0); }
        }

        /* Wisp of letters trailing behind the book, like pages whispering out */
        .trail-letter {
            position: fixed;
            top: 24%;
            left: 10%;
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-style: italic;
            font-size: 15px;
            pointer-events: none;
            z-index: 66;
            opacity: 0;
            animation: bookRoam 16s ease-in-out infinite, trailFade 2.2s ease-in-out infinite;
        }
        .tl1 { color: var(--clay); animation-delay: 0.3s, 0s; }
        .tl2 { color: var(--gold); animation-delay: 0.6s, 0.3s; }
        .tl3 { color: var(--moss); animation-delay: 0.9s, 0.6s; }
        .tl4 { color: var(--clay); animation-delay: 1.2s, 0.9s; }
        .tl5 { color: var(--gold); animation-delay: 1.5s, 1.2s; }
        .tl6 { color: var(--moss); animation-delay: 1.8s, 1.5s; }
        .tl7 { color: var(--clay); animation-delay: 2.1s, 1.8s; }
        .tl8 { color: var(--gold); animation-delay: 2.4s, 2.1s; }
        .tl9 { color: var(--moss); animation-delay: 2.7s, 0.4s; }
        .tl10 { color: var(--clay); animation-delay: 3.0s, 0.9s; }

        @keyframes trailFade {
            0% { opacity: 0; transform: scale(0.5) translate(0, 0); }
            35% { opacity: 0.9; transform: scale(1) translate(-6px, 8px); }
            70% { opacity: 0.35; transform: scale(0.85) translate(-14px, 18px); }
            100% { opacity: 0; transform: scale(0.6) translate(-20px, 26px); }
        }

        @media (max-width: 560px) {
            .flying-book-real { width: 46px; height: 33px; }
            .book-cover { width: 22px; }
            .trail-letter { font-size: 12px; }
        }

        /* ===== Kitob "yordamchi" holatiga o'tishi (dock) ===== */
        .flying-book-real.docking {
            transition: left 1.1s cubic-bezier(.4,0,.2,1), top 1.1s cubic-bezier(.4,0,.2,1);
        }
        .flying-book-real.docked {
            animation: none !important;
            top: auto !important;
            left: auto !important;
            right: 22px !important;
            bottom: 22px !important;
            width: 54px;
            height: 54px;
            cursor: pointer;
            pointer-events: auto;
            transition: transform 0.25s ease;
            z-index: 300;
        }
        .flying-book-real.docked:hover { transform: scale(1.08) translateY(-2px); }
        .flying-book-real.docked .book-inner { animation: none !important; transform: none !important; }
        .flying-book-real.docked .book-cover.left { animation: none !important; transform: rotateY(-16deg) !important; }
        .flying-book-real.docked .book-cover.right { animation: none !important; transform: rotateY(16deg) !important; }
        .flying-book-real.docked::after {
            content: '';
            position: absolute;
            top: -3px; right: -3px;
            width: 14px; height: 14px;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 0 3px var(--paper);
            animation: pulseDot 1.8s ease-in-out infinite;
        }
        .trail-letter.docked-hide { opacity: 0 !important; animation: none !important; }

        /* ===== Yordamchi chat-kartasi ===== */
        .assistant-card {
            position: fixed;
            right: 22px;
            bottom: 88px;
            width: 300px;
            max-width: calc(100vw - 44px);
            background: var(--paper);
            border-radius: 20px;
            box-shadow: 0 24px 50px rgba(23, 26, 20, 0.28);
            border: 1px solid var(--line);
            z-index: 299;
            transform-origin: bottom right;
            transform: scale(0.85) translateY(12px);
            opacity: 0;
            pointer-events: none;
            transition: transform 0.25s ease, opacity 0.25s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .assistant-card.open {
            transform: scale(1) translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        .ac-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 14px 14px 16px;
            background: linear-gradient(150deg, var(--moss), #24382e);
        }
        .ac-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: rgba(246, 243, 234, 0.15);
            color: var(--paper);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .ac-title { flex: 1; }
        .ac-title b { display: block; font-family: 'Fraunces', serif; font-size: 14.5px; color: var(--paper); }
        .ac-title span { font-size: 11.5px; color: rgba(246, 243, 234, 0.65); }
        .ac-close {
            width: 26px; height: 26px;
            border-radius: 50%;
            border: none;
            background: rgba(246, 243, 234, 0.15);
            color: var(--paper);
            font-size: 12px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s ease;
        }
        .ac-close:hover { background: rgba(246, 243, 234, 0.3); }
        .ac-messages {
            max-height: 260px;
            overflow-y: auto;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ac-messages:empty::before {
            content: 'Savolingizni tanlang, men javob beraman.';
            font-size: 13px;
            color: rgba(23, 26, 20, 0.5);
        }
        .ac-msg { font-size: 13.5px; line-height: 1.5; padding: 10px 13px; border-radius: 14px; max-width: 88%; }
        .ac-msg.user { align-self: flex-end; background: var(--moss); color: var(--paper); border-bottom-right-radius: 4px; }
        .ac-msg.bot { align-self: flex-start; background: rgba(23, 26, 20, 0.06); color: var(--ink); border-bottom-left-radius: 4px; }
        .ac-msg.bot a { color: var(--clay); font-weight: 700; text-decoration: underline; text-underline-offset: 2px; }
        .ac-msg.bot a:hover { color: var(--moss); }
        .ac-msg.typing { display: flex; gap: 4px; align-items: center; }
        .ac-msg.typing span { width: 6px; height: 6px; border-radius: 50%; background: rgba(23, 26, 20, 0.4); animation: typingDot 1s ease-in-out infinite; }
        .ac-msg.typing span:nth-child(2) { animation-delay: 0.15s; }
        .ac-msg.typing span:nth-child(3) { animation-delay: 0.3s; }
        @keyframes typingDot {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.5; }
            30% { transform: translateY(-4px); opacity: 1; }
        }
        .ac-quick {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px 16px 16px;
            border-top: 1px solid var(--line);
        }
        .ac-qbtn {
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 13px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fbf9f2;
            color: var(--ink);
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ac-qbtn i { color: var(--clay); font-size: 12px; }
        .ac-qbtn:hover { background: rgba(47, 74, 60, 0.08); border-color: var(--moss); transform: translateX(2px); }

        @media (max-width: 560px) {
            .assistant-card { right: 12px; bottom: 82px; width: calc(100vw - 24px); }
            .flying-book-real.docked { right: 14px !important; bottom: 14px !important; width: 48px; height: 48px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
            .trail-letter { display: none; }
        }
    </style>
</head>
<body>

    <!-- Fun ambient decoration: a single real book flying around the page, trailing a wisp of letters -->
    <div class="flying-book-real" id="flyingBook" aria-hidden="true">
        <div class="book-inner">
            <div class="book-cover left"></div>
            <div class="book-pages"></div>
            <div class="book-spine"></div>
            <div class="book-ribbon"></div>
            <div class="book-cover right"></div>
        </div>
    </div>
    <span class="trail-letter tl1" aria-hidden="true">A</span>
    <span class="trail-letter tl2" aria-hidden="true">B</span>
    <span class="trail-letter tl3" aria-hidden="true">C</span>
    <span class="trail-letter tl4" aria-hidden="true">a</span>
    <span class="trail-letter tl5" aria-hidden="true">b</span>
    <span class="trail-letter tl6" aria-hidden="true">D</span>
    <span class="trail-letter tl7" aria-hidden="true">c</span>
    <span class="trail-letter tl8" aria-hidden="true">E</span>
    <span class="trail-letter tl9" aria-hidden="true">d</span>
    <span class="trail-letter tl10" aria-hidden="true">F</span>

    <!-- Kitob "yordamchi" holatiga o'tgach ochiladigan chat-karta -->
    <div class="assistant-card" id="assistantCard">
        <div class="ac-header">
            <div class="ac-avatar"><i class="fas fa-book-reader"></i></div>
            <div class="ac-title">
                <b>Kutubxona yordamchisi</b>
                <span>Savol tanlang</span>
            </div>
            <button class="ac-close" id="acClose" type="button" aria-label="Yopish"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="ac-messages" id="acMessages"></div>
        <div class="ac-quick">
            <button class="ac-qbtn" type="button" data-q="site"><i class="fas fa-circle-question"></i> Bu sayt nima?</button>
            <button class="ac-qbtn" type="button" data-q="content"><i class="fas fa-circle-question"></i> Bunda nimalar bor?</button>
            <button class="ac-qbtn" type="button" data-q="author"><i class="fas fa-circle-question"></i> Buni kim yaratgan?</button>
        </div>
    </div>

    <nav class="topbar" id="topbar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark"><i class="fas fa-book-reader"></i></span>
            Kutubxona<span>WEP</span>
        </a>

        <div class="nav-links">
            <a href="#nima">Nima bu</a>
            <a href="#bolimlar">Bo'limlar</a>
            <a href="#qadamlar">Qanday ishlaydi</a>
        </div>

        <div class="auth-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn-solid"><i class="fas fa-arrow-right-to-bracket mr-1"></i> Kabinetga o'tish</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Kirish</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-solid">Ro'yxatdan o'tish</a>
                    @endif
                @endauth
            @endif
        </div>

        <button class="burger" id="burgerBtn" type="button" aria-label="Menyu">
            <span></span>
        </button>
    </nav>

    <!-- Mobil ekran uchun to'liq ekranli menyu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#nima" class="mm-link">Nima bu</a>
        <a href="#bolimlar" class="mm-link">Bo'limlar</a>
        <a href="#qadamlar" class="mm-link">Qanday ishlaydi</a>

        <div class="mm-auth">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn-solid"><i class="fas fa-arrow-right-to-bracket mr-1"></i> Kabinetga o'tish</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Kirish</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-solid">Ro'yxatdan o'tish</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <header class="hero">
        <div class="hero-grid">
            <div>
                <span class="eyebrow"><span class="dot"></span> Raqamli kutubxona tizimi</span>
                <h1>
                    Har bir kitob,<br>
                    <em>bir bosishda</em> yaqin.
                </h1>
                <p class="lead">
                    Darsliklar, badiiy asarlar va elektron manbalar — barchasi bitta joyda. Qidiring, arendaga oling,
                    o'qing va o'z bilim yo'lingizni shu yerdan boshlang.
                </p>

                <div class="hero-actions">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">
                            Hoziroq boshlash <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                    <a href="#nima" class="btn-text"><i class="fas fa-play"></i> Qanday ishlashini ko'rish</a>
                </div>

                <div class="hero-stats">
                    <div class="stat"><b>3</b><span>Kitob turi</span></div>
                    <div class="stat"><b>24/7</b><span>Onlayn kirish</span></div>
                    <div class="stat"><b>1 &ndash; 7</b><span>Kun arenda muddati</span></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="shelf-card shelf-card-main">
                    <div class="open-book" aria-hidden="true">
                        <div class="ob-cover-left"></div>
                        <div class="ob-cover-right"></div>
                        <div class="ob-left"><div class="ob-lines"></div></div>
                        <div class="ob-right"><div class="ob-lines"></div></div>
                        <div class="ob-spine"></div>
                        <div class="ob-turning p1"><div class="ob-front"></div><div class="ob-back"></div></div>
                        <div class="ob-turning p2"><div class="ob-front"></div><div class="ob-back"></div></div>
                        <div class="ob-turning p3"><div class="ob-front"></div><div class="ob-back"></div></div>
                    </div>
                    <p class="quote">"Kitob — bu vaqt mashinasi, u sizni istalgan davrga olib boradi."</p>
                    <p class="quote-by">Kutubxona WEP jamoasi</p>
                </div>
                <div class="float-chip chip-titles">
                    <div class="chip-icon"><i class="fas fa-layer-group"></i></div>
                    <div><b>Ko'p turdagi</b><span>darslik &middot; badiiy &middot; elektron</span></div>
                </div>
                <div class="float-chip chip-open">
                    <div class="chip-icon"><i class="fas fa-bell"></i></div>
                    <div><b>Eslatmalar</b><span>muddat tugashidan xabardor</span></div>
                </div>
            </div>
        </div>

        <div class="scroll-cue"><span class="line"></span> Pastga aylantiring</div>
    </header>

    <section class="section" id="nima">
        <div class="section-head reveal">
            <span class="eyebrow-plain">Nima uchun Kutubxona WEP</span>
            <h2>Kutubxonangizni qidirish emas, o'qish uchun yarating</h2>
            <p>Uch xil kitob turi, aniq nazorat va har bir o'quvchi uchun shaxsiy bildirishnomalar — hammasi bitta tizimda birlashtirilgan.</p>
        </div>

        <div class="shelf reveal">
            <div class="shelf-item">
                <span class="num">01</span>
                <div class="icon-wrap"><i class="fas fa-magnifying-glass"></i></div>
                <h3>Aniq qidiruv</h3>
                <p>Nom, muallif yoki tur bo'yicha soniyalar ichida kerakli kitobni toping.</p>
            </div>
            <div class="shelf-item">
                <span class="num">02</span>
                <div class="icon-wrap"><i class="fas fa-hand-holding"></i></div>
                <h3>Arendaga olish</h3>
                <p>Kitobni tanlang, muddatini belgilang — qolganini tizim nazorat qiladi.</p>
            </div>
            <div class="shelf-item">
                <span class="num">03</span>
                <div class="icon-wrap"><i class="fas fa-bell"></i></div>
                <h3>O'z vaqtida eslatma</h3>
                <p>Qaytarish muddati yaqinlashganda sizga va kutubxonachiga alohida xabar boradi.</p>
            </div>
        </div>
    </section>

    <section class="section" id="bolimlar">
        <div class="section-head reveal">
            <span class="eyebrow-plain">Kolleksiya</span>
            <h2>Har bir javon — o'z olami</h2>
            <p>Maktab darsliklaridan tortib elektron nashrlargacha, har bir bo'lim o'zining tartibi bilan.</p>
        </div>

        <div class="cat-strip reveal">
            <div class="cat-card cat-1">
                <div class="cat-icon"><i class="fas fa-school"></i></div>
                <h4>Maktab darsliklari</h4>
                <span>Sinf bo'yicha tartiblangan</span>
            </div>
            <div class="cat-card cat-2">
                <div class="cat-icon"><i class="fas fa-feather-alt"></i></div>
                <h4>Badiiy kitoblar</h4>
                <span>Klassika va zamonaviy asarlar</span>
            </div>
            <div class="cat-card cat-3">
                <div class="cat-icon"><i class="fas fa-laptop"></i></div>
                <h4>Elektron kitoblar</h4>
                <span>Istalgan qurilmadan o'qing</span>
            </div>
            <div class="cat-card cat-4">
                <div class="cat-icon"><i class="fas fa-tags"></i></div>
                <h4>Sotuvdagi kitoblar</h4>
                <span>O'zingizga xarid qiling</span>
            </div>
        </div>
    </section>

    <section class="section" id="qadamlar">
        <div class="section-head reveal">
            <span class="eyebrow-plain">Qanday ishlaydi</span>
            <h2>To'rt qadamda birinchi kitobingizgacha</h2>
        </div>

        <div class="steps reveal">
            <div class="step">
                <span class="step-index">01</span>
                <h4>Ro'yxatdan o'ting</h4>
                <p>Ism, telefon va manzilingizni kiriting — bir daqiqa.</p>
            </div>
            <div class="step">
                <span class="step-index">02</span>
                <h4>Kitob tanlang</h4>
                <p>Bo'limlar bo'yicha aylanib, o'zingizga mosini toping.</p>
            </div>
            <div class="step">
                <span class="step-index">03</span>
                <h4>Muddatini belgilang</h4>
                <p>1 haftagacha arendaga olish muddatini o'zingiz tanlaysiz.</p>
            </div>
            <div class="step">
                <span class="step-index">04</span>
                <h4>O'qing va qaytaring</h4>
                <p>Eslatmalar yordamida muddatni hech qachon unutmaysiz.</p>
            </div>
        </div>
    </section>

    <section class="cta-band reveal">
        <h2>Birinchi kitobingiz sizni kutmoqda</h2>
        <p>Ro'yxatdan o'ting va bugunoq o'zingizga yoqqan kitobni arendaga oling.</p>
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn-primary">Ro'yxatdan o'tish <i class="fas fa-arrow-right"></i></a>
        @endif
    </section>

    <footer>
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark" style="width:32px;height:32px;font-size:13px;"><i class="fas fa-book-reader"></i></span>
            Kutubxona<span>WEP</span>
        </a>
        <div class="foot-links">
            <a href="#nima">Nima bu</a>
            <a href="#bolimlar">Bo'limlar</a>
            <a href="#qadamlar">Qanday ishlaydi</a>
        </div>
        <div class="foot-copy">&copy; {{ date('Y') }} Kutubxona WEP. Barcha huquqlar himoyalangan.</div>
        <div class="foot-bottom">
            Yaratuvchi:
            <a href="https://t.me/GENERAL_ALENS" target="_blank" rel="noopener">@GENERAL_ALENS</a>
            <span class="sep">&middot;</span>
            <a href="https://t.me/PROGRAMESS1" target="_blank" rel="noopener">PROGRAMESS IT PROGRESS</a>
        </div>
    </footer>

    <script>
        const topbar = document.getElementById('topbar');
        window.addEventListener('scroll', () => {
            topbar.classList.toggle('scrolled', window.scrollY > 30);
        }, { passive: true });

        const revealEls = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealEls.forEach(el => io.observe(el));

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    document.body.classList.remove('menu-open');
                    document.getElementById('burgerBtn').classList.remove('active');
                    document.getElementById('mobileMenu').classList.remove('open');
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        /* ===== Mobil burger-menyu ===== */
        (function () {
            const burger = document.getElementById('burgerBtn');
            const menu = document.getElementById('mobileMenu');
            if (!burger || !menu) return;

            burger.addEventListener('click', () => {
                const isOpen = menu.classList.toggle('open');
                burger.classList.toggle('active', isOpen);
                document.body.classList.toggle('menu-open', isOpen);
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth > 980 && menu.classList.contains('open')) {
                    menu.classList.remove('open');
                    burger.classList.remove('active');
                    document.body.classList.remove('menu-open');
                }
            });
        })();

        /* ===== Uchayotgan kitob 1 daqiqadan keyin yordamchi tugmasiga aylanadi ===== */
        (function () {
            const book = document.getElementById('flyingBook');
            const trailLetters = document.querySelectorAll('.trail-letter');
            const card = document.getElementById('assistantCard');
            const closeBtn = document.getElementById('acClose');
            const messages = document.getElementById('acMessages');
            if (!book || !card || !messages) return;

            function dockBook() {
                if (book.classList.contains('docked') || book.classList.contains('docking')) return;

                const rect = book.getBoundingClientRect();
                book.style.left = rect.left + 'px';
                book.style.top = rect.top + 'px';
                book.style.right = '';
                book.style.bottom = '';
                book.style.animation = 'none';
                const inner = book.querySelector('.book-inner');
                if (inner) inner.style.animation = 'none';

                trailLetters.forEach(t => t.classList.add('docked-hide'));

                void book.offsetWidth;
                book.classList.add('docking');

                const isSmall = window.innerWidth <= 560;
                const DOCK_SIZE = isSmall ? 48 : 54;
                const DOCK_GAP = isSmall ? 14 : 22;
                const targetLeft = window.innerWidth - DOCK_SIZE - DOCK_GAP;
                const targetTop = window.innerHeight - DOCK_SIZE - DOCK_GAP;

                requestAnimationFrame(() => {
                    book.style.left = targetLeft + 'px';
                    book.style.top = targetTop + 'px';
                });

                setTimeout(() => {
                    book.classList.remove('docking');
                    book.classList.add('docked');
                    book.style.left = '';
                    book.style.top = '';
                    book.style.right = '';
                    book.style.bottom = '';
                }, 1150);
            }

            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(dockBook, prefersReduced ? 300 : 60000);

            book.addEventListener('click', () => {
                if (!book.classList.contains('docked')) return;
                card.classList.toggle('open');
            });
            closeBtn.addEventListener('click', () => card.classList.remove('open'));

            /* ===== Yordamchi javoblari (matn) ===== */
            const answers = {
                site: "Bu — Kutubxona WEP, onlayn kutubxona tizimi. Bu yerda siz kerakli kitobni qidirib, arendaga olishingiz va onlayn o'qishingiz mumkin.",
                content: "Bu yerda maktab darsliklari, badiiy kitoblar, elektron kitoblar va sotuvdagi kitoblar mavjud. Qidiruv, arendaga olish va muddat haqida eslatma tizimi ham shu yerda ishlaydi.",
                author: "Ushbu saytni PROGRAMESS IT PROGRESS shaxs yaratgan. Murojaat uchun: <a href=\"https://t.me/GENERAL_ALENS\" target=\"_blank\" rel=\"noopener\">@GENERAL_ALENS</a>"
            };

            /* ===== Oldindan yozib olingan ovoz fayllari (ElevenLabs) ===== */
            const audioFiles = {
                site: "{{ asset('audio/birinchi.mp3') }}",
                content: "{{ asset('audio/ikkinchi.mp3') }}",
                author: "{{ asset('audio/uchunchi.mp3') }}"
            };

            let currentAudio = null;

            function playAudio(key) {
                if (!audioFiles[key]) return;
                if (currentAudio) {
                    currentAudio.pause();
                    currentAudio.currentTime = 0;
                }
                currentAudio = new Audio(audioFiles[key]);
                currentAudio.play().catch(err => {
                    console.warn('Audio ijro etilmadi (fayl topilmadimi?):', err);
                });
            }

            function addMessage(text, from) {
                const el = document.createElement('div');
                el.className = 'ac-msg ' + from;
                if (from === 'bot') {
                    el.innerHTML = text;
                } else {
                    el.textContent = text;
                }
                messages.appendChild(el);
                messages.scrollTop = messages.scrollHeight;
                return el;
            }

            document.querySelectorAll('.ac-qbtn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.q;
                    if (!answers[key]) return;

                    addMessage(btn.textContent.trim(), 'user');

                    const typing = document.createElement('div');
                    typing.className = 'ac-msg bot typing';
                    typing.innerHTML = '<span></span><span></span><span></span>';
                    messages.appendChild(typing);
                    messages.scrollTop = messages.scrollHeight;

                    setTimeout(() => {
                        typing.remove();
                        addMessage(answers[key], 'bot');
                        playAudio(key);
                    }, 850);
                });
            });
        })();
    </script>
</body>
</html>