<?php

namespace Tests\Unit\Services;

use App\Services\ShadowPredictionHistoryStore;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ShadowPredictionHistoryStoreTest extends TestCase
{
    private string $historyPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->historyPath = tempnam(sys_get_temp_dir(), 'smartfeeder-shadow-');
    }

    protected function tearDown(): void
    {
        if (is_file($this->historyPath)) {
            unlink($this->historyPath);
        }

        parent::tearDown();
    }

    public function test_appends_a_prediction_once_per_missed_period(): void
    {
        $store = new ShadowPredictionHistoryStore($this->historyPath);
        $prediction = [
            'decision_key' => '2026-12-02 07:00:00|Morning',
            'shadow_mode' => true,
            'feeding_command_created' => false,
            'backup_recommended' => 1,
        ];

        $firstAppend = $store->appendIfMissing($prediction);
        $duplicateAppend = $store->appendIfMissing($prediction);

        $this->assertSame(true, $firstAppend);
        $this->assertSame(false, $duplicateAppend);
        $this->assertSame(1, $store->count());
        $this->assertSame($prediction, $store->latest(1)[0]);
    }

    public function test_refuses_to_record_any_entry_with_a_feeding_command(): void
    {
        $store = new ShadowPredictionHistoryStore($this->historyPath);

        $this->expectException(RuntimeException::class);

        $store->appendIfMissing([
            'decision_key' => '2026-12-02 07:00:00|Morning',
            'shadow_mode' => true,
            'feeding_command_created' => true,
        ]);
    }
}
