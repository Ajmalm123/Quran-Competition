<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ $csrfToken }}">
<title>തിബ്‌യാൻ - ഫൈനൽ റൗണ്ട് ഖുർആൻ ക്വിസ്</title>
<meta name="application-name" content="Friday Night Quiz">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/quiz/favicon.png') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/quiz/logo_icon.svg') }}">
<link rel="alternate icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('images/quiz/logo_icon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://use.typekit.net/pcp3wlv.css">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=DM+Serif+Display&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ================= NOHEMI FONT (FIGMA) ================= */
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Regular.ttf') }}") format('truetype');
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Medium.ttf') }}") format('truetype');
  font-weight: 500;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-SemiBold.ttf') }}") format('truetype');
  font-weight: 600;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Bold.ttf') }}") format('truetype');
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}

:root {
  --bg-header: #F6EEE1;
  --bg-hero: #854D3A;
  --bg-tan: #F7F0E3;
  --bg-schedule: #F3DFC3;
  --bg-leaderboard: #4B332B;
  --bg-card: #FBF7EE;
  --bg-card-light: #FEF8EF;
  --border-tan: #D9C8AC;
  --border-card: #BDA585;
  --ink-dark: #17130F;
  --ink-brown: #593320;
  --ink-mute: #6F5C44;
  --ink-sub: #474747;
  --gold-btn: #F6AC38;
  --gold-btn-text: #593320;
  --live-red: #C71414;
  --coral-grad: linear-gradient(139deg, rgba(239, 150, 106, 1) 0%, rgba(196, 53, 55, 1) 100%);
  --podium-gold: linear-gradient(180deg, rgba(229, 181, 65, 1) 0%, rgba(186, 114, 26, 1) 100%);
  --podium-silver: linear-gradient(180deg, rgba(177, 185, 194, 1) 0%, rgba(100, 106, 114, 1) 100%);
  --podium-bronze: linear-gradient(180deg, rgba(230, 166, 104, 1) 0%, rgba(157, 94, 34, 1) 100%);
  --me-grad: linear-gradient(172deg, rgba(255, 208, 170, 1) 0%, rgba(235, 173, 123, 1) 100%);
  --badge-done-bg: #DDEBDD;
  --badge-done-text: #14594E;
  --badge-up-bg: #F0DEB0;
  --badge-up-text: #C37124;
}

* {
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}
html, body {
  max-width: 100vw;
  overflow-x: hidden;
}
html {
  scroll-padding-top: 68px;
  scroll-behavior: smooth;
}
body {
  margin: 0;
  background: var(--bg-tan);
  color: var(--ink-dark);
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'DM Sans', "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4 {
  margin: 0;
  font-family: 'Nohemi', sans-serif;
}
button, input, select {
  font: inherit;
  color: inherit;
}
:focus-visible {
  outline: 3px solid var(--gold-btn);
  outline-offset: 2px;
}

.wrap {
  max-width: 1040px;
  margin: 0 auto;
  padding: 0 16px;
}

/* ================= HEADER ================= */
header {
  position: sticky;
  top: 0;
  z-index: 50;
  background: var(--bg-header);
  border-bottom: 1px solid rgba(217, 200, 172, 0.4);
}
.header-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 60px;
}
.logo-btn {
  display: flex;
  align-items: center;
  gap: 12px;
  background: none;
  border: 0;
  cursor: pointer;
  padding: 0;
  text-decoration: none;
}
.logo-btn img {
  display: block;
}
.logo-divider {
  width: 1px;
  height: 28px;
  background-color: #CFCFCF;
}
nav {
  display: flex;
  align-items: center;
  gap: 4px;
}
nav a, nav button {
  color: #4F4F4F;
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 10px;
  background: none;
  border: 0;
  cursor: pointer;
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'SF Pro Display', 'Figtree', 'DM Sans', sans-serif;
  font-size: 15px;
  font-weight: 500;
  transition: background 0.15s, color 0.15s;
}
nav a:hover, nav button:hover {
  background: rgba(133, 77, 58, 0.08);
  color: var(--ink-brown);
}
.header-actions {
  display: none;
}
.header-user-chip {
  display: none;
}
.burger {
  display: none;
  background: none;
  border: 1px solid var(--border-tan);
  border-radius: 10px;
  padding: 8px 12px;
  cursor: pointer;
  color: var(--ink-dark);
  font-weight: 600;
}

@media(max-width: 768px) {
  .header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
  }
  .header-user-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(133, 77, 58, 0.08);
    border: 1px solid var(--border-tan);
    border-radius: 10px;
    padding: 0 10px 0 6px;
    height: 38px;
    cursor: pointer;
    color: var(--ink-brown);
    font-family: inherit;
    transition: background 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
    min-width: 0;
    max-width: 135px;
    box-sizing: border-box;
    -webkit-tap-highlight-color: transparent;
  }
  .header-user-chip:hover {
    background: rgba(133, 77, 58, 0.14);
    border-color: var(--border-card);
  }
  .header-user-chip:active {
    transform: scale(0.97);
  }
  .header-user-chip.active {
    background: rgba(133, 77, 58, 0.16);
    border-color: var(--bg-hero);
  }
  .header-user-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--bg-hero);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 1px 2px rgba(133, 77, 58, 0.25);
  }
  .header-user-avatar svg {
    display: block;
  }
  .header-user-name {
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', "sama-malayalam", sans-serif;
    color: var(--ink-brown);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.2;
    min-width: 0;
  }
  .burger {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    height: 38px;
    box-sizing: border-box;
    white-space: nowrap;
  }
  nav {
    display: none;
    position: absolute;
    top: 60px;
    left: 0;
    right: 0;
    flex-direction: column;
    align-items: stretch;
    background: var(--bg-header);
    border-bottom: 1px solid var(--border-tan);
    padding: 12px 16px 20px;
    box-shadow: 0 14px 28px rgba(0,0,0,0.08);
    max-height: calc(100vh - 60px);
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
  }
  nav.open { display: flex; }
  nav a, nav button {
    padding: 12px 14px;
    text-align: left;
    width: 100%;
    font-size: 16px;
  }
}

@media(max-width: 380px) {
  .header-actions {
    gap: 6px;
  }
  .header-user-chip {
    max-width: 100px;
    padding: 0 8px 0 5px;
    gap: 5px;
  }
  .header-user-avatar {
    width: 22px;
    height: 22px;
  }
  .header-user-name {
    font-size: 12px;
  }
  .burger {
    padding: 8px 10px;
    font-size: 13px;
  }
  .logo-btn {
    gap: 8px;
  }
}

@media(max-width: 330px) {
  .header-actions {
    gap: 4px;
  }
  .header-user-chip {
    max-width: 78px;
    padding: 0 6px 0 4px;
  }
  .header-user-name {
    font-size: 11px;
  }
}

/* ================= HERO ================= */
.hero-section {
  background: var(--bg-hero);
  color: #FFFFFF;
  padding: 56px 0 64px;
  position: relative;
  overflow: hidden;
}
.hero-container {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.hero-status-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: var(--live-red);
  color: #FFFFFF;
  border-radius: 99px;
  padding: 6px 14px;
  font-family: 'Figtree', sans-serif;
  font-size: 14px;
  font-weight: 600;
  align-self: flex-start;
}
.hero-status-pill.upcoming {
  background: rgba(255, 255, 255, 0.18);
}
.dot-pulse {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #FFFFFF;
  animation: pulse-dot 1.4s infinite;
}
@keyframes pulse-dot {
  0% { transform: scale(0.9); opacity: 1; }
  50% { transform: scale(1.3); opacity: 0.4; }
  100% { transform: scale(0.9); opacity: 1; }
}

.hero-title {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: clamp(42px, 7vw, 68px);
  line-height: 1.15;
  font-weight: 700;
  letter-spacing: -0.02em;
  background: linear-gradient(90deg, #FFEEDC 0%, #F5F4D8 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin: 0;
}

.hero-features {
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding: 6px 0 12px;
}
.hero-feat-row {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  font-family: "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: 16px;
  font-weight: 400;
  color: #FFFFFF;
  line-height: 1.6;
}
.hero-diamond {
  display: inline-block;
  width: 8px;
  height: 8px;
  background: #F2B31B;
  transform: rotate(45deg);
  flex-shrink: 0;
}

.hero-countdown-box {
  background: var(--bg-tan);
  border: 1px solid rgba(255, 255, 255, 0.4);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border-radius: 20px;
  padding: 14px 18px;
  display: inline-flex;
  flex-direction: column;
  width: fit-content;
  max-width: 100%;
  margin: 8px 0 16px;
}
.hero-countdown-sub {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-family: 'Figtree', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--ink-mute);
  margin-bottom: 10px;
  white-space: nowrap;
}
.hero-countdown-clock {
  flex-shrink: 0;
  color: var(--ink-brown);
  opacity: 0.85;
}
.hero-countdown-timer {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: nowrap;
  white-space: nowrap;
}
.cd-tile {
  background: #FFFFFF;
  border: 1px solid rgba(89, 51, 32, 0.12);
  border-radius: 12px;
  min-width: 62px;
  padding: 8px 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(89, 51, 32, 0.05);
}
.cd-num {
  font-family: 'Nohemi', 'Figtree', sans-serif;
  font-size: 26px;
  font-weight: 600;
  letter-spacing: -0.01em;
  color: var(--ink-dark);
  line-height: 1;
  font-variant-numeric: tabular-nums;
}
.cd-unit {
  font-family: 'Figtree', sans-serif;
  font-size: 10.5px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--ink-mute);
  margin-top: 4px;
  line-height: 1;
}
.cd-sep {
  font-family: 'Nohemi', 'Figtree', sans-serif;
  font-size: 22px;
  font-weight: 600;
  color: #BDA585;
  user-select: none;
  line-height: 1;
  margin-bottom: 10px;
}
.hero-countdown-done {
  font-family: 'Figtree', sans-serif;
  font-size: 18px;
  font-weight: 700;
  color: var(--ink-dark);
}

.hero-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  align-items: center;
}
.btn-gold {
  min-height: 52px;
  padding: 0 26px;
  border-radius: 14px;
  background: var(--gold-btn);
  color: var(--gold-btn-text);
  border: 1.6px solid transparent;
  font-family: 'Figtree', sans-serif;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  transition: transform 0.12s, filter 0.15s;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
}
.btn-gold:hover {
  filter: brightness(1.05);
}
.btn-gold:active {
  transform: scale(0.98);
}
.btn-outline-white {
  min-height: 52px;
  padding: 0 24px;
  border-radius: 14px;
  background: transparent;
  color: #FFFFFF;
  border: 1.6px solid rgba(255, 255, 255, 0.55);
  font-family: 'Figtree', sans-serif;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.15s, border-color 0.15s;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
}
.btn-outline-white:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: #FFFFFF;
}

