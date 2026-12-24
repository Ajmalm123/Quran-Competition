// Talks to the Laravel kiosk quiz backend:
// GET /kiosk/api/leaderboard, POST /kiosk/api/start, POST /kiosk/api/submit.

const BASE = '/kiosk/api';
const TIMEOUT_MS = 15000;

const csrf = () => window.INITIAL_DATA?.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '';

const STATUS_MESSAGES = {
  404: 'ഈ സേവനം ഇപ്പോൾ ലഭ്യമല്ല. ദയവായി പേജ് റീലോഡ് ചെയ്ത് ശ്രമിക്കുക.',
  419: 'സെഷൻ കാലാവധി കഴിഞ്ഞു. ദയവായി പേജ് റീലോഡ് ചെയ്ത് വീണ്ടും ശ്രമിക്കുക.',
  429: 'അധികം ശ്രമങ്ങൾ നടന്നു. കുറച്ച് നിമിഷത്തിന് ശേഷം വീണ്ടും ശ്രമിക്കുക.',
};

function toNetworkError(err) {
  if (typeof navigator !== 'undefined' && navigator.onLine === false) {
    return new Error('ഇന്റർനെറ്റ് കണക്ഷൻ ഇല്ല. ദയവായി Wi-Fi അല്ലെങ്കിൽ മൊബൈൽ ഡാറ്റ പരിശോധിക്കുക.');
  }
  if (err?.name === 'AbortError') {
    return new Error('സെർവറിൽ നിന്ന് മറുപടി ലഭിക്കാൻ കൂടുതൽ സമയമെടുക്കുന്നു. നെറ്റ്‌വർക്ക് വേഗത പരിശോധിച്ച് വീണ്ടും ശ്രമിക്കുക.');
  }
  if (err instanceof TypeError) {
    return new Error('നെറ്റ്‌വർക്ക് തകരാർ കാരണം സെർവറുമായി ബന്ധപ്പെടാനായില്ല. ഇന്റർനെറ്റ് കണക്ഷൻ പരിശോധിച്ച് വീണ്ടും ശ്രമിക്കുക.');
  }
  return err instanceof Error ? err : new Error('സെർവറുമായി ബന്ധപ്പെടാനായില്ല. വീണ്ടും ശ്രമിക്കുക.');
}

async function call(path, body) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), TIMEOUT_MS);
  let res;
  try {
    res = await fetch(BASE + path, {
      method: body ? 'POST' : 'GET',
      credentials: 'same-origin',
      signal: controller.signal,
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
  } catch (err) {
    throw toNetworkError(err);
  } finally {
    clearTimeout(timer);
  }

  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    if (STATUS_MESSAGES[res.status]) throw new Error(STATUS_MESSAGES[res.status]);
    if (res.status >= 500) throw new Error('സെർവറിൽ താൽക്കാലിക തകരാറുണ്ട്. കുറച്ച് സമയത്തിന് ശേഷം വീണ്ടും ശ്രമിക്കുക.');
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
