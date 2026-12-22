export const LIST_SIZE = 50;

// Score shown on screen: 1000 for each correct answer, plus 10 bonus points for every second saved
// (1 point per tenth of a second) out of the 60 seconds the quiz allows (3 questions x 20 s).
// The bonus is at most 600, so more correct answers always rank higher, and among equal answers
// the faster player always scores more.
export const QUIZ_SECONDS = 60;
export const PER_CORRECT = 1000;
export const correctOf = (p) => {
  if (p.correct != null) return Number(p.correct);
  const pts = Number(p.points) || 0;
  return pts >= PER_CORRECT ? Math.floor(pts / PER_CORRECT) : Math.round(pts / 10);
};
export const bonusOf = (p) => Math.max(0, Math.floor((QUIZ_SECONDS - (Number(p.seconds) || 0)) * 10 + 1e-6));
export const scoreOf = (p) => correctOf(p) * PER_CORRECT + bonusOf(p);

// Highest score first. Same score: the exact time decides, to the millisecond. Still equal: whoever finished first.
export const byRank = (a, b) => scoreOf(b) - scoreOf(a) || (a.seconds || 0) - (b.seconds || 0) || (a.finished || 0) - (b.finished || 0);

export const keyOf = (p) => String(p.id ?? `${p.name}|${p.location}`);

// Adds one finished quiz. If the same person plays again, only their better result is kept.
export function addResult(results, result) {
  const old = results.find((p) => keyOf(p) === keyOf(result));
  if (old && byRank(old, result) <= 0) return results;
  return [...results.filter((p) => p !== old), result];
}

export function rankOf(results, person) {
  return [...results].sort(byRank).findIndex((p) => keyOf(p) === keyOf(person)) + 1;
}
