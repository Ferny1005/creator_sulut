<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f4ed">
    <meta name="description" content="CREATOR Sulut connects creative people, ideas, and opportunities to help North Sulawesi's creative economy thrive." data-i18n-content="metaDescription">
    <title data-i18n="pageTitle">CREATOR</title>
    <style>
        :root {
            --ink: #17241d;
            --muted: #657069;
            --paper: #f7f8f3;
            --white: #fff;
            --green: #214f3a;
            --green-dark: #143b2a;
            --lime: #d6ef84;
            --orange: #e8895b;
            --line: rgba(23, 36, 29, .1);
            --shadow-soft: 0 16px 40px rgba(23, 36, 29, .07);
            --shadow-hover: 0 24px 48px rgba(23, 36, 29, .12);
            --serif: Georgia, "Times New Roman", serif;
            --sans: "Segoe UI", Arial, sans-serif;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 92px; }
        body {
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            font-family: var(--sans);
            font-size: 16px;
            line-height: 1.7;
        }
        a { color: inherit; text-decoration: none; }
        a:focus-visible, button:focus-visible, summary:focus-visible { outline: 3px solid var(--orange); outline-offset: 4px; }
        img { display: block; max-width: 100%; }
        .container { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .eyebrow::before { width: 22px; height: 2px; background: var(--orange); content: ""; }
        .section-heading {
            max-width: 650px;
            margin: 14px 0 16px;
            font-family: var(--serif);
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.08;
        }
        .section-copy { max-width: 560px; margin: 0; color: var(--muted); }

        .site-header {
            position: sticky;
            z-index: 20;
            top: 0;
            border-bottom: 1px solid rgba(23, 36, 29, .08);
            background: rgba(247, 248, 243, .9);
            backdrop-filter: blur(14px);
            box-shadow: 0 6px 24px rgba(23, 36, 29, .045);
        }
        .nav-wrap { display: flex; min-height: 82px; align-items: center; justify-content: space-between; gap: 32px; }
        .brand { display: inline-flex; align-items: center; gap: 12px; }
        .brand img { width: 128px; height: 50px; object-fit: contain; mix-blend-mode: multiply; }
        .brand-name { display: grid; max-width: 210px; line-height: 1.15; }
        .brand-name strong { font-size: 13px; letter-spacing: .02em; line-height: 1.25; }
        .nav-links { display: flex; align-items: center; gap: 34px; }
        .nav-links a { position: relative; color: #48534b; font-size: 13px; font-weight: 650; transition: color .2s ease; }
        .nav-links a:hover { color: var(--green); }
        .nav-links > a[aria-current="location"], .nav-dropdown.is-current > summary { color: var(--green); }
        .nav-links > a[aria-current="location"]::after, .nav-dropdown.is-current > summary::after { position: absolute; right: 0; bottom: -9px; left: 0; height: 2px; border-radius: 2px; background: var(--orange); content: ""; }
        .nav-dropdown { position: relative; }
        .nav-dropdown summary { position: relative; display: flex; align-items: center; gap: 8px; color: #48534b; font-size: 13px; font-weight: 650; list-style: none; cursor: pointer; }
        .nav-dropdown summary::-webkit-details-marker { display: none; }
        .nav-dropdown summary:hover, .nav-dropdown[open] summary { color: var(--green); }
        .dropdown-caret { width: 7px; height: 7px; margin-top: -4px; border-right: 1.5px solid currentColor; border-bottom: 1.5px solid currentColor; transform: rotate(45deg); transition: transform .18s ease, margin .18s ease; }
        .nav-dropdown[open] .dropdown-caret { margin-top: 4px; transform: rotate(225deg); }
        .nav-dropdown-menu { position: absolute; top: calc(100% + 15px); left: -16px; display: grid; min-width: 185px; gap: 2px; padding: 8px; border: 1px solid var(--line); border-radius: 9px; background: var(--white); box-shadow: 0 12px 28px rgba(23, 36, 29, .1); }
        .nav-dropdown-menu a { padding: 10px 12px; border-radius: 5px; }
        .nav-dropdown-menu a:hover { background: #f0f2e9; }
        .nav-links .nav-cta { padding: 11px 18px; border-radius: 999px; background: var(--green); color: white; }
        .nav-links .nav-cta:hover { background: var(--green-dark); color: white; }
        .nav-links > .nav-cta[aria-current="location"] { background: var(--green-dark); color: white; }
        .nav-links > .nav-cta[aria-current="location"]::after { display: none; }
        .language-switch { display: flex; align-items: center; gap: 3px; padding: 3px; border: 1px solid var(--line); border-radius: 999px; }
        .language-switch button { padding: 5px 8px; border: 0; border-radius: 999px; background: transparent; color: #48534b; font: inherit; font-size: 11px; font-weight: 750; cursor: pointer; }
        .language-switch button[aria-pressed="true"] { background: var(--green); color: white; }
        .menu-toggle { display: none; border: 0; background: transparent; color: var(--ink); font: inherit; font-size: 14px; font-weight: 700; }

        .hero { position: relative; isolation: isolate; display: flex; min-height: 620px; align-items: center; overflow: hidden; padding: 48px 0; }
        .hero::before { position: absolute; z-index: -1; top: -18%; right: -22%; width: 55%; height: 136%; border: 1px solid rgba(33, 79, 58, .13); border-radius: 50%; transform: rotate(-13deg); content: ""; pointer-events: none; }
        .hero::after { position: absolute; z-index: -1; right: -9%; bottom: -48%; width: 48%; height: 90%; border-radius: 50%; background: rgba(214, 239, 132, .2); content: ""; pointer-events: none; }
        .hero-grid { position: relative; z-index: 2; display: block; pointer-events: none; }
        .hero-copy { position: relative; z-index: 1; max-width: 560px; margin-left: clamp(24px, 3.5vw, 48px); padding: 25px 0 35px; pointer-events: auto; }
        .hero-carousel { position: absolute; z-index: 0; top: -16%; right: -15%; bottom: -16%; width: 90%; overflow: hidden; clip-path: ellipse(64% 74% at 72% 50%); background: #e6e8df; }
        .hero-carousel::before { position: absolute; z-index: 2; inset: 0; background: linear-gradient(90deg, var(--paper) 0%, rgba(245, 244, 237, .93) 16%, rgba(245, 244, 237, .52) 35%, rgba(245, 244, 237, 0) 49%), linear-gradient(0deg, rgba(20, 59, 42, .16), transparent 54%); content: ""; pointer-events: none; }
        .hero-carousel::after { position: absolute; z-index: 2; inset: 4% 4% 3% 20%; border: 1px solid rgba(255, 255, 255, .48); border-radius: 50%; content: ""; pointer-events: none; }
        .hero-slide { position: absolute; inset: 0; visibility: hidden; opacity: 0; transition: opacity .65s ease, visibility .65s ease; }
        .hero-slide.is-active { visibility: visible; opacity: 1; }
        .hero-slide img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s ease; }
        .hero-carousel:hover .hero-slide.is-active img { transform: scale(1.045); }
        .hero h1 {
            max-width: 560px;
            margin: 24px 0 22px;
            font-family: var(--serif);
            font-size: clamp(52px, 7vw, 84px);
            font-weight: 400;
            letter-spacing: -.065em;
            line-height: .99;
        }
        .hero h1 em { color: var(--green); font-weight: 400; }
        .hero-copy > p { max-width: 490px; margin: 0; color: var(--muted); font-size: 17px; }
        .hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 24px; margin-top: 32px; }
        .button {
            display: inline-flex;
            min-height: 50px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 22px;
            border: 1px solid var(--green);
            border-radius: 999px;
            background: var(--green);
            color: white;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(33, 79, 58, .16);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }
        .button:hover { transform: translateY(-2px); background: var(--green-dark); box-shadow: 0 12px 24px rgba(33, 79, 58, .23); }
        .text-link { display: inline-flex; align-items: center; gap: 8px; color: var(--green); font-size: 13px; font-weight: 700; }
        .arrow { font-size: 18px; line-height: 1; }
        .ticker { overflow: hidden; background: var(--green); color: var(--lime); }
        .ticker-inner { display: flex; min-height: 72px; align-items: center; justify-content: space-between; gap: 24px; }
        .ticker-item { display: flex; align-items: center; gap: 12px; font-family: var(--serif); font-size: 17px; white-space: nowrap; }
        .ticker-item::before { width: 7px; height: 7px; border-radius: 50%; background: var(--orange); content: ""; }

        .about { padding: 118px 0 126px; background: linear-gradient(180deg, var(--paper), #fbfcf8 48%, var(--paper)); }
        .about-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 72px; align-items: start; }
        .about-side { padding-top: 8px; }
        .about-side .section-heading { max-width: 470px; margin-top: 20px; font-size: clamp(34px, 4.2vw, 52px); }
        .about-body { padding-top: 2px; }
        .about-body p { max-width: 650px; color: var(--muted); }
        .values { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 38px; }
        .value { min-width: 0; padding: 16px 15px; border: 1px solid var(--line); border-radius: 14px; background: rgba(255,255,255,.76); }
        .value strong { display: block; font-family: var(--serif); font-size: 18px; font-weight: 400; }
        .value span { display: block; margin-top: 5px; color: var(--muted); font-size: 12px; }
        .organization-details { margin-top: 78px; padding: 48px; border: 1px solid rgba(33, 79, 58, .08); border-radius: 22px; background: linear-gradient(135deg, #eef1e8, #e7ece1); box-shadow: var(--shadow-soft); }
        .impact-row { display: grid; grid-template-columns: .7fr 1.3fr; gap: 54px; padding-bottom: 34px; border-bottom: 1px solid var(--line); }
        .impact-row .section-heading { margin-top: 13px; font-size: clamp(34px, 4vw, 46px); }
        .impact-row p { max-width: 760px; margin: 7px 0 0; color: var(--muted); }
        .purpose-grid { display: grid; grid-template-columns: .72fr 1.28fr; gap: 48px; margin-top: 34px; }
        .vision-card { padding: 27px; border: 1px solid var(--line); border-radius: 16px; background: var(--white); box-shadow: 0 8px 24px rgba(23, 36, 29, .045); }
        .vision-card h4, .mission-block h4 { margin: 0 0 12px; font-family: var(--serif); font-size: 26px; font-weight: 400; }
        .vision-card p { margin: 0; color: var(--muted); font-size: 14px; }
        .mission-list { display: grid; gap: 0; }
        .mission-item { display: grid; grid-template-columns: 30px 1fr; gap: 12px; padding: 12px 0; border-top: 1px solid var(--line); }
        .mission-number { color: var(--green); font-size: 11px; font-weight: 800; letter-spacing: .08em; }
        .mission-item p { margin: 0; color: var(--muted); font-size: 13px; }
        .team-section { margin-top: 92px; }
        .team-heading { margin-bottom: 30px; }
        .team-heading .section-heading { margin-bottom: 0; font-size: clamp(34px, 4vw, 48px); }
        .team-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .team-card { overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: var(--white); box-shadow: 0 8px 26px rgba(23, 36, 29, .055); transition: transform .25s ease, box-shadow .25s ease; }
        .team-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); }
        .team-card img { width: 100%; aspect-ratio: 4 / 3.8; object-fit: cover; object-position: center 28%; background: #e5e8e1; transition: transform .5s ease; }
        .team-card:hover img { transform: scale(1.035); }
        .team-card:first-child img { object-position: center 22%; }
        .team-card-content { padding: 23px 22px 24px; }
        .team-card-role { display: inline-flex; padding: 6px 10px; border-radius: 999px; background: #edf2e8; color: var(--green); font-size: 9px; font-weight: 800; letter-spacing: .09em; text-transform: uppercase; }
        .team-card h3 { margin: 6px 0 8px; font-family: var(--serif); font-size: 22px; font-weight: 400; line-height: 1.2; }
        .team-card p { margin: 0; color: var(--muted); font-size: 13px; }

        .programs { padding: 112px 0 124px; background: radial-gradient(ellipse at 12% 0%, rgba(255,255,255,.72), transparent 42%), linear-gradient(135deg, #edf0e8, #e7ece2); }
        .programs-top { margin-bottom: 48px; }
        .programs-top .section-heading { max-width: 620px; margin-bottom: 0; }
        .program-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .program-card {
            position: relative;
            display: flex;
            min-height: 350px;
            flex-direction: column;
            padding: 28px 27px 25px;
            border: 1px solid rgba(23, 36, 29, .08);
            border-radius: 18px;
            background: var(--white);
            box-shadow: 0 10px 28px rgba(23, 36, 29, .055);
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .program-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-hover); }
        .program-image-placeholder { display: grid; min-height: 150px; aspect-ratio: 16 / 9; place-items: center; margin: 0 0 20px; overflow: hidden; border: 1px solid rgba(33, 79, 58, .1); border-radius: 12px; background: radial-gradient(circle at 18% 20%, rgba(214,239,132,.3), transparent 36%), linear-gradient(135deg, #e1e9dc, #f3efe3 55%, #f4e4d8); color: var(--green); }
        .program-image-placeholder img { width: 100%; height: 100%; object-fit: cover; }
        .program-image-placeholder span { padding: 8px 12px; border-radius: 999px; background: rgba(255, 254, 250, .78); font-size: 11px; font-weight: 700; letter-spacing: .04em; }
        .program-card h3 { margin: 0; font-family: var(--serif); font-size: 27px; font-weight: 400; letter-spacing: -.025em; line-height: 1.2; }
        .program-card p { margin: 12px 0 0; color: var(--muted); font-size: 14px; }

        .partners { padding: 112px 0 116px; }
        .partners-copy .section-heading { max-width: 700px; }
        .partners-copy .section-copy { max-width: 700px; }
        .partner-logo-marquee { display: grid; gap: 14px; overflow: hidden; margin-top: 36px; }
        .partner-logo-row { overflow: hidden; }
        .partner-logo-track { display: flex; width: max-content; animation: partner-logo-scroll 75s linear infinite; }
        .partner-logo-row:nth-child(even) .partner-logo-track { animation-direction: reverse; }
        .partner-logo-group { display: flex; flex: none; gap: 14px; padding-right: 14px; }
        .partner-logo-placeholder { display: flex; flex: 0 0 176px; align-items: center; justify-content: center; min-height: 82px; padding: 8px 12px; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); text-align: center; font-size: 14px; font-weight: 700; box-shadow: 0 5px 16px rgba(23, 36, 29, .035); transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease, background .22s ease; }
        .partner-logo-marquee:hover .partner-logo-track,
        .partner-logo-marquee:focus-within .partner-logo-track { animation-play-state: paused; }
        .partner-logo-placeholder:hover,
        .partner-logo-placeholder:focus-within,
        .partner-logo-placeholder:active { transform: translateY(-4px); border-color: rgba(33, 79, 58, .22); background: #fbfdfb; box-shadow: 0 15px 28px rgba(23, 36, 29, .08); }
        .partner-logo-placeholder img { display: block; width: 100%; max-width: 150px; height: 58px; margin: auto; padding: 0 2px; object-fit: contain; transition: transform .22s ease, filter .22s ease; }
        .partner-logo-placeholder:hover img,
        .partner-logo-placeholder:focus-within img,
        .partner-logo-placeholder:active img { transform: scale(1.06); filter: saturate(1.08); }
        .partner-logo-note { margin: 13px 0 0; color: var(--muted); font-size: 12px; }
        @keyframes partner-logo-scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        .donors { padding: 88px 0; background: var(--green-dark); color: white; }
        .donors-grid { display: grid; grid-template-columns: 1fr .9fr; align-items: center; gap: 70px; }
        .donors .eyebrow { color: var(--lime); }
        .donors-copy .section-heading { max-width: 560px; margin-top: 15px; }
        .donors-copy p { max-width: 510px; margin: 0; color: rgba(255,255,255,.72); }
        .donor-report { margin-top: 20px; color: var(--lime); }
        .donor-account { padding: 34px; border: 1px solid rgba(255,255,255,.65); border-radius: 20px; background: linear-gradient(145deg, #fff, #f7f9f2); color: var(--ink); text-align: center; box-shadow: 0 18px 48px rgba(0,0,0,.14); }
        .bank-logo { display: block; width: 190px; height: 70px; margin: 0 auto 12px; object-fit: cover; object-position: center; }
        .donor-account-label { color: var(--green); font-size: 10px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .donor-account-row { display: grid; gap: 5px; margin-top: 23px; }
        .donor-account-row span { color: var(--muted); font-size: 11px; }
        .donor-account-row strong { font-family: var(--serif); font-size: 19px; font-weight: 400; overflow-wrap: anywhere; }
        .donor-account-number { margin-top: 23px; padding-top: 19px; border-top: 1px solid var(--line); }
        .donor-account-number strong { font-family: var(--sans); font-size: clamp(22px, 3vw, 29px); font-weight: 750; letter-spacing: .035em; }

        .contact { padding: 91px 0; background: #e2e8d8; }
        .contact-inner { display: block; }
        .contact-layout { display: grid; grid-template-columns: minmax(280px, .82fr) minmax(0, 1.18fr); gap: 18px; }
        .contact-heading { position: relative; display: flex; flex-direction: column; justify-content: space-between; min-height: 430px; padding: 38px; overflow: hidden; border-radius: 24px; background: linear-gradient(145deg, var(--green-dark), var(--green)); color: white; box-shadow: 0 18px 44px rgba(23, 36, 29, .12); }
        .contact-heading::before { position: absolute; right: -90px; bottom: -115px; width: 260px; height: 260px; border: 1px solid rgba(255,255,255,.18); border-radius: 50%; box-shadow: 0 0 0 36px rgba(255,255,255,.035), 0 0 0 72px rgba(255,255,255,.025); content: ""; }
        .contact-heading .eyebrow { position: relative; color: var(--lime); }
        .contact-heading-content { position: relative; }
        .contact .section-heading { max-width: 520px; margin: 14px 0 16px; color: white; }
        .contact-copy { max-width: 480px; margin: 0; color: rgba(255,255,255,.72); }
        .contact-cta { position: relative; display: inline-flex; align-items: center; align-self: flex-start; justify-content: space-between; gap: 18px; margin-top: 28px; padding: 13px 16px 13px 18px; border-radius: 999px; background: white; color: var(--green-dark); font-size: 12px; font-weight: 800; transition: transform .2s ease, box-shadow .2s ease; }
        .contact-cta:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(0,0,0,.16); }
        .contact-cta-text { display: inline; width: auto; height: auto; border-radius: 0; background: transparent; }
        .contact-cta > span:last-child { display: grid; width: 28px; height: 28px; place-items: center; border-radius: 50%; background: var(--lime); }
        .contact-grid { display: grid; grid-template-columns: 1.12fr .88fr; gap: 18px; }
        .contact-card { min-height: 430px; padding: 32px; border: 1px solid rgba(23, 36, 29, .08); border-radius: 24px; background: rgba(255, 255, 255, .82); box-shadow: 0 10px 30px rgba(23, 36, 29, .05); }
        .contact-card h3 { margin: 0 0 20px; font-family: var(--serif); font-size: 27px; font-weight: 400; }
        .contact-card h4 { margin: 25px 0 12px; font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .contact-person { margin: -12px 0 18px; color: var(--muted); font-size: 13px; }
        .contact-list { margin: 0; }
        .contact-list > div { display: grid; grid-template-columns: 34px minmax(0, 1fr); gap: 12px; padding: 13px 0; border-top: 1px solid var(--line); }
        .contact-list dt { display: grid; place-items: start center; padding-top: 1px; color: var(--green); }
        .contact-list dt svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .contact-list dd { min-width: 0; margin: 0; font-size: 13px; overflow-wrap: anywhere; }
        .contact-list a { color: var(--green); font-weight: 650; }
        .contact-list a:hover, .social-links a:hover { text-decoration: underline; text-underline-offset: 3px; }
        .social-links { display: flex; flex-wrap: wrap; gap: 9px; }
        .social-links a { display: inline-flex; align-items: center; gap: 7px; padding: 9px 13px; border: 1px solid rgba(33, 79, 58, .16); border-radius: 999px; background: rgba(255,255,255,.75); color: var(--green); font-size: 11px; font-weight: 700; transition: transform .2s ease, background .2s ease; }
        .social-links a:hover { transform: translateY(-2px); background: white; }
        .social-links svg { width: 15px; height: 15px; flex: none; }

        .site-footer { padding: 34px 0; background: linear-gradient(110deg, #103422, var(--green-dark)); color: rgba(255,255,255,.75); }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .footer-brand { color: white; font-size: 12px; font-weight: 800; letter-spacing: .1em; }
        .footer-meta { display: grid; gap: 3px; }
        .footer-inner p { margin: 0; font-size: 11px; }
        .footer-links { display: flex; gap: 18px; font-size: 11px; }
        .footer-links a:hover { color: var(--lime); }

        @media (max-width: 900px) {
            .nav-links { gap: 16px; }
            .hero-copy { max-width: calc(50vw - 48px); margin-left: clamp(16px, 2vw, 20px); }
            .about-grid { gap: 50px; }
            .organization-details { padding: 32px; }
            .impact-row { gap: 32px; }
            .purpose-grid { gap: 30px; }
            .team-card-content { padding: 17px 16px 19px; }
            .partner-logo-placeholder { flex-basis: 160px; }
            .program-card { padding: 23px 20px; }
            .program-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 700px) {
            html { scroll-padding-top: 76px; }
            .container { width: min(100% - 36px, 540px); }
            .nav-wrap { min-height: 72px; gap: 12px; }
            .brand { gap: 9px; }
            .brand img { width: 76px; height: 40px; }
            .brand-name { max-width: 140px; }
            .brand-name strong { font-size: 11px; }
            .menu-toggle { display: block; }
            .nav-links {
                position: absolute;
                top: 71px;
                right: 0;
                left: 0;
                display: none;
                align-items: stretch;
                flex-direction: column;
                gap: 0;
                padding: 8px 18px 18px;
                border-bottom: 1px solid var(--line);
                background: var(--paper);
            }
            .nav-links.is-open { display: flex; }
            .nav-links a { padding: 12px 4px; }
            .nav-dropdown { width: 100%; }
            .nav-dropdown summary { justify-content: space-between; padding: 12px 4px; }
            .nav-dropdown-menu { position: static; min-width: 0; gap: 0; padding: 0 0 6px 12px; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
            .nav-dropdown-menu a { padding: 10px 12px; }
            .nav-links .nav-cta { margin-top: 7px; padding-left: 18px; text-align: center; }
            .language-switch { align-self: flex-start; margin-top: 12px; }
            .hero { min-height: 600px; padding: 48px 0 36px; }
            .hero-copy { max-width: none; margin-left: 0; padding: 0; }
            .hero h1 { max-width: 520px; margin-top: 19px; font-size: clamp(50px, 14vw, 73px); }
            .hero-copy > p { font-size: 15px; }
            .hero::before { top: 5%; right: -56%; width: 90%; height: 88%; }
            .hero::after { right: -30%; bottom: -25%; width: 84%; height: 52%; }
            .hero-carousel { top: 0; right: -32%; bottom: 0; width: 132%; clip-path: ellipse(64% 68% at 76% 52%); }
            .hero-carousel::before { background: linear-gradient(90deg, rgba(245, 244, 237, .94) 0%, rgba(245, 244, 237, .86) 55%, rgba(245, 244, 237, 0) 100%), linear-gradient(180deg, rgba(245, 244, 237, .97) 0%, rgba(245, 244, 237, .9) 34%, rgba(245, 244, 237, .48) 60%, rgba(245, 244, 237, .08) 82%, transparent 100%); }
            .hero-carousel::after { inset: 3% 3% 3% 26%; }
            .ticker-inner { justify-content: flex-start; overflow: hidden; }
            .ticker-item { font-size: 15px; }
            .ticker-item:nth-child(n+3) { display: none; }
            .about { padding: 76px 0 82px; }
            .about-grid { grid-template-columns: 1fr; gap: 27px; }
            .about-side .section-heading { font-size: 42px; }
            .values { gap: 13px; }
            .value strong { font-size: 16px; }
            .value span { font-size: 11px; }
            .organization-details { margin-top: 58px; padding: 23px 20px; }
            .impact-row, .purpose-grid { grid-template-columns: minmax(0, 1fr); gap: 22px; }
            .impact-row > *, .purpose-grid > * { min-width: 0; }
            .impact-row { padding-bottom: 25px; }
            .impact-row .section-heading { margin-bottom: 0; font-size: clamp(30px, 9vw, 39px); }
            .purpose-grid { gap: 30px; margin-top: 25px; }
            .vision-card { padding: 20px; }
            .mission-item { grid-template-columns: 24px 1fr; gap: 8px; }
            .team-section { margin-top: 65px; }
            .team-heading { margin-bottom: 23px; }
            .team-heading .section-heading { margin-top: 12px; font-size: 39px; }
            .team-grid { grid-template-columns: 1fr; gap: 14px; }
            .team-card { display: block; }
            .team-card img { height: auto; min-height: 0; aspect-ratio: 4 / 3; object-position: center 24%; }
            .team-card-content { padding: 18px; }
            .programs { padding: 76px 0 84px; }
            .programs-top { display: block; margin-bottom: 32px; }
            .programs-top .section-heading { font-size: 43px; }
            .programs-top .section-copy { margin-top: 15px; }
            .program-grid { grid-template-columns: 1fr; gap: 12px; }
            .program-card { min-height: 285px; }
            .program-image-placeholder { min-height: 0; }
            .partners { padding: 78px 0 82px; }
            .partners-copy .section-heading { font-size: 43px; }
            .partner-logo-marquee { margin-top: 28px; }
            .partner-logo-group { gap: 10px; padding-right: 10px; }
            .partner-logo-placeholder { flex-basis: 148px; min-height: 82px; padding: 12px; font-size: 13px; }
            .donors { padding: 70px 0; }
            .donors-grid { grid-template-columns: 1fr; gap: 28px; }
            .donor-account { padding: 24px 20px; }
            .contact { padding: 68px 0; }
            .contact-layout { grid-template-columns: 1fr; gap: 13px; }
            .contact-heading { min-height: 0; padding: 28px 20px; border-radius: 20px; }
            .contact-heading-content { margin-top: 28px; }
            .contact .section-heading { font-size: 43px; }
            .contact-grid { grid-template-columns: 1fr; gap: 13px; }
            .contact-card { min-height: 0; padding: 23px 20px; border-radius: 20px; }
            .contact-list > div { grid-template-columns: 30px minmax(0, 1fr); gap: 9px; }
            .footer-inner { align-items: flex-start; flex-direction: column; gap: 11px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
            .partner-logo-row { overflow-x: auto; }
            .partner-logo-track { animation: none; }
            .partner-logo-group[aria-hidden="true"] { display: none; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="#home" aria-label="CREATOR home" data-i18n-aria-label="brandHome">
                <img src="{{ asset('images/creator-logo.png') }}" alt="CREATOR logo" data-i18n-alt="brandLogoAlt">
                <span class="brand-name">
                    <strong data-i18n="brandName">Creative Economy Accelerator</strong>
                </span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-i18n="menu">Menu</button>
            <nav class="nav-links" id="primary-navigation" aria-label="Main navigation" data-i18n-aria-label="mainNavigation">
                <details class="nav-dropdown">
                    <summary><span data-i18n="nav.about">About</span> <span class="dropdown-caret" aria-hidden="true"></span></summary>
                    <div class="nav-dropdown-menu">
                        <a href="#about" data-i18n="nav.aboutCreator">About CREATOR</a>
                        <a href="#team" data-i18n="nav.team">Team details</a>
                    </div>
                </details>
                <a href="#programs" data-i18n="nav.programs">Our programs</a>
                <a href="#partners" data-i18n="nav.partners">Partners</a>
                <a href="#donors" data-i18n="nav.donors">Donors</a>
                <a class="nav-cta" href="#contact"><span data-i18n="nav.contact">Get in touch</span> <span class="arrow" aria-hidden="true">↗</span></a>
                <div class="language-switch" role="group" aria-label="Select language" data-i18n-aria-label="languageSelector">
                    <button type="button" data-language="en" aria-label="Switch language to English" aria-pressed="true" data-i18n-aria-label="languageEnglish">EN</button>
                    <button type="button" data-language="id" aria-label="Switch language to Indonesian" aria-pressed="false" data-i18n-aria-label="languageIndonesian">ID</button>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow" data-i18n="hero.eyebrow">Creative Economy Accelerator · North Sulawesi</span>
                    <h1><span data-i18n="hero.titleFirst">Big ideas.</span><br><em data-i18n="hero.titleSecond">Rooted here.</em></h1>
                    <p data-i18n="hero.description">We bring people, creativity, and opportunity together to help North Sulawesi’s creative economy grow.</p>
                    <div class="hero-actions">
                        <a class="button" href="#programs"><span data-i18n="hero.programsLink">Explore our programs</span> <span class="arrow" aria-hidden="true">↗</span></a>
                        <a class="text-link" href="#about"><span data-i18n="hero.aboutLink">Get to know us</span> <span class="arrow" aria-hidden="true">↓</span></a>
                    </div>
                </div>
            </div>
            <div class="hero-carousel" role="region" aria-label="CREATOR Sulut events" aria-roledescription="carousel" data-i18n-aria-label="carouselLabel" data-i18n-aria-roledescription="carouselRole">
                <div class="hero-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 5" aria-hidden="false" data-i18n-aria-label="slideOne" data-i18n-aria-roledescription="slideRole">
                    <img src="{{ asset('images/main-page-01.jpeg') }}" alt="Creative entrepreneurs showcasing local products at an event" fetchpriority="high" data-i18n-alt="heroImageOne">
                </div>
                <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="2 of 5" aria-hidden="true" data-i18n-aria-label="slideTwo" data-i18n-aria-roledescription="slideRole">
                    <img src="{{ asset('images/main-page-02.jpeg') }}" alt="Participants at a CREATOR group discussion" data-i18n-alt="heroImageTwo">
                </div>
                <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="3 of 5" aria-hidden="true" data-i18n-aria-label="slideThree" data-i18n-aria-roledescription="slideRole">
                    <img src="{{ asset('images/main-page-03.jpeg') }}" alt="CREATOR Sulut members meeting with local partners" data-i18n-alt="heroImageThree">
                </div>
                <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="4 of 5" aria-hidden="true" data-i18n-aria-label="slideFour" data-i18n-aria-roledescription="slideRole">
                    <img src="{{ asset('images/main-page-04.jpeg') }}" alt="Participants at an AI Ignition training in North Sulawesi" data-i18n-alt="heroImageFour">
                </div>
                <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="5 of 5" aria-hidden="true" data-i18n-aria-label="slideFive" data-i18n-aria-roledescription="slideRole">
                    <img src="{{ asset('images/main-page-05.jpeg') }}" alt="A group gathered under trees at a beach" data-i18n-alt="heroImageFive">
                </div>
            </div>
        </section>

        <div class="ticker" aria-label="Our values" data-i18n-aria-label="tickerLabel">
            <div class="container ticker-inner">
                <span class="ticker-item" data-i18n="ticker.local">Local creativity</span>
                <span class="ticker-item" data-i18n="ticker.opportunity">Shared opportunity</span>
                <span class="ticker-item" data-i18n="ticker.growth">Sustainable growth</span>
                <span class="ticker-item" data-i18n="ticker.sulawesi">A stronger Sulawesi</span>
            </div>
        </div>

        <section class="about" id="about">
            <div class="container about-grid">
                <div class="about-side">
                    <span class="eyebrow" data-i18n="about.eyebrow">Who we are</span>
                    <h2 class="section-heading" data-i18n="about.heading">A membership-based association strengthening North Sulawesi’s creative economy.</h2>
                </div>
                <div class="about-body">
                    <p data-i18n="about.descriptionOne">Founded in 2020, Akselerator Ekonomi Kreatif (Creative Economy Accelerator, or CREATOR) is a membership-based association in North Sulawesi, Indonesia. It was established to bring creative entrepreneurs together, strengthen their business capabilities, and support their contribution to regional development.</p>
                    <p data-i18n="about.descriptionTwo">CREATOR promotes entrepreneurship that is environmentally responsible and expands economic opportunities for local communities.</p>
                    <div class="values">
                        <div class="value"><strong data-i18n="about.valueOne">People first</strong><span data-i18n="about.valueOneDescription">Make space for local talent.</span></div>
                        <div class="value"><strong data-i18n="about.valueTwo">Make together</strong><span data-i18n="about.valueTwoDescription">Build through collaboration.</span></div>
                        <div class="value"><strong data-i18n="about.valueThree">Grow with care</strong><span data-i18n="about.valueThreeDescription">Keep progress rooted here.</span></div>
                    </div>
                </div>
            </div>
            <div class="container organization-details">
                <section class="impact-row" aria-labelledby="impact-title">
                    <div>
                        <h3 class="section-heading" id="impact-title" data-i18n="impact.heading">Growing the creative economy since 2021.</h3>
                    </div>
                    <p data-i18n="impact.description">Since 2021, CREATOR has contributed to the growth of North Sulawesi’s creative economy by helping local entrepreneurs strengthen their business capabilities, adopt digital tools, and connect with peers and potential partners. Its work has brought together creative businesses, communities, universities, government agencies, and industry partners to expand access to learning, collaboration, and market opportunities. These efforts support the development of stronger local enterprises and broader participation in the region’s creative economy.</p>
                </section>
                <div class="purpose-grid">
                    <section class="vision-card" aria-labelledby="vision-title">
                        <h4 id="vision-title" data-i18n="vision.title">Vision</h4>
                        <p data-i18n="vision.description">An inclusive, competitive, and environmentally responsible creative economy that creates jobs and expands economic opportunities for local communities.</p>
                    </section>
                    <section class="mission-block" aria-labelledby="mission-title">
                        <h4 id="mission-title" data-i18n="mission.title">Mission</h4>
                        <div class="mission-list">
                            <div class="mission-item"><span class="mission-number">01</span><p data-i18n="mission.itemOne">Strengthen creative enterprises through practical training, mentorship, and peer learning.</p></div>
                            <div class="mission-item"><span class="mission-number">02</span><p data-i18n="mission.itemTwo">Expand access to markets and business networks by connecting entrepreneurs with buyers, industry partners, and opportunities to showcase their products.</p></div>
                            <div class="mission-item"><span class="mission-number">03</span><p data-i18n="mission.itemThree">Support responsible digital innovation by helping creative entrepreneurs use digital tools and AI to improve business operations, develop products, and reach customers.</p></div>
                            <div class="mission-item"><span class="mission-number">04</span><p data-i18n="mission.itemFour">Build partnerships for locally led development by designing programs with entrepreneurs, communities, universities, government agencies, and industry partners.</p></div>
                            <div class="mission-item"><span class="mission-number">05</span><p data-i18n="mission.itemFive">Promote environmentally responsible business practices and track program outcomes to improve delivery and report progress to members and funding partners.</p></div>
                        </div>
                    </section>
                </div>
            </div>
            <div class="container team-section" id="team">
                <div class="team-heading">
                    <div>
                        <span class="eyebrow" data-i18n="team.eyebrow">Our team</span>
                        <h3 class="section-heading" data-i18n="team.heading">People behind the work.</h3>
                    </div>
                </div>
                <div class="team-grid">
                    <article class="team-card">
                        <img src="{{ asset('images/teams/andria-wahyudi.jpg') }}" alt="Andria Kusuma Wahyudi, S.Kom., M.Eng." data-i18n-alt="team.andriaAlt">
                        <div class="team-card-content">
                            <span class="team-card-role" data-i18n="team.andriaRole">Vice President, Technology &amp; Innovation</span>
                            <h3>Andria Kusuma Wahyudi, S.Kom., M.Eng.</h3>
                            <p data-i18n="team.andriaBio">Andria Kusuma Wahyudi, S.Kom., M.Eng. serves as Vice President of Technology &amp; Innovation at the Creative Economy Accelerator (CREATOR) in North Sulawesi, Indonesia. He is the Founder and CEO of BigDade Studio, a Manado-based game development and intellectual property studio, and a lecturer and researcher in the Faculty of Computer Science at Universitas Klabat (UNKLAB). He brings experience in game development, computer graphics, and product research to CREATOR’s work on digital innovation for local creative enterprises.</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <img src="{{ asset('images/teams/lady-grace.png') }}" alt="Dr. Lady Grace Jane Giroth" data-i18n-alt="team.ladyAlt">
                        <div class="team-card-content">
                            <span class="team-card-role" data-i18n="team.ladyRole">Chairperson, CREATOR</span>
                            <h3>Dr. Lady Grace Jane Giroth, S.S., M.Si., M.Pd.</h3>
                            <p data-i18n="team.ladyBio">Dr. Lady Grace Jane Giroth, S.S., M.Si., M.Pd. serves as Chairperson of the Creative Economy Accelerator (CREATOR) in North Sulawesi and lectures in Political Science at Universitas Pembangunan Indonesia Manado. She holds a doctorate in Educational Management from Universitas Negeri Manado. As an academic and entrepreneur, she leads CREATOR’s efforts to bring together creative businesses, community organizations, universities, government agencies, and industry partners to strengthen local enterprises, expand digital and AI literacy, and support the growth of North Sulawesi’s creative economy.</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <img src="{{ asset('images/teams/kenny-pinangkaan.jpeg') }}" alt="Kenny Christian Pinangkaan, S.T." data-i18n-alt="team.kennyAlt">
                        <div class="team-card-content">
                            <span class="team-card-role" data-i18n="team.kennyRole">Vice President, Business Development</span>
                            <h3>Kenny Christian Pinangkaan, S.T.</h3>
                            <p data-i18n="team.kennyBio">Kenny Christian Pinangkaan, S.T. is a North Sulawesi entrepreneur and the founder of Manarou Souvenir, a Manado-based business specializing in local food products and souvenirs. His professional experience spans product development, retail, and marketing for the tourism market. He has also contributed to local initiatives that help culinary entrepreneurs develop their businesses.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="programs" id="programs">
            <div class="container">
                <div class="programs-top">
                    <div>
                        <span class="eyebrow" data-i18n="programs.eyebrow">Our programs</span>
                        <h2 class="section-heading" data-i18n="programs.heading">Practical support for creative ambition.</h2>
                    </div>
                </div>
                <div class="program-grid">
                    <article class="program-card">
                        <div class="program-image-placeholder">
                            <img src="{{ asset('images/programs/MAPALUS 2026 Accelerating Farmers and MSMEs in North Sulawesi.jpeg') }}" alt="MAPALUS 2026 program for farmers and MSMEs in North Sulawesi">
                        </div>
                        <h3 data-i18n="programs.creativeTitle">MAPALUS 2026: Accelerating Farmers and MSMEs in North Sulawesi</h3>
                        <p data-i18n="programs.creativeDescription">A collaborative forum rooted in the local spirit of mutual cooperation (mapalus) to achieve regional economic independence. Carrying the slogan "Collaborating Together Toward North Sulawesi's Economic Independence," the program unites farmers, MSME entrepreneurs, government representatives, communities, the private sector, and youth through strategic dialogue sessions and field visits to leading enterprise hubs to foster inclusive, adaptive, and competitive local economic growth.</p>
                    </article>
                    <article class="program-card">
                        <div class="program-image-placeholder">
                            <img src="{{ asset('images/programs/AI Ignition Program North Sulawesi.jpeg') }}" alt="AI Ignition Program in North Sulawesi">
                        </div>
                        <h3 data-i18n="programs.digitalTitle">AI Ignition Program North Sulawesi</h3>
                        <p data-i18n="programs.digitalDescription">A capacity-building initiative focused on artificial intelligence literacy and practical adoption, designed to equip youth talent, MSME entrepreneurs, and communities in North Sulawesi with hands-on technological skills. Through interactive training sessions and applied mentoring, the program empowers participants to integrate AI solutions into their daily workflows to boost productivity, drive business innovation, and strengthen the competitiveness of the region's digital ecosystem.</p>
                    </article>
                    <article class="program-card">
                        <div class="program-image-placeholder">
                            <img src="{{ asset('images/programs/IMA High Street Market.jpeg') }}" alt="IMA High Street Market program">
                        </div>
                        <h3 data-i18n="programs.communityTitle">IMA High Street Market</h3>
                        <p data-i18n="programs.communityDescription">An annual lifestyle festival and creative bazaar in Manado, bringing together local MSMEs, creative brands, and communities in one dynamic collaborative space. Embracing a modern high-street concept, the event features a curated showcase of fashion, contemporary culinary delights, crafts, live music, and interactive entertainment designed to accelerate North Sulawesi's creative economy while serving as a premier weekend destination for the people of Manado.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="partners" id="partners">
            <div class="container partners-copy">
                <span class="eyebrow" data-i18n="partners.eyebrow">Our partners</span>
                <h2 class="section-heading" data-i18n="partners.heading">Good things grow when we work together.</h2>
                <p class="section-copy" data-i18n="partners.description">A thriving creative economy takes a whole ecosystem. We welcome organizations that want to invest their time, experience, and ideas in North Sulawesi’s creative community.</p>
                @php
                    $partnerLogos = [
                        ['name' => 'Pemprov Sulut', 'image' => 'images/partners/pemprov-sulut.svg'],
                        ['name' => 'PANDI GEMUK', 'image' => 'images/partners/gemuk.png'],
                        ['name' => 'Bank Indonesia', 'image' => 'images/partners/bank-indonesia.png'],
                        ['name' => 'ADI Sulut', 'image' => 'images/partners/adi-sulut.png'],
                        ['name' => 'IMA', 'image' => 'images/partners/ima-2.jpg'],
                        ['name' => 'Indosat', 'image' => 'images/partners/indosat.png'],
                        ['name' => 'Kumpul', 'image' => 'images/partners/kumpul.png'],
                        ['name' => 'Minahasa Regency Government', 'image' => 'images/partners/pemkab-minahasa.png'],
                        ['name' => 'Minahasa Utara Regency Government', 'image' => 'images/partners/minahasa-utara.png'],
                        ['name' => 'Manado City Government', 'image' => 'images/partners/pemkot-manado-2.jpg'],
                        ['name' => 'S.Id', 'image' => 'images/partners/sid.png'],
                        ['name' => 'AI Ignition Indonesia', 'image' => 'images/partners/ai-ignition.png'],
                        ['name' => 'Gramedia', 'image' => 'images/partners/gramedia.png'],
                        ['name' => 'BLSDM Komdigi', 'image' => 'images/partners/komdigi.png'],
                        ['name' => 'Primajasa Foundation', 'image' => 'images/partners/primajasa-foundation.jpg'],
                        ['name' => 'Gerakan Nasional 1000 Startup Digital', 'image' => 'images/partners/1000-sd.png'],
                        ['name' => 'JNE Manado', 'image' => 'images/partners/jne-manado.png'],
                        ['name' => 'IHGMA Sulut', 'image' => 'images/partners/ihgma-sulut.jpg'],
                        ['name' => 'Genpi Sulut', 'image' => 'images/partners/genpi-sulut.jpg'],
                        ['name' => 'IPI Sulut', 'image' => 'images/partners/ipi-sulut.jpg'],
                        ['name' => 'Manado Post', 'image' => 'images/partners/manado-post.png'],
                        ['name' => 'PT. Satu Tampa Joh.', 'image' => 'images/partners/satu-tampa.png'],
                        ['name' => 'Big Dade', 'image' => 'images/partners/big-dade.jpg'],
                        ['name' => 'Manarou Souvenir', 'image' => 'images/partners/manarou.jpg'],
                        ['name' => 'Christine Klapertaart'],
                        ['name' => 'Yani Hendicraft', 'image' => 'images/partners/yani-hendicraft.jpg'],
                        ['name' => 'De Harvest'],
                        ['name' => 'MDC Pro Solution', 'image' => 'images/partners/mdcpro.png'],
                        ['name' => 'Polimdo', 'image' => 'images/partners/polimdo.png'],
                        ['name' => 'Universitas Teknologi Sulawesi Utara', 'image' => 'images/partners/utsu.jpeg'],
                        ['name' => 'UNSRAT', 'image' => 'images/partners/unsrat.png'],
                        ['name' => 'UNIMA', 'image' => 'images/partners/unima.png'],
                        ['name' => 'UNPI', 'image' => 'images/partners/unpi.jpg'],
                        ['name' => 'Warbiasa.id'],
                        ['name' => 'Tani Merdeka Indonesia', 'image' => 'images/partners/tani-merdeka.webp'],
                        ['name' => 'Garuda TV', 'image' => 'images/partners/garuda-tv.jpeg'],
                        ['name' => 'Perhumas', 'image' => 'images/partners/perhumas.jpg'],
                    ];
                    $partnerRows = array_chunk($partnerLogos, (int) ceil(count($partnerLogos) / 2));
                @endphp
                <div class="partner-logo-marquee" role="region" aria-label="Partner logos" data-i18n-aria-label="partners.logosLabel">
                        @foreach ($partnerRows as $partnerRow)
                            <div class="partner-logo-row">
                                <div class="partner-logo-track">
                                    @foreach ([false, true] as $isDuplicate)
                                        <div class="partner-logo-group" aria-hidden="{{ $isDuplicate ? 'true' : 'false' }}">
                                            @foreach ($partnerRow as $partnerLogo)
                                                <div class="partner-logo-placeholder" title="{{ $partnerLogo['name'] }}">
                                                    @if (isset($partnerLogo['image']))
                                                        <img src="{{ asset($partnerLogo['image']) }}" alt="{{ $partnerLogo['name'] }} logo">
                                                    @else
                                                        <span>{{ $partnerLogo['name'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                    </div>
                                @endforeach
                            </div>
                            </div>
                        @endforeach
                </div>
            </div>
        </section>

        <section class="donors" id="donors">
            <div class="container donors-grid">
                <div class="donors-copy">
                    <span class="eyebrow" data-i18n="donors.eyebrow">Donor information</span>
                    <h2 class="section-heading" data-i18n="donors.heading">Support local creative ambition.</h2>
                    <p data-i18n="donors.description">Your contribution helps CREATOR bring entrepreneurs, communities, and partners together to grow North Sulawesi’s creative economy.</p>
                    <a class="text-link donor-report" href="{{ asset('files/creator-financial-report-2022-2025.pdf') }}" target="_blank" rel="noopener noreferrer"><span data-i18n="donors.financialReport">View financial report (PDF)</span> <span class="arrow" aria-hidden="true">↗</span></a>
                </div>
                <div class="donor-account" aria-label="CREATOR bank transfer details" data-i18n-aria-label="donors.accountLabel">
                    <img class="bank-logo" src="{{ asset('images/banksulutgo-logo.jpg') }}" alt="Bank SulutGo logo" data-i18n-alt="donors.bankLogoAlt">
                    <span class="donor-account-label" data-i18n="donors.transferDetails">Bank transfer details</span>
                    <div class="donor-account-row">
                        <span data-i18n="donors.bank">Bank</span>
                        <strong>Bank SulutGo</strong>
                    </div>
                    <div class="donor-account-row">
                        <span data-i18n="donors.accountName">Account name</span>
                        <strong>Akselerator Ekonomi Kreatif</strong>
                    </div>
                    <div class="donor-account-row donor-account-number">
                        <span data-i18n="donors.accountNumber">Account number / No. Rekening</span>
                        <strong>00102110437424</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="container contact-inner">
                <div class="contact-layout">
                    <div class="contact-heading">
                        <span class="eyebrow" data-i18n="contact.eyebrow">Contact</span>
                        <div class="contact-heading-content">
                            <h2 class="section-heading" data-i18n="contact.heading">Have an idea? Let’s start there.</h2>
                            <p class="contact-copy" data-i18n="contact.description">Whether you’re a creator, a potential partner, or simply curious about what we do, we’d love to hear what you have in mind. Let’s find a way to make it happen together.</p>
                        </div>
                        <a class="contact-cta" href="mailto:info@aekraf.org">
                            <span class="contact-cta-text" data-i18n="contact.cta">Send us an email</span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                    <div class="contact-grid">
                        <section class="contact-card" aria-labelledby="office-contact-title">
                        <h3 id="office-contact-title" data-i18n="contact.office">Office</h3>
                        <dl class="contact-list">
                            <div>
                                <dt><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><span class="sr-only">Email</span></dt>
                                <dd><a href="mailto:info@aekraf.org">info@aekraf.org</a></dd>
                            </div>
                            <div>
                                <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"/><path d="M8.4 7.7 7.2 9a9.1 9.1 0 0 0 7.8 7.8l1.3-1.3-2.1-1-.9.8a6.8 6.8 0 0 1-3.6-3.6l.8-.9-1-2.1Z"/></svg><span class="sr-only">WhatsApp</span></dt>
                                <dd><a href="https://wa.me/6281244195537" target="_blank" rel="noopener noreferrer">+62 812-4419-5537</a></dd>
                            </div>
                            <div>
                                <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span class="sr-only" data-i18n="contact.location">Location</span></dt>
                                <dd>Gedung Graha Pena, Jl. Babe Palar No. 62, Tanjung Batu Wanea, Kota Manado, Sulawesi Utara, 95115.</dd>
                            </div>
                        </dl>
                        <h4 data-i18n="contact.socialMedia">Social media</h4>
                        <div class="social-links">
                            <a href="https://www.linkedin.com/company/creative-economy-accelerator/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M5.2 3.5a2.1 2.1 0 1 1 0 4.2 2.1 2.1 0 0 1 0-4.2ZM3.5 9h3.4v11.5H3.5V9Zm5.5 0h3.3v1.6h.1c.5-.9 1.6-1.9 3.3-1.9 3.6 0 4.3 2.4 4.3 5.4v6.4h-3.5v-5.7c0-1.4 0-3.1-1.9-3.1s-2.1 1.5-2.1 3v5.8H9V9Z"/></svg>
                                LinkedIn
                            </a>
                            <a href="https://www.instagram.com/creator_sulut/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                                Instagram
                            </a>
                            <a href="https://web.facebook.com/p/Creator-Sulut-100082262498455/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.5 21v-8h2.8l.4-3h-3.2V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.6V10h-3v3h3v8h3.9Z"/></svg>
                                Facebook
                            </a>
                        </div>
                    </section>
                    <section class="contact-card" aria-labelledby="chairperson-contact-title">
                        <h3 id="chairperson-contact-title" data-i18n="contact.chairperson">Chairperson</h3>
                        <p class="contact-person">Dr. Lady Grace Jane Giroth</p>
                        <dl class="contact-list">
                            <div>
                                <dt><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><span class="sr-only">Email</span></dt>
                                <dd><a href="mailto:ladygiroth@aekraf.org">ladygiroth@aekraf.org</a></dd>
                            </div>
                            <div>
                                <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"/><path d="M8.4 7.7 7.2 9a9.1 9.1 0 0 0 7.8 7.8l1.3-1.3-2.1-1-.9.8a6.8 6.8 0 0 1-3.6-3.6l.8-.9-1-2.1Z"/></svg><span class="sr-only">WhatsApp</span></dt>
                                <dd><a href="https://wa.me/6281244195537" target="_blank" rel="noopener noreferrer">+62 812-4419-5537</a></dd>
                            </div>
                        </dl>
                        <h4 data-i18n="contact.socialMedia">Social media</h4>
                        <div class="social-links">
                            <a href="https://www.instagram.com/ladygiroth/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                                Instagram
                            </a>
                            <a href="https://www.linkedin.com/in/lady-grace-jane-giroth-72a36352/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M5.2 3.5a2.1 2.1 0 1 1 0 4.2 2.1 2.1 0 0 1 0-4.2ZM3.5 9h3.4v11.5H3.5V9Zm5.5 0h3.3v1.6h.1c.5-.9 1.6-1.9 3.3-1.9 3.6 0 4.3 2.4 4.3 5.4v6.4h-3.5v-5.7c0-1.4 0-3.1-1.9-3.1s-2.1 1.5-2.1 3v5.8H9V9Z"/></svg>
                                LinkedIn
                            </a>
                            <a href="https://web.facebook.com/ladygiroth/" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.5 21v-8h2.8l.4-3h-3.2V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.6V10h-3v3h3v8h3.9Z"/></svg>
                                Facebook
                            </a>
                        </div>
                    </section>
                </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="footer-brand" href="#home">CREATOR</a>
            <div class="footer-meta">
                <p data-i18n="footer.tagline">Growing a creative future, together.</p>
                <p data-i18n="footer.copyright">© 2021 CREATOR. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#about" data-i18n="nav.about">About</a>
                <a href="#programs" data-i18n="footer.programs">Programs</a>
                <a href="#partners" data-i18n="nav.partners">Partners</a>
                <a href="#donors" data-i18n="nav.donors">Donors</a>
                <a href="#contact" data-i18n="contact.eyebrow">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        const indonesianTranslations = {
            metaDescription: "CREATOR Sulut menyatukan insan kreatif, gagasan, dan peluang untuk mengembangkan ekonomi kreatif Sulawesi Utara.",
            pageTitle: "CREATOR",
            brandName: "Akselerator Ekonomi Kreatif",
            brandHome: "Beranda CREATOR",
            brandLogoAlt: "Logo CREATOR",
            menu: "Menu",
            mainNavigation: "Navigasi utama",
            languageSelector: "Pilih bahasa",
            languageEnglish: "Ganti bahasa ke Inggris",
            languageIndonesian: "Ganti bahasa ke Indonesia",
            "nav.about": "Tentang",
            "nav.aboutCreator": "Tentang CREATOR",
            "nav.team": "Detail tim",
            "nav.programs": "Program kami",
            "nav.partners": "Mitra",
            "nav.donors": "Donatur",
            "nav.contact": "Hubungi kami",
            "hero.eyebrow": "Akselerator Ekonomi Kreatif · Sulawesi Utara",
            "hero.titleFirst": "Gagasan besar.",
            "hero.titleSecond": "Berakar di sini.",
            "hero.description": "Kami menyatukan insan kreatif dan berbagai peluang untuk mengembangkan ekonomi kreatif Sulawesi Utara.",
            "hero.programsLink": "Jelajahi program",
            "hero.aboutLink": "Kenali kami",
            carouselLabel: "Kegiatan CREATOR Sulut",
            carouselRole: "karusel",
            slideRole: "tayangan",
            slideOne: "1 dari 5",
            slideTwo: "2 dari 5",
            slideThree: "3 dari 5",
            slideFour: "4 dari 5",
            slideFive: "5 dari 5",
            heroImageOne: "Pelaku usaha kreatif memamerkan produk lokal dalam sebuah acara",
            heroImageTwo: "Peserta dalam diskusi kelompok CREATOR",
            heroImageThree: "Anggota CREATOR Sulut bertemu dengan mitra lokal",
            heroImageFour: "Peserta pelatihan AI Ignition di Sulawesi Utara",
            heroImageFive: "Sekelompok orang berkumpul di pantai di bawah pepohonan",
            tickerLabel: "Nilai-nilai kami",
            "ticker.local": "Kreativitas lokal",
            "ticker.opportunity": "Peluang bersama",
            "ticker.growth": "Pertumbuhan berkelanjutan",
            "ticker.sulawesi": "Sulawesi yang lebih kuat",
            "about.eyebrow": "Tentang kami",
            "donors.financialReport": "Lihat laporan keuangan (PDF)",
            "about.heading": "Perkumpulan berbasis keanggotaan yang memperkuat ekonomi kreatif Sulawesi Utara.",
            "about.descriptionOne": "Didirikan pada tahun 2020, Akselerator Ekonomi Kreatif (CREATOR) adalah perkumpulan berbasis keanggotaan di Sulawesi Utara, Indonesia. Organisasi ini dibentuk untuk menyatukan para pelaku usaha kreatif, memperkuat kemampuan usaha mereka, dan mendukung kontribusi mereka terhadap pembangunan daerah.",
            "about.descriptionTwo": "CREATOR mendorong kewirausahaan yang bertanggung jawab terhadap lingkungan serta memperluas peluang ekonomi bagi masyarakat lokal.",
            "about.valueOne": "Utamakan masyarakat",
            "about.valueOneDescription": "Buka ruang bagi talenta lokal.",
            "about.valueTwo": "Berkarya bersama",
            "about.valueTwoDescription": "Berkembang melalui kolaborasi.",
            "about.valueThree": "Tumbuh dengan kepedulian",
            "about.valueThreeDescription": "Pastikan kemajuan tetap berakar di sini.",
            "impact.heading": "Mengembangkan ekonomi kreatif sejak 2021.",
            "impact.description": "Sejak 2021, CREATOR turut mengembangkan ekonomi kreatif Sulawesi Utara dengan membantu pelaku usaha lokal memperkuat kemampuan bisnis, memanfaatkan perangkat digital, serta terhubung dengan rekan dan calon mitra. CREATOR mempertemukan pelaku usaha kreatif, komunitas, perguruan tinggi, instansi pemerintah, dan mitra industri untuk memperluas akses terhadap pembelajaran, kolaborasi, dan peluang pasar. Upaya ini mendukung pengembangan usaha lokal yang lebih kuat dan partisipasi yang lebih luas dalam ekonomi kreatif daerah.",
            "vision.title": "Visi",
            "vision.description": "Ekonomi kreatif yang inklusif, berdaya saing, dan bertanggung jawab terhadap lingkungan, yang menciptakan lapangan kerja serta memperluas peluang ekonomi bagi masyarakat lokal.",
            "mission.title": "Misi",
            "mission.itemOne": "Memperkuat usaha kreatif melalui pelatihan praktis, pendampingan, dan pembelajaran bersama.",
            "mission.itemTwo": "Memperluas akses ke pasar dan jaringan bisnis dengan menghubungkan wirausaha kepada pembeli, mitra industri, dan peluang untuk memamerkan produk.",
            "mission.itemThree": "Mendukung inovasi digital yang bertanggung jawab dengan membantu pelaku usaha kreatif memanfaatkan teknologi digital dan AI untuk meningkatkan operasional, mengembangkan produk, dan menjangkau pelanggan.",
            "mission.itemFour": "Membangun kemitraan untuk pembangunan yang dipimpin masyarakat lokal melalui perancangan program bersama wirausaha, komunitas, perguruan tinggi, instansi pemerintah, dan mitra industri.",
            "mission.itemFive": "Mendorong praktik bisnis yang bertanggung jawab terhadap lingkungan serta memantau hasil program untuk meningkatkan pelaksanaan dan melaporkan kemajuan kepada anggota dan mitra pendanaan.",
            "team.eyebrow": "Tim kami",
            "team.heading": "Orang-orang di balik karya.",
            "team.ladyAlt": "Dr. Lady Grace Jane Giroth",
            "team.ladyRole": "Ketua CREATOR",
            "team.ladyBio": "Dr. Lady Grace Jane Giroth, S.S., M.Si., M.Pd. menjabat sebagai Ketua Akselerator Ekonomi Kreatif (CREATOR) di Sulawesi Utara dan mengajar Ilmu Politik di Universitas Pembangunan Indonesia Manado. Beliau meraih gelar doktor Manajemen Pendidikan dari Universitas Negeri Manado. Sebagai akademisi dan wirausaha, beliau memimpin upaya CREATOR untuk menyatukan usaha kreatif, organisasi masyarakat, perguruan tinggi, instansi pemerintah, dan mitra industri guna memperkuat usaha lokal, meningkatkan literasi digital dan AI, serta mendukung pertumbuhan ekonomi kreatif Sulawesi Utara.",
            "team.andriaAlt": "Andria Kusuma Wahyudi, S.Kom., M.Eng.",
            "team.andriaRole": "Wakil Presiden, Teknologi & Inovasi",
            "team.andriaBio": "Andria Kusuma Wahyudi, S.Kom., M.Eng. menjabat sebagai Wakil Presiden Bidang Teknologi & Inovasi di Akselerator Ekonomi Kreatif (CREATOR), Sulawesi Utara, Indonesia. Ia adalah pendiri dan CEO BigDade Studio, studio pengembangan gim dan kekayaan intelektual yang berbasis di Manado, serta dosen dan peneliti di Fakultas Ilmu Komputer Universitas Klabat (UNKLAB). Pengalamannya di bidang pengembangan gim, grafika komputer, dan riset produk mendukung upaya CREATOR dalam mendorong inovasi digital bagi usaha kreatif lokal.",
            "team.kennyAlt": "Kenny Christian Pinangkaan, S.T.",
            "team.kennyRole": "Wakil Presiden, Pengembangan Bisnis",
            "team.kennyBio": "Kenny Christian Pinangkaan, S.T. adalah wirausaha asal Sulawesi Utara dan pendiri Manarou Souvenir, usaha berbasis di Manado yang bergerak di bidang produk makanan lokal dan cendera mata. Pengalamannya mencakup pengembangan produk, ritel, dan pemasaran untuk sektor pariwisata. Ia juga berkontribusi pada inisiatif lokal yang membantu wirausaha kuliner mengembangkan usahanya.",
            "programs.eyebrow": "Program kami",
            "programs.heading": "Dukungan nyata untuk mewujudkan kreativitas.",
            "programs.imagePlaceholder": "Tempat foto program",
            "programs.addPicture": "Tambahkan foto program",
            "programs.creativeTitle": "MAPALUS 2026: Mempercepat Pertumbuhan Petani dan UMKM di Sulawesi Utara",
            "programs.creativeDescription": "Forum kolaboratif yang berakar pada semangat gotong royong lokal (mapalus) untuk mencapai kemandirian ekonomi kawasan. Dengan slogan \"Berkolaborasi Bersama Menuju Kemandirian Ekonomi Sulawesi Utara,\" program ini menyatukan petani, pengusaha UMKM, perwakilan pemerintah, komunitas, sektor swasta, dan generasi muda melalui sesi dialog strategis serta kunjungan lapangan ke pusat-pusat usaha unggulan guna mendorong pertumbuhan ekonomi lokal yang inklusif, adaptif, dan kompetitif.",
            "programs.digitalTitle": "Program AI Ignition Sulawesi Utara",
            "programs.digitalDescription": "Inisiatif pengembangan kapasitas yang berfokus pada literasi kecerdasan buatan dan penerapannya secara praktis untuk membekali talenta muda, pengusaha UMKM, dan komunitas di Sulawesi Utara dengan keterampilan teknologi langsung. Melalui pelatihan interaktif dan pendampingan terapan, program ini memberdayakan peserta untuk mengintegrasikan solusi AI ke dalam alur kerja sehari-hari guna meningkatkan produktivitas, mendorong inovasi bisnis, dan memperkuat daya saing ekosistem digital kawasan.",
            "programs.communityTitle": "IMA High Street Market",
            "programs.communityDescription": "Festival gaya hidup tahunan dan bazar kreatif di Manado yang mempertemukan UMKM lokal, merek kreatif, dan komunitas dalam satu ruang kolaboratif yang dinamis. Mengusung konsep high street modern, acara ini menghadirkan showcase fashion, kuliner kekinian, kerajinan, musik live, dan hiburan interaktif yang dikurasi untuk mempercepat ekonomi kreatif Sulawesi Utara sekaligus menjadi destinasi akhir pekan utama bagi masyarakat Manado.",
            "partners.eyebrow": "Mitra kami",
            "partners.heading": "Kolaborasi membantu kita berkembang.",
            "partners.description": "Ekonomi kreatif yang berkembang membutuhkan dukungan seluruh ekosistem. Kami menyambut organisasi yang ingin menyumbangkan waktu, pengalaman, dan gagasan untuk komunitas kreatif Sulawesi Utara.",
            "partners.logosLabel": "Logo mitra",
            "donors.eyebrow": "Informasi donasi",
            "donors.heading": "Dukung kreativitas lokal.",
            "donors.description": "Kontribusi Anda membantu CREATOR mempertemukan wirausaha, komunitas, dan mitra untuk mengembangkan ekonomi kreatif Sulawesi Utara.",
            "donors.accountLabel": "Rincian transfer bank CREATOR",
            "donors.bankLogoAlt": "Logo Bank SulutGo",
            "donors.transferDetails": "Rincian transfer bank",
            "donors.bank": "Bank",
            "donors.accountName": "Nama rekening",
            "donors.accountNumber": "Nomor rekening",
            "contact.eyebrow": "Kontak",
            "contact.heading": "Punya gagasan? Mari mulai bersama.",
            "contact.description": "Baik Anda seorang kreator, calon mitra, maupun ingin tahu lebih banyak tentang kami, kami senang mendengar gagasan Anda. Mari cari cara untuk mewujudkannya bersama.",
            "contact.cta": "Kirim email kepada kami",
            "contact.office": "Kantor",
            "contact.location": "Lokasi",
            "contact.socialMedia": "Media sosial",
            "contact.chairperson": "Ketua",
            "footer.tagline": "Bersama menumbuhkan masa depan kreatif.",
            "footer.copyright": "© 2021 CREATOR. Hak cipta dilindungi.",
            "footer.programs": "Program"
        };

        const textTranslations = Array.from(document.querySelectorAll('[data-i18n]')).map((element) => ({
            element,
            key: element.dataset.i18n,
            english: element.textContent
        }));
        const attributeTranslations = [
            ...Array.from(document.querySelectorAll('[data-i18n-aria-label]')).map((element) => ({
                element,
                attribute: 'aria-label',
                key: element.dataset.i18nAriaLabel,
                english: element.getAttribute('aria-label')
            })),
            ...Array.from(document.querySelectorAll('[data-i18n-aria-roledescription]')).map((element) => ({
                element,
                attribute: 'aria-roledescription',
                key: element.dataset.i18nAriaRoledescription,
                english: element.getAttribute('aria-roledescription')
            })),
            ...Array.from(document.querySelectorAll('[data-i18n-alt]')).map((element) => ({
                element,
                attribute: 'alt',
                key: element.dataset.i18nAlt,
                english: element.getAttribute('alt')
            })),
            ...Array.from(document.querySelectorAll('[data-i18n-content]')).map((element) => ({
                element,
                attribute: 'content',
                key: element.dataset.i18nContent,
                english: element.getAttribute('content')
            }))
        ];
        const languageButtons = Array.from(document.querySelectorAll('[data-language]'));

        const setLanguage = (language) => {
            if (language !== 'en' && language !== 'id') {
                throw new Error(`Unsupported language: ${language}`);
            }

            if (language === 'id') {
                const missingKeys = [
                    ...textTranslations.map(({ key }) => key),
                    ...attributeTranslations.map(({ key }) => key)
                ].filter((key) => !Object.prototype.hasOwnProperty.call(indonesianTranslations, key));
                if (missingKeys.length > 0) {
                    throw new Error(`Missing Indonesian translations: ${missingKeys.join(', ')}`);
                }
            }

            textTranslations.forEach(({ element, key, english }) => {
                element.textContent = language === 'id' ? indonesianTranslations[key] : english;
            });
            attributeTranslations.forEach(({ element, attribute, key, english }) => {
                element.setAttribute(attribute, language === 'id' ? indonesianTranslations[key] : english);
            });
            languageButtons.forEach((button) => {
                button.setAttribute('aria-pressed', String(button.dataset.language === language));
            });
            document.documentElement.lang = language;
        };

        languageButtons.forEach((button) => {
            button.addEventListener('click', () => setLanguage(button.dataset.language));
        });
        setLanguage('en');

        const menuToggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.nav-links');
        const aboutDropdown = document.querySelector('.nav-dropdown');

        menuToggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navigation.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                aboutDropdown.open = false;
            });
        });

        const navigationTargets = Array.from(navigation.querySelectorAll('a[href^="#"]'))
            .map((link) => ({ link, section: document.querySelector(link.getAttribute('href')) }))
            .filter((target) => target.section);
        let navUpdatePending = false;

        const updateCurrentNavigation = () => {
            const activeOffset = document.querySelector('.site-header').getBoundingClientRect().bottom + 24;
            let currentTarget = null;

            navigationTargets.forEach((target) => {
                if (target.section.getBoundingClientRect().top <= activeOffset) {
                    currentTarget = target;
                }
            });
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
                currentTarget = navigationTargets[navigationTargets.length - 1];
            }

            navigation.querySelectorAll('[aria-current="location"]').forEach((link) => {
                link.removeAttribute('aria-current');
            });
            aboutDropdown.classList.remove('is-current');

            if (currentTarget) {
                currentTarget.link.setAttribute('aria-current', 'location');
                if (currentTarget.link.closest('.nav-dropdown')) {
                    aboutDropdown.classList.add('is-current');
                }
            }
        };

        const scheduleNavigationUpdate = () => {
            if (!navUpdatePending) {
                navUpdatePending = true;
                window.requestAnimationFrame(() => {
                    updateCurrentNavigation();
                    navUpdatePending = false;
                });
            }
        };

        window.addEventListener('scroll', scheduleNavigationUpdate, { passive: true });
        window.addEventListener('resize', scheduleNavigationUpdate);
        updateCurrentNavigation();

        const carousel = document.querySelector('.hero-carousel');
        if (carousel) {
            const slides = Array.from(carousel.querySelectorAll('.hero-slide'));
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let activeSlide = 0;
            let autoplayTimer;

            const showSlide = (index) => {
                activeSlide = (index + slides.length) % slides.length;
                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeSlide;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));
                });
            };

            const startAutoplay = () => {
                window.clearInterval(autoplayTimer);
                if (!reduceMotion && !document.hidden) {
                    autoplayTimer = window.setInterval(() => showSlide(activeSlide + 1), 5000);
                }
            };

            document.addEventListener('visibilitychange', startAutoplay);
            startAutoplay();
        }
    </script>
</body>
</html>
