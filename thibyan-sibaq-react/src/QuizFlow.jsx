import { useCallback, useEffect, useRef, useState } from 'react';
import Keyboard from './Keyboard.jsx';
import { startQuiz, submitQuiz } from './api.js';
import awardLogo from './assets/award-logo.svg';

const IDLE_AFTER = 60; // seconds with no touch before asking "are you still there?"
const IDLE_WARN = 15; // seconds the question stays before going back to the slides

const PLACES = ['Alappuzha', 'Aluva', 'Areekode', 'Balussery', 'Chavakkad', 'Edappal', 'Ernakulam', 'Feroke', 'Guruvayur', 'Idukki', 'Iritty', 'Kalpetta', 'Kannur', 'Kanhangad', 'Kasaragod', 'Kayamkulam', 'Kochi', 'Kollam', 'Kondotty', 'Kottakkal', 'Kottayam', 'Koyilandy', 'Kozhikode', 'Kunnamkulam', 'Kuttippuram', 'Malappuram', 'Manjeri', 'Mannarkkad', 'Meppadi', 'Mukkam', 'Nadapuram', 'Nilambur', 'Ottapalam', 'Padapparamba', 'Palakkad', 'Parappanangadi', 'Pathanamthitta', 'Pattambi', 'Payyanur', 'Perinthalmanna', 'Ponnani', 'Ramanattukara', 'Taliparamba', 'Tanur', 'Thalassery', 'Thiruvananthapuram', 'Thrissur', 'Tirur', 'Tirurangadi', 'Vadakara', 'Valanchery', 'Valluvambram', 'Vengara', 'Wandoor', 'Wayanad'];

const FIELDS = [
  { key: 'name', label: 'പേര്', hint: 'Full Name', mode: 'text', max: 40, required: true },
  { key: 'phone', label: 'ഫോൺ നമ്പർ', hint: 'Phone Number', mode: 'number', max: 10, required: true },
  { key: 'place', label: 'സ്ഥലം', hint: 'Place', mode: 'text', max: 30 },
];

const valid = {
  name: (v) => v.trim().length >= 2,
  phone: (v) => /^[6-9]\d{9}$/.test(v),
  place: () => true,
};

const clock = (s) => `${String(Math.floor(s / 60)).padStart(2, '0')}:${String(Math.floor(s) % 60).padStart(2, '0')}`;

/* ---------- Leave after no touch ---------- */

function useIdle(onExit) {
  const [left, setLeft] = useState(null);
  const last = useRef(Date.now());
  useEffect(() => {
    const touch = () => { last.current = Date.now(); setLeft(null); };
    const tick = setInterval(() => {
      const idle = (Date.now() - last.current) / 1000;
      if (idle >= IDLE_AFTER + IDLE_WARN) onExit();
      else if (idle >= IDLE_AFTER) setLeft(Math.ceil(IDLE_AFTER + IDLE_WARN - idle));
    }, 500);
    window.addEventListener('pointerdown', touch, true);
    window.addEventListener('keydown', touch, true);
    return () => { clearInterval(tick); window.removeEventListener('pointerdown', touch, true); window.removeEventListener('keydown', touch, true); };
  }, [onExit]);
  return left;
}

function Dialog({ title, children, actions }) {
  return (
    <div className="dialog-back" role="presentation">
      <div className="dialog" role="alertdialog" aria-modal="true" aria-label={title}>
        <h2>{title}</h2>
        {children}
        <div className="dialog-actions">{actions}</div>
      </div>
    </div>
  );
}

/* ---------- Step 1: details with the on-screen keyboard ---------- */

