import { useCallback, useEffect, useState } from 'react';
import { getLeaderboard, mapLeaderboard } from './api.js';

const REFRESH = 5000; // also picks up people who played on another device

export function useLeaderboard(enabled = true) {
  const hasInitial = Boolean(window.INITIAL_DATA?.leaderboard);
  const [board, setBoard] = useState(() =>
    hasInitial
      ? mapLeaderboard(window.INITIAL_DATA.leaderboard)
      : { people: [], total: 0 }
  );
  const [latest, setLatest] = useState(null);

  const refresh = useCallback(async () => {
    try {
      const next = await getLeaderboard();
      setBoard(next);
      return next;
    } catch {
      return null; // keep showing the last list if the network drops for a moment
    }
  }, []);

  useEffect(() => {
    if (!enabled) return undefined;
    let cancelled = false;
    let timer;
    const schedule = () => {
      if (cancelled) return;
      const jitter = Math.floor(Math.random() * 2000);
      timer = setTimeout(async () => {
        if (document.visibilityState === 'visible') await refresh();
        schedule();
      }, REFRESH + jitter);
    };
    const onVisible = () => {
      if (document.visibilityState === 'visible') refresh();
    };
    if (!hasInitial) refresh();
    schedule();
    document.addEventListener('visibilitychange', onVisible);
    return () => {
      cancelled = true;
      clearTimeout(timer);
      document.removeEventListener('visibilitychange', onVisible);
    };
  }, [enabled, hasInitial, refresh]);

  // After a quiz: reload the list, then show this person's result and their card in the list.
  const finishQuiz = useCallback(async (details, result) => {
    const next = await refresh();
    const people = next?.people || [];
    const found = (result.id != null && people.find((p) => String(p.id) === String(result.id)))
      || people.find((p) => p.name === details.name && p.location === details.place && p.points === result.points);
    setLatest({
      ...(found || { id: `me-${Date.now()}`, name: details.name, location: details.place, seconds: result.seconds, correct: result.correct ?? undefined }),
      points: found?.points ?? result.points ?? 0,
      correct: result.correct ?? found?.correct,
      questions: result.questions,
      rank: result.rank ?? found?.rank,
      total: next?.total,
    });
  }, [refresh]);

  const clearLatest = useCallback(() => setLatest(null), []);

  return { people: board.people || [], total: board.total, latest, finishQuiz, clearLatest };
}
