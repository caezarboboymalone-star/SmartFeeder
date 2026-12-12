<?php

namespace Tests\Feature;

use App\Models\FeedingCommand;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class FeedAvailabilitySafetyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));

        Schema::create('chicken_groups', function (Blueprint $table): void {
            $table->id();
        });

        Schema::create('sensor_readings', function (Blueprint $table): void {
            $table->id();
            $table->string('feed_status');
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('feeding_commands', function (Blueprint $table): void {
            $table->id();
            $table->uuid('command_uuid')->unique();
            $table->unsignedBigInteger('chicken_group_id');
            $table->unsignedBigInteger('source_schedule_id')->nullable();
            $table->string('feeding_mode');
            $table->decimal('duration_seconds', 8, 2)->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('actual_feed_grams', 8, 2)->nullable();
            $table->text('result_message')->nullable();
            $table->boolean('is_backup')->default(false);
            $table->timestamps();
        });

        Schema::create('feeding_records', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('chicken_group_id');
            $table->dateTime('feeding_datetime');
            $table->decimal('feed_amount', 8, 2)->nullable();
            $table->string('feeding_status')->default('completed');
            $table->text('remarks')->nullable();
            $table->string('feeding_mode')->nullable();
            $table->decimal('duration_seconds', 8, 2)->nullable();
            $table->decimal('actual_feed_grams', 8, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('feeding_period_baselines', function (Blueprint $table): void {
            $table->id();
            $table->string('period_name');
            $table->time('expected_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('backup_feeding_histories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('feeding_command_id')->nullable();
            $table->string('status')->default('pending');
            $table->text('details')->nullable();
            $table->timestamps();
        });

        DB::table('chicken_groups')->insert(['id' => 1]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        if (
            app()->environment('testing')
            && DB::connection()->getDriverName() === 'sqlite'
            && config('database.connections.sqlite.database') === ':memory:'
        ) {
            foreach ([
                'backup_feeding_histories',
                'feeding_period_baselines',
                'feeding_records',
                'feeding_commands',
                'sensor_readings',
                'chicken_groups',
            ] as $table) {
                Schema::dropIfExists($table);
            }
        }

        parent::tearDown();
    }

    public function test_manual_feeding_can_be_requested_with_a_fresh_detected_reading(): void
    {
        $this->actingAs($this->testUser());
        $this->sensor('DETECTED');

        $response = $this->post(route('feeding.manual'));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('feeding_commands', [
            'feeding_mode' => 'MANUAL',
            'status' => 'pending',
        ]);
    }

    public function test_manual_feeding_is_rejected_when_no_feed_is_detected(): void
    {
        $this->actingAs($this->testUser());
        $this->sensor('NOT_DETECTED');

        $response = $this->post(route('feeding.manual'));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Feeding cannot be executed. No feed is available in the container.');
        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_manual_feeding_is_rejected_when_the_sensor_reading_is_stale(): void
    {
        $this->actingAs($this->testUser());
        $this->sensor('DETECTED', now()->subSeconds(61));

        $response = $this->post(route('feeding.manual'));

        $response->assertSessionHas('error');
        $this->assertStringContainsString(
            'stale',
            strtolower((string) session('error')),
        );
        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_manual_feeding_is_rejected_when_no_sensor_reading_exists(): void
    {
        $this->actingAs($this->testUser());

        $response = $this->post(route('feeding.manual'));

        $response->assertSessionHas('error');
        $this->assertStringContainsString(
            'no sensor reading',
            strtolower((string) session('error')),
        );
        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_manual_feeding_is_rejected_when_the_sensor_status_is_invalid(): void
    {
        $this->actingAs($this->testUser());
        $this->sensor('UNKNOWN');

        $response = $this->post(route('feeding.manual'));

        $response->assertSessionHas('error');
        $this->assertStringContainsString(
            'invalid',
            strtolower((string) session('error')),
        );
        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_command_polling_fails_a_queued_command_without_releasing_it_when_feed_is_unavailable(): void
    {
        $command = $this->queuedCommand();

        $response = $this->getJson('/api/feeding-commands/next');

        $response->assertOk()
            ->assertJsonPath('command', null);

        $this->assertDatabaseHas('feeding_commands', [
            'id' => $command->id,
            'status' => 'failed',
        ]);
        $this->assertStringContainsString(
            'SENSOR_READING_MISSING',
            (string) $command->fresh()->result_message,
        );
        $this->assertDatabaseHas('feeding_records', [
            'feeding_status' => 'failed',
            'remarks' => $command->fresh()->result_message,
        ]);
        $this->assertDatabaseCount('feeding_records', 1);
    }

    public function test_scheduled_feeding_is_not_queued_without_a_fresh_detected_reading(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-02 07:00:30'));
        DB::table('feeding_period_baselines')->insert([
            'period_name' => 'Morning',
            'expected_time' => '07:00:00',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('feeding:dispatch-scheduled')->assertSuccessful();

        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_automatic_backup_feeding_remains_disabled_without_creating_a_command(): void
    {
        $this->artisan('feeding:monitor-backup')->assertSuccessful();

        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_manual_api_endpoint_rejects_no_feed_without_creating_a_command(): void
    {
        $this->sensor('NOT_DETECTED');

        $this->postJson('/api/feeding-commands/manual')
            ->assertStatus(409)
            ->assertJsonPath('code', 'NO_FEED_AVAILABLE')
            ->assertJsonPath('message', 'Feeding cannot be executed. No feed is available in the container.');

        $this->assertDatabaseCount('feeding_commands', 0);
    }

    public function test_feeding_management_disables_feed_now_when_availability_is_unverified(): void
    {
        $this->actingAs($this->testUser());

        $this->get(route('manual-feeding.index'))
            ->assertOk()
            ->assertSee('UNVERIFIED')
            ->assertSee('feedAvailabilityBadge', false)
            ->assertSee('feedSensorLastUpdate', false)
            ->assertSee('feedAvailabilityExplanation', false)
            ->assertSee('manualFeedButton', false)
            ->assertSee('disabled', false);
    }

    public function test_latest_sensor_status_poll_is_read_only(): void
    {
        $this->sensor('DETECTED');

        $this->getJson('/api/sensor-readings/latest')
            ->assertOk()
            ->assertJsonPath('data.feed_status', 'DETECTED');

        $this->assertDatabaseCount('sensor_readings', 1);
    }

    private function sensor(string $status, ?Carbon $recordedAt = null): void
    {
        DB::table('sensor_readings')->insert([
            'feed_status' => $status,
            'recorded_at' => ($recordedAt ?? now())->toDateTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function queuedCommand(): FeedingCommand
    {
        return FeedingCommand::create([
            'command_uuid' => (string) Str::uuid(),
            'chicken_group_id' => 1,
            'source_schedule_id' => null,
            'feeding_mode' => 'MANUAL',
            'duration_seconds' => 0.80,
            'scheduled_for' => null,
            'status' => 'pending',
            'is_backup' => false,
        ]);
    }

    private function testUser(): User
    {
        $user = new User;
        $user->setAttribute('id', 1);

        return $user;
    }
}
