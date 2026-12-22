<?php

namespace Tests\Feature;

use App\Services\KioskQuizService;
use Mockery;
use Tests\TestCase;

class ThibyanSibaqTest extends TestCase
{
    private function mockLeaderboard(): array
    {
        return [
            'top' => [
                [
                    'id' => 1,
                    'rank' => 1,
                    'name' => 'Fathima Beevi',
                    'place' => 'Kozhikode',
                    'points' => 30,
                    'correct_count' => 3,
                    'duration_ms' => 41000,
                    'time' => '00:41',
                ],
            ],
            'total_participants' => 1,
        ];
    }

    public function test_thibyan_public_route_renders_react_app_in_public_mode(): void
    {
        $mock = Mockery::mock(KioskQuizService::class);
        $mock->shouldReceive('getLeaderboard')->once()->andReturn($this->mockLeaderboard());
        $this->app->instance(KioskQuizService::class, $mock);

        $response = $this->get('/thibyan');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertSee('thibyan-assets/thibyan.js');
        $response->assertSee('thibyan-assets/thibyan.css');
        $response->assertSee('"mode":"public"', false);
        $response->assertDontSee('"mode":"counter"', false);
    }

    public function test_thibyan_counter_route_renders_react_app_in_counter_mode(): void
    {
        $mock = Mockery::mock(KioskQuizService::class);
        $mock->shouldReceive('getLeaderboard')->once()->andReturn($this->mockLeaderboard());
        $this->app->instance(KioskQuizService::class, $mock);

        $response = $this->get('/thibyan-counter');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertSee('thibyan-assets/thibyan.js');
        $response->assertSee('thibyan-assets/thibyan.css');
        $response->assertSee('"mode":"counter"', false);
        $response->assertDontSee('"mode":"public"', false);
    }

    public function test_kiosk_api_validation_rejects_invalid_start_and_submit_payloads(): void
    {
        $this->postJson('/kiosk/api/start', [
            'name' => 'A',
            'phone' => '1234567890',
        ])->assertStatus(422);

        $this->postJson('/kiosk/api/start', [
            'name' => 'Valid Name',
            'phone' => '123456',
        ])->assertStatus(422);

        $this->postJson('/kiosk/api/submit', [
            'attempt_token' => 'short-invalid-token',
            'answers' => [],
        ])->assertStatus(422);
    }
}