/* ================= WINNER HIGHLIGHT SECTION ================= */
.winner-section {
  background: var(--bg-tan);
  padding: 20px 0 24px;
}
.winner-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  column-gap: 16px;
  row-gap: 10px;
  align-items: start;
}
.winner-card {
  grid-column: 1;
  grid-row: 1;
  align-self: stretch;
  width: 100%;
  max-width: 100%;
  margin: 0;
  background: var(--coral-grad);
  border: 1px solid rgba(239, 150, 106, 0.5);
  border-radius: 20px;
  padding: 15px 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 10px 24px rgba(196, 53, 55, 0.14);
  box-sizing: border-box;
}
.winner-trophy {
  font-size: 36px;
  line-height: 1;
  flex-shrink: 0;
}
.winner-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.winner-sub {
  color: #F3DFC4;
  font-family: 'Figtree', sans-serif;
  font-size: 13px;
  margin-bottom: 2px;
}
.winner-name {
  color: var(--bg-tan);
  font-family: 'Nohemi', 'Figtree', sans-serif;
  font-size: 20px;
  font-weight: 600;
  letter-spacing: 0.02em;
  line-height: 1.25;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.winner-place {
  color: var(--bg-tan);
  font-family: 'Figtree', sans-serif;
  font-size: 13px;
  opacity: 0.9;
}

/* ================= INSTAGRAM & WHATSAPP SOCIAL CARDS ================= */
.insta-card {
  grid-column: 2;
  grid-row: 1;
  align-self: stretch;
  width: 100%;
  max-width: 100%;
  margin: 0;
  background: var(--bg-card-light);
  border: 1px solid var(--border-card);
  border-radius: 20px;
  padding: 15px 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 6px 20px rgba(89, 51, 32, 0.05);
  box-sizing: border-box;
  text-decoration: none;
  cursor: pointer;
  transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
}
.insta-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(89, 51, 32, 0.1);
  border-color: rgba(133, 77, 58, 0.45);
}

.wa-card {
  grid-column: 1;
  grid-row: 2;
  width: 100%;
  max-width: 100%;
  margin: 0;
  background: var(--bg-card-light);
  border: 1px solid var(--border-card);
  border-radius: 20px;
  padding: 14px 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 6px 20px rgba(89, 51, 32, 0.05);
  box-sizing: border-box;
  text-decoration: none;
  cursor: pointer;
  transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
}
.wa-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(37, 211, 102, 0.16);
  border-color: rgba(37, 211, 102, 0.55);
}
.insta-icon-badge {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(220, 39, 67, 0.25);
  transition: transform 0.15s ease;
}
.wa-icon-badge {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(37, 211, 102, 0.28);
  transition: transform 0.15s ease;
}
.insta-card:hover .insta-icon-badge,
.wa-card:hover .wa-icon-badge {
  transform: scale(1.05);
}
.insta-icon-badge svg,
.wa-icon-badge svg {
  display: block;
}
.insta-info,
.wa-info {
  display: flex;
  flex-direction: column;
  gap: 4px;
  min-width: 0;
}
.insta-text {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  line-height: 1.4;
  color: var(--ink-brown);
  letter-spacing: -0.01em;
}
.wa-text {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  line-height: 1.38;
  color: var(--ink-brown);
  letter-spacing: -0.01em;
}
.insta-cta,
.wa-cta {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-family: 'Figtree', 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 600;
}
.insta-cta {
  color: #854D3A;
}
.insta-handle {
  font-weight: 700;
  color: #854D3A;
}
.wa-cta {
  color: #0d8052;
}
.wa-handle {
  font-weight: 700;
  color: #0d8052;
}
.insta-arrow,
.wa-arrow {
  font-size: 12.5px;
  transition: transform 0.15s ease;
}
.insta-card:hover .insta-arrow,
.wa-card:hover .wa-arrow {
  transform: translate(2px, -2px);
}

/* ================= WEEKLY QUIZ SCHEDULE SECTION ================= */
.schedule-section {
  background: var(--bg-schedule);
  padding: 48px 0 56px;
}
.sec-title {
  font-family: 'Nohemi', sans-serif;
  font-size: clamp(26px, 4vw, 32px);
  font-weight: 700;
  letter-spacing: -0.01em;
  color: #373737;
  margin-bottom: 4px;
}
.sec-subtitle {
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Figtree', 'DM Sans', sans-serif;
  font-size: 16px;
  color: #474747;
  margin: 0 0 28px;
}
.schedule-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}
@media(max-width: 960px) {
  .schedule-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media(max-width: 520px) {
  .schedule-grid {
    grid-template-columns: 1fr;
  }
}

.wk-card {
  background: var(--bg-card-light);
  border: 0.8px solid var(--border-card);
  border-radius: 20px;
  padding: 18px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  min-height: 168px;
  position: relative;
  transition: transform 0.15s, box-shadow 0.15s;
}
.wk-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}
.wk-card.is-live {
  background: var(--coral-grad);
  border-color: rgba(239, 150, 106, 0.6);
  color: var(--bg-tan);
  box-shadow: 0 10px 24px rgba(196, 53, 55, 0.22);
}
.wk-card-title {
  font-family: 'Nohemi', sans-serif;
  font-size: 22px;
  font-weight: 700;
  color: #3D3D3D;
}
.wk-card.is-live .wk-card-title {
  color: var(--bg-tan);
}
.wk-card-date {
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Figtree', 'DM Sans', sans-serif;
  font-size: 15px;
  color: #4F4F4F;
}
.wk-card.is-live .wk-card-date {
  color: rgba(247, 240, 227, 0.9);
}

.wk-badge {
  align-self: flex-start;
  padding: 3px 12px;
  border-radius: 99px;
  font-family: 'Figtree', sans-serif;
  font-size: 13px;
  font-weight: 600;
  margin: 4px 0 6px;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.wk-badge.completed {
  background: var(--badge-done-bg);
  color: var(--badge-done-text);
}
.wk-badge.upcoming {
  background: var(--badge-up-bg);
  color: var(--badge-up-text);
}
.wk-badge.live {
  background: #FFFFFF;
  color: var(--live-red);
}
.wk-badge.live .badge-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--live-red);
}

.wk-bottom-info {
  margin-top: auto;
  font-size: 13.5px;
}
.wk-bottom-label {
  color: #404040;
  font-size: 13px;
  margin-bottom: 2px;
}
.wk-winner-name {
  color: #CE4B43;
  font-family: 'Nohemi', 'Figtree', sans-serif;
  font-weight: 600;
  font-size: 15px;
}
.wk-bottom-mute {
  color: #404040;
  font-size: 13px;
}
.wk-card.is-live .wk-bottom-mute {
  color: #F0DEB0;
}

/* ================= LEADERBOARD SECTION ================= */
.leaderboard-section {
  background: var(--bg-leaderboard);
  color: #FFFFFF;
  padding: 48px 0 56px;
}
.lb-title {
  font-family: 'Nohemi', sans-serif;
  font-size: clamp(28px, 4vw, 34px);
  font-weight: 700;
  letter-spacing: -0.01em;
  color: #EAF0F8;
  margin-bottom: 4px;
}
.lb-subtitle {
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'DM Sans', sans-serif;
  font-size: 16px;
  color: var(--bg-tan);
  margin: 0 0 28px;
}

.podium-container {
  display: grid;
  grid-template-columns: 1fr 1.15fr 1fr;
  gap: 10px;
  align-items: end;
  max-width: 1008px;
  margin: 0 auto 20px;
}
.podium-card {
  text-align: center;
  padding: 14px 10px;
  border-radius: 18px 18px 8px 8px;
  color: #FFFFFF;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
}
.podium-card.p2 {
  background: var(--podium-silver);
  min-height: 140px;
  padding-bottom: 20px;
}
.podium-card.p1 {
  background: var(--podium-gold);
  min-height: 154px;
  padding-bottom: 28px;
}
.podium-card.p3 {
  background: var(--podium-bronze);
  min-height: 130px;
  padding-bottom: 14px;
}
.podium-rank-num {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-size: 32px;
  font-weight: 800;
  line-height: 1;
}
.podium-medal {
  font-size: 40px;
  line-height: 1;
}
.podium-name {
  font-family: 'Nohemi', -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'DM Sans', sans-serif;
  font-weight: 600;
  font-size: 16px;
  letter-spacing: 0.02em;
  margin: 6px 0 2px;
  overflow-wrap: anywhere;
}
.podium-place {
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'DM Sans', sans-serif;
  font-size: 13px;
  opacity: 0.75;
}
.podium-pts {
  font-family: 'Bricolage Grotesque', 'Nohemi', sans-serif;
  font-size: 22px;
  font-weight: 800;
  margin-top: 6px;
}

.table-card {
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 28px;
  padding: 8px 12px;
  max-width: 1008px;
  margin: 0 auto;
  overflow-x: auto;
}
.lb-table {
  width: 100%;
  border-collapse: collapse;
}
.lb-table th {
  padding: 10px 14px;
  text-align: left;
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink-mute);
}
.lb-table th.num {
  text-align: right;
}
.lb-table td {
  padding: 14px;
  border-top: 1px solid var(--border-tan);
  color: var(--ink-dark);
  font-family: 'DM Sans', sans-serif;
}
.lb-table td.rank-col {
  font-size: 16px;
  font-weight: 700;
  width: 90px;
}
.lb-table td.contestant-col {
  font-size: 16px;
  font-weight: 500;
}
.lb-table td.contestant-col small {
  display: block;
  font-size: 13px;
  color: var(--ink-mute);
  margin-top: 2px;
}
.lb-table td.pts-col {
  text-align: right;
  font-weight: 700;
  font-size: 16px;
  width: 120px;
}
.lb-table tr.is-me td {
  background: rgba(246, 172, 56, 0.15);
  font-weight: 700;
}

.me-rank-bar {
  background: var(--me-grad);
  border-radius: 24px;
  padding: 14px 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  margin-top: 16px;
  max-width: 1008px;
  margin-left: auto;
  margin-right: auto;
  color: var(--ink-dark);
  min-height: 76px;
  box-sizing: border-box;
}
.me-rank-badge {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--coral-grad);
  color: #FFFFFF;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Figtree', sans-serif;
  font-size: 16px;
  font-weight: 700;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(196, 53, 55, 0.25);
}
.me-info {
  flex: 1;
}
.me-info-title {
  font-family: 'DM Sans', sans-serif;
  font-size: 16px;
  font-weight: 700;
}
.me-info-sub {
  font-size: 13px;
  color: var(--ink-mute);
}
.me-points-val {
  font-family: 'DM Sans', sans-serif;
  font-size: 18px;
  font-weight: 700;
}

