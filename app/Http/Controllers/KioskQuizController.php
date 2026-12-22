<?php

namespace App\Http\Controllers;

use App\Services\KioskQuizService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class KioskQuizController extends Controller
{
    public function __construct(
        protected KioskQuizService $kioskService
    ) {
    }

    /**
     * Render the Kiosk Final Round Quiz SPA page.
     */
    public function index(): View
    {
        return view('kiosk.index', [
            'leaderboard' => $this->kioskService->getLeaderboard(),
            'csrfToken' => csrf_token(),
        ]);
    }

    /**
     * Render the public Thibyan Sibaq leaderboard view (no login, no quiz start).
     */
    public function thibyanPublic(): Response
    {
        return response()
            ->view('thibyan.index', [
                'initialData' => [
                    'mode' => 'public',
                    'leaderboard' => $this->kioskService->getLeaderboard(),
                    'csrfToken' => csrf_token(),
                ],
                'csrfToken' => csrf_token(),
            ])
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * Render the Thibyan Sibaq counter kiosk panel (login + quiz flow).
     */
    public function thibyanCounter(): Response
    {
        return response()
            ->view('thibyan.index', [
                'initialData' => [
                    'mode' => 'counter',
                    'leaderboard' => $this->kioskService->getLeaderboard(),
                    'csrfToken' => csrf_token(),
                ],
                'csrfToken' => csrf_token(),
            ])
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * Return live leaderboard JSON.
     */
    public function leaderboard(): JsonResponse
    {
        return response()
            ->json($this->kioskService->getLeaderboard())
            ->header('Cache-Control', 'public, max-age=3, stale-while-revalidate=5')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    /**
     * Start a new kiosk quiz attempt for a participant.
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^(?:\+?91|0)?[6-9]\d{9}$/'],
            'place' => ['nullable', 'string', 'max:120'],
        ], [
            'name.required' => 'ദയവായി നിങ്ങളുടെ പേര് നൽകുക.',
            'name.min' => 'പേര് കുറഞ്ഞത് 2 അക്ഷരങ്ങളെങ്കിലും വേണം.',
            'phone.required' => 'ദയവായി ഫോൺ നമ്പർ നൽകുക.',
            'phone.regex' => 'ശരിയായ 10 അക്ക മൊബൈൽ നമ്പർ നൽകുക.',
        ]);

        try {
            $payload = $this->kioskService->startAttempt(
                $validated['name'],
                $validated['phone'],
                $validated['place'] ?? null
            );

            return response()->json($payload);
        } catch (Exception $e) {
            return response()->json([
                'code' => 'NOT_READY',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Submit answers and compute score + exact server-side duration.
     */
    public function submit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'attempt_token' => ['required', 'string', 'size:48', 'alpha_num'],
            'answers' => ['required', 'array', 'max:10'],
        ]);

        try {
            $result = $this->kioskService->submitAttempt(
                $validated['attempt_token'],
                $validated['answers']
            );

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'code' => 'SUBMIT_ERROR',
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
