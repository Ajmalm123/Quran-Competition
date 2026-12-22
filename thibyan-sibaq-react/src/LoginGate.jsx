import { useCallback, useEffect, useState } from 'react';
import Keyboard from './Keyboard.jsx';
import awardLogo from './assets/award-logo.svg';

// A simple sign-in screen in front of the app. Only a SHA-256 hash of "username:password" is kept
// in the code, never the password itself. Once signed in, the device stays signed in.
const ACCESS_HASH = 'c7a18fd78998bbcd8f91258ec89c07e50062fab105db16e0972fdd0e7fb151ae';
const STORE_KEY = 'thibyan-access';

const FIELDS = [
  { key: 'user', label: 'യൂസർനെയിം', hint: 'Username', max: 30 },
  { key: 'pass', label: 'പാസ്‌വേഡ്', hint: 'Password', max: 30 },
];

/* ---------- SHA-256 (uses the browser's crypto when it can, a small fallback when it can't) ---------- */

async function sha256(text) {
  const bytes = new TextEncoder().encode(text);
  if (window.crypto?.subtle) {
    const buf = await window.crypto.subtle.digest('SHA-256', bytes);
    return [...new Uint8Array(buf)].map((b) => b.toString(16).padStart(2, '0')).join('');
  }
  return sha256Fallback(bytes);
}

// crypto.subtle is missing on plain http (for example a kiosk opening the app by its local IP).
function sha256Fallback(bytes) {
  const K = [];
  const H = [];
  const isPrime = (n) => { for (let i = 2; i * i <= n; i++) if (n % i === 0) return false; return true; };
  const frac = (x) => ((x - Math.floor(x)) * 2 ** 32) >>> 0;
  for (let n = 2, c = 0; c < 64; n++) if (isPrime(n)) { if (c < 8) H[c] = frac(n ** 0.5); K[c++] = frac(n ** (1 / 3)); }
  const len = bytes.length;
  const total = (((len + 9) >> 6) + 1) << 6;
  const m = new Uint8Array(total);
  m.set(bytes); m[len] = 0x80;
  const view = new DataView(m.buffer);
  view.setUint32(total - 4, len * 8); view.setUint32(total - 8, Math.floor(len / 2 ** 29));
  const w = new Uint32Array(64);
  const rot = (x, n) => (x >>> n) | (x << (32 - n));
  for (let off = 0; off < total; off += 64) {
    for (let i = 0; i < 16; i++) w[i] = view.getUint32(off + i * 4);
    for (let i = 16; i < 64; i++) {
      const s0 = rot(w[i - 15], 7) ^ rot(w[i - 15], 18) ^ (w[i - 15] >>> 3);
      const s1 = rot(w[i - 2], 17) ^ rot(w[i - 2], 19) ^ (w[i - 2] >>> 10);
      w[i] = (w[i - 16] + s0 + w[i - 7] + s1) >>> 0;
    }
    let [a, b, c, d, e, f, g, h] = H;
    for (let i = 0; i < 64; i++) {
      const t1 = (h + (rot(e, 6) ^ rot(e, 11) ^ rot(e, 25)) + ((e & f) ^ (~e & g)) + K[i] + w[i]) >>> 0;
      const t2 = ((rot(a, 2) ^ rot(a, 13) ^ rot(a, 22)) + ((a & b) ^ (a & c) ^ (b & c))) >>> 0;
      h = g; g = f; f = e; e = (d + t1) >>> 0; d = c; c = b; b = a; a = (t1 + t2) >>> 0;
    }
    [a, b, c, d, e, f, g, h].forEach((v, i) => { H[i] = (H[i] + v) >>> 0; });
  }
  return H.map((v) => v.toString(16).padStart(8, '0')).join('');
}

/* ---------- Remembered sign-in ---------- */

export function useAccess() {
  const [ok, setOk] = useState(() => {
    try { return localStorage.getItem(STORE_KEY) === ACCESS_HASH; } catch { return false; }
  });
  const grant = useCallback(() => {
    try { localStorage.setItem(STORE_KEY, ACCESS_HASH); } catch { /* storage blocked: stays signed in until reload */ }
    setOk(true);
  }, []);
  const revoke = useCallback(() => {
    try { localStorage.removeItem(STORE_KEY); } catch { /* nothing stored */ }
    setOk(false);
  }, []);
  return [ok, grant, revoke];
}

/* ---------- Logout button beside the theme switch, with a confirm step ---------- */