/* ================= COMPLETED WEEKS QUESTIONS & ANSWERS (Q&A) ================= */
.qa-section {
  background: var(--bg-tan);
  padding: 56px 0 48px;
  border-top: 1px solid var(--border-tan);
}
.qa-container {
  max-width: 1008px;
  margin: 0 auto;
}
.qa-header {
  margin-bottom: 24px;
}
.qa-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(133, 77, 58, 0.1);
  color: var(--ink-brown);
  border: 1px solid rgba(133, 77, 58, 0.22);
  padding: 4px 14px;
  border-radius: 99px;
  font-family: 'DM Sans', sans-serif;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-bottom: 10px;
}
.qa-title {
  font-family: 'Nohemi', sans-serif;
  font-size: clamp(26px, 3.8vw, 34px);
  font-weight: 700;
  letter-spacing: -0.01em;
  color: var(--ink-brown);
  margin-bottom: 6px;
}
.qa-subtitle {
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'DM Sans', sans-serif;
  font-size: 15px;
  color: var(--ink-mute);
  margin: 0;
  line-height: 1.5;
}

/* Week Selector Tabs */
.qa-tabs-scroll {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  padding: 4px 0 6px;
  margin-bottom: 20px;
}
.qa-tab-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 9px 20px;
  border-radius: 99px;
  font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  font-size: 14px;
  font-weight: 600;
  border: 1px solid var(--border-tan);
  background: var(--bg-card);
  color: var(--ink-dark);
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  flex-shrink: 0;
  -webkit-tap-highlight-color: transparent;
}
.qa-tab-btn:hover {
  border-color: var(--border-card);
  background: #FFFFFF;
  transform: translateY(-1px);
}
.qa-tab-btn.active {
  background: var(--bg-hero);
  color: #FFFFFF;
  border-color: var(--bg-hero);
  box-shadow: 0 4px 14px rgba(133, 77, 58, 0.28);
}

/* Selected Week Info Strip */
.qa-week-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 16px;
  padding: 12px 20px;
  margin-bottom: 22px;
}
.qa-week-meta {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 14px;
  color: var(--ink-brown);
  font-weight: 600;
}
.qa-week-winner {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(246, 172, 56, 0.15);
  border: 1px solid rgba(246, 172, 56, 0.4);
  padding: 4px 12px;
  border-radius: 99px;
  font-size: 13px;
  font-weight: 600;
  color: var(--ink-brown);
}

/* Question Rows (Compact & Modern) */
.qa-card-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.qa-q-row {
  background: #FFFFFF;
  border: 1px solid var(--border-tan);
  border-radius: 16px;
  padding: 14px 18px;
  box-shadow: 0 2px 8px rgba(75, 51, 43, 0.03);
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex;
  align-items: flex-start;
  gap: 14px;
}
.qa-q-row:hover {
  border-color: var(--border-card);
  box-shadow: 0 4px 14px rgba(75, 51, 43, 0.06);
  transform: translateY(-1px);
}
.qa-q-num {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 30px;
  height: 30px;
  border-radius: 10px;
  background: rgba(133, 77, 58, 0.1);
  border: 1px solid rgba(133, 77, 58, 0.2);
  color: var(--ink-brown);
  font-family: 'Nohemi', sans-serif;
  font-size: 13px;
  font-weight: 700;
  flex-shrink: 0;
  margin-top: 1px;
}
.qa-q-body {
  flex: 1;
  min-width: 0;
}
.qa-q-text {
  font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: 15.5px;
  font-weight: 600;
  line-height: 1.5;
  color: var(--ink-dark);
  margin: 0 0 8px;
}
.qa-ans-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #EBF7EE;
  border: 1px solid #A5D6A7;
  border-radius: 8px;
  padding: 5px 12px;
  max-width: 100%;
  flex-wrap: wrap;
}
.qa-ans-tag {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 11.5px;
  font-weight: 700;
  color: #1B5E20;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  flex-shrink: 0;
}
.qa-ans-val {
  font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: 14.5px;
  font-weight: 700;
  color: #14594E;
}

/* Empty State Card */
.qa-empty-card {
  background: #FFFFFF;
  border: 1px dashed var(--border-card);
  border-radius: 24px;
  padding: 36px 20px;
  text-align: center;
  max-width: 580px;
  margin: 0 auto;
}
.qa-empty-icon {
  font-size: 38px;
  margin-bottom: 10px;
}
.qa-empty-title {
  font-family: 'Nohemi', sans-serif;
  font-size: 19px;
  font-weight: 700;
  color: var(--ink-brown);
  margin-bottom: 6px;
}
.qa-empty-desc {
  font-size: 14px;
  color: var(--ink-mute);
  line-height: 1.6;
  margin: 0 auto 18px;
  max-width: 460px;
}

@media (max-width: 640px) {
  .qa-section {
    padding: 34px 0 32px;
  }
  .qa-tabs-scroll {
    gap: 8px;
    padding: 2px 0 4px;
    margin-bottom: 16px;
  }
  .qa-tab-btn {
    padding: 8px 16px;
    font-size: 13.5px;
    min-height: 38px;
  }
  .qa-q-row {
    padding: 12px 14px;
    gap: 10px;
    border-radius: 14px;
  }
  .qa-q-num {
    min-width: 26px;
    height: 26px;
    font-size: 11.5px;
    border-radius: 8px;
  }
  .qa-q-text {
    font-size: 14px;
    margin-bottom: 6px;
    word-break: break-word;
  }
  .qa-ans-chip {
    padding: 4px 10px;
    gap: 6px;
  }
  .qa-ans-tag {
    font-size: 11px;
  }
  .qa-ans-val {
    font-size: 13.5px;
    word-break: break-word;
  }
  .qa-week-banner {
    flex-direction: column;
    align-items: flex-start;
  }
}

/* ================= AWARD PROMO BANNER SECTION ================= */
.award-banner-section {
  background: var(--bg-tan);
  padding: 48px 0 16px;
}
.award-banner-container {
  max-width: 1008px;
  margin: 0 auto;
}
.award-banner-card {
  display: block;
  position: relative;
  text-decoration: none;
  background: #F9F4EB;
  border: 1px solid var(--border-tan);
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 0 10px 28px rgba(75, 51, 43, 0.08);
  transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.2s ease;
  outline: none;
}
.award-banner-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 36px rgba(75, 51, 43, 0.14);
  border-color: var(--border-card);
}
.award-banner-card:active {
  transform: scale(0.995) translateY(-1px);
}
.award-banner-card:focus-visible {
  outline: 3px solid var(--gold-btn);
  outline-offset: 3px;
}
.award-banner-img {
  width: 100%;
  height: auto;
  display: block;
  aspect-ratio: 1360 / 720;
  object-fit: cover;
  border-radius: inherit;
}

@media (max-width: 640px) {
  .award-banner-section {
    padding: 32px 0 10px;
  }
  .award-banner-card {
    border-radius: 18px;
  }
}

/* ================= QUIZ RULES SECTION ================= */
.rules-section {
  background: var(--bg-tan);
  padding: 56px 0 64px;
}
.rules-title {
  font-family: 'Nohemi', sans-serif;
  font-size: clamp(32px, 5vw, 42px);
  font-weight: 700;
  letter-spacing: -0.01em;
  color: var(--ink-dark);
  margin-bottom: 4px;
}
.rules-sub {
  font-family: 'DM Sans', sans-serif;
  font-size: 16px;
  color: var(--ink-mute);
  margin: 0 0 28px;
}
.rules-category-title {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'Nohemi', sans-serif;
  font-size: 19px;
  font-weight: 700;
  color: var(--ink-brown);
  margin: 26px 0 12px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.rules-category-title:first-child {
  margin-top: 0;
}
.rules-category-title::before {
  content: "";
  display: inline-block;
  width: 4px;
  height: 20px;
  background: var(--bg-hero);
  border-radius: 4px;
}
.rules-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.rule-item-card {
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 24px;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  gap: 16px;
}
.rule-bullet {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: #57230F;
  color: #FFFFFF;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'DM Sans', sans-serif;
  font-size: 13px;
  font-weight: 700;
  flex-shrink: 0;
}
.rule-text {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'DM Sans', sans-serif;
  font-size: 15.5px;
  font-weight: 400;
  line-height: 1.6;
  color: var(--ink-dark);
}

/* ================= FOOTER ================= */
footer {
  background: var(--bg-hero);
  color: #FFFFFF;
  padding: 24px 16px;
  text-align: center;
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 400;
  letter-spacing: -0.01em;
}

/* ================= REGISTER / LOGIN MODAL & CONTAINER (NODES 1:340 & 1:386) ================= */
.auth-wrapper {
  padding: 40px 16px 60px;
  display: flex;
  justify-content: center;
}
.auth-card {
  width: 100%;
  max-width: 480px;
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 28px;
  padding: 24px 26px;
  box-shadow: 0 16px 36px rgba(0,0,0,0.06);
}
.auth-card-title {
  font-family: 'Nohemi', sans-serif;
  font-size: 26px;
  font-weight: 700;
  letter-spacing: -0.01em;
  color: var(--ink-dark);
  margin-bottom: 20px;
}

/* Segmented tab switcher */
.auth-tab-list {
  display: flex;
  background: var(--border-tan);
  border-radius: 14px;
  padding: 4px;
  height: 52px;
  margin-bottom: 16px;
}
.auth-tab-btn {
  flex: 1;
  border: 0;
  border-radius: 10px;
  background: none;
  font-family: 'DM Sans', sans-serif;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  color: var(--ink-mute);
  transition: all 0.15s;
}
.auth-tab-btn.active {
  background: var(--bg-card);
  color: var(--ink-dark);
  box-shadow: 0 2px 6px rgba(0,0,0,0.06);
}

.auth-hint-text {
  font-family: "sama-malayalam", sans-serif;
  font-size: 14px;
  line-height: 1.6;
  color: #000000;
  margin-bottom: 18px;
  text-align: left;
}
.auth-hint-link {
  color: var(--bg-hero);
  text-decoration: underline;
  cursor: pointer;
  font-weight: 600;
}

.form-group {
  margin-bottom: 16px;
}
.form-label {
  display: block;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: var(--ink-dark);
  margin-bottom: 6px;
}
.form-input {
  width: 100%;
  min-height: 52px;
  border-radius: 12px;
  border: 2px solid var(--border-tan);
  background: var(--bg-card);
  padding: 0 16px;
  font-family: 'DM Sans', sans-serif;
  font-size: 15px;
  color: var(--ink-dark);
  transition: border-color 0.15s, box-shadow 0.15s;
}
.form-input:focus {
  border-color: var(--bg-hero);
  outline: none;
  box-shadow: 0 0 0 3px rgba(133, 77, 58, 0.12);
}
.form-subtext {
  font-family: "sama-malayalam", sans-serif;
  font-size: 13.5px;
  line-height: 1.5;
  color: var(--ink-sub);
  margin-top: 6px;
}
.form-subtext.highlight {
  color: var(--bg-hero);
}
.form-divider {
  display: block;
  height: 0;
  border: 0;
  border-top: 1px solid var(--border-card);
  margin: 10px -26px 24px -26px;
}

.phone-input-group {
  display: flex;
  gap: 8px;
  align-items: center;
}

.password-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  width: 100%;
}
.password-input-wrapper .form-input {
  padding-right: 48px;
}
.password-toggle-btn {
  position: absolute;
  right: 6px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  padding: 8px 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: var(--ink-mute);
  border-radius: 8px;
  transition: color 0.15s, background 0.15s, transform 0.1s;
  -webkit-tap-highlight-color: transparent;
}
.password-toggle-btn:hover {
  color: var(--ink-brown);
  background: rgba(133, 77, 58, 0.08);
}
.password-toggle-btn:active {
  transform: translateY(-50%) scale(0.92);
}
.password-toggle-btn svg {
  display: block;
}
.country-select {
  width: 145px;
  min-width: 130px;
  max-width: 165px;
  min-height: 52px;
  border-radius: 12px;
  border: 2px solid var(--border-tan);
  background: var(--bg-card);
  padding: 0 10px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 500;
  color: var(--ink-dark);
  cursor: pointer;
  flex-shrink: 0;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.country-select:focus {
  border-color: var(--bg-hero);
  outline: none;
  box-shadow: 0 0 0 3px rgba(133, 77, 58, 0.12);
}
.country-select optgroup {
  font-weight: 700;
  color: var(--ink-brown);
}
.phone-number-field {
  flex: 1;
  min-width: 0;
}
.login-method-toggle {
  display: flex;
  background: var(--border-tan);
  border-radius: 10px;
  padding: 3px;
  margin-bottom: 14px;
}
.login-method-btn {
  flex: 1;
  border: 0;
  background: none;
  border-radius: 8px;
  padding: 8px 12px;
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--ink-mute);
  cursor: pointer;
  transition: all 0.15s;
}
.login-method-btn.active {
  background: var(--bg-card);
  color: var(--ink-dark);
  box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}

