// Large on-screen keyboard. The page never opens Android's own keyboard, so nothing covers the form.

const LETTERS = ['QWERTYUIOP', 'ASDFGHJKL', 'ZXCVBNM'];
const DIGITS = ['123', '456', '789'];

export default function Keyboard({ mode, onKey, enterLabel, enterDisabled, digits = false }) {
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

  return (
    <div className={`keyboard${digits ? ' with-digits' : ''}`}>
      {digits && <div className="row">{[...'1234567890'].map((k) => <Key key={k} k={k} />)}</div>}
      {LETTERS.map((row, i) => (
        <div key={row} className="row">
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
