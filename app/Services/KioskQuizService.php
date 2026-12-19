<?php

namespace App\Services;

use App\Models\KioskAttempt;
use App\Models\KioskQuestion;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KioskQuizService
{
    public const QUESTIONS_PER_ATTEMPT = 3;
    public const POINTS_PER_QUESTION = 10;
    public const LEADERBOARD_CACHE_KEY = 'kiosk_leaderboard_top20';

    /**
     * Start a new kiosk quiz attempt with 3 randomly shuffled active questions.
     *
     * @throws Exception
     */
    public function startAttempt(string $name, string $phone, ?string $place = null): array
    {
        if ($this->hasCompletedAttemptForPhone($phone)) {
            throw new Exception('ഈ മൊബൈൽ നമ്പർ ഉപയോഗിച്ച് ഇതിനകം ക്വിസ് സമർപ്പിച്ചിട്ടുണ്ട്. ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.');
        }

        $questions = KioskQuestion::query()
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(self::QUESTIONS_PER_ATTEMPT)
            ->get();

        if ($questions->count() < self::QUESTIONS_PER_ATTEMPT) {
            throw new Exception('കിയോസ്ക് ക്വിസ് ചോദ്യങ്ങൾ പൂർണ്ണമായി സെറ്റ് ചെയ്തിട്ടില്ല (കുറഞ്ഞത് 3 ആക്ടീവ് ചോദ്യങ്ങൾ ആവശ്യമാണ്).');
        }

        $now = Carbon::now();
        $startedAtMs = (int) round(microtime(true) * 1000);

        $attempt = KioskAttempt::create([
            'attempt_token' => Str::random(48),
            'participant_name' => trim($name),
            'participant_phone' => trim($phone),
            'participant_place' => $place ? trim($place) : null,
            'status' => KioskAttempt::STATUS_IN_PROGRESS,
            'started_at' => $now,
            'started_at_ms' => $startedAtMs,
            'score' => 0,
            'correct_count' => 0,
            'question_ids' => $questions->pluck('id')->values()->all(),
        ]);

        return [
            'attempt_token' => $attempt->attempt_token,
            'started_at_ms' => $startedAtMs,
            'server_now_ms' => $startedAtMs,
            'total_questions' => self::QUESTIONS_PER_ATTEMPT,
            'questions' => $questions->map(fn (KioskQuestion $q) => [
                'id' => (int) $q->id,
                'text' => $q->question_text,
                'options' => $q->options_array,
            ])->values()->all(),
        ];
    }

    /**
     * Submit answers for a kiosk attempt with server-authoritative millisecond timing.
     *
     * @param array<int, string> $submittedAnswers [question_id => 'A'|'B'|'C'|'D']
     * @throws Exception
     */
    public function submitAttempt(string $attemptToken, array $submittedAnswers): array
    {
        $completedAttempt = DB::transaction(function () use ($attemptToken, $submittedAnswers) {
            $locked = KioskAttempt::query()
                ->where('attempt_token', $attemptToken)
                ->lockForUpdate()
                ->first();

            if (!$locked) {
                throw new Exception('ക്വിസ് സെഷൻ കണ്ടെത്താനായില്ല. ദയവായി വീണ്ടും ആരംഭിക്കുക.');
            }

            if ($locked->status === KioskAttempt::STATUS_COMPLETED) {
                return $locked;
            }

            if ($this->hasCompletedAttemptForPhone($locked->participant_phone, $locked->id)) {
                throw new Exception('ഈ മൊബൈൽ നമ്പർ ഉപയോഗിച്ച് ഇതിനകം ക്വിസ് സമർപ്പിച്ചിട്ടുണ്ട്. ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.');
            }

            $submittedAtMs = (int) round(microtime(true) * 1000);
            $durationMs = max(0, $submittedAtMs - (int) $locked->started_at_ms);
            $now = Carbon::now();

            $questionIds = $locked->question_ids ?? [];
            $questions = KioskQuestion::query()
                ->whereIn('id', $questionIds)
                ->get()
                ->keyBy('id');

            $score = 0;
            $correctCount = 0;
            $answerLog = [];

            foreach ($questionIds as $qId) {
                $question = $questions->get($qId);
                if (!$question) {
                    continue;
                }

                $selected = strtoupper(trim((string) ($submittedAnswers[$qId] ?? '')));
                if (!in_array($selected, ['A', 'B', 'C', 'D'], true)) {
                    $selected = null;
                }

                $correctOption = strtoupper((string) $question->correct_option);
                $isCorrect = ($selected !== null && $selected === $correctOption);

                if ($isCorrect) {
                    $correctCount++;
                    $score += self::POINTS_PER_QUESTION;
                }

                $answerLog[$qId] = [
                    'selected' => $selected,
                    'correct' => $correctOption,
                    'is_correct' => $isCorrect,
                ];
            }

            $locked->update([
                'status' => KioskAttempt::STATUS_COMPLETED,
                'submitted_at' => $now,
                'submitted_at_ms' => $submittedAtMs,
                'duration_ms' => $durationMs,
                'score' => min(self::QUESTIONS_PER_ATTEMPT * self::POINTS_PER_QUESTION, $score),
                'correct_count' => $correctCount,
                'answers' => $answerLog,
            ]);

            Cache::forget(self::LEADERBOARD_CACHE_KEY);

            return $locked->fresh();
        });

        return [
            'id' => (int) $completedAttempt->id,
            'participant_name' => $completedAttempt->participant_name,
            'participant_place' => $completedAttempt->participant_place,
            'score' => (int) $completedAttempt->score,
            'max_score' => self::QUESTIONS_PER_ATTEMPT * self::POINTS_PER_QUESTION,
            'correct_count' => (int) $completedAttempt->correct_count,
            'total_questions' => self::QUESTIONS_PER_ATTEMPT,
            'duration_ms' => (int) $completedAttempt->duration_ms,
            'formatted_duration' => $completedAttempt->formatted_duration,
            'rank' => $this->getAttemptRank($completedAttempt),
        ];
    }

    /**
     * Get top 10 leaderboard entries ordered by score DESC, duration_ms ASC, id ASC.
     */
    public function getLeaderboard(): array
    {
        $top = Cache::remember(self::LEADERBOARD_CACHE_KEY, 10, function () {
            $attempts = KioskAttempt::query()
                ->where('status', KioskAttempt::STATUS_COMPLETED)
                ->orderByDesc('score')
                ->orderBy('duration_ms', 'asc')
                ->orderBy('id', 'asc')
                ->limit(20)
                ->get();

            $list = [];
            $rank = 1;
            foreach ($attempts as $attempt) {
                $list[] = [
                    'id' => (int) $attempt->id,
                    'rank' => $rank++,
                    'name' => $attempt->participant_name,
                    'place' => $attempt->participant_place ?: 'Contestant',
                    'points' => (int) $attempt->score,
                    'correct_count' => (int) $attempt->correct_count,
                    'duration_ms' => (int) $attempt->duration_ms,
                    'time' => $attempt->formatted_duration,
                ];
            }

            return $list;
        });

        $totalParticipants = KioskAttempt::query()
            ->where('status', KioskAttempt::STATUS_COMPLETED)
            ->count();

        return [
            'top' => $top,
            'total_participants' => $totalParticipants,
        ];
    }

    protected function getAttemptRank(KioskAttempt $attempt): int
    {
        $ahead = KioskAttempt::query()
            ->where('status', KioskAttempt::STATUS_COMPLETED)
            ->where(function ($q) use ($attempt) {
                $q->where('score', '>', $attempt->score)
                    ->orWhere(function ($q2) use ($attempt) {
                        $q2->where('score', '=', $attempt->score)
                            ->where('duration_ms', '<', $attempt->duration_ms);
                    })
                    ->orWhere(function ($q3) use ($attempt) {
                        $q3->where('score', '=', $attempt->score)
                            ->where('duration_ms', '=', $attempt->duration_ms)
                            ->where('id', '<', $attempt->id);
                    });
            })
            ->count();

        return $ahead + 1;
    }

    protected function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone)) ?? '';

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return substr($digits, 2);
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return substr($digits, 1);
        }

        return $digits;
    }

    protected function hasCompletedAttemptForPhone(string $phone, ?int $excludeAttemptId = null): bool
    {
        $target = $this->normalizePhone($phone);
        if ($target === '') {
            return false;
        }

        $query = KioskAttempt::query()
            ->where('status', KioskAttempt::STATUS_COMPLETED)
            ->select(['id', 'participant_phone']);

        if ($excludeAttemptId !== null) {
            $query->where('id', '!=', $excludeAttemptId);
        }

        foreach ($query->cursor() as $attempt) {
            if ($this->normalizePhone((string) $attempt->participant_phone) === $target) {
                return true;
            }
        }

        return false;
    }
}
