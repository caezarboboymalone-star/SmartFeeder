<?php

namespace Tests\Feature\Services;

use App\Services\BackupPredictionService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class BackupPredictionServiceTest extends TestCase
{
    private const ENDPOINT = 'http://127.0.0.1:8001/predict';

    /** @return array<string, int|float|string> */
    private function features(): array
    {
        return [
            'feeding_period' => 'Morning',
            'sensor_state_at_decision' => 'NO_FEED',
            'recent_missed_rate_7d' => 0.142857,
            'hours_since_last_completed_feeding' => 14.5,
        ];
    }

    /** @return array<string, bool|float|int|string> */
    private function response(): array
    {
        return [
            'success' => true,
            'model_version' => 'SmartFeeder Synthetic Backup Recommendation Candidate v1',
            'data_provenance' => 'SYNTHETIC SIMULATED DATA — NOT REAL FARM DATA',
            'shadow_mode' => true,
            'automatic_backup_feeding_enabled' => false,
            'feeding_command_created' => false,
            'backup_recommended' => 1,
            'backup_probability' => 0.73,
            'threshold' => 0.5,
            'recommendation' => 'Backup recommended (shadow only)',
        ];
    }

    public function test_sends_exact_candidate_features_and_accepts_shadow_response(): void
    {
        config()->set('services.smartfeeder_ai.url', 'http://127.0.0.1:8001');
        Http::preventStrayRequests();
        Http::fake([
            self::ENDPOINT => Http::response($this->response(), 200),
        ]);

        $prediction = app(BackupPredictionService::class)->predict($this->features());

        $this->assertSame(1, $prediction['backup_recommended']);
        $this->assertSame(false, $prediction['feeding_command_created']);
        Http::assertSent(fn (Request $request): bool =>
            $request->url() === self::ENDPOINT
            && $request->method() === 'POST'
            && $request->data() === $this->features()
        );
    }

    public function test_rejects_legacy_chicken_count_before_sending_request(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::ENDPOINT => Http::response($this->response(), 200),
        ]);

        try {
            app(BackupPredictionService::class)->predict([
                ...$this->features(),
                'chicken_count' => 20,
            ]);
            $this->fail('The legacy feature should be rejected.');
        } catch (InvalidArgumentException) {
        }

        Http::assertNothingSent();
    }

    public function test_rejects_a_response_that_claims_a_feeding_command_was_created(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::ENDPOINT => Http::response([
                ...$this->response(),
                'feeding_command_created' => true,
            ], 200),
        ]);

        $this->expectException(RuntimeException::class);

        app(BackupPredictionService::class)->predict($this->features());
    }
}