.auth-btn-pill {
  width: 100%;
  min-height: 52px;
  border-radius: 99px;
  border: 2px solid transparent;
  font-family: 'Figtree', 'DM Sans', "sama-malayalam", sans-serif;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.12s, filter 0.15s;
}
.auth-btn-pill.primary {
  background: var(--gold-btn);
  color: var(--gold-btn-text);
  margin-top: 14px;
}
.auth-btn-pill.primary:hover {
  filter: brightness(1.05);
}
.auth-btn-pill.primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.auth-btn-pill.secondary {
  background: transparent;
  border-color: var(--border-tan);
  color: var(--ink-dark);
  font-weight: 500;
  margin-top: 12px;
}
.auth-btn-pill.secondary:hover {
  background: rgba(217, 200, 172, 0.2);
}

/* ================= FORGOT PASSWORD OPTIONS ================= */
.forgot-desc {
  font-family: "sama-malayalam", 'DM Sans', sans-serif;
  font-size: 14.5px;
  line-height: 1.6;
  color: var(--ink-mute);
  margin: 0 0 18px 0;
  text-align: left;
}
.forgot-options-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 20px;
}
.forgot-option-item {
  display: flex;
  flex-direction: column;
  width: 100%;
}
.forgot-option-card {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 14px 18px;
  background: var(--bg-card);
  border: 1.5px solid var(--border-tan);
  border-radius: 18px;
  cursor: pointer;
  text-decoration: none;
  color: var(--ink-dark);
  transition: all 0.18s ease;
  box-sizing: border-box;
  text-align: left;
  font-family: inherit;
  font-size: inherit;
  line-height: inherit;
  outline: none;
  -webkit-appearance: none;
  appearance: none;
}
button.forgot-option-card {
  border: 1.5px solid var(--border-tan);
}
a.forgot-option-card {
  text-decoration: none;
  -webkit-tap-highlight-color: transparent;
}
.forgot-option-card:hover {
  border-color: var(--border-card);
  background: #FFFFFF;
  box-shadow: 0 4px 14px rgba(133, 77, 58, 0.08);
  transform: translateY(-1px);
}
.forgot-option-card:active {
  transform: translateY(0);
}
.forgot-option-card.active {
  border-color: var(--bg-hero);
  background: #FFFFFF;
  box-shadow: 0 0 0 2px rgba(133, 77, 58, 0.14);
}
.forgot-option-main {
  display: flex;
  align-items: center;
  gap: 14px;
  flex: 1;
  min-width: 0;
}
.forgot-option-icon {
  width: 44px;
  height: 44px;
  min-width: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.forgot-option-icon.whatsapp {
  background: #E8F8EE;
  color: #25D366;
}
.forgot-option-icon.email {
  background: #FDF3E5;
  color: var(--bg-hero);
}
.forgot-option-icon svg {
  display: block;
}
.forgot-option-title {
  font-family: "sama-malayalam", 'DM Sans', sans-serif;
  font-size: 15px;
  font-weight: 600;
  color: var(--ink-dark);
  line-height: 1.4;
  word-break: break-word;
}
.forgot-option-arrow {
  color: var(--ink-mute);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), color 0.15s;
  flex-shrink: 0;
}
.forgot-option-card:hover .forgot-option-arrow {
  color: var(--bg-hero);
}
a.forgot-option-card:hover .forgot-option-arrow {
  color: #25D366;
  transform: translate(2px, -2px);
}
.forgot-option-card.active .forgot-option-arrow {
  transform: rotate(180deg);
  color: var(--bg-hero);
}
.forgot-note {
  font-family: "sama-malayalam", sans-serif;
  font-size: 12.5px;
  line-height: 1.45;
  color: var(--ink-mute);
  padding: 6px 10px 0;
  display: flex;
  align-items: baseline;
  gap: 4px;
}
.forgot-note-prefix {
  font-weight: 700;
  color: var(--bg-hero);
  font-family: 'DM Sans', sans-serif;
}
.forgot-email-panel {
  margin-top: 10px;
  padding: 16px 18px;
  background: #FFFFFF;
  border: 1.5px solid var(--border-tan);
  border-radius: 16px;
  animation: forgotFadeIn 0.22s ease-out;
}
.forgot-email-panel .form-label {
  font-family: 'DM Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--ink-dark);
  margin-bottom: 6px;
}
.forgot-email-panel .auth-btn-pill.primary {
  margin-top: 10px;
  min-height: 48px;
  font-size: 15px;
}
@keyframes forgotFadeIn {
  from { opacity: 0; transform: translateY(-6px); }
  to { opacity: 1; transform: translateY(0); }
}

.auth-back-link {
  display: block;
  width: 100%;
  background: none;
  border: none;
  padding: 8px 0 2px;
  margin-top: 14px;
  font-family: 'DM Sans', sans-serif;
  font-size: 14.5px;
  font-weight: 500;
  color: var(--ink-mute);
  text-decoration: underline;
  text-underline-offset: 4px;
  text-align: center;
  cursor: pointer;
  transition: color 0.15s;
}
.auth-back-link:hover {
  color: var(--ink-dark);
}

/* ================= QUIZ TAKING & RESULTS ================= */
.quiz-intro-overlay {
  min-height: calc(100vh - 60px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 16px 54px;
  background: var(--bg-tan);
}
.quiz-intro-card {
  width: 100%;
  max-width: 580px;
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 28px;
  padding: 36px 32px 32px;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
  color: var(--ink-dark);
  position: relative;
}
.quiz-intro-icon-wrap {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 16px;
  color: var(--bg-hero);
}
.quiz-intro-title {
  text-align: center;
  color: var(--ink-dark);
  font-family: "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: clamp(22px, 5vw, 26px);
  font-weight: 700;
  line-height: 1.35;
  letter-spacing: -0.01em;
  margin: 0 0 22px;
}
.quiz-intro-guide-heading {
  color: var(--ink-brown);
  font-family: "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: 16px;
  font-weight: 700;
  margin: 0 0 14px;
  text-align: left;
}
.quiz-intro-rules-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 26px;
}
.quiz-intro-rule-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px 16px;
  background: #FFFFFF;
  border: 1.5px solid var(--border-tan);
  border-radius: 16px;
  box-shadow: 0 2px 6px rgba(89, 51, 32, 0.04);
}
.quiz-intro-rule-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 22px;
  flex-shrink: 0;
  margin-top: 1px;
  color: var(--bg-hero);
}
.quiz-intro-rule-text {
  font-family: "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1.55;
  color: var(--ink-dark);
  text-align: left;
  flex: 1;
  overflow-wrap: break-word;
  word-break: break-word;
}
.quiz-intro-actions {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 10px;
}
.quiz-intro-start-btn {
  width: 100%;
  min-height: 52px;
  background: var(--gold-btn);
  color: var(--gold-btn-text);
  border: 2px solid transparent;
  border-radius: 99px;
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'Figtree', sans-serif;
  font-size: 16px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(246, 172, 56, 0.28);
  transition: transform 0.12s, filter 0.15s;
}
.quiz-intro-start-btn:hover {
  filter: brightness(1.05);
}
.quiz-intro-start-btn:active {
  transform: scale(0.98);
}
.quiz-intro-start-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  filter: none;
}
.quiz-intro-cancel-btn {
  width: 100%;
  min-height: 50px;
  background: transparent;
  border: 2px solid var(--border-tan);
  color: var(--ink-dark);
  border-radius: 99px;
  font-family: "sama-malayalam", 'Noto Sans Malayalam', 'Figtree', 'DM Sans', sans-serif;
  font-size: 15px;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.15s, border-color 0.15s;
}
.quiz-intro-cancel-btn:hover {
  background: rgba(217, 200, 172, 0.25);
}
.quiz-intro-cancel-btn:active {
  transform: scale(0.98);
}
@media (max-width: 600px) {
  .quiz-intro-overlay {
    padding: 24px 14px 40px;
    min-height: calc(100vh - 56px);
  }
  .quiz-intro-card {
    padding: 26px 18px 22px;
    border-radius: 20px;
  }
  .quiz-intro-icon-wrap {
    margin-bottom: 12px;
  }
  .quiz-intro-title {
    margin: 0 0 18px;
  }
  .quiz-intro-guide-heading {
    font-size: 14.5px;
    margin: 0 0 12px;
  }
  .quiz-intro-rules-list {
    gap: 10px;
    margin-bottom: 22px;
  }
  .quiz-intro-rule-item {
    padding: 10px 14px;
    gap: 10px;
    border-radius: 14px;
  }
  .quiz-intro-rule-icon {
    width: 20px;
    height: 20px;
  }
  .quiz-intro-rule-text {
    font-size: 13.5px;
    line-height: 1.5;
  }
  .quiz-intro-start-btn {
    min-height: 48px;
    font-size: 15px;
  }
  .quiz-intro-cancel-btn {
    min-height: 46px;
    font-size: 14px;
  }
}
@media (max-width: 360px) {
  .quiz-intro-overlay {
    padding: 16px 10px 32px;
  }
  .quiz-intro-card {
    padding: 20px 14px 18px;
    border-radius: 16px;
  }
  .quiz-intro-title {
    font-size: 19px;
    margin-bottom: 14px;
  }
  .quiz-intro-guide-heading {
    font-size: 13.5px;
    margin-bottom: 10px;
  }
  .quiz-intro-rule-text {
    font-size: 12.8px;
  }
  .quiz-intro-start-btn {
    min-height: 46px;
    font-size: 14px;
  }
  .quiz-intro-cancel-btn {
    min-height: 44px;
    font-size: 13.5px;
  }
}

