<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ShadowPredictionHistoryStore;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));

        Schema::create('feeding_records', function (Blueprint $table): void {
            $table->id();
            $table->dateTime('feeding_datetime');
            $table->string('feeding_status')->nullable();
            $table->string('feeding_mode')->nullable();
            $table->decimal('duration_seconds', 8, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
        Schema::create('sensor_readings', function (Blueprint $table): void {
            $table->id();
            $table->string('feed_status');
            $table->dateTime('recorded_at')->nullable();
            $table->timestamps();
        });
        Schema::create('machine_statuses', function (Blueprint $table): void {
            $table->id();
            $table->string('device_status');
            $table->dateTime('last_seen')->nullable();
            $table->timestamps();
        });
        Schema::create('ai_prediction_histories', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });

        Carbon::setTestNow(Carbon::parse('2026-12-02 10:00:00', config('app.timezone')));

        $this->mock(ShadowPredictionHistoryStore::class, function ($mock): void {
            $mock->shouldReceive('count')->zeroOrMoreTimes()->andReturn(2);
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        if (
            app()->environment('testing')
            && DB::connection()->getDriverName() === 'sqlite'
            && config('database.connections.sqlite.database') === ':memory:'
        ) {
            foreach (['ai_prediction_histories', 'machine_statuses', 'sensor_readings', 'feeding_records'] as $table) {
                Schema::dropIfExists($table);
            }
        }

        parent::tearDown();
    }

    public function test_dashboard_statistics_charts_and_recent_records_use_the_selected_real_database_rows(): void
    {
        $this->actingAs($this->testUser());
        $this->seedDevice('DETECTED', 'online');
        $this->record('2026-11-30 08:00:00', 'completed', 'MANUAL', 1.25, 'Morning manual');
        $this->record('2026-12-01 12:00:00', 'completed', 'AUTOMATIC', 2.50, 'Scheduled period');
        $this->record('2026-12-02 07:10:00', 'completed', 'MANUAL', 1.00, 'Owner request');
        $this->record('2026-12-02 09:00:00', 'failed', 'AUTOMATIC', 2.00, 'Command timed out');
        $this->record('2026-10-01 09:00:00', 'completed', 'MANUAL', 1.00, 'Outside filter range');

        $response = $this->get(route('dashboard', ['from' => '2026-11-30', 'to' => '2026-12-02']));

        $response->assertOk()
            ->assertSee('FEED AVAILABLE')
            ->assertSee('EXPERIMENTAL &middot; SYNTHETIC DATA', false)
            ->assertSee('Shadow predictions are not feeding orders.')
            ->assertSee('Automatic backup feeding is disabled')
            ->assertSee('Command timed out')
            ->assertSee('Outside filter range');

        $this->assertSame([
            'total' => 2,
            'completed' => 1,
            'failed' => 1,
        ], $response->viewData('todayStats'));

        $analytics = $response->viewData('analytics');
        $this->assertSame(4, $analytics['rangeTotal']);
        $this->assertSame([1, 1, 2], array_column($analytics['daily'], 'count'));
        $this->assertSame([4], array_column($analytics['weekly'], 'count'));
        $this->assertSame(['manual' => 2, 'scheduled' => 2, 'other' => 0], $analytics['modes']);
        $this->assertSame(['completed' => 3, 'failed' => 1, 'other' => 0], $analytics['outcomes']);
        $this->assertSame(5, $response->viewData('recentActivities')->count());
        $this->assertSame(2, $response->viewData('shadowPredictionCount'));
        $this->assertTrue($response->viewData('isMachineOnline'));
        $this->assertSame('FEED DETECTED', $response->viewData('feedAvailability')['status']);
    }

    public function test_no_feed_is_distinguished_from_offline_and_stale_sensor_states(): void
    {
        $this->actingAs($this->testUser());
        $this->seedDevice('NOT_DETECTED', 'offline');

        $noFeed = $this->get(route('dashboard'));
        $noFeed->assertOk()->assertSee('NO FEED');
        $this->assertSame('NO FEED', $noFeed->viewData('feedAvailability')['status']);
        $this->assertFalse($noFeed->viewData('isMachineOnline'));

        DB::table('sensor_readings')->update(['recorded_at' => now()->subSeconds(61)]);
        $stale = $this->get(route('dashboard'));
        $stale->assertOk()->assertSee('UNVERIFIED');
        $this->assertSame('UNVERIFIED', $stale->viewData('feedAvailability')['status']);
        $this->assertFalse($stale->viewData('isMachineOnline'));
    }

    public function test_dashboard_rejects_reversed_and_future_date_filters(): void
    {
        $this->actingAs($this->testUser());

        $this->get(route('dashboard', ['from' => '2026-12-02', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('from');
        $this->get(route('dashboard', ['from' => '2026-12-01', 'to' => '2026-12-03']))
            ->assertSessionHasErrors('to');
        $this->get(route('dashboard', ['from' => '2026-10-01', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');
    }

    private function seedDevice(string $feedStatus, string $deviceStatus): void
    {
        DB::table('sensor_readings')->insert([
            'feed_status' => $feedStatus,
            'recorded_at' => now()->toDateTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('machine_statuses')->insert([
            'device_status' => $deviceStatus,
            'last_seen' => now()->toDateTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function record(string $at, string $status, string $mode, float $duration, string $remarks): void
    {
        DB::table('feeding_records')->insert([
            'feeding_datetime' => $at,
            'feeding_status' => $status,
            'feeding_mode' => $mode,
            'duration_seconds' => $duration,
            'remarks' => $remarks,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function testUser(): User
    {
        $user = new User;
        $user->setAttribute('id', 1);

        return $user;
    }
}
