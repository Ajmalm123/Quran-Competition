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
    public const POINTS_PER_QUESTION = 1000;
    public const QUIZ_SECONDS = 60;
    public const BONUS_PER_SECOND = 10;
    public const MAX_ATTEMPT_LIFETIME_MS = 600000; // 10 minutes
    public const LEADERBOARD_CACHE_KEY = 'kiosk_leaderboard_top50_v2';
    public const ACTIVE_QUESTION_IDS_CACHE_KEY = 'kiosk_active_question_ids';

    /**
     * Start a new kiosk quiz attempt with 3 randomly shuffled active questions.
     *
     * @throws Exception
     */
    public function startAttempt(string $name, string $phone, ?string $place = null): array
    {
        $normalizedPhone = $this->normalizePhone($phone);
        if (strlen($normalizedPhone) < 6) {
            throw new Exception('ശരിയായ ഫോൺ നമ്പർ നൽകുക.');
        }

        $lock = Cache::lock('kiosk_start_' . sha1($normalizedPhone), 5);

        return $lock->block(3, function () use ($name, $phone, $normalizedPhone, $place) {
            if ($this->hasCompletedAttemptForPhone($normalizedPhone)) {
                throw new Exception('ഈ മൊബൈൽ നമ്പർ ഉപയോഗിച്ച് ഇതിനകം ക്വിസ് സമർപ്പിച്ചിട്ടുണ്ട്. ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.');
            }

            $activeIds = Cache::remember(self::ACTIVE_QUESTION_IDS_CACHE_KEY, 60, function () {
                return KioskQuestion::query()
                    ->where('is_active', true)
                    ->pluck('id')
                    ->all();
            });

            if (count($activeIds) < self::QUESTIONS_PER_ATTEMPT) {
                Cache::forget(self::ACTIVE_QUESTION_IDS_CACHE_KEY);
                throw new Exception('കിയോസ്ക് ക്വിസ് ചോദ്യങ്ങൾ പൂർണ്ണമായി സെറ്റ് ചെയ്തിട്ടില്ല (കുറഞ്ഞത് 3 ആക്ടീവ് ചോദ്യങ്ങൾ ആവശ്യമാണ്).');
            }

            $pickedIds = $this->pickRandomIds($activeIds, self::QUESTIONS_PER_ATTEMPT);

            $questions = KioskQuestion::query()
                ->select(['id', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d'])
                ->whereIn('id', $pickedIds)
                ->get()
                ->shuffle();

            if ($questions->count() < self::QUESTIONS_PER_ATTEMPT) {
                Cache::forget(self::ACTIVE_QUESTION_IDS_CACHE_KEY);
                throw new Exception('കിയോസ്ക് ക്വിസ് ചോദ്യങ്ങൾ പൂർണ്ണമായി സെറ്റ് ചെയ്തിട്ടില്ല (കുറഞ്ഞത് 3 ആക്ടീവ് ചോദ്യങ്ങൾ ആവശ്യമാണ്).');
            }

            $now = Carbon::now();
            $startedAtMs = (int) round(microtime(true) * 1000);

            $attempt = KioskAttempt::create([
                'attempt_token' => Str::random(48),
                'participant_name' => $this->sanitizeText($name),
                'participant_phone' => $normalizedPhone ?: trim($phone),
                'participant_place' => $place ? $this->sanitizeText($place) : null,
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
        });
    }

    /**
     * Submit answers for a kiosk attempt with server-authoritative millisecond timing.
     *
     * @param array<int|string, mixed> $submittedAnswers [question_id => 'A'|'B'|'C'|'D']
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

            $submittedAtMs = (int) round(microtime(true) * 1000);
            $rawDurationMs = max(0, $submittedAtMs - (int) $locked->started_at_ms);

            if ($rawDurationMs > self::MAX_ATTEMPT_LIFETIME_MS) {
                throw new Exception('ക്വിസ് സെഷൻ സമയം അവസാനിച്ചു. ദയവായി വീണ്ടും ആരംഭിക്കുക.');
            }

            if ($this->hasCompletedAttemptForPhone($locked->participant_phone, $locked->id)) {
                throw new Exception('ഈ മൊബൈൽ നമ്പർ ഉപയോഗിച്ച് ഇതിനകം ക്വിസ് സമർപ്പിച്ചിട്ടുണ്ട്. ഒരാൾക്ക് ഒരു തവണ മാത്രമേ പങ്കെടുക്കാൻ സാധിക്കൂ.');
            }

            $durationMs = $rawDurationMs;
            $now = Carbon::now();

            $questionIds = $locked->question_ids ?? [];
            $questions = KioskQuestion::query()
                ->select(['id', 'correct_option'])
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

            $timeBonus = max(0, (int) floor((self::QUIZ_SECONDS - ($durationMs / 1000)) * self::BONUS_PER_SECOND + 1e-6));
            $maxScore = (self::QUESTIONS_PER_ATTEMPT * self::POINTS_PER_QUESTION) + (self::QUIZ_SECONDS * self::BONUS_PER_SECOND);
            $totalScore = min($maxScore, $score + $timeBonus);

            $locked->update([
                'status' => KioskAttempt::STATUS_COMPLETED,
                'submitted_at' => $now,
                'submitted_at_ms' => $submittedAtMs,
                'duration_ms' => $durationMs,
                'score' => $totalScore,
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
            'max_score' => (self::QUESTIONS_PER_ATTEMPT * self::POINTS_PER_QUESTION) + (self::QUIZ_SECONDS * self::BONUS_PER_SECOND),
            'correct_count' => (int) $completedAttempt->correct_count,
            'total_questions' => self::QUESTIONS_PER_ATTEMPT,
            'duration_ms' => (int) $completedAttempt->duration_ms,
            'formatted_duration' => $completedAttempt->formatted_duration,
            'rank' => $this->getAttemptRank($completedAttempt),
        ];
    }

    /**
     * Get top 50 leaderboard entries and total participants, fully cached for high concurrency.
     */
    public function getLeaderboard(): array
    {
        return Cache::remember(self::LEADERBOARD_CACHE_KEY, 10, function () {
            $attempts = KioskAttempt::query()
                ->select(['id', 'participant_name', 'participant_place', 'score', 'correct_count', 'duration_ms'])
                ->where('status', KioskAttempt::STATUS_COMPLETED)
                ->orderByDesc('score')
                ->orderBy('duration_ms', 'asc')
                ->orderBy('id', 'asc')
                ->limit(50)
                ->get();

            $top = [];
            $rank = 1;
            foreach ($attempts as $attempt) {
                $top[] = [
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

            $totalParticipants = KioskAttempt::query()
                ->where('status', KioskAttempt::STATUS_COMPLETED)
                ->count();

            return [
                'top' => $top,
                'total_participants' => $totalParticipants,
            ];
        });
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

        $candidates = array_values(array_unique(array_filter([
            $target,
            '0' . $target,
            '91' . $target,
            '+91' . $target,
        ])));

        return KioskAttempt::query()
            ->where('status', KioskAttempt::STATUS_COMPLETED)
            ->whereIn('participant_phone', $candidates)
            ->when($excludeAttemptId !== null, fn ($q) => $q->where('id', '!=', $excludeAttemptId))
            ->exists();
    }

    /**
     * Pick N distinct random IDs using cryptographically secure random_int.
     *
     * @param array<int, int|string> $ids
     * @return array<int, int|string>
     */
    protected function pickRandomIds(array $ids, int $count): array
    {
        $pool = array_values($ids);
        $total = count($pool);
        $picked = [];
        for ($i = 0; $i < $count && $i < $total; $i++) {
            $j = random_int($i, $total - 1);
            [$pool[$i], $pool[$j]] = [$pool[$j], $pool[$i]];
            $picked[] = $pool[$i];
        }
        return $picked;
    }

    protected function sanitizeText(string $value): string
    {
        return trim(strip_tags($value));
    }
}