.quiz-card {
  max-width: 600px;
  margin: 36px auto;
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 28px;
  padding: 28px 24px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.06);
}
.quiz-card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
}
.quiz-q-counter {
  color: var(--bg-hero);
  font-family: 'Figtree', sans-serif;
  font-size: 15px;
  font-weight: 700;
  white-space: nowrap;
}
.quiz-week-label {
  color: var(--ink-mute);
  font-family: 'Figtree', sans-serif;
  font-size: 14px;
  font-weight: 600;
  white-space: nowrap;
}
.quiz-timer-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #FFFFFF;
  border: 1.5px solid var(--border-tan);
  color: var(--ink-brown);
  padding: 4px 12px;
  border-radius: 99px;
  box-shadow: 0 2px 6px rgba(89, 51, 32, 0.05);
  user-select: none;
}
.quiz-timer-pill svg {
  flex-shrink: 0;
  color: var(--bg-hero);
}
.quiz-timer-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--live-red);
  animation: pulse-dot 1.4s infinite;
  flex-shrink: 0;
}
.quiz-timer-digits {
  font-family: 'Nohemi', 'Figtree', sans-serif;
  font-size: 14.5px;
  font-weight: 600;
  letter-spacing: 0.04em;
  font-variant-numeric: tabular-nums;
  line-height: 1;
}
@media (max-width: 480px) {
  .quiz-card-header {
    gap: 6px;
  }
  .quiz-q-counter {
    font-size: 14px;
  }
  .quiz-timer-pill {
    padding: 3px 9px;
    gap: 5px;
  }
  .quiz-timer-digits {
    font-size: 13.5px;
  }
  .quiz-week-label {
    font-size: 13px;
  }
}
@media (max-width: 360px) {
  .quiz-card-header {
    flex-wrap: wrap;
    justify-content: space-between;
  }
  .quiz-timer-pill {
    order: 3;
    width: 100%;
    justify-content: center;
    margin-top: 4px;
  }
}

.quiz-progress-bar {
  height: 8px;
  background: var(--border-tan);
  border-radius: 99px;
  overflow: hidden;
  margin: 12px 0 24px;
}
.quiz-progress-fill {
  height: 100%;
  background: var(--coral-grad);
  transition: width 0.3s ease;
}
.quiz-question-title {
  font-family: "sama-malayalam";
  font-size: 24px;
  font-weight: 700;
  line-height: 1.4;
  color: var(--ink-dark);
  margin-bottom: 22px;
}
.quiz-opt-btn {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  width: 100%;
  text-align: left;
  min-height: 56px;
  padding: 14px 18px;
  margin-bottom: 12px;
  border-radius: 14px;
  border: 2px solid var(--border-tan);
  background: var(--bg-card-light);
  cursor: pointer;
  font-family: "sama-malayalam", 'DM Sans', sans-serif;
  font-weight: 500;
  font-size: 16px;
  color: var(--ink-dark);
  transition: all 0.15s;
}
.quiz-opt-btn:hover {
  background: #F3DFC3;
}
.quiz-opt-btn.selected {
  border-color: var(--bg-hero);
  background: rgba(246, 172, 56, 0.22);
}
.quiz-opt-text {
  flex: 1;
  text-align: left;
  line-height: 1.4;
}
.quiz-opt-check {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--ink-brown);
  flex-shrink: 0;
  animation: tickPop 0.18s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
