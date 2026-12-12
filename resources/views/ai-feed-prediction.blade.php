<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Backup Feeding Prediction | SmartFeeder</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f6fa;
            color: #202b3c;
        }

        .sidebar {
            width: 238px;
            height: 100vh;
            background: #19375f;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 34px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 12px;
            background: #f5ead5;
            color: #19375f;
            display: grid;
            place-items: center;
            font-size: 16px;
            font-weight: 800;
        }

        .brand {
            font-size: 18px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 4px;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #d2dceb;
            margin: 0;
        }

        .nav-label {
            font-size: 10px;
            color: #91a5bd;
            font-weight: 700;
            margin: 24px 10px 12px;
            letter-spacing: 1px;
        }

        .nav-link {
            display: block;
            padding: 11px 12px;
            color: #e0e8f2;
            text-decoration: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
            transition: background .15s ease, color .15s ease;
        }

        .nav-link:hover {
            background: #294b73;
            color: white;
        }

        .nav-link.active {
            background: #f5ead5;
            color: #19375f;
            font-weight: 700;
        }

        .sidebar-user {
            margin-top: auto;
            border-top: 1px solid #ffffff2b;
            padding: 16px 10px 0;
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        .sidebar-user small {
            display: block;
            color: #aabbd0;
            font-size: 10px;
            font-weight: 400;
            margin-top: 4px;
        }

        .main {
            margin-left: 238px;
            padding: 32px 34px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 24px;
            font-weight: 800;
        }

        .topbar p {
            color: #78869a;
            font-size: 12px;
            margin-top: 6px;
        }

        .clock {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 12px;
            box-shadow: 0 2px 10px #00000008;
        }

        .clock strong {
            display: block;
            margin-bottom: 4px;
        }

        .notice {
            background: #eaf2ff;
            border-left: 4px solid #3677cf;
            padding: 16px;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.7;
            color: #31577e;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px #00000008;
        }

        .card-label {
            color: #7d899b;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .card-number {
            font-size: 30px;
            font-weight: 800;
        }

        .blue { color: #3677cf; }
        .red { color: #df5555; }
        .green { color: #269c70; }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px #00000008;
        }

        .panel-description {
            font-size: 12px;
            color: #8792a3;
            margin-top: -7px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .latest-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .latest-item {
            background: #f7f9fc;
            border: 1px solid #e5eaf1;
            border-radius: 9px;
            padding: 15px;
            min-width: 0;
        }

        .latest-item span {
            display: block;
            color: #8792a3;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .latest-item strong {
            display: block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .risk-high-text { color: #d94b4b; }
        .risk-low-text { color: #21875e; }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f5f7fa;
            color: #66758a;
            font-size: 11px;
            text-align: left;
            padding: 13px;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
            vertical-align: top;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-high {
            background: #ffebeb;
            color: #d94b4b;
        }

        .status-low {
            background: #e5f7ee;
            color: #21875e;
        }

        .status-pending {
            background: #fff3dc;
            color: #a66b12;
        }

        .status-completed {
            background: #e5f7ee;
            color: #21875e;
        }

        .status-failed {
            background: #ffebeb;
            color: #d94b4b;
        }

        .empty {
            text-align: center;
            color: #929dad;
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: #929dad;
            font-size: 11px;
            padding: 20px;
        }

        @media(max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .latest-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 24px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 16px;
            }

            .cards,
            .latest-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

@php
    $predictionHistories = $predictionHistories ?? collect();
    $backupHistories = $backupHistories ?? collect();

    $latestPrediction = $predictionHistories->sortByDesc('created_at')->first();

    $totalPredictions = $totalPredictions ?? $predictionHistories->count();
    $highRiskCount = $highRiskCount ?? $predictionHistories->where('backup_needed', true)->count();
    $lowRiskCount = $lowRiskCount ?? max(0, $totalPredictions - $highRiskCount);
    $shadowPredictions = $shadowPredictions ?? [];
    $shadowPredictionCount = $shadowPredictionCount ?? count($shadowPredictions);
@endphp

<x-smartfeeder-sidebar active="ai-prediction" />

<main class="main">

    <header class="topbar">
        <div>
            <h1>AI Prediction History</h1>
            <p>Review saved prediction results and historical backup activity.</p>
        </div>

        <div class="clock">
            <strong>Philippine Time:</strong>
            <span id="philippineClock">Loading...</span>
        </div>
    </header>

    <div class="notice">
        <strong>Shadow prediction only</strong><br>
        The separate candidate uses four inputs and is trained on <strong>SYNTHETIC
        SIMULATED DATA — NOT REAL FARM DATA</strong>. Its results are not validated for
        real-world feeding decisions. Candidate results are stored separately from the
        existing prediction history. Shadow predictions never create feeding commands;
        automatic backup feeding remains disabled.
    </div>

    <section class="panel">
        <h2 class="section-title">Synthetic Candidate Predictions — Shadow Mode</h2>
        <p class="panel-description">
            Predictions are generated only for a missed fixed feeding period after its
            10-minute grace period, using available sensor readings and feeding history.
            They are recorded in private application storage and cannot dispatch a feeder
            command.
        </p>
        <p class="panel-description">
            Candidate shadow predictions recorded: <strong>{{ $shadowPredictionCount }}</strong>.
            A recommendation is experimental and must not be treated as an active backup order.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Generated</th>
                        <th>Missed Feeding Period</th>
                        <th>Sensor State</th>
                        <th>Recent Missed Rate</th>
                        <th>Candidate Result</th>
                        <th>Probability</th>
                        <th>Command</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shadowPredictions as $prediction)
                        <tr>
                            <td>{{ isset($prediction['generated_at']) ? \Illuminate\Support\Carbon::parse($prediction['generated_at'])->timezone('Asia/Manila')->format('M d, Y h:i A') : '—' }}</td>
                            <td>
                                {{ $prediction['feeding_period'] ?? '—' }}
                                <br>
                                <small>{{ isset($prediction['expected_feeding_at']) ? \Illuminate\Support\Carbon::parse($prediction['expected_feeding_at'])->timezone('Asia/Manila')->format('M d, Y h:i A') : '—' }}</small>
                            </td>
                            <td>{{ $prediction['features']['sensor_state_at_decision'] ?? '—' }}</td>
                            <td>{{ isset($prediction['features']['recent_missed_rate_7d']) ? number_format((float) $prediction['features']['recent_missed_rate_7d'] * 100, 2).'%' : '—' }}</td>
                            <td>
                                @if(($prediction['backup_recommended'] ?? 0) === 1)
                                    <span class="status status-high">BACKUP RECOMMENDED</span>
                                @else
                                    <span class="status status-low">NO BACKUP RECOMMENDED</span>
                                @endif
                                <br><small>Shadow only</small>
                            </td>
                            <td>{{ number_format((float) ($prediction['backup_probability'] ?? 0) * 100, 2) }}%</td>
                            <td>Not created</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                No candidate shadow predictions have been recorded. The
                                scheduler records one only when a missed period, actual
                                sensor reading, and required feeding history are available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <h2 class="section-title">Existing AI Prediction History Summary</h2>

    <div class="cards">
        <div class="card">
            <div class="card-label">Historical AI Predictions</div>
            <div class="card-number blue">{{ $totalPredictions }}</div>
        </div>

        <div class="card">
            <div class="card-label">Historical High-Risk Results</div>
            <div class="card-number red">{{ $highRiskCount }}</div>
        </div>

        <div class="card">
            <div class="card-label">Historical Low-Risk Results</div>
            <div class="card-number green">{{ $lowRiskCount }}</div>
        </div>
    </div>

    <section class="panel">
        <h2 class="section-title">Latest AI Assessment</h2>
        <p class="panel-description">
            Most recent saved result from the pre-candidate database history. New candidate
            results appear in the separate shadow-mode section above.
        </p>

        @if($latestPrediction)
            <div class="latest-grid">
                <div class="latest-item">
                    <span>Backup Probability</span>
                    <strong>{{ number_format((float) $latestPrediction->backup_probability * 100, 2) }}%</strong>
                </div>

                <div class="latest-item">
                    <span>Risk Result</span>
                    @if($latestPrediction->backup_needed)
                        <strong class="risk-high-text">HIGH BACKUP RISK</strong>
                    @else
                        <strong class="risk-low-text">LOW BACKUP RISK</strong>
                    @endif
                </div>

                <div class="latest-item">
                    <span>Feeding Period</span>
                    <strong>{{ $latestPrediction->feeding_period ?? '—' }}</strong>
                </div>

                <div class="latest-item">
                    <span>Scheduled Hour</span>
                    <strong>{{ is_numeric($latestPrediction->scheduled_hour) ? sprintf('%02d:00', $latestPrediction->scheduled_hour) : '—' }}</strong>
                </div>

                <div class="latest-item">
                    <span>Recommendation</span>
                    <strong>{{ $latestPrediction->recommendation ?? 'No recommendation available' }}</strong>
                </div>

                <div class="latest-item">
                    <span>Prediction Date and Time</span>
                    <strong>{{ $latestPrediction->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</strong>
                </div>
            </div>
        @else
            <div class="empty">
                No pre-candidate AI prediction history is available yet.
            </div>
        @endif
    </section>

    <section class="panel">
        <h2 class="section-title">AI Prediction History</h2>

        <p class="panel-description">
            Previously saved prediction results remain available here for review. Candidate
            shadow results are recorded separately above; historical rows are unchanged.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date and Time</th>
                        <th>Feeding Period</th>
                        <th>Scheduled Hour</th>
                        <th>Backup Probability</th>
                        <th>Risk Result</th>
                        <th>Recommendation</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($predictionHistories as $history)
                        <tr>
                            <td>#{{ $history->id }}</td>
                            <td>{{ $history->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</td>
                            <td>{{ $history->feeding_period ?? '—' }}</td>
                            <td>{{ is_numeric($history->scheduled_hour) ? sprintf('%02d:00', $history->scheduled_hour) : '—' }}</td>
                            <td>{{ number_format((float) $history->backup_probability * 100, 2) }}%</td>
                            <td>
                                @if($history->backup_needed)
                                    <span class="status status-high">HIGH RISK</span>
                                @else
                                    <span class="status status-low">LOW RISK</span>
                                @endif
                            </td>
                            <td>{{ $history->recommendation ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">No AI predictions recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2 class="section-title">Backup Feeding Activity History</h2>

        <p class="panel-description">
            Historical backup-feeding events recorded by Laravel and ESP32. Automatic
            backup feeding is disabled because the current candidate is trained on synthetic
            data and is not validated for real-world feeding decisions.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date and Time</th>
                        <th>Event Type</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($backupHistories as $backup)
                        @php
                            $backupStatus = strtolower($backup->status ?? 'pending');
                            $backupStatusClass = $backupStatus === 'completed'
                                ? 'status-completed'
                                : ($backupStatus === 'failed' ? 'status-failed' : 'status-pending');
                        @endphp
                        <tr>
                            <td>#{{ $backup->id }}</td>
                            <td>{{ $backup->occurred_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($backup->event_type ?? 'Backup event')) }}</td>
                            <td>
                                <span class="status {{ $backupStatusClass }}">
                                    {{ strtoupper($backup->status ?? 'PENDING') }}
                                </span>
                            </td>
                            <td>{{ $backup->details ?? 'No additional details' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">No actual backup feeding activities recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="footer">
        SmartFeeder | AI-Based Chicken Feeding and Monitoring Management System
    </div>

</main>

<script>
    function updateClock() {
        const now = new Date();

        document.getElementById('philippineClock').textContent =
            new Intl.DateTimeFormat('en-PH', {
                timeZone: 'Asia/Manila',
                dateStyle: 'medium',
                timeStyle: 'medium'
            }).format(now);
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>

</body>
</html>
