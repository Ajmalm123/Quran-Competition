<!DOCTYPE html>
<html lang="ml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ $csrfToken }}">
<title>തിബ്‌യാൻ - ഫൈനൽ റൗണ്ട് ഖുർആൻ ക്വിസ്</title>
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/quiz/favicon.png') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/quiz/logo_icon.svg') }}">
<link rel="alternate icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://use.typekit.net/pcp3wlv.css">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&display=swap" rel="stylesheet">

<style>
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Regular.ttf') }}") format('truetype');
  font-weight: 400; font-style: normal; font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Medium.ttf') }}") format('truetype');
  font-weight: 500; font-style: normal; font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-SemiBold.ttf') }}") format('truetype');
  font-weight: 600; font-style: normal; font-display: swap;
}
@font-face {
  font-family: 'Nohemi';
  src: url("{{ asset('fonts/Nohemi-Bold.ttf') }}") format('truetype');
  font-weight: 700; font-style: normal; font-display: swap;
}

:root {
  --bg-header: #F6EEE1;
  --bg-hero: #854D3A;
  --bg-tan: #F7F0E3;
  --bg-schedule: #F3DFC3;
  --bg-leaderboard: #4B332B;
  --bg-card: #FBF7EE;
  --border-tan: #D9C8AC;
  --border-card: #BDA585;
  --ink-dark: #17130F;
  --ink-brown: #593320;
  --ink-mute: #6F5C44;
  --gold-btn: #F6AC38;
  --gold-btn-text: #593320;
  --podium-gold: linear-gradient(180deg, #E5B541 0%, #BA721A 100%);
  --podium-silver: linear-gradient(180deg, #B1B9C2 0%, #646A72 100%);
  --podium-bronze: linear-gradient(180deg, #E6A668 0%, #9D5E22 100%);
  --me-grad: linear-gradient(172deg, #FFD0AA 0%, #EBAD7B 100%);
  --badge-done-bg: #DDEBDD;
  --badge-done-text: #14594E;
}

*, *::before, *::after {
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}

html, body {
  margin: 0;
  padding: 0;
  background: var(--bg-tan);
  color: var(--ink-dark);
  font-family: -apple-system, BlinkMacSystemFont, 'DM Sans', "sama-malayalam", 'Noto Sans Malayalam', sans-serif;
  -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4 {
  margin: 0;
  font-family: 'Nohemi', "sama-malayalam", sans-serif;
}

button, input {
  font: inherit;
  color: inherit;
}

:focus-visible {
  outline: 3px solid var(--gold-btn);
  outline-offset: 2px;
}

/* ================= KIOSK SINGLE-SCREEN SHELL ================= */
.kiosk-shell {
  height: 100dvh;
  max-height: 100dvh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* Compact Top Bar with Start Quiz CTA */
.kiosk-header {
  flex: 0 0 auto;
  background: var(--bg-header);
  border-bottom: 1px solid var(--border-tan);
  min-height: 64px;
  padding: 8px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.header-brand {
  display: flex;
  align-items: center;
  gap: 14px;
  min-width: 0;
}

.logo-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: none;
  border: 0;
  padding: 0;
  cursor: pointer;
  flex-shrink: 0;
}
.logo-divider {
  width: 1px;
  height: 24px;
  background: var(--border-tan);
}

.header-title-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: "sama-malayalam", 'Nohemi', sans-serif;
  font-weight: 700;
  font-size: 16px;
  color: var(--ink-brown);
  white-space: nowrap;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-shrink: 0;
}

.dot-pulse {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #16A34A;
  box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.5);
  animation: pulseDot 1.8s infinite;
  flex-shrink: 0;
}
@keyframes pulseDot {
  0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.5); }
  70% { box-shadow: 0 0 0 7px rgba(22, 163, 74, 0); }
  100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
}

.count-pill {
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  color: var(--ink-mute);
  font-size: 12.5px;
  font-weight: 600;
  padding: 7px 13px;
  border-radius: 99px;
}

.btn-gold-header {
  min-height: 44px;
  padding: 0 22px;
  border: 0;
  border-radius: 99px;
  background: var(--gold-btn);
  color: var(--gold-btn-text);
  font-family: 'DM Sans', "sama-malayalam", sans-serif;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 6px 16px rgba(133, 77, 58, 0.18);
  transition: transform 0.15s, filter 0.15s;
  white-space: nowrap;
}
.btn-gold-header:hover {
  transform: translateY(-1px);
  filter: brightness(1.04);
}
.btn-gold-header:active {
  transform: translateY(0);
}

/* Main Full-Width Leaderboard Container (Zero Scroll on Desktop/Kiosk) */
.kiosk-main {
  flex: 1 1 auto;
  min-height: 0;
  display: flex;
  flex-direction: column;
}

.leaderboard-stage {
  flex: 1 1 auto;
  min-height: 0;
  display: flex;
  flex-direction: column;
  padding: 16px 24px;
  max-width: 1280px;
  width: 100%;
  margin: 0 auto;
}

/* Leaderboard Panel */
.lb-panel {
  flex: 1 1 auto;
  background: var(--bg-leaderboard);
  border-radius: 26px;
  padding: 18px 22px;
  display: flex;
  flex-direction: column;
  min-height: 0;
  overflow: hidden;
  box-shadow: 0 14px 32px rgba(75, 51, 43, 0.14);
}

.lb-panel-head {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 12px;
  flex: 0 0 auto;
}
.lb-panel-title {
  font-family: 'Nohemi', sans-serif;
  font-size: 22px;
  font-weight: 700;
  color: #FFFFFF;
}
.lb-panel-sub {
  font-size: 12.5px;
  color: rgba(255, 247, 235, 0.72);
}

/* Compact Modern Stepped Podium (2nd - 1st - 3rd) */
.podium-strip {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  align-items: end;
  gap: 10px;
  margin-bottom: 12px;
  flex: 0 0 auto;
}

.podium-tile {
  border-radius: 18px 18px 14px 14px;
  padding: 10px 12px;
  color: #FFFFFF;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  gap: 3px;
  min-width: 0;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
  border: 1px solid rgba(255, 255, 255, 0.18);
}
.podium-tile.p1 {
  background: var(--podium-gold);
  min-height: 98px;
  padding-top: 10px;
}
.podium-tile.p2 {
  background: var(--podium-silver);
  min-height: 82px;
}
.podium-tile.p3 {
  background: var(--podium-bronze);
  min-height: 70px;
}

.podium-top-row {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.podium-badge {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.24);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-family: 'Nohemi', sans-serif;
  font-weight: 700;
  font-size: 13px;
  flex-shrink: 0;
}

.podium-pts {
  font-family: 'Nohemi', sans-serif;
  font-weight: 800;
  font-size: 20px;
  line-height: 1;
  flex-shrink: 0;
}

.podium-meta {
  min-width: 0;
  width: 100%;
}
.podium-name {
  font-weight: 700;
  font-size: 14px;
  line-height: 1.25;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.podium-place {
  font-size: 11px;
  opacity: 0.88;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Ranks 4-20 Two-Column Fit Grid */
.lb-list-wrap {
  flex: 1 1 auto;
  min-height: 0;
  background: var(--bg-card);
  border-radius: 18px;
  padding: 10px 12px;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.lb-two-col {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 6px 14px;
  align-content: start;
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
}

.lb-row-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 6px 10px;
  border-radius: 10px;
  background: #FFFFFF;
  border: 1px solid rgba(217, 200, 172, 0.55);
  min-width: 0;
}
.lb-row-item.is-me {
  background: var(--me-grad);
  border-color: var(--bg-hero);
}

.lb-row-rank {
  width: 26px;
  height: 26px;
  border-radius: 8px;
  background: var(--bg-schedule);
  color: var(--ink-brown);
  font-family: 'Nohemi', sans-serif;
  font-weight: 700;
  font-size: 12.5px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.lb-row-info {
  min-width: 0;
  flex: 1;
}
.lb-row-name {
  font-weight: 600;
  font-size: 13.5px;
  color: var(--ink-dark);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.lb-row-place {
  font-size: 11px;
  color: var(--ink-mute);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.lb-row-pts {
  font-family: 'Nohemi', sans-serif;
  font-weight: 700;
  font-size: 15px;
  color: var(--ink-brown);
  flex-shrink: 0;
}

.lb-empty {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 24px;
  color: var(--ink-mute);
}

/* ================= CENTERED ENTRY / QUIZ / RESULT VIEWS ================= */
.center-stage {
  flex: 1 1 auto;
  min-height: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  overflow-y: auto;
}

.stage-card {
  width: 100%;
  max-width: 520px;
  background: var(--bg-card);
  border: 1px solid var(--border-tan);
  border-radius: 26px;
  padding: 26px 28px;
  box-shadow: 0 18px 40px rgba(75, 51, 43, 0.1);
}

.stage-title {
  font-family: 'Nohemi', "sama-malayalam", sans-serif;
  font-size: 24px;
  font-weight: 700;
  color: var(--ink-dark);
  margin-bottom: 6px;
}
.stage-sub {
  font-size: 14px;
  color: var(--ink-mute);
  margin: 0 0 18px;
  line-height: 1.5;
}

.form-group {
  margin-bottom: 14px;
}
.form-label {
  display: block;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--ink-dark);
  margin-bottom: 5px;
}
.form-input {
  width: 100%;
  min-height: 48px;
  border-radius: 12px;
  border: 2px solid var(--border-tan);
  background: #FFFFFF;
  padding: 0 14px;
  font-size: 16px;
  color: var(--ink-dark);
  transition: border-color 0.15s, box-shadow 0.15s;
}
.form-input:focus {
  border-color: var(--bg-hero);
  outline: none;
  box-shadow: 0 0 0 3px rgba(133, 77, 58, 0.12);
}

.auth-btn-pill {
  width: 100%;
  min-height: 50px;
  border: 0;
  border-radius: 99px;
  font-weight: 700;
  font-size: 15.5px;
  cursor: pointer;
  transition: transform 0.12s, opacity 0.15s;
}
.auth-btn-pill.primary {
  background: var(--gold-btn);
  color: var(--gold-btn-text);
  box-shadow: 0 6px 16px rgba(246, 172, 56, 0.28);
}
.auth-btn-pill:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.auth-back-link {
  display: block;
  width: 100%;
  background: none;
  border: 0;
  margin-top: 10px;
  padding: 8px;
  color: var(--ink-mute);
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: underline;
}

.alert-box {
  border-radius: 12px;
  padding: 11px 14px;
  font-size: 14px;
  margin: 12px 0;
  line-height: 1.5;
  font-weight: 500;
  word-break: break-word;
}
.alert-box.bad {
  background: #FBE4E2;
  color: #B3261E;
  border: 1px solid #F1B9B5;
}
.alert-box.ok {
  background: var(--badge-done-bg);
  color: var(--badge-done-text);
}

/* Quiz Taking Elements */
.quiz-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}
.quiz-q-counter {
  font-size: 14.5px;
  color: var(--ink-brown);
}
.quiz-week-label {
  font-size: 13px;
  font-weight: 600;
  color: var(--ink-mute);
  background: var(--bg-schedule);
  padding: 4px 12px;
  border-radius: 99px;
}
.quiz-progress-bar {
  height: 7px;
  background: var(--border-tan);
  border-radius: 99px;
  overflow: hidden;
  margin-bottom: 18px;
}
.quiz-progress-fill {
  height: 100%;
  background: var(--bg-hero);
  border-radius: 99px;
  transition: width 0.25s ease;
}
.quiz-question-title {
  font-family: "sama-malayalam", 'Nohemi', sans-serif;
  font-size: 19px;
  font-weight: 700;
  line-height: 1.45;
  color: var(--ink-dark);
  margin-bottom: 16px;
}
.quiz-opt-btn {
  width: 100%;
  text-align: left;
  background: #FFFFFF;
  border: 2px solid var(--border-tan);
  border-radius: 14px;
  padding: 13px 16px;
  margin-bottom: 10px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  font-size: 15px;
  font-weight: 500;
  transition: border-color 0.15s, background 0.15s;
}
.quiz-opt-btn:hover {
  border-color: var(--border-card);
}
.quiz-opt-btn.selected {
  border-color: var(--bg-hero);
  background: var(--bg-schedule);
  font-weight: 700;
  color: var(--ink-brown);
}
.score-display {
  font-family: 'Nohemi', sans-serif;
  font-size: clamp(42px, 8vw, 56px);
  font-weight: 800;
  color: var(--bg-hero);
  line-height: 1.05;
  margin: 8px 0;
}

/* ================= RESPONSIVE (MOBILE, TABLET, KIOSK, DESKTOP) ================= */
/* Large Kiosk / Wide Desktop (1440px+) */
@media (min-width: 1440px) {
  .leaderboard-stage {
    max-width: 1380px;
    padding: 20px 32px;
  }
  .lb-panel {
    padding: 22px 26px;
  }
  .podium-tile {
    padding: 12px 16px;
  }
  .lb-row-item {
    padding: 8px 12px;
  }
}

/* Short-height Laptops / Landscape Kiosks */
@media (max-height: 700px) and (min-width: 721px) {
  .kiosk-header {
    min-height: 52px;
    padding: 6px 20px;
  }
  .leaderboard-stage {
    padding: 10px 20px;
  }
  .lb-panel {
    padding: 12px 16px;
    border-radius: 20px;
  }
  .lb-panel-head {
    margin-bottom: 8px;
  }
  .podium-strip {
    margin-bottom: 8px;
  }
  .podium-tile {
    padding: 6px 8px;
  }
  .podium-tile.p1 { min-height: 84px; }
  .podium-tile.p2 { min-height: 70px; }
  .podium-tile.p3 { min-height: 60px; }
  .lb-row-item {
    padding: 4px 8px;
  }
}

/* Tablet Portrait & Landscape (721px - 1024px) */
@media (max-width: 1024px) and (min-width: 721px) {
  .leaderboard-stage {
    padding: 14px 16px;
  }
  .lb-panel {
    padding: 16px;
  }
  .podium-tile {
    padding: 9px 10px;
    gap: 8px;
  }
  .podium-pts {
    font-size: 18px;
  }
}

/* Mobile Devices (<= 720px) */
@media (max-width: 720px) {
  .kiosk-shell {
    height: auto;
    max-height: none;
    min-height: 100dvh;
    overflow-x: hidden;
    overflow-y: visible;
    padding-bottom: env(safe-area-inset-bottom);
  }
  .leaderboard-stage {
    padding: 12px;
  }
  .lb-panel {
    padding: 16px 14px;
    border-radius: 20px;
    overflow: visible;
  }
  .lb-panel-head {
    flex-direction: column;
    gap: 2px;
  }
  .podium-strip {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 6px;
  }
  .podium-tile {
    padding: 8px 6px;
    border-radius: 14px 14px 10px 10px;
  }
  .podium-tile.p1 { min-height: 92px; }
  .podium-tile.p2 { min-height: 78px; }
  .podium-tile.p3 { min-height: 68px; }
  .podium-badge { width: 20px; height: 20px; font-size: 11px; }
  .podium-name { font-size: 11.5px; }
  .podium-place { font-size: 9.5px; }
  .podium-pts { font-size: 15px; }
  .lb-list-wrap {
    padding: 10px;
    overflow: visible;
  }
  .lb-two-col {
    grid-template-columns: 1fr;
    gap: 8px;
    overflow: visible;
  }
  .lb-row-item {
    padding: 9px 10px;
  }
}

/* Small Mobile Devices (<= 640px) */
@media (max-width: 640px) {
  .kiosk-header {
    padding: 8px 14px;
    min-height: 56px;
  }
  .header-title-badge,
  .count-pill {
    display: none;
  }
  .btn-gold-header {
    min-height: 40px;
    padding: 0 16px;
    font-size: 13.5px;
  }
  .stage-card {
    padding: 20px 16px;
    border-radius: 20px;
  }
  .stage-title {
    font-size: 21px;
  }
  .quiz-question-title {
    font-size: 17px;
  }
  .quiz-opt-btn {
    padding: 12px 14px;
    font-size: 14.5px;
  }
}

/* Extra Small Mobile (<= 380px) */
@media (max-width: 380px) {
  .logo-btn img:first-child {
    width: 20px;
    height: 24px;
  }
  .logo-btn img:last-child {
    width: 46px;
    height: 24px;
  }
  .btn-gold-header {
    padding: 0 12px;
    font-size: 12.5px;
  }
}
</style>
</head>
<body>
<div id="root"></div>

<script>
window.INITIAL_DATA = {
    leaderboard: @json($leaderboard),
    csrfToken: @json($csrfToken)
};
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/umd/react-dom.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/htm@3.1.1/dist/htm.umd.js"></script>
@verbatim
<script>
const { useState, useCallback } = React;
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

function CheckTickIcon({ size = 20, color = "currentColor" }) {
  return html`
    <svg width=${size} height=${size} viewBox="0 0 24 24" fill="none" stroke=${color} strokeWidth="2.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
      <polyline points="20 6 9 17 4 12"/>
    </svg>
  `;
}

function Header({ totalParticipants, showStartButton, onStart, onHome }) {
  return html`
    <header className="kiosk-header">
      <div className="header-brand">
        <button className="logo-btn" onClick=${onHome} aria-label="Aslam Quran Award Home">
          <img src="/images/quiz/logo_icon.svg" alt="Award Logo Icon" width="24" height="28"/>
          <div className="logo-divider"></div>
          <img src="/images/quiz/logo_text.svg" alt="Award Logo Text" width="56" height="28"/>
        </button>

        <div className="header-title-badge">
          <span className="dot-pulse" aria-hidden="true"></span>
          <span>തിബ്‌യാൻ · ഫൈനൽ റൗണ്ട്</span>
        </div>
      </div>

      <div className="header-actions">
        ${totalParticipants > 0 ? html`
          <span className="count-pill">${totalParticipants} Participants</span>
        ` : null}
        ${showStartButton ? html`
          <button type="button" className="btn-gold-header" onClick=${onStart}>
            ക്വിസ് ആരംഭിക്കുക →
          </button>
        ` : null}
      </div>
    </header>
  `;
}

function Dashboard({ leaderboard, loading, lastAttemptId }) {
  const top = leaderboard?.top || [];
  const podium = [top[0] || null, top[1] || null, top[2] || null];
  const rest = top.slice(3, 20);

  return html`
    <div className="leaderboard-stage">
      <section className="lb-panel" aria-label="Leaderboard">
        <div className="lb-panel-head">
          <h1 className="lb-panel-title">Leaderboard</h1>
          <span className="lb-panel-sub">Top 20 · Final Round Rankings</span>
        </div>

        <div className="podium-strip">
          <!-- Rank 2 (Left) -->
          <div className="podium-tile p2">
            <div className="podium-top-row">
              <div className="podium-badge">2</div>
              <div className="podium-pts">${podium[1] ? podium[1].points : "—"}</div>
            </div>
            <div className="podium-meta">
              <div className="podium-name">${podium[1] ? podium[1].name : "രണ്ടാം സ്ഥാനം"}</div>
              <div className="podium-place">${podium[1] ? podium[1].place : "2nd Rank"}</div>
            </div>
          </div>

          <!-- Rank 1 (Center - Tallest) -->
          <div className="podium-tile p1">
            <div className="podium-top-row">
              <div className="podium-badge">🥇</div>
              <div className="podium-pts">${podium[0] ? podium[0].points : "—"}</div>
            </div>
            <div className="podium-meta">
              <div className="podium-name">${podium[0] ? podium[0].name : "ഒന്നാം സ്ഥാനം"}</div>
              <div className="podium-place">${podium[0] ? podium[0].place : "1st Rank"}</div>
            </div>
          </div>

          <!-- Rank 3 (Right) -->
          <div className="podium-tile p3">
            <div className="podium-top-row">
              <div className="podium-badge">3</div>
              <div className="podium-pts">${podium[2] ? podium[2].points : "—"}</div>
            </div>
            <div className="podium-meta">
              <div className="podium-name">${podium[2] ? podium[2].name : "മൂന്നാം സ്ഥാനം"}</div>
              <div className="podium-place">${podium[2] ? podium[2].place : "3rd Rank"}</div>
            </div>
          </div>
        </div>

        <div className="lb-list-wrap">
          ${loading ? html`
            <div className="lb-empty">ലീഡർബോർഡ് ലോഡ് ചെയ്യുന്നു…</div>
          ` : top.length === 0 ? html`
            <div className="lb-empty">
              <div style=${{ fontSize: "36px", marginBottom: "8px" }}>🏆</div>
              <p style=${{ margin: 0, maxWidth: "360px", lineHeight: 1.6, fontSize: "14px" }}>
                തിബ്‌യാൻ ഫൈനൽ റൗണ്ട് ക്വിസിൽ പങ്കെടുക്കുന്നതോടെ മത്സരാർത്ഥികളുടെ സ്കോറും റാങ്കും ഇവിടെ തത്സമയം ലഭ്യമാകും!
              </p>
            </div>
          ` : rest.length === 0 ? html`
            <div className="lb-empty" style=${{ fontSize: "13.5px" }}>
              കൂടുതൽ മത്സരാർത്ഥികൾ പങ്കെടുക്കുന്നതോടെ 4 മുതൽ 20 വരെയുള്ള റാങ്കുകൾ ഇവിടെ കാണാം.
            </div>
          ` : html`
            <div className="lb-two-col">
              ${rest.map(u => html`
                <div key=${u.id} className=${"lb-row-item " + (lastAttemptId && u.id === lastAttemptId ? "is-me" : "")}>
                  <div className="lb-row-rank">${u.rank}</div>
                  <div className="lb-row-info">
                    <div className="lb-row-name">${u.name}</div>
                    <div className="lb-row-place">${u.place || ""}</div>
                  </div>
                  <div className="lb-row-pts">${u.points}</div>
                </div>
              `)}
            </div>
          `}
        </div>
      </section>
    </div>
  `;
}

function ParticipantEntry({ onStarted, onCancel }) {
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
    <div className="center-stage">
      <div className="stage-card">
        <h2 className="stage-title">മത്സരാർത്ഥിയുടെ വിവരങ്ങൾ</h2>
        <p className="stage-sub">
          ക്വിസ് ആരംഭിക്കാൻ താഴെ പറയുന്ന വിവരങ്ങൾ നൽകുക. ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.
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

          ${err ? html`<div className="alert-box bad" role="alert">⚠️ ${err}</div>` : null}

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
    <div className="center-stage">
      <div className="stage-card">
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
              <span>${opt.text}</span>
              ${selectedLetter === opt.letter ? html`
                <${CheckTickIcon} size=${20} color="var(--ink-brown)"/>
              ` : null}
            </button>
          `)}
        </div>

        ${err ? html`<div className="alert-box bad" role="alert">⚠️ ${err}</div>` : null}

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

function QuizResultView({ result, onHome, onNextParticipant }) {
  return html`
    <div className="center-stage">
      <div className="stage-card" style=${{ textAlign: "center" }}>
        <div style=${{ color: "var(--ink-mute)", fontSize: 15, fontWeight: 600 }}>
          ${result.participant_name} · നിങ്ങളുടെ സ്കോർ
        </div>

        <div className="score-display">
          ${result.score}<span style=${{ fontSize: 30, opacity: 0.6 }}>/${result.max_score}</span>
        </div>

        <p style=${{ fontSize: 15.5, color: "var(--ink-dark)", margin: "6px 0 14px" }}>
          ${result.total_questions}-ൽ <b>${result.correct_count}</b> ചോദ്യങ്ങൾക്ക് ശരിയുത്തരം നൽകി.
        </p>

        <div style=${{ marginBottom: 16 }}>
          <span style=${{
            display: "inline-block",
            background: "var(--badge-done-bg)",
            color: "var(--badge-done-text)",
            padding: "8px 18px",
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

        <button type="button" className="auth-btn-pill primary" onClick=${onNextParticipant}>
          അടുത്ത മത്സരാർത്ഥി (Start New Quiz) →
        </button>

        <button type="button" className="auth-back-link" onClick=${onHome}>
          Leaderboard കാണുക
        </button>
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
      // keep existing
    } finally {
      setLbLoading(false);
    }
  }, []);

  const handleQuizStarted = (data, person) => {
    setQuizData(data);
    setParticipant(person);
    setResult(null);
    setView("quiz");
  };

  const handleQuizFinished = (res) => {
    setResult(res);
    setLastAttemptId(res.id);
    setView("result");
    refreshLeaderboard();
  };

  return html`
    <div className="kiosk-shell">
      <${Header}
        totalParticipants=${leaderboard?.total_participants || 0}
        showStartButton=${view === "home"}
        onStart=${() => setView("entry")}
        onHome=${() => setView("home")}
      />

      <main className="kiosk-main">
        ${view === "entry" ? html`
          <${ParticipantEntry}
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
            onHome=${() => setView("home")}
            onNextParticipant=${() => {
              setQuizData(null);
              setParticipant(null);
              setResult(null);
              setView("entry");
            }}
          />
        ` : html`
          <${Dashboard}
            leaderboard=${leaderboard}
            loading=${lbLoading}
            lastAttemptId=${lastAttemptId}
          />
        `}
      </main>
    </div>
  `;
}

ReactDOM.createRoot(document.getElementById('root')).render(html`<${App}/>`);
</script>
@endverbatim
</body>
</html>