@keyframes tickPop {
  0% { transform: scale(0.6); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}

.score-display {
  font-family: 'Bricolage Grotesque', sans-serif;
  font-size: 80px;
  font-weight: 800;
  color: var(--bg-hero);
  line-height: 1;
  text-align: center;
  margin: 16px 0;
}

.alert-box {
  border-radius: 14px;
  padding: 12px 16px;
  font-size: 14.5px;
  margin: 14px 0;
  font-family: 'DM Sans', "sama-malayalam", sans-serif;
}
.alert-box.bad,
.alert-box.err {
  background: #FBE4E2;
  color: #B3261E;
  border: 1px solid #F1B9B5;
  line-height: 1.55;
  font-weight: 500;
  text-align: left;
  word-break: break-word;
}
.alert-box.ok {
  background: #DDF3EE;
  color: #14594E;
}
.alert-box.info {
  background: #F0DEB0;
  color: #6F5C44;
}

.sk-bar {
  height: 54px;
  border-radius: 14px;
  background: linear-gradient(90deg, #EADBC5, #FBF7EE, #EADBC5);
  background-size: 200% 100%;
  animation: sk-sh 1.2s infinite;
  margin-bottom: 10px;
}
@keyframes sk-sh {
  to { background-position: -200% 0; }
}

/* ================= COMPREHENSIVE MOBILE RESPONSIVE STYLES ================= */
@media (max-width: 640px) {
  .wrap {
    padding: 0 16px;
  }

  /* Header */
  .header-bar {
    height: 56px;
  }
  nav {
    top: 56px !important;
    max-height: calc(100vh - 56px) !important;
  }
  .logo-btn img:first-child {
    width: 24px;
    height: 28px;
  }
  .logo-divider {
    height: 24px;
  }
  .logo-btn img:last-child {
    width: 54px;
    height: 28px;
  }

  /* Hero Section */
  .hero-section {
    padding: 26px 0 28px;
  }
  .hero-container {
    gap: 12px;
  }
  .hero-status-pill {
    padding: 5px 12px;
    font-size: 13px;
  }
  .hero-title {
    font-size: clamp(34px, 11vw, 52px);
    line-height: 1.15;
  }
  .hero-features {
    gap: 6px;
    padding: 2px 0 6px;
  }
  .hero-feat-row {
    font-size: 13.5px;
    gap: 8px;
    line-height: 1.5;
  }
  .hero-diamond {
    width: 6px;
    height: 6px;
  }
  .hero-countdown-box {
    padding: 12px 14px;
    border-radius: 16px;
    width: fit-content;
    max-width: 100%;
    margin: 4px 0 12px;
  }
  .hero-countdown-sub {
    font-size: 12px;
    gap: 5px;
    margin-bottom: 8px;
  }
  .hero-countdown-timer {
    gap: 5px;
  }
  .cd-tile {
    min-width: 48px;
    padding: 6px 5px;
    border-radius: 10px;
  }
  .cd-num {
    font-size: 19px;
  }
  .cd-unit {
    font-size: 9px;
    letter-spacing: 0.04em;
    margin-top: 3px;
  }
  .cd-sep {
    font-size: 16px;
    margin-bottom: 9px;
  }
  .hero-actions {
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
    width: 100%;
  }
  .hero-actions .btn-gold,
  .hero-actions .btn-outline-white {
    width: 100%;
    min-height: 48px;
    font-size: 15px;
    padding: 0 18px;
    border-radius: 13px;
  }

  /* Winner Banner */
  .winner-section {
    padding: 20px 0 24px;
  }
  .winner-grid {
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .winner-trophy {
    font-size: 32px;
  }
  .winner-sub {
    font-size: 12px;
    margin-bottom: 2px;
  }
  .winner-name {
    font-size: 17.5px;
    line-height: 1.25;
  }
  .winner-place {
    font-size: 12.5px;
  }
  .winner-card,
  .insta-card,
  .wa-card {
    grid-column: auto;
    grid-row: auto;
    width: 100%;
    padding: 16px 18px;
    border-radius: 20px;
    gap: 14px;
  }
  .insta-icon-badge,
  .wa-icon-badge {
    width: 40px;
    height: 40px;
    border-radius: 11px;
  }
  .insta-icon-badge svg,
  .wa-icon-badge svg {
    width: 20px;
    height: 20px;
  }
  .insta-info,
  .wa-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
  }
  .insta-text,
  .wa-text {
    font-size: 13.5px;
    line-height: 1.4;
  }
  .insta-cta,
  .wa-cta {
    font-size: 12.5px;
  }

  @media (max-width: 400px) {
    .winner-card,
    .insta-card,
    .wa-card {
      padding: 14px 14px;
      gap: 12px;
    }
    .insta-icon-badge,
    .wa-icon-badge {
      width: 36px;
      height: 36px;
    }
    .insta-icon-badge svg,
    .wa-icon-badge svg {
      width: 18px;
      height: 18px;
    }
    .insta-text,
    .wa-text {
      font-size: 12.5px;
      line-height: 1.35;
    }
    .insta-cta,
    .wa-cta {
      font-size: 11.5px;
    }
  }

  /* Schedule */
  .schedule-section {
    padding: 28px 0 34px;
  }
  .sec-title {
    font-size: clamp(22px, 5.8vw, 27px);
  }
  .sec-subtitle {
    font-size: 13.5px;
    margin: 2px 0 16px;
  }
  .schedule-grid {
    gap: 12px;
  }
  .wk-card {
    padding: 16px;
    border-radius: 16px;
    min-height: auto;
    gap: 6px;
  }
  .wk-card-title {
    font-size: 18px;
  }
  .wk-card-date {
    font-size: 13.5px;
  }
  .wk-badge {
    margin: 2px 0 4px;
    padding: 3px 10px;
    font-size: 12px;
  }
  .wk-bottom-info {
    margin-top: 6px;
  }
  .wk-winner-name {
    font-size: 14.5px;
  }

  /* Leaderboard */
  .leaderboard-section {
    padding: 30px 0 38px;
  }
  .lb-title {
    font-size: clamp(23px, 5.8vw, 27px);
  }
  .lb-subtitle {
    font-size: 13.5px;
    margin: 2px 0 16px;
  }

  /* 3-Column Olympic Podium Mobile Scaling */
  .podium-container {
    gap: 6px;
    margin: 0 auto 16px;
  }
  .podium-card {
    padding: 10px 4px 12px;
    border-radius: 14px 14px 6px 6px;
  }
  .podium-card.p1 {
    min-height: 134px;
    padding-bottom: 16px;
  }
  .podium-card.p2 {
    min-height: 120px;
    padding-bottom: 12px;
  }
  .podium-card.p3 {
    min-height: 110px;
    padding-bottom: 8px;
  }
  .podium-medal {
    font-size: 26px;
  }
  .podium-rank-num {
    font-size: 20px;
  }
  .podium-name {
    font-size: 12px;
    margin: 4px 0 1px;
    line-height: 1.2;
    word-break: break-word;
    overflow-wrap: anywhere;
  }
  .podium-place {
    font-size: 11px;
    line-height: 1.2;
    word-break: break-word;
    opacity: 0.85;
  }
  .podium-pts {
    font-size: 15.5px;
    margin-top: 4px;
  }

  /* Leaderboard Table */
  .table-card {
    border-radius: 18px;
    padding: 6px 4px;
  }
  .lb-table th {
    padding: 8px 6px;
    font-size: 12px;
  }
  .lb-table td {
    padding: 10px 6px;
  }
  .lb-table td.rank-col {
    width: 44px;
    font-size: 13.5px;
    padding-left: 8px;
  }
  .lb-table td.contestant-col {
    font-size: 13.5px;
  }
  .lb-table td.contestant-col small {
    font-size: 11.5px;
    margin-top: 1px;
  }
  .lb-table td.pts-col {
    width: 70px;
    font-size: 14px;
    padding-right: 8px;
  }

  /* My Rank Bar */
  .me-rank-bar {
    padding: 12px 14px;
    border-radius: 16px;
    gap: 12px;
    margin-top: 14px;
    min-height: 62px;
  }
  .me-rank-badge {
    width: 38px;
    height: 38px;
    font-size: 14px;
  }
  .me-info-title {
    font-size: 13.5px;
  }
  .me-info-sub {
    font-size: 11.5px;
  }
  .me-points-val {
    font-size: 15.5px;
  }

  /* Rules Section */
  .rules-section {
    padding: 28px 0 34px;
  }
  .rules-title {
    font-size: clamp(24px, 6vw, 32px);
  }
  .rules-sub {
    font-size: 13.5px;
    margin: 2px 0 16px;
  }
  .rules-category-title {
    font-size: 15.5px;
    margin: 16px 0 8px;
    gap: 8px;
  }
  .rules-category-title::before {
    width: 3.5px;
    height: 16px;
  }
  .rules-list {
    gap: 8px;
  }
  .rule-item-card {
    padding: 12px 14px;
    border-radius: 14px;
    gap: 10px;
    align-items: flex-start;
  }
  .rule-bullet {
    width: 24px;
    height: 24px;
    font-size: 12px;
    margin-top: 2px;
    flex-shrink: 0;
  }
  .rule-text {
    font-size: 13.5px;
    line-height: 1.55;
    word-break: break-word;
    overflow-wrap: break-word;
  }

  /* Auth Modals (Register / Login / Reset) */
  .auth-wrapper {
    padding: 16px 12px 32px;
  }
  .auth-card {
    padding: 20px 16px;
    border-radius: 20px;
  }
  .auth-card-title {
    font-size: 21px;
    margin-bottom: 14px;
  }
  .auth-tab-list {
    height: 46px;
    border-radius: 12px;
    margin-bottom: 12px;
  }
  .auth-tab-btn {
    font-size: 14.5px;
  }
  .auth-hint-text {
    font-size: 13px;
    margin-bottom: 14px;
  }
  .form-group {
    margin-bottom: 12px;
  }
  .form-label {
    font-size: 13px;
    margin-bottom: 4px;
  }
  .form-input {
    font-size: 16px; /* Crucial for iOS Safari: prevents viewport zooming */
    min-height: 48px;
    padding: 0 12px;
    border-radius: 10px;
  }
  .country-select {
    width: 120px;
    min-width: 110px;
    min-height: 48px;
    font-size: 13.5px;
    padding: 0 8px;
    border-radius: 10px;
  }
  .form-subtext {
    font-size: 12px;
    margin-top: 4px;
  }
  .form-divider {
    margin: 8px -16px 20px -16px;
  }
  .auth-btn-pill {
    min-height: 48px;
    font-size: 15px;
  }
  .auth-back-link {
    font-size: 14px;
    margin-top: 12px;
    padding: 6px 0 2px;
  }
  .forgot-desc {
    font-size: 13.5px;
    margin-bottom: 16px;
    line-height: 1.55;
  }
  .forgot-options-list {
    gap: 12px;
    margin-bottom: 16px;
  }
  .forgot-option-card {
    padding: 12px 14px;
    border-radius: 14px;
    gap: 10px;
    min-height: 52px;
  }
  .forgot-option-main {
    gap: 10px;
  }
  .forgot-option-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
  }
  .forgot-option-title {
    font-size: 13.5px;
  }
  .forgot-note {
    font-size: 12px;
    padding: 4px 8px 0;
  }
  .forgot-email-panel {
    padding: 14px;
    border-radius: 14px;
    margin-top: 8px;
  }
  .forgot-email-panel .auth-btn-pill.primary {
    min-height: 46px;
    font-size: 14.5px;
    margin-top: 8px;
  }

  /* Quiz Taking & Results */
  .quiz-card {
    margin: 14px auto;
    padding: 18px 16px;
    border-radius: 20px;
  }
  .quiz-question-title {
    font-size: 18px;
    margin-bottom: 16px;
  }
  .quiz-opt-btn {
    min-height: 48px;
    padding: 12px 14px;
    font-size: 14.5px;
    border-radius: 12px;
    margin-bottom: 9px;
  }
  .score-display {
    font-size: 52px;
    margin: 8px 0;
  }

  /* Footer */
  footer {
    padding: 24px 16px calc(24px + env(safe-area-inset-bottom, 0px));
    font-size: 12.5px;
  }
}

/* Extra small devices (<= 360px width) */
@media (max-width: 360px) {
  .wrap {
    padding: 0 14px;
  }
  .hero-feat-row {
    font-size: 12.5px;
    gap: 6px;
  }
  .podium-container {
    gap: 4px;
  }
  .podium-card {
    padding: 8px 2px 10px;
  }
  .podium-medal {
    font-size: 22px;
  }
  .podium-rank-num {
    font-size: 17px;
  }
  .podium-name {
    font-size: 11px;
  }
  .podium-pts {
    font-size: 14px;
  }
  .lb-table td.rank-col {
    width: 36px;
    font-size: 12.5px;
    padding-left: 4px;
  }
  .lb-table td.pts-col {
    width: 62px;
    font-size: 12.5px;
    padding-right: 4px;
  }
  .country-select {
    width: 105px;
    min-width: 95px;
    font-size: 12px;
    padding: 0 4px;
  }
  .rule-item-card {
    padding: 10px 10px;
    gap: 8px;
  }
  .rule-text {
    font-size: 12.5px;
  }
  .qa-tab-btn {
    padding: 7px 12px;
    font-size: 12.5px;
    min-height: 36px;
  }
  .forgot-option-card {
    padding: 10px 8px;
    gap: 6px;
  }
  .forgot-option-main {
    gap: 8px;
  }
  .forgot-option-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
  }
  .forgot-option-title {
    font-size: 12px;
    line-height: 1.35;
  }
  .forgot-option-arrow svg {
    width: 15px;
    height: 15px;
  }
}

/* Kiosk responsive layout & table polish */
.kiosk-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.kiosk-shell > main {
  flex: 1;
}
.table-card {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}
@media (max-width: 640px) {
  .auth-wrapper {
    padding: 20px 14px 40px;
  }
  .auth-card {
    padding: 22px 18px;
    border-radius: 22px;
  }
  .auth-card-title {
    font-size: 22px;
    margin-bottom: 10px;
  }
  .lb-table th, .lb-table td {
    padding: 12px 10px;
    font-size: 13.5px;
  }
  .quiz-card {
    padding: 20px 16px;
    border-radius: 22px;
  }
}
</style>
</head>
<body>
<div id="root"></div>

<script>
window.INITIAL_DATA = {
    leaderboard: @json($leaderboard),
    csrfToken: @json($csrfToken),
    bannerUrl: @json(file_exists(public_path('images/quiz/award-banner.jpg')) ? asset('images/quiz/award-banner.jpg') . '?v=' . filemtime(public_path('images/quiz/award-banner.jpg')) : '')
};
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/umd/react-dom.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/htm@3.1.1/dist/htm.umd.js"></script>
@verbatim
<script>
const { useState, useEffect, useCallback, useRef } = React;
const html = htm.bind(React.createElement);

const CSRF_TOKEN = window.INITIAL_DATA?.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
const OPTION_LETTERS = ['A', 'B', 'C', 'D'];

async function apiFetch(url, options = {}) {
  const headers = {
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
    ...(CSRF_TOKEN ? { 'X-CSRF-TOKEN': CSRF_TOKEN } : {}),
    ...options.headers,
  };

  const res = await fetch(url, { ...options, headers, credentials: 'same-origin' });
  const data = await res.json().catch(() => ({}));

  if (!res.ok) {
    const err = new Error(data.message || 'ഒരു പിശക് സംഭവിച്ചു. ദയവായി വീണ്ടും ശ്രമിക്കുക.');
    err.code = data.code || 'ERROR';
    err.status = res.status;
    throw err;
  }

  return data;
}