function DetailsStep({ initial, onNext, onExit }) {
  const [form, setForm] = useState(initial || { name: '', phone: '', place: '' });
  const [active, setActive] = useState(0);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');
  const field = FIELDS[active];
  const value = form[field.key];
  const last = active === FIELDS.length - 1;
  const canGo = valid[field.key](value) && FIELDS.slice(0, active).every((f) => valid[f.key](form[f.key]));

  const set = (key, v) => { setError(''); setForm((f) => ({ ...f, [key]: v })); };

  const submit = useCallback(() => {
    const wrong = FIELDS.findIndex((f) => !valid[f.key](form[f.key]));
    if (wrong >= 0) { setActive(wrong); return; }
    onNext({ name: form.name.trim(), phone: form.phone, place: form.place.trim() });
  }, [form, onNext]);

  const onKey = useCallback((k) => {
    if (busy) return;
    if (k === 'enter') {
      if (!canGo) return;
      if (last) submit(); else setActive(active + 1);
      return;
    }
    if (k === 'back') return set(field.key, value.slice(0, -1));
    if (k === 'clear') return set(field.key, '');
    if (value.length >= field.max) return;
    if (field.mode === 'number') { if (/\d/.test(k)) set(field.key, value + k); return; }
    if (k === ' ' && (!value || value.endsWith(' '))) return;
    // Capital letter at the start of each word, small letters after.
    const startOfWord = !value || /[ .-]$/.test(value);
    set(field.key, value + (startOfWord ? k.toUpperCase() : k.toLowerCase()));
  }, [busy, canGo, last, submit, active, field, value]);

  // A real keyboard also works, for testing on a computer.
  useEffect(() => {
    const down = (e) => {
      if (e.ctrlKey || e.metaKey || e.altKey) return;
      const k = e.key === 'Enter' ? 'enter' : e.key === 'Backspace' ? 'back' : /^[a-z0-9 .-]$/i.test(e.key) ? e.key : null;
      if (e.key === 'Tab') { e.preventDefault(); setActive((a) => (a + (e.shiftKey ? FIELDS.length - 1 : 1)) % FIELDS.length); return; }
      if (k) { e.preventDefault(); onKey(k); }
    };
    window.addEventListener('keydown', down);
    return () => window.removeEventListener('keydown', down);
  }, [onKey]);

  const suggestions = field.key === 'place' && value.length >= 2
    ? PLACES.filter((p) => p.toLowerCase().startsWith(value.toLowerCase()) && p !== value).slice(0, 6)
    : [];

  return (
    <div className="flow details">
      <button type="button" className="back-link top-back" onClick={onExit}>← തിരികെ പോകുക</button>
      <header className="flow-head">
        <h1>മത്സരാർത്ഥിയുടെ വിവരങ്ങൾ</h1>
        <p>ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.</p>
      </header>

      <div className="fields">
        {FIELDS.map((f, i) => (
          <button key={f.key} type="button" className={`field ${i === active ? 'active' : ''} ${form[f.key] && valid[f.key](form[f.key]) ? 'done' : ''}`} onClick={() => setActive(i)} aria-pressed={i === active}>
            <span className="field-label">{f.label} <small>{f.hint}{f.required ? ' *' : ' (optional)'}</small></span>
            <span className="field-value" role="textbox" aria-readonly="true" aria-label={f.hint}>
              {f.key === 'phone' && <span className="dial-code" aria-label="India +91">+91</span>}
              {form[f.key] || <i className="placeholder">{f.key === 'phone' ? '98765 43210' : f.key === 'place' ? 'Kozhikode' : 'Your name'}</i>}
              {i === active && <b className="caret" aria-hidden="true" />}
            </span>
          </button>
        ))}
      </div>

      <div className="helper" aria-live="polite">
        {error ? <p className="error">{error}</p>
          : suggestions.length ? suggestions.map((p) => <button key={p} type="button" className="chip" onPointerDown={(e) => { e.preventDefault(); set('place', p); }}>{p}</button>)
            : field.key === 'phone' && value && !/^[6-9]/.test(value) ? <p className="error">മൊബൈൽ നമ്പർ 6, 7, 8 അല്ലെങ്കിൽ 9 ൽ തുടങ്ങണം</p>
            : field.key === 'phone' && value && !valid.phone(value) ? <p>10 അക്ക മൊബൈൽ നമ്പർ നൽകുക ({value.length}/10)</p>
              : null}
      </div>

      <Keyboard mode={field.mode} onKey={onKey} enterDisabled={!canGo || busy}
        enterLabel={busy ? 'കാത്തിരിക്കുക…' : last ? 'തുടരുക →' : 'അടുത്തത് →'} />
    </div>
  );
}

/* ---------- Step 2: instructions, then the quiz starts ---------- */

