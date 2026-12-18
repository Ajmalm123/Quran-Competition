<?php

namespace App\Http\Controllers;

use App\Services\KioskQuizService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
     * Return live leaderboard JSON.
     */
    public function leaderboard(): JsonResponse
    {
        return response()->json($this->kioskService->getLeaderboard());
    }

    /**
     * Start a new kiosk quiz attempt for a participant.
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:6', 'max:25'],
            'place' => ['nullable', 'string', 'max:120'],
        ], [
            'name.required' => 'ദയവായി നിങ്ങളുടെ പേര് നൽകുക.',
            'name.min' => 'പേര് കുറഞ്ഞത് 2 അക്ഷരങ്ങളെങ്കിലും വേണം.',
            'phone.required' => 'ദയവായി ഫോൺ നമ്പർ നൽകുക.',
            'phone.min' => 'ശരിയായ ഫോൺ നമ്പർ നൽകുക.',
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
            'attempt_token' => ['required', 'string'],
            'answers' => ['required', 'array'],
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