export function LogoutButton({ onLogout }) {
  const [asking, setAsking] = useState(false);
  return (
    <>
      <button type="button" className="logout-btn" onClick={() => setAsking(true)} aria-label="Log out">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M10 4H6.5A2.5 2.5 0 0 0 4 6.5v11A2.5 2.5 0 0 0 6.5 20H10" />
          <path d="M15 8l4 4-4 4M19 12H9.5" />
        </svg>
      </button>
      {asking && (
        <div className="dialog-back logout-back" role="presentation" onClick={() => setAsking(false)}>
          <div className="dialog" role="alertdialog" aria-modal="true" aria-label="ലോഗൗട്ട് ചെയ്യണോ?" onClick={(e) => e.stopPropagation()}>
            <h2>ലോഗൗട്ട് ചെയ്യണോ?</h2>
            <p>വീണ്ടും തുറക്കാൻ യൂസർനെയിമും പാസ്‌വേഡും വേണ്ടിവരും.</p>
            <div className="dialog-actions">
              <button type="button" className="quiet" onClick={() => setAsking(false)}>വേണ്ട</button>
              <button type="button" className="go logout-go" onClick={() => { setAsking(false); onLogout(); }}>ലോഗൗട്ട്</button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}

/* ---------- The screen ---------- */

export default function LoginGate({ onGranted }) {
  const [form, setForm] = useState({ user: '', pass: '' });
  const [active, setActive] = useState(0);
  const [error, setError] = useState('');
  const [busy, setBusy] = useState(false);
  const field = FIELDS[active];

  const submit = useCallback(async () => {
    if (!form.user || !form.pass) { setError('യൂസർനെയിമും പാസ്‌വേഡും നൽകുക'); return; }
    setBusy(true);
    const hash = await sha256(`${form.user.trim().toLowerCase()}:${form.pass}`);
    setBusy(false);
    if (hash === ACCESS_HASH) { onGranted(); return; }
    setError('യൂസർനെയിം അല്ലെങ്കിൽ പാസ്‌വേഡ് തെറ്റാണ്');
    setForm((f) => ({ ...f, pass: '' }));
    setActive(1);
  }, [form, onGranted]);

  const onKey = useCallback((key) => {
    setError('');
    if (key === 'enter') {
      if (active === 0 && form.user) setActive(1); else submit();
      return;
    }
    setForm((f) => {
      const v = f[field.key];
      if (key === 'back') return { ...f, [field.key]: v.slice(0, -1) };
      if (key === 'clear') return { ...f, [field.key]: '' };
      if (key === ' ' || v.length >= field.max) return f;
      return { ...f, [field.key]: v + key.toLowerCase() };
    });
  }, [active, field, form.user, submit]);

  // A physical keyboard works too.
  useEffect(() => {
    const down = (e) => {
      if (e.ctrlKey || e.metaKey || e.altKey) return;
      if (e.key === 'Enter') onKey('enter');
      else if (e.key === 'Backspace') onKey('back');
      else if (e.key === 'Tab') { e.preventDefault(); setActive((a) => 1 - a); return; }
      else if (/^[a-zA-Z0-9.\-_@]$/.test(e.key)) onKey(e.key);
      else return;
      e.preventDefault();
    };
    window.addEventListener('keydown', down);
    return () => window.removeEventListener('keydown', down);
  }, [onKey]);

  return (
    <main className="hero quiz-flow login-screen">
      <div className="sky" aria-hidden="true" />
      <img className="award-logo" src={awardLogo} width="278" height="71" alt="AP Aslam Holy Qur'an Award" />
      <div className="flow details login">
        <header className="flow-head">
          <h1>ലോഗിൻ</h1>
          <p>തുടരാൻ യൂസർനെയിമും പാസ്‌വേഡും നൽകുക.</p>
        </header>

        <div className="fields">
          {FIELDS.map((f, i) => (
            <button key={f.key} type="button" className={`field ${i === active ? 'active' : ''}`} onClick={() => setActive(i)} aria-pressed={i === active}>
              <span className="field-label">{f.label} <small>{f.hint}</small></span>
              <span className="field-value" role="textbox" aria-readonly="true" aria-label={f.hint}>
                {form[f.key]
                  ? (f.key === 'pass' ? <span className="pass-dots">{'•'.repeat(form.pass.length)}</span> : form[f.key])
                  : <i className="placeholder">{f.key === 'user' ? 'username' : '••••••'}</i>}
                {i === active && <b className="caret" aria-hidden="true" />}
              </span>
            </button>
          ))}
        </div>

        <div className="helper" aria-live="polite">
          {error && <p className="error">{error}</p>}
        </div>

        <Keyboard mode="text" digits onKey={onKey} enterLabel={active === 0 ? 'അടുത്തത് →' : busy ? '...' : 'ലോഗിൻ →'} enterDisabled={busy} />
      </div>
    </main>
  );
}