const kioskApi = {
  leaderboard: () => apiFetch('/kiosk/api/leaderboard'),
  start: (payload) => apiFetch('/kiosk/api/start', {
    method: 'POST',
    body: JSON.stringify(payload),
  }),
  submit: (attemptToken, answers) => apiFetch('/kiosk/api/submit', {
    method: 'POST',
    body: JSON.stringify({ attempt_token: attemptToken, answers }),
  }),
};

function fmtTimer(ms) {
  const totalSec = Math.max(0, ms) / 1000;
  const mins = Math.floor(totalSec / 60);
  const secs = Math.floor(totalSec % 60);
  const tenths = Math.floor((ms % 1000) / 100);
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}.${tenths}`;
}

function CheckTickIcon({ size = 20, color = "currentColor" }) {
  return html`
    <svg width=${size} height=${size} viewBox="0 0 24 24" fill="none" stroke=${color} strokeWidth="2.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
      <polyline points="20 6 9 17 4 12"/>
    </svg>
  `;
}

function Header({ onGo }) {
  const [open, setOpen] = useState(false);

  return html`
    <header>
      <div className="wrap header-bar">
        <button className="logo-btn" onClick=${() => onGo("top")} aria-label="Aslam Quran Award Home">
          <img src="/images/quiz/logo_icon.svg" alt="Award Logo Icon" width="28" height="32"/>
          <div className="logo-divider"></div>
          <img src="/images/quiz/logo_text.svg" alt="Award Logo Text" width="62" height="32"/>
        </button>

        <div className="header-actions">
          <button className="burger" onClick=${() => setOpen(!open)} aria-expanded=${open} aria-label="Toggle navigation">
            ${open ? "✕ Close" : "☰ Menu"}
          </button>
        </div>

        <nav className=${open ? "open" : ""}>
          <a href="#top" onClick=${(e) => { e.preventDefault(); setOpen(false); onGo("top"); }}>Home</a>
          <button onClick=${() => { setOpen(false); onGo("leaderboard"); }}>Leaderboard</button>
          <button onClick=${() => { setOpen(false); onGo("rules"); }}>Rules</button>
        </nav>
      </div>
    </header>
  `;
}

function Hero({ onStart, onGoRules }) {
  return html`
    <section className="hero-section" id="top">
      <div className="wrap hero-container">
        <div className="hero-status-pill">
          <div className="dot-pulse"></div>
          Quiz is Live · Final Round
        </div>

        <h1 className="hero-title">തിബ്‌യാൻ</h1>

        <div className="hero-features">
          <div className="hero-feat-row">
            <span>ഖുർആൻ കോമ്പറ്റീഷൻ ഫൈനൽ റൗണ്ട്</span>
            <span className="hero-diamond"></span>
            <span>ലൈവ് ക്വിസ്</span>
            <span className="hero-diamond"></span>
            <span>3 ചോദ്യങ്ങൾ</span>
          </div>
          <div className="hero-feat-row">
            <span>ഓരോ ശരിയുത്തരത്തിനും 10 പോയിന്റ്</span>
            <span className="hero-diamond"></span>
            <span>വേഗതയേറിയ വിജയികൾക്ക് മുൻഗണന</span>
          </div>
        </div>

        <div className="hero-actions" style=${{ marginTop: 28 }}>
          <button className="btn-gold" onClick=${onStart}>
            ക്വിസ് ആരംഭിക്കുക →
          </button>
          <button className="btn-outline-white" onClick=${onGoRules}>
            View Quiz rules
          </button>
        </div>
      </div>
    </section>
  `;
}

function Leaderboard({ data, loading, lastAttemptId, onStart }) {
  const top = data?.top || [];
  const totalParticipants = data?.total_participants || 0;
  const rank1 = top[0] || null;
  const rank2 = top[1] || null;
  const rank3 = top[2] || null;
  const hasContestants = top.length > 0;

  return html`
    <section className="leaderboard-section" id="leaderboard">
      <div className="wrap">
        <h2 className="lb-title">Leaderboard</h2>
        <p className="lb-subtitle">
          Final Round Rankings ${totalParticipants > 0 ? `· ${totalParticipants} Participants` : ''}
        </p>

        ${loading ? html`<div className="table-card" style=${{ padding: 32, textAlign: "center", color: "var(--ink-mute)" }}>Loading leaderboard…</div>` : html`
          <div>
            <div className="podium-container">
              <div className="podium-card p2">
                <div className="podium-rank-num">2</div>
                <div className="podium-name">${rank2 ? rank2.name : "രണ്ടാം സ്ഥാനം"}</div>
                <div className="podium-place">${rank2 ? rank2.place : "2nd Rank"}</div>
                <div className="podium-pts">${rank2 ? rank2.points : "—"}</div>
              </div>

              <div className="podium-card p1">
                <div className="podium-medal">🥇</div>
                <div className="podium-name">${rank1 ? rank1.name : "ഒന്നാം സ്ഥാനം"}</div>
                <div className="podium-place">${rank1 ? rank1.place : "1st Rank"}</div>
                <div className="podium-pts">${rank1 ? rank1.points : "—"}</div>
              </div>

              <div className="podium-card p3">
                <div className="podium-rank-num">3</div>
                <div className="podium-name">${rank3 ? rank3.name : "മൂന്നാം സ്ഥാനം"}</div>
                <div className="podium-place">${rank3 ? rank3.place : "3rd Rank"}</div>
                <div className="podium-pts">${rank3 ? rank3.points : "—"}</div>
              </div>
            </div>

            ${hasContestants ? html`
              <div className="table-card">
                <table className="lb-table">
                  <thead>
                    <tr>
                      <th style=${{ width: "90px" }}>Rank</th>
                      <th>Contestant</th>
                      <th className="num" style=${{ width: "120px" }}>Points</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${top.map(u => html`
                      <tr key=${u.id} className=${lastAttemptId && u.id === lastAttemptId ? "is-me" : ""}>
                        <td className="rank-col">${u.rank}</td>
                        <td className="contestant-col">
                          <div>${u.name}</div>
                          <small>${u.place || ""}</small>
                        </td>
                        <td className="pts-col">${u.points}</td>
                      </tr>
                    `)}
                  </tbody>
                </table>
              </div>
            ` : html`
              <div className="table-card" style=${{ padding: "34px 20px", textAlign: "center" }}>
                <div style=${{ fontSize: "38px", marginBottom: "8px" }}>🏆</div>
                <p style=${{ fontSize: "14px", color: "var(--ink-mute)", maxWidth: "460px", margin: "0 auto 18px", lineHeight: "1.6" }}>
                  തിബ്‌യാൻ ഫൈനൽ റൗണ്ട് ക്വിസിൽ പങ്കെടുക്കുന്നതോടെ മത്സരാർത്ഥികളുടെ സ്കോറും സമയവും റാങ്കും ഇവിടെ തത്സമയം ലഭ്യമാകും!
                </p>
                <button className="btn-gold" style=${{ minHeight: "44px", padding: "0 22px", fontSize: "14.5px" }} onClick=${onStart}>
                  ഇപ്പോൾ ക്വിസ് ആരംഭിക്കുക
                </button>
              </div>
            `}
          </div>
        `}
      </div>
    </section>
  `;
}

function AwardBanner() {
  const bannerUrl = window.INITIAL_DATA?.bannerUrl;
  if (!bannerUrl) return null;
  return html`
    <section className="award-banner-section" aria-label="AP Aslam Holy Qur'an Award 2026">
      <div className="wrap">
        <div className="award-banner-card">
          <img src=${bannerUrl} alt="AP Aslam Holy Qur'an Award 2026" className="award-banner-img" loading="lazy"/>
        </div>
      </div>
    </section>
  `;
}

const KIOSK_RULES = [
  { num: 1, text: "മത്സരാർത്ഥികൾ അവരുടെ പേരും ഫോൺ നമ്പറും സ്ഥലവും നൽകി ക്വിസ് ആരംഭിക്കേണ്ടതാണ്." },
  { num: 2, text: "ഓരോ മത്സരാർത്ഥിക്കും ക്രമരഹിതമായി തിരഞ്ഞെടുത്ത (Shuffled) 3 ചോദ്യങ്ങൾ ഉണ്ടായിരിക്കും." },
  { num: 3, text: "ഓരോ ശരിയുത്തരത്തിനും 10 പോയിന്റ് വീതം ആകെ 30 പോയിന്റ് ലഭിക്കും." },
  { num: 4, text: "ക്വിസ് ആരംഭിക്കുന്നത് മുതൽ സബ്മിറ്റ് ചെയ്യുന്നത് വരെയുള്ള സമയം കൃത്യമായി രേഖപ്പെടുത്തും. ഒരേ പോയിന്റ് ലഭിക്കുന്നവരിൽ കുറഞ്ഞ സമയത്തിനുള്ളിൽ പൂർത്തിയാക്കിയവർക്കായിരിക്കും ഉയർന്ന റാങ്ക്." },
];

function QuizRules() {
  return html`
    <section className="rules-section" id="rules">
      <div className="wrap">
        <h2 className="rules-title">Quiz rules</h2>
        <div className="rules-list" style=${{ marginTop: 18 }}>
          ${KIOSK_RULES.map(rule => html`
            <div key=${rule.num} className="rule-item-card">
              <div className="rule-bullet">${rule.num}</div>
              <div className="rule-text">${rule.text}</div>
            </div>
          `)}
        </div>
      </div>
    </section>
  `;
}

function ParticipantModal({ onStarted, onCancel }) {
  const [name, setName] = useState("");
  const [phone, setPhone] = useState("");
  const [place, setPlace] = useState("");
  const [busy, setBusy] = useState(false);
  const [err, setErr] = useState("");

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErr("");
    if (name.trim().length < 2) {
      setErr("ദയവായി നിങ്ങളുടെ പേര് നൽകുക.");
      return;
    }
    if (phone.trim().length < 6) {
      setErr("ദയവായി ശരിയായ ഫോൺ നമ്പർ നൽകുക.");
      return;
    }

    setBusy(true);
    try {
      const data = await kioskApi.start({
        name: name.trim(),
        phone: phone.trim(),
        place: place.trim() || null,
      });
      onStarted(data, { name: name.trim(), phone: phone.trim(), place: place.trim() });
    } catch (error) {
      setErr(error.message || "ക്വിസ് ആരംഭിക്കാൻ സാധിച്ചില്ല.");
      setBusy(false);
    }
  };

  return html`
    <div className="auth-wrapper">
      <div className="auth-card">
        <h2 className="auth-card-title">മത്സരാർത്ഥിയുടെ വിവരങ്ങൾ</h2>
        <p className="auth-hint-text" style=${{ color: "var(--ink-mute)", marginBottom: 20 }}>
          ക്വിസ് ആരംഭിക്കാൻ താഴെ പറയുന്ന വിവരങ്ങൾ നൽകുക. ആകെ 3 ചോദ്യങ്ങളാണ് ഉണ്ടായിരിക്കുക.
        </p>

        <form onSubmit=${handleSubmit}>
          <div className="form-group">
            <label className="form-label" htmlFor="kiosk-name">പേര് (Full Name) *</label>
            <input
              id="kiosk-name"
              type="text"
              className="form-input"
              placeholder="നിങ്ങളുടെ പേര് നൽകുക"
              value=${name}
              onInput=${e => setName(e.target.value)}
              autoFocus
              required
            />
          </div>

          <div className="form-group">
            <label className="form-label" htmlFor="kiosk-phone">ഫോൺ നമ്പർ (Phone Number) *</label>
            <input
              id="kiosk-phone"
              type="tel"
              className="form-input"
              placeholder="ഉദാ: 9876543210"
              value=${phone}
              onInput=${e => { setPhone(e.target.value); if (err) setErr(""); }}
              required
            />
          </div>

          <div className="form-group">
            <label className="form-label" htmlFor="kiosk-place">സ്ഥലം (Place / Locality)</label>
            <input
              id="kiosk-place"
              type="text"
              className="form-input"
              placeholder="ഉദാ: കോഴിക്കോട്"
              value=${place}
              onInput=${e => setPlace(e.target.value)}
            />
          </div>

          ${err ? html`<div className="alert-box bad" role="alert" style=${{ marginBottom: 14 }}>⚠️ ${err}</div>` : null}

          <button type="submit" className="auth-btn-pill primary" disabled=${busy}>
            ${busy ? "ക്വിസ് തയ്യാറാക്കുന്നു…" : "ക്വിസ് ആരംഭിക്കുക →"}
          </button>

          <button type="button" className="auth-back-link" onClick=${onCancel}>
            തിരികെ പോകുക
          </button>
        </form>
      </div>
    </div>
  `;
}

function QuizTaking({ quizData, participant, onFinish, onExit }) {
  const [questions] = useState(() => {
    return (quizData.questions || []).map(q => {
      const indexed = (q.options || []).map((text, originalIndex) => ({
        text,
        letter: OPTION_LETTERS[originalIndex],
      }));
      for (let j = indexed.length - 1; j > 0; j--) {
        const k = Math.floor(Math.random() * (j + 1));
        [indexed[j], indexed[k]] = [indexed[k], indexed[j]];
      }
      return { ...q, shuffledOptions: indexed };
    });
  });

  const [idx, setIdx] = useState(0);
  const [answers, setAnswers] = useState({});
  const [busy, setBusy] = useState(false);
  const [err, setErr] = useState("");
  const [elapsedMs, setElapsedMs] = useState(0);
  const startPerfRef = useRef(performance.now());

  useEffect(() => {
    startPerfRef.current = performance.now();
    const timer = setInterval(() => {
      setElapsedMs(Math.max(0, performance.now() - startPerfRef.current));
    }, 100);
    return () => clearInterval(timer);
  }, [quizData.attempt_token]);

  const q = questions[idx];
  if (!q) return null;

  const isLast = idx === questions.length - 1;
  const selectedLetter = answers[q.id];

  const handleNext = async () => {
    if (!isLast) {
      setIdx(idx + 1);
      return;
    }

    setBusy(true);
    setErr("");
    try {
      const res = await kioskApi.submit(quizData.attempt_token, answers);
      onFinish(res);
    } catch (e) {
      setErr(e.message || "സബ്മിറ്റ് ചെയ്യുന്നതിൽ പിശക് സംഭവിച്ചു.");
      setBusy(false);
    }
  };

  return html`
    <div className="wrap" style=${{ paddingTop: 28, paddingBottom: 48 }}>
      <div className="quiz-card">
        <div className="quiz-card-header">
          <b className="quiz-q-counter">ചോദ്യം ${idx + 1} / ${questions.length}</b>

          <span className="quiz-week-label">${participant?.name || "തിബ്‌യാൻ"}</span>
        </div>

        <div className="quiz-progress-bar">
          <div className="quiz-progress-fill" style=${{ width: ((idx + 1) / questions.length * 100) + "%" }}></div>
        </div>

        <h3 className="quiz-question-title">${q.text}</h3>

        <div>
          ${q.shuffledOptions.map(opt => html`
            <button
              key=${opt.letter}
              type="button"
              className=${"quiz-opt-btn " + (selectedLetter === opt.letter ? "selected" : "")}
              onClick=${() => setAnswers(prev => ({ ...prev, [q.id]: opt.letter }))}
            >
              <span className="quiz-opt-text">${opt.text}</span>
              ${selectedLetter === opt.letter ? html`
                <span className="quiz-opt-check" aria-hidden="true">
                  <${CheckTickIcon} size=${22} color="var(--ink-brown)"/>
                </span>
              ` : null}
            </button>
          `)}
        </div>

        ${err ? html`<div className="alert-box bad" role="alert" style=${{ marginTop: 12 }}>⚠️ ${err}</div>` : null}

        <button
          type="button"
          className="auth-btn-pill primary"
          onClick=${handleNext}
          disabled=${!selectedLetter || busy}
        >
          ${busy ? "സബ്മിറ്റ് ചെയ്യുന്നു…" : isLast ? "Submit Quiz" : "അടുത്ത ചോദ്യം →"}
        </button>

        <button type="button" className="auth-back-link" onClick=${onExit}>
          ക്വിസ് റദ്ദാക്കുക
        </button>
      </div>
    </div>
  `;
}

function QuizResultView({ result, onLeaderboard, onNextParticipant }) {
  return html`
    <div className="wrap" style=${{ paddingTop: 28, paddingBottom: 48 }}>
      <div className="quiz-card" style=${{ textAlign: "center" }}>
        <div style=${{ color: "var(--ink-mute)", fontSize: 15, fontWeight: 600 }}>
          ${result.participant_name} · നിങ്ങളുടെ സ്കോർ
        </div>

        <div className="score-display">
          ${result.score}<span style=${{ fontSize: 32, opacity: 0.6 }}>/${result.max_score}</span>
        </div>

        <p style=${{ fontSize: 16, color: "var(--ink-dark)", margin: "8px 0 12px" }}>
          ${result.total_questions}-ൽ <b>${result.correct_count}</b> ചോദ്യങ്ങൾക്ക് ശരിയുത്തരം നൽകി.
        </p>

        <div style=${{
          display: "inline-flex",
          gap: "12px",
          flexWrap: "wrap",
          justifyContent: "center",
          margin: "8px 0 18px"
        }}>
          <span style=${{
            background: "var(--badge-done-bg)",
            color: "var(--badge-done-text)",
            padding: "8px 16px",
            borderRadius: "99px",
            fontWeight: 700,
            fontSize: "14px"
          }}>
            🏆 നിലവിലെ റാങ്ക്: #${result.rank}
          </span>
        </div>

        ${result.correct_count === result.total_questions ? html`
          <div className="alert-box ok" style=${{ marginBottom: 16 }}>
            🎉 അഭിനന്ദനങ്ങൾ! നിങ്ങൾ മുഴുവൻ ചോദ്യങ്ങൾക്കും ശരിയുത്തരം നൽകിയിരിക്കുന്നു!
          </div>
        ` : null}

        <div style=${{ display: "flex", flexDirection: "column", gap: 10, marginTop: 10 }}>
          <button type="button" className="auth-btn-pill primary" onClick=${onNextParticipant}>
            അടുത്ത മത്സരാർത്ഥി (Start New Quiz) →
          </button>
          <button type="button" className="auth-back-link" onClick=${onLeaderboard}>
            Leaderboard കാണുക
          </button>
        </div>
      </div>
    </div>
  `;
}

function App() {
  const [view, setView] = useState("home"); // 'home' | 'entry' | 'quiz' | 'result'
  const [leaderboard, setLeaderboard] = useState(window.INITIAL_DATA?.leaderboard || { top: [], total_participants: 0 });
  const [lbLoading, setLbLoading] = useState(false);
  const [quizData, setQuizData] = useState(null);
  const [participant, setParticipant] = useState(null);
  const [result, setResult] = useState(null);
  const [lastAttemptId, setLastAttemptId] = useState(null);

  const refreshLeaderboard = useCallback(async () => {
    setLbLoading(true);
    try {
      const data = await kioskApi.leaderboard();
      setLeaderboard(data);
    } catch (e) {
      // Keep existing leaderboard on transient error
    } finally {
      setLbLoading(false);
    }
  }, []);

  const scrollTo = (id) => {
    setView("home");
    setTimeout(() => {
      const el = document.getElementById(id);
      if (el) el.scrollIntoView({ behavior: "smooth" });
    }, 60);
  };

  const handleQuizStarted = (data, person) => {
    setQuizData(data);
    setParticipant(person);
    setResult(null);
    setView("quiz");
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  const handleQuizFinished = (res) => {
    setResult(res);
    setLastAttemptId(res.id);
    setView("result");
    refreshLeaderboard();
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  const openEntry = () => {
    setView("entry");
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  return html`
    <div className="kiosk-shell">
      <${Header} onGo=${scrollTo}/>

      <main>
        ${view === "entry" ? html`
          <${ParticipantModal}
            onStarted=${handleQuizStarted}
            onCancel=${() => setView("home")}
          />
        ` : view === "quiz" && quizData ? html`
          <${QuizTaking}
            quizData=${quizData}
            participant=${participant}
            onFinish=${handleQuizFinished}
            onExit=${() => setView("home")}
          />
        ` : view === "result" && result ? html`
          <${QuizResultView}
            result=${result}
            onLeaderboard=${() => scrollTo("leaderboard")}
            onNextParticipant=${() => {
              setQuizData(null);
              setParticipant(null);
              setResult(null);
              openEntry();
            }}
          />
        ` : html`
          <${Hero} onStart=${openEntry} onGoRules=${() => scrollTo("rules")}/>
          <${Leaderboard}
            data=${leaderboard}
            loading=${lbLoading}
            lastAttemptId=${lastAttemptId}
            onStart=${openEntry}
          />
          <${AwardBanner}/>
          <${QuizRules}/>
        `}
      </main>

      <footer>© 2026 AP Aslam Holy Qur’an Award. All rights reserved.</footer>
    </div>
  `;
}

ReactDOM.createRoot(document.getElementById('root')).render(html`<${App}/>`);
</script>
@endverbatim
</body>
</html>
