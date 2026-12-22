import { useLayoutEffect, useState } from 'react';

const KEY = 'thibyan-theme';

function readTheme() {
  try {
    return localStorage.getItem(KEY) === 'dark' ? 'dark' : 'light';
  } catch {
    return 'light';
  }
}

// Light / dark switch kept in the top bar on every screen. The choice is remembered on this device.
export function useTheme() {
  const [theme, setTheme] = useState(readTheme);
  useLayoutEffect(() => {
    document.documentElement.dataset.theme = theme;
    try { localStorage.setItem(KEY, theme); } catch { /* storage can be blocked; the switch still works */ }
  }, [theme]);
  return [theme, () => setTheme((t) => (t === 'dark' ? 'light' : 'dark'))];
}

export default function ThemeToggle({ theme, onToggle, inQuiz }) {
  const dark = theme === 'dark';
  return (
    <button
      type="button"
      className={`theme-toggle ${inQuiz ? 'in-quiz' : ''}`}
      onClick={onToggle}
      aria-pressed={dark}
      aria-label={dark ? 'Switch to light mode' : 'Switch to dark mode'}
    >
      <span className="theme-track" aria-hidden="true">
        <svg className="theme-icon sun-icon" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="4.6" />
          {[0, 45, 90, 135, 180, 225, 270, 315].map((a) => (
            <path key={a} d="M12 2.2v2.6" transform={`rotate(${a} 12 12)`} />
          ))}
        </svg>
        <svg className="theme-icon moon-icon" viewBox="0 0 24 24">
          <path d="M20.4 14.6A8.6 8.6 0 0 1 9.4 3.6a8.6 8.6 0 1 0 11 11Z" />
        </svg>
        <span className="theme-knob" />
      </span>
    </button>
  );
}
