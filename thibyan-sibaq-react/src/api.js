// Talks to the Laravel kiosk quiz backend:
// GET /kiosk/api/leaderboard, POST /kiosk/api/start, POST /kiosk/api/submit.

const BASE = '/kiosk/api';

const csrf = () => window.INITIAL_DATA?.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '';

async function call(path, body) {
  const res = await fetch(BASE + path, {
    method: body ? 'POST' : 'GET',
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json',
      ...(body && {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf(),
        'X-Requested-With': 'XMLHttpRequest',
      }),
    },
    body: body && JSON.stringify(body),
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    const first = data.errors && Object.values(data.errors).flat()[0];
    throw new Error(first || data.message || 'സെർവറുമായി ബന്ധപ്പെടാനായില്ല. വീണ്ടും ശ്രമിക്കുക.');
  }
  return data;
}

/* ---------- Leaderboard ---------- */

const fromEntry = (p) => ({
  id: p.id,
  rank: p.rank,
  name: p.name,
  location: p.place || '',
  points: Number(p.points) || 0,
  seconds: (Number(p.duration_ms) || 0) / 1000,
  correct: p.correct_count,
});

export const mapLeaderboard = (data) => ({
  people: (data?.top || []).map(fromEntry),
  total: data?.total_participants ?? (data?.top || []).length,
});

export async function getLeaderboard() {
  const data = await call('/leaderboard');
  return mapLeaderboard(data);
}

/* ---------- Start and Submit ---------- */

const OPTION_LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

const toStart = ({ name, phone, place }) => ({ name, phone, place });

const fromStart = (data) => {
  const d = data.data || data;
  const list = d.questions || d.quiz?.questions || [];
  return {
    attempt: d.attempt_token ?? d.attempt_id ?? d.attempt?.id ?? d.participant_id ?? d.participant?.id ?? d.id ?? d.token ?? null,
    questions: list.map((q, i) => ({
      id: q.id ?? i,
      text: q.question ?? q.text ?? q.title ?? '',
      options: (q.options ?? q.choices ?? q.answers ?? []).map((o, j) =>
        typeof o === 'string'
          ? { id: OPTION_LETTERS[j] ?? String(j), text: o }
          : { id: o.id ?? o.key ?? OPTION_LETTERS[j] ?? j, text: o.text ?? o.option ?? o.label ?? o.value ?? '' }
      ),
    })),
  };
};

const toSubmit = (attempt, answers) => ({
  attempt_token: attempt,
  answers: Object.fromEntries(answers.map((a) => [a.question, a.option ?? null])),
});

const fromSubmit = (data) => {
  const d = data.data || data;
  return {
    id: d.participant_id ?? d.participant?.id ?? d.id ?? null,
    points: d.points ?? d.score,
    correct: d.correct_count,
    rank: d.rank,
    seconds: d.duration_ms != null ? Number(d.duration_ms) / 1000 : undefined,
  };
};

export async function startQuiz(details) {
  return fromStart(await call('/start', toStart(details)));
}

export async function submitQuiz(attempt, answers) {
  return fromSubmit(await call('/submit', toSubmit(attempt, answers)));
}
