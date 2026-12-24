import { useEffect, useState } from 'react';

// Large on-screen keyboard. The page never opens Android's own keyboard, so nothing covers the form.

const LETTERS = ['qwertyuiop', 'asdfghjkl', 'zxcvbnm'];
const DIGITS = ['123', '456', '789'];

export default function Keyboard({ mode, onKey, enterLabel, enterDisabled, digits = false, autoCap = false, value = '' }) {
  const [upper, setUpper] = useState(() => Boolean(autoCap && (!value || value.endsWith(' '))));

  useEffect(() => {
    if (!autoCap) return;
    setUpper(!value || value.endsWith(' '));
  }, [autoCap, value]);
  const press = (key) => (e) => { e.preventDefault(); onKey(key); };
  const Key = ({ k, label = k, className = '', disabled }) => (
    <button type="button" className={`key ${className}`} disabled={disabled} onPointerDown={press(k)} aria-label={label === '⌫' ? 'Delete' : undefined}>{label}</button>
  );

  if (mode === 'number') {
    // Standard phone-style number pad: 3 x 4 keys and a wide Next button.
    return (
      <div className="keyboard numpad">
        {DIGITS.map((row) => <div key={row} className="row">{[...row].map((k) => <Key key={k} k={k} />)}</div>)}
        <div className="row">
          <Key k="clear" label="Clear" className="soft" />
          <Key k="0" />
          <Key k="back" label="⌫" className="soft" />
        </div>
        <Key k="enter" label={enterLabel} className="enter" disabled={enterDisabled} />
      </div>
    );
  }

  const rows = upper ? LETTERS.map((r) => r.toUpperCase()) : LETTERS;

  return (
    <div className={`keyboard${digits ? ' with-digits' : ''}`}>
      {digits && <div className="row">{[...'1234567890'].map((k) => <Key key={k} k={k} />)}</div>}
      {rows.map((row, i) => (
        <div key={LETTERS[i]} className="row">
          {i === 2 && (
            <button
              type="button"
              className={`key soft shift${upper ? ' active' : ''}`}
              onPointerDown={(e) => { e.preventDefault(); setUpper((u) => !u); }}
              aria-pressed={upper}
              aria-label="Toggle uppercase"
            >
              ⇧
            </button>
          )}
          {[...row].map((k) => <Key key={k} k={k} />)}
          {i === 1 && <Key k="back" label="⌫" className="soft" />}
          {i === 2 && <><Key k="." /><Key k="-" /></>}
        </div>
      ))}
      <div className="row">
        <Key k="clear" label="Clear" className="soft" />
        <Key k=" " label="Space" className="space" />
        <Key k="enter" label={enterLabel} className="enter" disabled={enterDisabled} />
      </div>
    </div>
  );
}
