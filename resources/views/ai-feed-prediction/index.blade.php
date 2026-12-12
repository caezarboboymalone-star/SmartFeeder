<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Backup Feeding Prediction | SmartFeeder</title>

    <style>
        :root {
            --navy: #18345b;
            --navy2: #244875;
            --blue: #2f5b8a;
            --page: #f2f6fa;
            --white: #fff;
            --text: #18345b;
            --muted: #647a93;
            --border: #d8e2ed;
            --green: #16804a;
            --greenbg: #e5f4ea;
            --red: #b93838;
            --redbg: #fceaea;
            --amber: #946200;
            --amberbg: #fff3d9;
            --graybg: #edf1f5;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: var(--page);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }
        a { color: inherit; text-decoration: none; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 238px;
            padding: 25px 18px;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 8px 34px;
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #f4ebd9;
            color: var(--navy);
            font-size: 18px;
            font-weight: 800;
        }
        .brand-name { font-size: 17px; font-weight: 800; }
        .brand-subtitle { margin-top: 4px; font-size: 9px; color: #d4dfec; }
        .menu-label {
            padding: 0 10px 13px;
            color: #b9cbe0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .menu { display: grid; gap: 5px; }
        .menu a {
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #e8eff7;
        }
        .menu a:hover { background: #ffffff19; }
        .menu a.active { background: #f5ead6; color: var(--navy); }
        .sidebar-user {
            margin-top: auto;
            border-top: 1px solid #ffffff33;
            padding: 17px 10px 0;
            font-size: 11px;
            font-weight: 700;
        }
        .sidebar-user small {
            display: block;
            margin-top: 4px;
            color: #d4dfec;
            font-size: 9px;
            font-weight: 400;
        }

        .main {
            margin-left: 238px;
            padding: 28px 34px 24px;
            min-height: 100vh;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
        }
        .eyebrow {
            color: #d18b2c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
            margin-bottom: 7px;
        }
        h1 { font-size: 24px; margin-bottom: 6px; }
        .subtitle { color: var(--muted); font-size: 12px; line-height: 1.6; }
        .clock {
            min-width: 190px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 15px;
        }
        .clock strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
        }
        .clock span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .notice {
            background: #eef5fc;
            border-left: 4px solid #2f75c5;
            border-radius: 9px;
            padding: 11px 14px;
            margin-bottom: 22px;
            color: #31577f;
            font-size: 11px;
            line-height: 1.7;
        }
        .section-title { margin: 0 0 14px; }
        .section-title h2 { font-size: 17px; margin-bottom: 5px; }
        .section-title p { color: var(--muted); font-size: 11px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }
        .card, .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 12px #18345b09;
        }
        .card { min-height: 125px; padding: 16px; }
        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .card-label { color: var(--muted); font-size: 11px; font-weight: 700; }
        .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eaf1f8;
            display: grid;
            place-items: center;
            font-size: 17px;
        }
        .card-value { margin: 12px 0 6px; font-size: 24px; font-weight: 800; }
        .card-description { color: var(--muted); font-size: 10px; line-height: 1.5; }

        .panel { padding: 18px; margin-bottom: 18px; min-width: 0; }
        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }
        .panel-heading h2 { font-size: 16px; }
        .panel-heading p { color: var(--muted); font-size: 10px; margin-top: 5px; line-height: 1.5; }

        .assessment-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .assessment-item {
            padding: 12px;
            background: #f7f9fc;
            border: 1px solid var(--border);
            border-radius: 10px;
            min-width: 0;
        }
        .assessment-item small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 8px;
        }
        .assessment-item strong { font-size: 13px; overflow-wrap: anywhere; }
        .risk-low { color: var(--green); }
        .risk-high { color: var(--red); }
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 30px;
            padding: 6px 11px;
            font-size: 10px;
            font-weight: 800;
        }
        .status:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .success, .badge-low { background: var(--greenbg); color: var(--green); }
        .failed, .badge-high { background: var(--redbg); color: var(--red); }
        .warning, .badge-pending { background: var(--amberbg); color: var(--amber); }
        .idle { background: var(--graybg); color: #64748b; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th {
            background: #f5f8fb;
            color: var(--muted);
            text-align: left;
            font-size: 10px;
            letter-spacing: .4px;
            padding: 13px 12px;
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 12px 11px;
            border-bottom: 1px solid #eaf0f5;
            font-size: 11px;
            line-height: 1.5;
            vertical-align: top;
        }
        tbody tr:last-child td { border-bottom: 0; }
        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }
        .empty {
            text-align: center;
            color: var(--muted);
            padding: 30px 12px;
            white-space: normal;
        }
        .empty strong { display: block; color: var(--text); margin-bottom: 7px; }
        .empty p { font-size: 10px; line-height: 1.5; }
        footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 8px 0 4px;
        }

        @media(max-width: 1050px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; padding: 23px 21px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .assessment-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media(max-width: 700px) {
            .sidebar { position: static; width: 100%; padding: 16px; }
            .brand { padding-bottom: 17px; }
            .menu { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .menu-label { padding-bottom: 9px; }
            .sidebar-user { margin-top: 17px; }
            .main { margin-left: 0; padding: 22px 15px; }
            .page-header { align-items: flex-start; flex-direction: column; }
            .clock { width: 100%; }
            .stats-grid, .assessment-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@php
    $predictionHistories = $predictionHistories ?? collect();
    $backupHistories = $backupHistories ?? collect();

    $latestPrediction = $predictionHistories
        ->sortByDesc('created_at')
        ->first();

    $totalPredictions = $totalPredictions ?? $predictionHistories->count();
    $highRiskCount = $highRiskCount ?? $predictionHistories->where('backup_needed', true)->count();
    $lowRiskCount = $lowRiskCount ?? max(0, $totalPredictions - $highRiskCount);
@endphp

<x-smartfeeder-sidebar active="ai-prediction" />

<main class="main">
    <header class="page-header">
        <div>
            <div class="eyebrow">ARTIFICIAL INTELLIGENCE</div>
            <h1>AI Backup Feeding Prediction</h1>
            <p class="subtitle">Monitor backup-feeding risk and automatically generated AI prediction activities.</p>
        </div>
        <div class="clock">
            <strong id="live-time">Loading time...</strong>
            <span id="live-date">Loading date...</span>
            <span>Philippine Standard Time (PHT)</span>
        </div>
    </header>

    <div class="notice">
        <strong>About this AI feature</strong><br>
        SmartFeeder uses saved feeding schedules, feeding history, and machine information to estimate backup-feeding risk.
        Predictions are generated automatically by the system. Laravel checks the feeding records and machine status before
        creating an AI-approved backup command. The prediction model is preliminary and requires real-world validation.
    </div>

    <section>
        <div class="section-title">
            <h2>AI Backup Risk Overview</h2>
            <p>Summary of the prediction results saved in the system.</p>
        </div>

        <div class="stats-grid">
            <article class="card">
                <div class="card-top">
                    <span class="card-label">Total AI Predictions</span>
                    <span class="card-icon">🧠</span>
                </div>
                <div class="card-value">{{ $totalPredictions }}</div>
                <p class="card-description">All saved AI prediction records</p>
            </article>

            <article class="card">
                <div class="card-top">
                    <span class="card-label">High Backup Risk</span>
                    <span class="card-icon">⚠️</span>
                </div>
                <div class="card-value risk-high">{{ $highRiskCount }}</div>
                <p class="card-description">Predictions that reached the model threshold</p>
            </article>

            <article class="card">
                <div class="card-top">
                    <span class="card-label">Low Backup Risk</span>
                    <span class="card-icon">✓</span>
                </div>
                <div class="card-value risk-low">{{ $lowRiskCount }}</div>
                <p class="card-description">Predictions below the model threshold</p>
            </article>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Latest AI Assessment</h2>
                <p>Most recent prediction generated from the saved feeding schedule and system data.</p>
            </div>
            @if($latestPrediction)
                @if($latestPrediction->backup_needed)
                    <span class="status failed">HIGH BACKUP RISK</span>
                @else
                    <span class="status success">LOW BACKUP RISK</span>
                @endif
            @else
                <span class="status idle">NO PREDICTION YET</span>
            @endif
        </div>

        @if($latestPrediction)
            <div class="assessment-grid">
                <div class="assessment-item">
                    <small>Backup Risk Probability</small>
                    <strong>{{ number_format((float) $latestPrediction->backup_probability * 100, 2) }}%</strong>
                </div>
                <div class="assessment-item">
                    <small>Feeding Period</small>
                    <strong>{{ $latestPrediction->feeding_period ?? '—' }}</strong>
                </div>
                <div class="assessment-item">
                    <small>Scheduled Hour</small>
                    <strong>{{ is_numeric($latestPrediction->scheduled_hour) ? sprintf('%02d:00', $latestPrediction->scheduled_hour) : '—' }}</strong>
                </div>
                <div class="assessment-item">
                </div>
                <div class="assessment-item">
                    <small>Decision Threshold</small>
                    <strong>{{ number_format((float) $latestPrediction->threshold * 100, 2) }}%</strong>
                </div>
                <div class="assessment-item">
                    <small>Prediction Generated</small>
                    <strong>{{ $latestPrediction->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</strong>
                </div>
                <div class="assessment-item">
                    <small>AI Recommendation</small>
                    <strong class="{{ $latestPrediction->backup_needed ? 'risk-high' : 'risk-low' }}">
                        {{ $latestPrediction->recommendation ?? ($latestPrediction->backup_needed ? 'Backup recommended' : 'Continue monitoring') }}
                    </strong>
                </div>
                <div class="assessment-item">
                    <small>Machine Before Schedule</small>
                    <strong>{{ $latestPrediction->machine_online_before_schedule ? 'Online' : 'Offline' }}</strong>
                </div>
                <div class="assessment-item">
                    <small>Wi-Fi Before Schedule</small>
                    <strong>{{ $latestPrediction->wifi_available_before_schedule ? 'Available' : 'Unavailable' }}</strong>
                </div>
            </div>
        @else
            <div class="empty">
                <strong>No AI prediction is available yet.</strong>
                <p>New prediction generation is paused until a compatible model has been trained and validated.</p>
            </div>
        @endif
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>AI Prediction History</h2>
                <p>Saved AI prediction history. Automatic prediction generation is paused pending a compatible validated model.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>DATE &amp; TIME</th>
                        <th>FEEDING PERIOD</th>
                        <th>SCHEDULED HOUR</th>
                        <th>RISK PROBABILITY</th>
                        <th>RISK RESULT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($predictionHistories as $history)
                        <tr>
                            <td>{{ $history->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</td>
                            <td>{{ $history->feeding_period ?? '—' }}</td>
                            <td>{{ is_numeric($history->scheduled_hour) ? sprintf('%02d:00', $history->scheduled_hour) : '—' }}</td>
                            <td>{{ number_format((float) $history->backup_probability * 100, 2) }}%</td>
                            <td>
                                @if($history->backup_needed)
                                    <span class="badge badge-high">HIGH RISK</span>
                                @else
                                    <span class="badge badge-low">LOW RISK</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                <strong>No AI prediction history yet.</strong>
                                <p>Saved AI prediction history remains available here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Backup Feeding Activity History</h2>
                <p>Actual backup-feeding commands and their execution results recorded by Laravel and ESP32.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>DATE &amp; TIME</th>
                        <th>EVENT</th>
                        <th>STATUS</th>
                        <th>DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backupHistories as $activity)
                        <tr>
                            <td>{{ $activity->occurred_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? '—' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($activity->event_type ?? 'Backup event')) }}</td>
                            <td>
                                @php
                                    $activityStatus = strtolower($activity->status ?? 'pending');
                                    $statusClass = $activityStatus === 'completed'
                                        ? 'badge-low'
                                        : ($activityStatus === 'failed' ? 'badge-high' : 'badge-pending');
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ strtoupper($activity->status ?? 'PENDING') }}</span>
                            </td>
                            <td>{{ $activity->details ?? 'No additional details' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                <strong>No backup-feeding activities recorded yet.</strong>
                                <p>Actual backup events will appear here after Laravel creates a backup command and ESP32 reports its result.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        SmartFeeder © {{ date('Y') }} | Smart IoT-Based Chicken Feeding and Monitoring Management System
    </footer>
</main>

<script>
    function updatePhilippineClock() {
        const now = new Date();

        document.getElementById('live-time').textContent =
            new Intl.DateTimeFormat('en-PH', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            }).format(now);

        document.getElementById('live-date').textContent =
            new Intl.DateTimeFormat('en-PH', {
                timeZone: 'Asia/Manila',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }).format(now);
    }

    updatePhilippineClock();
    setInterval(updatePhilippineClock, 1000);
</script>
</body>
</html>
