import { useCallback, useEffect, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { byRank, keyOf, LIST_SIZE, scoreOf, correctOf } from './leaderboard.js';
import { dots, lineOne, lineTwo, liveDots, strokes } from './titleShapes.js';
import awardLogo from './assets/award-logo.svg';
import './ThibyanHero.css';

// How long each slide stays, in milliseconds.
const DURATION = { title: 8500, podium: 8000, list: 15000, result: 9000 };
const GIFT_RESULT = 15000; // the result stays longer when the player has won a gift, so they can see where to collect it

const formatTime = (s) => { const t = Math.floor(s || 0); return `${String(Math.floor(t / 60)).padStart(2, '0')}:${String(t % 60).padStart(2, '0')}`; };
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const AwardLogo = () => <img className="award-logo" src={awardLogo} width="278" height="71" alt="AP Aslam Holy Qur'an Award" />;

/* ---------- Slide 1: soft 3D tube shapes around the title ---------- */

// Each tube is one thick stroke, lit from the top left, with a fine grain like soft foam.
const TUBES = [
  { id: 'ask', box: [220, 330], width: 46, from: '#ffd04a', to: '#e08200', d: 'M48 96C46 34 158 22 166 88C172 140 112 150 110 205L110 222', ball: [110, 286, 25] },
  { id: 'tick', box: [230, 190], width: 42, from: '#5fdc9c', to: '#118457', d: 'M34 104L90 154L196 38' },
  { id: 'spring', box: [420, 170], width: 34, from: '#6fe2f0', to: '#0d79ac', d: 'M22 128C46 30 112 22 104 96C96 152 160 154 166 86C172 24 236 24 230 92C224 152 290 152 294 86C298 30 360 26 396 70' },
  { id: 'wave', box: [360, 160], width: 32, from: '#f6ac38', to: '#d9a441', d: 'M20 116C60 24 118 22 132 84S204 150 232 82S300 18 340 58' },
];

function Tube({ t, i }) {
  const [w, h] = t.box;
  const id = `tube-${t.id}`;
  const shape = (extra = {}) => (
    <>
      <path d={t.d} pathLength="1" fill="none" stroke="#fff" strokeWidth={t.width} strokeLinecap="round" strokeLinejoin="round" {...extra} />
      {t.ball && <circle cx={t.ball[0]} cy={t.ball[1]} r={t.ball[2]} fill="#fff" {...extra} />}
    </>
  );
  return (
    <svg className={`tube tube-${t.id}`} viewBox={`0 0 ${w} ${h}`} style={{ '--i': i }} aria-hidden="true">
      <defs>
        <linearGradient id={`${id}-c`} gradientUnits="userSpaceOnUse" x1="0" y1="0" x2={w} y2={h}><stop stopColor={t.from} /><stop offset="1" stopColor={t.to} /></linearGradient>
        <filter id={`${id}-soft`} x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation={t.width * 0.16} /></filter>
        <filter id={`${id}-grain`}><feTurbulence type="fractalNoise" baseFrequency="1.1" numOctaves="2" seed={i + 3} /><feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 0.55 -0.12" /></filter>
        <mask id={`${id}-m`} maskUnits="userSpaceOnUse" x="0" y="0" width={w} height={h}>{shape({ className: 'tube-draw' })}</mask>
      </defs>
      <g mask={`url(#${id}-m)`}>
        <rect width={w} height={h} fill={`url(#${id}-c)`} />
        <g filter={`url(#${id}-soft)`}>
          <path d={t.d} fill="none" stroke="#3b1406" strokeOpacity="0.28" strokeWidth={t.width * 0.62} strokeLinecap="round" transform={`translate(${t.width * 0.2} ${t.width * 0.24})`} />
          {t.ball && <circle cx={t.ball[0] + t.width * 0.2} cy={t.ball[1] + t.width * 0.24} r={t.ball[2] * 0.7} fill="#3b1406" fillOpacity="0.28" />}
          <path d={t.d} fill="none" stroke="#fff" strokeOpacity="0.5" strokeWidth={t.width * 0.26} strokeLinecap="round" transform={`translate(${-t.width * 0.15} ${-t.width * 0.2})`} />
          {t.ball && <circle cx={t.ball[0] - t.ball[2] * 0.32} cy={t.ball[1] - t.ball[2] * 0.36} r={t.ball[2] * 0.35} fill="#fff" fillOpacity="0.6" />}
        </g>
        <rect width={w} height={h} filter={`url(#${id}-grain)`} opacity="0.3" />
      </g>
    </svg>
  );
}

// Crescent moon in soft gold.
function Crescent({ i }) {
  return (
    <svg className="tube crescent" viewBox="0 0 210 240" style={{ '--i': i }} aria-hidden="true">
      <defs>
        <radialGradient id="cr-gold" cx="0.35" cy="0.3" r="0.8"><stop stopColor="#fff1b8" /><stop offset="0.45" stopColor="#f6bf3c" /><stop offset="1" stopColor="#c47a10" /></radialGradient>
        <filter id="cr-grain"><feTurbulence type="fractalNoise" baseFrequency="1.1" numOctaves="2" seed="7" /><feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 0.5 -0.12" /></filter>
        <mask id="cr-m"><circle cx="112" cy="124" r="96" fill="#fff" /><circle cx="160" cy="98" r="80" fill="#000" /></mask>
      </defs>
      <g mask="url(#cr-m)" className="pop-in">
        <rect width="260" height="240" fill="url(#cr-gold)" />
        <circle cx="104" cy="118" r="88" fill="none" stroke="#fff" strokeOpacity="0.5" strokeWidth="10" style={{ filter: 'blur(6px)' }} />
        <rect width="260" height="240" filter="url(#cr-grain)" opacity="0.3" />
      </g>
    </svg>
  );
}

const QuizShapes = () => (
  <div className="quiz-shapes">
    {TUBES.map((t, i) => <Tube key={t.id} t={t} i={i} />)}
    <Crescent i={5} />
  </div>
);

/* ---------- Slide 1: title ---------- */

function TitleSlide() {
  return (
    <div className="title-slide">
      <div className="title-glow" aria-hidden="true" />
      <div className="title-group">
      <QuizShapes />
      <svg className="title-art" viewBox="0 0 949 689" role="img" aria-label="تبيان سباق. ലൈവ് സ്പോട്ട് ഖുർആൻ ക്വിസ്">
        <defs>
          <linearGradient id="ink-night" gradientUnits="userSpaceOnUse" x1="150" y1="0" x2="820" y2="600"><stop stopColor="#ffd3a1" /><stop offset="0.45" stopColor="#ff9f6e" /><stop offset="1" stopColor="#ff6f4f" /></linearGradient>
          {strokes.map((s) => (
            <mask key={s.id} id={`ink-${s.id}`} maskUnits="userSpaceOnUse" x="-20" y="-40" width="1000" height="760">
              <path className="pen" d={s.pen} pathLength="1" strokeWidth={s.width} style={{ animationDelay: `${s.at}s`, animationDuration: `${s.time}s` }} />
              <rect className="ink-full" x="-20" y="-40" width="1000" height="760" style={{ animationDelay: `${s.at + s.time - 0.12}s` }} />
            </mask>
          ))}
          <clipPath id="ink-all">{strokes.map((s) => <path key={s.id} d={s.shape} />)}</clipPath>
          <linearGradient id="gleam" x1="0" x2="1" y1="0" y2="0">
            <stop offset="0" stopColor="#ffd98a" stopOpacity="0" />
            <stop offset="0.5" stopColor="#ffe3a6" stopOpacity="0.85" />
            <stop offset="1" stopColor="#ffd98a" stopOpacity="0" />
          </linearGradient>
        </defs>

        {strokes.map((s) => <path key={s.id} className="ink" d={s.shape} mask={`url(#ink-${s.id})`} />)}
        <g clipPath="url(#ink-all)"><rect className="gleam" x="949" y="-20" width="260" height="620" fill="url(#gleam)" /></g>
        {dots.map((d) => <path key={d.d} className="nuqta" d={d.d} fill={d.fill} style={{ animationDelay: `${d.at}s` }} />)}

        {lineOne.map((d, i) => <path key={d} className="malayalam" d={d} style={{ animationDelay: `${2.5 + i * 0.05}s` }} />)}
        {lineTwo.map((d, i) => <path key={d} className="malayalam" d={d} style={{ animationDelay: `${2.95 + i * 0.06}s` }} />)}
        {liveDots.map((d, i) => <path key={d} className="live" d={d} fill="#d9a441" style={{ '--i': i }} />)}
      </svg>
      </div>
      <AwardLogo />
    </div>
  );
}

/* ---------- Slide 2: top three ---------- */

const LEAVES = [-1, 1].flatMap((side) =>
  Array.from({ length: 6 }, (_, i) => {
    const a = ((10 + i * 14) * Math.PI) / 180;
    return [-1, 1].map((edge) => {
      const r = 58 + edge * 5;
      const x = 75 + side * r * Math.sin(a);
      const y = 98 + r * Math.cos(a);
      const turn = (Math.atan2(-Math.sin(a), side * Math.cos(a)) + side * edge * 0.5) * (180 / Math.PI);
      return `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${turn.toFixed(1)})`;
    });
  }).flat()
);

function Emblem({ rank }) {
  return (
    <svg className="emblem" viewBox="0 0 150 176" aria-hidden="true">
      <path d="M75 0l8 8-8 8-8-8zM51 8l6 6-6 6-6-6zM99 8l6 6-6 6-6-6z" />
      {LEAVES.map((t) => <path key={t} d="M-8.5 0Q0-5.5 8.5 0Q0 5.5-8.5 0Z" transform={t} />)}
      <text x="75" y="120" textAnchor="middle">{rank}</text>
    </svg>
  );
}

function CountUp({ to, from = 0, delay }) {
  const [value, setValue] = useState(() => (reducedMotion() ? to : from));
  useEffect(() => {
    if (reducedMotion()) return setValue(to);
    let frame;
    const start = performance.now() + delay;
    const tick = (now) => {
      const t = Math.min(1, Math.max(0, (now - start) / 900));
      setValue(Math.round(from + (to - from) * (1 - (1 - t) ** 3)));
      if (t < 1) frame = requestAnimationFrame(tick);
    };
    frame = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(frame);
  }, [to, from, delay]);
  return value;
}


const Burst = () => (
  <div className="burst" aria-hidden="true">
    {Array.from({ length: 22 }, (_, i) => <i key={i} style={{ '--a': `${i * 16.4 + (i % 3) * 5}deg`, '--d': 0.6 + ((i * 7) % 10) / 14, '--c': `var(--dot-${i % 4})` }} />)}
  </div>
);

const REVEAL = { 3: 0.7, 2: 1.4, 1: 2.2 }; // third place first, winner last

function PodiumSlide({ ranked }) {
  return (
    <div className="podium-slide">
      <AwardLogo />
      <ol className="podium">
        {[2, 1, 3].map((rank) => {
          const person = ranked[rank - 1];
          return (
            <li key={rank} className={`place place-${rank}`} style={{ '--at': `${REVEAL[rank]}s` }}>
              {person && (
                <div className="winner">
                  <strong>{person.name}</strong>
                  {person.location && <span className="winner-location">{person.location}</span>}
                  <span className="winner-score">
                    <b><CountUp to={scoreOf(person)} delay={REVEAL[rank] * 1000 + 500} /> pts</b>
                  </span>
                </div>
              )}
              <div className="step">
                <div className="step-top" />
                <div className="step-front"><Emblem rank={rank} /></div>
              </div>
            </li>
          );
        })}
      </ol>
      {ranked.length > 0 && <Burst />}
    </div>
  );
}

/* ---------- Slide 3: ranking list, 1 to 50 people ---------- */

// Finds the column count that gives the largest cards which still fill the whole area.
// Card proportions are based on 340 x 78 at scale 1.
function fitCards(count, width, height) {
  const gap = Math.max(5, Math.min(width, height) * 0.0095);
  let best = { cols: 1, scale: 0 };
  for (let cols = 1; cols <= Math.min(5, count); cols++) {
    const rows = Math.ceil(count / cols);
    const w = (width - gap * (cols - 1)) / cols;
    const h = (height - gap * (rows - 1)) / rows;
    const scale = Math.min(w / 340, h / 78, 2.6);
    if (scale > best.scale + 0.001) best = { cols, scale };
  }

  // Small screens: when names would be too small to read, keep them readable and let the list glide.
  let total = height;
  if (best.scale * 22 < 11.5) {
    const cols = Math.max(1, Math.floor(width / 230));
    const scale = Math.min(0.73, (width - gap * (cols - 1)) / cols / 340);
    best = { cols, scale };
    const rows = Math.ceil(count / cols);
    total = Math.max(height, rows * 66 * scale + gap * (rows - 1));
  }

  // Columns share people evenly. Spare space goes to the first columns, so the top ranks get taller cards.
  const { cols, scale } = best;
  const w = (width - gap * (cols - 1)) / cols;
  const base = Math.floor(count / cols);
  const extra = count % cols;
  const boxes = [];
  for (let c = 0; c < cols; c++) {
    const rows = base + (c >= cols - extra ? 1 : 0);
    const h = (total - gap * (rows - 1)) / rows;
    for (let r = 0; r < rows; r++) boxes.push({ left: c * (w + gap), top: r * (h + gap), width: w, height: h });
  }
  return { boxes, scale, total };
}

function ListSlide({ ranked, total, duration, newcomer }) {
  const frame = useRef(null);
  const list = useRef(null);
  const glide = useRef(null);
  const [size, setSize] = useState(null);
  // Someone who just finished the quiz arrives a moment later, so everyone sees the card drop into its rank.
  const [arrived, setArrived] = useState(!newcomer);
  useEffect(() => {
    if (arrived) return;
    const timer = setTimeout(() => setArrived(true), 2600);
    return () => clearTimeout(timer);
  }, [arrived]);

  const people = (arrived ? ranked : ranked.filter((p) => keyOf(p) !== newcomer)).slice(0, LIST_SIZE);
  const [atStart] = useState(() => new Set(people.map(keyOf)));

  useLayoutEffect(() => {
    const measure = () => setSize({ width: frame.current.clientWidth, height: frame.current.clientHeight });
    measure();
    const observer = new ResizeObserver(measure);
    observer.observe(frame.current);
    return () => observer.disconnect();
  }, []);

  const layout = size && people.length ? fitCards(people.length, size.width, size.height) : null;
  const overflow = layout ? Math.round(layout.total - size.height) : 0;

  useEffect(() => {
    const reached = glide.current?.currentTime ?? 0;
    glide.current?.cancel();
    glide.current = null;
    if (overflow > 4) {
      glide.current = list.current.animate(
        [{ transform: 'none' }, { transform: `translateY(${-overflow}px)` }],
        { delay: 1800, duration: Math.max(1000, duration - 3600), easing: 'linear', fill: 'both' }
      );
      glide.current.currentTime = reached;
    }
  }, [overflow, duration]);
  useEffect(() => () => glide.current?.cancel(), []);

  // Cards keep a steady order in the page and only change position, so moves stay smooth when ranks change.
  const cards = layout
    ? people.map((p, i) => ({ p, i, key: keyOf(p) })).sort((a, b) => (a.key < b.key ? -1 : 1))
    : [];

  const totalCount = Math.max(total || 0, ranked.length);

  return (
    <div className="list-slide">
      {people.length > 0 && (
        <div className="list-badge" aria-label={`Top ${people.length} out of ${totalCount} participants`}>
          <span>Top <b>{people.length}</b> out of <b>{totalCount}</b></span>
        </div>
      )}
      <div className="list-frame" ref={frame}>
        {people.length === 0 ? (
          <div className="list-empty" role="status">
            <p>ഇതുവരെ ആരും ക്വിസ് പൂർത്തിയാക്കിയിട്ടില്ല.</p>
            <small>മത്സരാർത്ഥികൾ പൂർത്തിയാക്കുമ്പോൾ ലീഡർബോർഡ് ഇവിടെ തത്സമയം കാണാം.</small>
          </div>
        ) : (
          <ol ref={list} className="rank-list">
            {cards.map(({ p, i, key }) => (
              <li
                key={key}
                value={i + 1}
                className={`${i < 3 ? `top top-${i + 1}` : ''} ${atStart.has(key) ? '' : 'joined'} ${key === newcomer ? 'newcomer' : ''}`}
                style={{ ...layout.boxes[i], fontSize: layout.scale * 10, '--wait': `${0.45 + i * 0.022}s` }}
              >
                <span className="rank">{i + 1}</span>
                <span className="person"><strong>{p.name}</strong>{p.location && <small>{p.location}</small>}</span>
                <span className="score"><b>{scoreOf(p)} pts</b><small>{formatTime(p.seconds)}</small></span>
              </li>
            ))}
          </ol>
        )}
      </div>
    </div>
  );
}

/* ---------- Result: shown once, right after someone finishes the quiz ---------- */

// Gift box drawn for the "all correct" card.
const GiftBox = () => (
  <svg className="gift-box" viewBox="0 0 120 120" aria-hidden="true">
    <defs>
      <linearGradient id="gift-body" x1="0" y1="0" x2="0" y2="1"><stop stopColor="#e0553a" /><stop offset="1" stopColor="#a8301a" /></linearGradient>
      <linearGradient id="gift-lid" x1="0" y1="0" x2="0" y2="1"><stop stopColor="#f26a4b" /><stop offset="1" stopColor="#c23f22" /></linearGradient>
    </defs>
    <rect x="20" y="56" width="80" height="54" rx="6" fill="url(#gift-body)" />
    <rect x="53" y="56" width="14" height="54" fill="#ffd25e" />
    <g className="gift-lid">
      <rect x="13" y="38" width="94" height="22" rx="6" fill="url(#gift-lid)" />
      <rect x="53" y="38" width="14" height="22" fill="#ffe07a" />
      <path d="M60 38c-8-14-26-20-30-10-3 8 12 11 30 10Z" fill="#ffd25e" stroke="#e8a920" strokeWidth="2.5" strokeLinejoin="round" />
      <path d="M60 38c8-14 26-20 30-10 3 8-12 11-30 10Z" fill="#ffd25e" stroke="#e8a920" strokeWidth="2.5" strokeLinejoin="round" />
    </g>
    <path className="gift-spark" d="M101 14l2.4 6.6 6.6 2.4-6.6 2.4-2.4 6.6-2.4-6.6-6.6-2.4 6.6-2.4Z" fill="#ffd25e" />
    <path className="gift-spark s2" d="M16 18l1.6 4.4 4.4 1.6-4.4 1.6-1.6 4.4-1.6-4.4-4.4-1.6 4.4-1.6Z" fill="#ffd25e" />
  </svg>
);

// Special confetti for a perfect score: paper, ribbons, stars and tiny gift boxes falling the whole time.
const RAIN_COLORS = ['#f6ac38', '#e0553a', '#1f9d63', '#3fa9f5', '#ffd25e', '#c86bff', '#ff7aa8'];
const RAIN = (() => {
  let seed = 11;
  const r = () => (seed = (seed * 9301 + 49297) % 233280) / 233280;
  return Array.from({ length: 72 }, (_, i) => {
    const t = r();
    return {
      kind: t < 0.12 ? 'box' : t < 0.24 ? 'star' : t < 0.5 ? 'ribbon' : 'paper',
      left: r() * 100, size: 0.7 + r() * 0.8, delay: -r() * 6, fall: 4.2 + r() * 3.2,
      sway: (r() - 0.5) * 120, spin: (r() > 0.5 ? 1 : -1) * (360 + r() * 540), color: RAIN_COLORS[i % RAIN_COLORS.length],
    };
  });
})();
const GiftRain = () => (
  <div className="gift-rain" aria-hidden="true">
    {RAIN.map((p, i) => (
      <i key={i} className={`rain-${p.kind}`} style={{ left: `${p.left}%`, '--s': p.size, '--d': `${p.delay}s`, '--f': `${p.fall}s`, '--x': `${p.sway}px`, '--r': `${p.spin}deg`, '--c': p.color }}>
        {p.kind === 'box' && <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="1.5" fill="#e0553a" /><rect x="3" y="7" width="18" height="4.5" rx="1.2" fill="#f26a4b" /><rect x="10.6" y="7" width="2.8" height="14" fill="#ffd25e" /><path d="M12 7c-2-3-6-4-6.4-2C5.3 6.6 8.5 7.2 12 7Zm0 0c2-3 6-4 6.4-2 .3 1.6-2.9 2.2-6.4 2Z" fill="#ffd25e" /></svg>}
        {p.kind === 'star' && <svg viewBox="-10 -10 20 20"><path d="M0-10C1-2 2-1 10 0 2 1 1 2 0 10-1 2-2 1-10 0-2-1-1-2 0-10Z" fill="#ffd25e" /></svg>}
      </i>
    ))}
  </div>
);

function ResultSlide({ person, rank, total }) {
  const questions = person.questions || 3;
  const correct = Math.min(correctOf(person), questions);
  const allCorrect = correct === questions;
  return (
    <div className={`result-slide ${allCorrect ? 'made-it all-correct' : ''}`}>
      <p className="result-label">{allCorrect ? 'അഭിനന്ദനങ്ങൾ!' : 'പങ്കെടുത്തതിന് നന്ദി!'}</p>
      <div className="result-badge">
        <small>Rank</small>
        <strong><CountUp from={total} to={rank} delay={700} /></strong>
      </div>
      <h2>{person.name}</h2>
      {person.location && <p className="result-place">{person.location}</p>}
      <div className="answers" aria-label={`${correct} of ${questions} correct`}>
        <span className="answer-text"><b>{correct} / {questions}</b> ശരിയുത്തരങ്ങൾ</span>
      </div>
      {allCorrect && (
        <div className="gift" role="status">
          <GiftBox />
          <div className="gift-text">
            <strong>നിങ്ങൾക്കൊരു സമ്മാനം!</strong>
            <span>എല്ലാ ഉത്തരങ്ങളും ശരി. ഇപ്പോൾ തന്നെ കൗണ്ടറിൽ നിന്ന് സമ്മാനം കൈപ്പറ്റൂ.</span>
          </div>
        </div>
      )}
      {allCorrect && <GiftRain />}
      {allCorrect && <Burst />}
    </div>
  );
}

/* ---------- Slider ---------- */

const LABELS = { title: 'Title', podium: 'Top three', list: `Top ${LIST_SIZE}`, result: 'Quiz result' };

// latest: the person who just finished the quiz. A new object shows the result slide,
// then the ranking list with that person's card dropping in, then the normal loop continues.
export default function ThibyanHero({ participants = [], total = 0, latest = null, onStart, startLabel = 'ക്വിസ് ആരംഭിക്കുക' }) {
  // The server's rank order when it gives one. Otherwise highest points first, then the faster time.
  const ranked = useMemo(
    () => [...participants].sort((a, b) => (a.rank && b.rank ? a.rank - b.rank : byRank(a, b))),
    [participants]
  );
  const slides = useMemo(() => ['title', 'podium', 'list'], []);

  const [view, setView] = useState(() => ({ name: latest ? 'result' : 'title', run: 0, person: latest, previous: null, direction: 1 }));

  const go = useCallback((name, direction = 1, person = null) => {
    setView((v) => ({ name, person, run: v.run + 1, previous: { ...v, previous: null }, direction }));
  }, []);

  const step = useCallback((by) => {
    // After a result comes the list, and the person stays marked there for one showing.
    if (view.name === 'result') return go('list', 1, view.person);
    const next = slides[(slides.indexOf(view.name) + by + slides.length) % slides.length];
    if (next !== view.name) go(next, by);
  }, [view, slides, go]);

  // While the screen is open, a new finisher interrupts the loop straight away.
  const seen = useRef(latest);
  useEffect(() => {
    if (latest && latest !== seen.current) go('result', 1, latest);
    seen.current = latest;
  }, [latest, go]);

  const stepNow = useRef(step);
  stepNow.current = step;
  useEffect(() => {
    const person = view.person;
    const gift = view.name === 'result' && person && correctOf(person) >= (person.questions || 3);
    const timer = setTimeout(() => stepNow.current(1), gift ? GIFT_RESULT : DURATION[view.name]);
    return () => clearTimeout(timer);
  }, [view.run, view.name]);

  useEffect(() => {
    const onKey = (e) => {
      if (e.key === 'ArrowRight') step(1);
      if (e.key === 'ArrowLeft') step(-1);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [step]);

  // The old slide stays mounted only while it moves out.
  const clearPrevious = () => setView((v) => (v.previous ? { ...v, previous: null } : v));

  const draw = ({ name, person }) => {
    if (name === 'podium') return <PodiumSlide ranked={ranked} />;
    if (name === 'list') return <ListSlide ranked={ranked} total={total} duration={DURATION.list} newcomer={person && keyOf(person)} />;
    if (name === 'result') {
      const rank = ranked.findIndex((p) => keyOf(p) === keyOf(person)) + 1;
      return <ResultSlide person={person} rank={person.rank || rank || ranked.length + 1} total={Math.max(person.total || total || ranked.length, 1)} />;
    }
    return <TitleSlide />;
  };

  const shown = [view.previous && { ...view.previous, state: 'leaving' }, { ...view, state: view.run ? 'entering' : 'first' }].filter(Boolean);

  return (
    <main className={`hero ${view.direction < 0 ? 'backwards' : ''}`}>
      <div className="sky" aria-hidden="true" />
      <div className="drift" aria-hidden="true">{Array.from({ length: 12 }, (_, i) => <i key={i} />)}</div>

      {shown.map((s) => (
        <section
          key={s.run}
          className={`slide ${s.state}`}
          aria-label={LABELS[s.name]}
          aria-hidden={s.state === 'leaving'}
          onAnimationEnd={(e) => { if (s.state === 'leaving' && e.target === e.currentTarget) clearPrevious(); }}
        >
          {draw(s)}
        </section>
      ))}

      {onStart && <button className="start" onClick={onStart}>{startLabel}</button>}

      <nav className="pips" aria-label="Slides">
        {slides.length > 1 && slides.map((name, i) => (
          <button key={name} aria-label={LABELS[name]} aria-current={name === view.name || undefined} onClick={() => name !== view.name && go(name, i < slides.indexOf(view.name) ? -1 : 1)}><i /></button>
        ))}
      </nav>
    </main>
  );
}