const RULES = [
  { icon: '3', text: 'ആകെ 3 ചോദ്യങ്ങൾ. ഓരോ ചോദ്യത്തിനും 20 സെക്കൻഡ് സമയം.' },
  { icon: '☝', text: 'ശരിയെന്ന് തോന്നുന്ന ഉത്തരം തൊട്ട് തിരഞ്ഞെടുക്കുക, ശേഷം "അടുത്ത ചോദ്യം" അമർത്തുക.' },
  { icon: '⏱', text: 'സമയം തീർന്നാൽ അടുത്ത ചോദ്യത്തിലേക്ക് സ്വയം നീങ്ങും.' },
  { icon: '★', text: 'ശരിയുത്തരങ്ങളും എടുത്ത സമയവും നോക്കിയാണ് റാങ്ക്. വേഗം കൂടുന്തോറും റാങ്ക് മുന്നിൽ.' },
  { icon: '🎁', text: '3 ഉത്തരങ്ങളും ശരിയാക്കുന്നവർക്ക് സമ്മാനം!' },
];

function IntroStep({ person, onStarted, onBack }) {
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');
  const startedRef = useRef(false);
  const start = async () => {
    if (busy || startedRef.current) return;
    startedRef.current = true;
    setBusy(true); setError('');
    try { onStarted(await startQuiz(person)); } catch (e) { startedRef.current = false; setError(e.message); setBusy(false); }
  };
  return (
    <div className="flow intro">
      <button type="button" className="back-link top-back" onClick={onBack}>← തിരികെ</button>
      <header className="flow-head">
        <span className="kicker">നിർദ്ദേശങ്ങൾ</span>
        <h1>ക്വിസ് ആരംഭിക്കുകയാണ്</h1>
        <p>{person.name}, താഴെയുള്ള നിർദ്ദേശങ്ങൾ ശ്രദ്ധിക്കൂ.</p>
      </header>
      <ol className="rules">
        {RULES.map((r, i) => (
          <li key={i} style={{ '--i': i }}><span className="rule-icon" aria-hidden="true">{r.icon}</span><span>{r.text}</span></li>
        ))}
      </ol>
      {error && <p className="error intro-error" role="alert">{error}</p>}
      <button type="button" className="go intro-go" onClick={start} disabled={busy}>{busy ? 'കാത്തിരിക്കുക…' : 'ക്വിസ് തുടങ്ങുക →'}</button>
    </div>
  );
}

/* ---------- Step 3: questions one by one ---------- */

const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

const PER_QUESTION = 20;

