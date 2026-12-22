import { useState } from 'react';
import ThibyanHero from './ThibyanHero.jsx';
import QuizFlow from './QuizFlow.jsx';
import { useLeaderboard } from './useLeaderboard.js';
import ThemeToggle, { useTheme } from './ThemeToggle.jsx';
import LoginGate, { LogoutButton, useAccess } from './LoginGate.jsx';

function isCounterMode() {
  const mode = window.INITIAL_DATA?.mode;
  if (mode === 'public') return false;
  if (mode === 'counter') return true;
  const path = window.location.pathname.replace(/\/+$/, '');
  if (path.endsWith('/thibyan') && !path.endsWith('/thibyan-counter')) return false;
  if (new URLSearchParams(window.location.search).get('mode') === 'public') return false;
  return true;
}

// Start quiz > details with the on-screen keyboard > questions one by one > result slide > ranking list.
export default function App() {
  const counter = isCounterMode();
  const [playing, setPlaying] = useState(false);
  const [theme, toggleTheme] = useTheme();
  const [signedIn, grant, revoke] = useAccess();
  const { people, total, latest, finishQuiz, clearLatest } = useLeaderboard(!counter || (signedIn && !playing));

  if (!counter) {
    return (
      <>
        <ThibyanHero participants={people} total={total} latest={null} />
        <ThemeToggle theme={theme} onToggle={toggleTheme} inQuiz />
      </>
    );
  }

  const toggle = <ThemeToggle theme={theme} onToggle={toggleTheme} inQuiz={playing || !signedIn} />;

  if (!signedIn) return <><LoginGate onGranted={grant} />{toggle}</>;

  if (playing) {
    return (
      <>
      <QuizFlow
        onExit={() => setPlaying(false)}
        onFinish={async (details, result) => { await finishQuiz(details, result); setPlaying(false); }}
      />
      {toggle}
      </>
    );
  }

  return (
    <>
      <ThibyanHero participants={people} total={total} latest={latest} onStart={() => { clearLatest(); setPlaying(true); }} />
      {toggle}
      <LogoutButton onLogout={revoke} />
    </>
  );
}