function QuestionsStep({ person, quiz, onDone, onExit }) {
  const [index, setIndex] = useState(0);
  const [answers, setAnswers] = useState({});
  const [began] = useState(() => Date.now());
  const [now, setNow] = useState(Date.now());
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState('');
  const [leaving, setLeaving] = useState(false);
  const q = quiz.questions[index];
  const chosen = answers[q.id];
  const last = index === quiz.questions.length - 1;

  // Each question gets PER_QUESTION seconds using wall-clock delta so browser timer throttling never drifts.
  const [left, setLeft] = useState(PER_QUESTION);
  const leftMs = useRef(PER_QUESTION * 1000);
  useEffect(() => { const t = setInterval(() => setNow(Date.now()), 250); return () => clearInterval(t); }, []);
  useEffect(() => { leftMs.current = PER_QUESTION * 1000; setLeft(PER_QUESTION); }, [index]);
  useEffect(() => {
    if (leaving || busy) return undefined;
    let last = Date.now();
    const t = setInterval(() => {
      const current = Date.now();
      leftMs.current = Math.max(0, leftMs.current - (current - last));
      last = current;
      setLeft(leftMs.current / 1000);
    }, 100);
    return () => clearInterval(t);
  }, [leaving, busy, index]);

  const sentRef = useRef(false);
  const send = async () => {
    if (sentRef.current || busy) return;
    sentRef.current = true;
    setBusy(true); setError('');
    try {
      const list = quiz.questions.map((x) => ({ question: x.id, option: answers[x.id] }));
      const result = await submitQuiz(quiz.attempt, list);
      onDone({ ...result, seconds: result.seconds ?? (Date.now() - began) / 1000, questions: quiz.questions.length });
    } catch (e) {
      sentRef.current = false;
      setError(e.message); setBusy(false);
    }
  };

  const next = () => { if (chosen === undefined || busy) return; if (last) send(); else setIndex(index + 1); };
  // Time is up: move on, leaving this question unanswered if nothing was picked.
  const timeUp = left <= 0;
  useEffect(() => {
    if (!timeUp || busy) return;
    if (last) send(); else setIndex((i) => i + 1);
  }, [timeUp]); // eslint-disable-line react-hooks/exhaustive-deps
  const secs = Math.ceil(left);

  return (
    <div className="flow questions">
      <header className="q-head">
        <span className="q-count">ചോദ്യം {index + 1} / {quiz.questions.length}</span>
        <span className="q-bar" role="progressbar" aria-label="Quiz progress" aria-valuemin={0} aria-valuemax={quiz.questions.length} aria-valuenow={index}>
          {quiz.questions.map((x, k) => (
            <span key={x.id} className="q-seg"><i className={k === index && secs <= 5 ? 'hurry' : ''} style={{ width: `${k < index ? 100 : k > index ? 0 : (1 - left / PER_QUESTION) * 100}%` }} /></span>
          ))}
        </span>
        <span className="q-time" aria-label="Time">{clock((now - began) / 1000)}</span>
        <span className="q-name">{person.name}</span>
      </header>

      <h1 key={q.id} className="q-text">{q.text}</h1>

      <div key={`o${q.id}`} className="options" role="radiogroup" aria-label="Answers">
        {q.options.map((o, i) => (
          <button key={o.id} type="button" role="radio" aria-checked={chosen === o.id} className={`option ${chosen === o.id ? 'chosen' : ''}`}
            style={{ animationDelay: `${0.15 + i * 0.07}s` }} onClick={() => setAnswers((a) => ({ ...a, [q.id]: o.id }))}>
            <span className="letter">{LETTERS[i]}</span>{o.text}
          </button>
        ))}
      </div>

      <footer className="q-foot">
        <button type="button" className="back-link" onClick={() => setLeaving(true)}>ക്വിസ് അവസാനിപ്പിക്കുക</button>
        {error && <p className="error" role="alert">{error}</p>}
        <button type="button" className={`go go-timed ${secs <= 5 && !busy ? 'hurry' : ''}`} disabled={chosen === undefined || busy} onClick={next}>
          <span className="go-label">{busy ? 'കാത്തിരിക്കുക…' : last ? 'ഉത്തരങ്ങൾ സമർപ്പിക്കുക ✓' : 'അടുത്ത ചോദ്യം →'}</span>
          {!busy && (
            <span className="countdown" role="timer" aria-label={`${secs} seconds left`}>
              <svg viewBox="0 0 44 44" aria-hidden="true">
                <circle className="countdown-track" cx="22" cy="22" r="19" />
                <circle className="countdown-left" cx="22" cy="22" r="19" pathLength="1" style={{ strokeDashoffset: 1 - left / PER_QUESTION }} />
              </svg>
              <b key={secs}>{secs}</b>
            </span>
          )}
        </button>
      </footer>

      {leaving && (
        <Dialog title="ക്വിസ് അവസാനിപ്പിക്കണോ?" actions={<>
          <button type="button" className="quiet" onClick={() => setLeaving(false)}>തുടരുക</button>
          <button type="button" className="go" onClick={onExit}>അവസാനിപ്പിക്കുക</button>
        </>}>
          <p>ഇതുവരെയുള്ള ഉത്തരങ്ങൾ സേവ് ചെയ്യില്ല.</p>
        </Dialog>
      )}
    </div>
  );
}

/* ---------- The whole flow ---------- */

export default function QuizFlow({ onFinish, onExit }) {
  const [step, setStep] = useState({ name: 'details' });
  const left = useIdle(onExit);

  return (
    <main className="hero quiz-flow">
      <div className="sky" aria-hidden="true" />
      <img className="award-logo" src={awardLogo} width="278" height="71" alt="AP Aslam Holy Qur'an Award" />
      {step.name === 'details' && <DetailsStep initial={step.person} onExit={onExit} onNext={(person) => setStep({ name: 'intro', person })} />}
      {step.name === 'intro' && <IntroStep person={step.person} onBack={() => setStep({ name: 'details', person: step.person })} onStarted={(quiz) => setStep({ name: 'questions', person: step.person, quiz })} />}
      {step.name === 'questions' && <QuestionsStep person={step.person} quiz={step.quiz} onExit={onExit} onDone={(result) => onFinish(step.person, result)} />}
      {left != null && (
        <Dialog title="നിങ്ങൾ ഇവിടെയുണ്ടോ?" actions={<button type="button" className="go">തുടരുക</button>}>
          <p>{left} സെക്കൻഡിനുള്ളിൽ തുടക്കത്തിലേക്ക് മടങ്ങും.</p>
        </Dialog>
      )}
    </main>
  );
}
