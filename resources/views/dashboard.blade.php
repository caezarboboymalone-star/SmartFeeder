<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFeeder | Dashboard</title>

    <style>
        :root {
            --navy: #172B4D;
            --blue: #203B63;
            --blue2: #2D527F;
            --amber: #B87522;
            --amber-text: #8F5518;
            --page: #F3F5F8;
            --surface: #fff;
            --text: #1F2937;
            --muted: #566275;
            --border: #DFE5ED;
            --red: #B83225;
            --red-bg: #FCEAE6;
            --green: #267347;
            --green-bg: #E6F3EA;
            --shadow: 0 2px 10px rgba(23,43,77,.06);
            --fs-sm: 12px;
            --fs-md: 14px;
            --fs-lg: 16px;
            --fs-xl: 24px;
            --fs-h1: 28px;
            --gap: 20px;
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--page);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: var(--fs-md);
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        :focus-visible {
            outline: 3px solid #7FA6D6;
            outline-offset: 2px;
        }

        .main {
            margin-left: 238px;
            min-height: 100vh;
            padding: 32px 36px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: var(--gap);
            margin-bottom: 24px;
        }

        h1 {
            font-size: var(--fs-h1);
            line-height: 1.2;
            letter-spacing: -.4px;
            color: var(--navy);
        }

        .subtitle {
            margin-top: 4px;
            color: var(--muted);
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .datetime {
            text-align: right;
        }

        .datetime strong {
            display: block;
            color: var(--blue);
            font-size: var(--fs-lg);
            font-variant-numeric: tabular-nums;
        }

        .datetime small {
            display: block;
            color: var(--muted);
            font-size: var(--fs-sm);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 8px;
            background: var(--blue2);
            color: #fff;
            font-weight: 700;
            white-space: nowrap;
        }

        .button:hover {
            background: var(--blue);
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px var(--gap);
            margin: 40px 0 14px;
        }

        .section-title h2 {
            font-size: var(--fs-lg);
            color: var(--navy);
        }

        .section-title p {
            margin-top: 2px;
            color: var(--muted);
            font-size: var(--fs-sm);
        }

        .link {
            color: var(--amber-text);
            font-weight: 700;
            white-space: nowrap;
        }

        .link:hover {
            text-decoration: underline;
        }

        .stat-card,
        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .panel {
            padding: 24px;
        }

        .panel h3 {
            font-size: var(--fs-lg);
            color: var(--navy);
        }

        .panel-sub {
            margin-top: 2px;
            color: var(--muted);
            font-size: var(--fs-sm);
        }

        /* Two dashboard status cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: var(--gap);
        }

        .stat-card {
            padding: 20px 24px;
        }

        .stat-label {
            color: var(--muted);
            font-size: var(--fs-sm);
            font-weight: 600;
        }

        .stat-value {
            margin-top: 6px;
            color: var(--blue);
            font-size: var(--fs-xl);
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-note {
            margin-top: 6px;
            color: var(--muted);
            font-size: var(--fs-sm);
            line-height: 1.4;
        }

        .good {
            color: var(--green) !important;
        }

        .bad {
            color: var(--red) !important;
        }

        .amber {
            color: var(--amber-text) !important;
        }

        .notice {
            display: flex;
            align-items: flex-start;
            margin-bottom: var(--gap);
            padding: 12px 16px;
            border-radius: 10px;
            line-height: 1.5;
        }

        .notice-bad {
            background: var(--red-bg);
            border: 1px solid #EFC1B8;
            color: #7D241B;
        }

        .filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip,
        .custom-range summary {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: #fff;
            color: var(--blue);
            font-size: var(--fs-sm);
            font-weight: 700;
            cursor: pointer;
        }

        .chip:hover,
        .custom-range summary:hover {
            background: #EEF2F7;
        }

        .chip.is-active {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        .custom-range {
            position: relative;
        }

        .custom-range summary {
            list-style: none;
        }

        .custom-range summary::-webkit-details-marker {
            display: none;
        }

        .filter-form {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            position: absolute;
            right: 0;
            top: 48px;
            z-index: 5;
            padding: 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(23,43,77,.15);
        }

        .filter-form label {
            display: grid;
            gap: 4px;
            color: var(--muted);
            font-size: var(--fs-sm);
        }

        .filter-form input {
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: var(--fs-md);
            background: #fff;
        }

        .filter-form button {
            height: 40px;
            padding: 0 18px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            font-size: var(--fs-md);
            font-weight: 700;
            cursor: pointer;
        }

        .filter-form button:hover {
            background: var(--blue2);
        }

        .charts {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr);
            gap: var(--gap);
        }

        .chart-panel {
            min-width: 0;
        }

        .bar-chart {
            display: flex;
            height: 200px;
            margin-top: 20px;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .bar-col {
            flex: 1 0 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 2px;
        }

        .bar-count {
            height: 18px;
            font-size: var(--fs-sm);
            font-weight: 600;
        }

        .bar-area {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            border-bottom: 1px solid var(--border);
        }

        .bar {
            width: min(100%, 26px);
            border-radius: 4px 4px 0 0;
            background: linear-gradient(180deg,#D99436,#B87522);
        }

        .bar-label {
            height: 22px;
            padding-top: 6px;
            color: var(--muted);
            font-size: 11px;
            white-space: nowrap;
        }

        .breakdown h4 {
            margin: 20px 0 10px;
            color: var(--muted);
            font-size: var(--fs-sm);
            font-weight: 700;
        }

        .breakdown h4:first-of-type {
            margin-top: 16px;
        }

        .compare-list {
            display: grid;
            gap: 12px;
        }

        .compare-row {
            display: grid;
            grid-template-columns: 84px minmax(0,1fr) 28px;
            align-items: center;
            gap: 10px;
        }

        .compare-row strong {
            text-align: right;
        }

        .track {
            height: 10px;
            overflow: hidden;
            border-radius: 10px;
            background: #EDF1F5;
        }

        .fill {
            height: 100%;
            border-radius: inherit;
            background: var(--amber);
        }

        .fill.blue {
            background: var(--blue2);
        }

        .fill.red {
            background: #C65A4E;
        }

        .fill.green {
            background: #3A8B5B;
        }

        .table-wrap {
            overflow-x: auto;
            margin-top: 8px;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 480px;
        }

        .activity-table th {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: var(--fs-sm);
            text-align: left;
            font-weight: 700;
        }

        .activity-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #EEF1F5;
            vertical-align: middle;
        }

        .activity-table tr:last-child td {
            border-bottom: 0;
        }

        .num {
            text-align: right !important;
            font-variant-numeric: tabular-nums;
        }

        .status-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: #EFF2F6;
            color: #3F4B5C;
            font-size: var(--fs-sm);
            font-weight: 700;
        }

        .status-pill.completed {
            background: var(--green-bg);
            color: var(--green);
        }

        .status-pill.failed {
            background: var(--red-bg);
            color: var(--red);
        }

        .empty {
            padding: 28px 12px;
            color: var(--muted);
            text-align: center;
        }

        .footer {
            padding: 32px 0 8px;
            color: #6B7788;
            text-align: center;
            font-size: var(--fs-sm);
        }

        @media(max-width:1000px) {
            .main {
                padding: 24px 20px;
            }

            .charts {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:720px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-tools {
                width: 100%;
                justify-content: space-between;
            }

            .datetime {
                text-align: left;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                position: static;
                margin-top: 8px;
                flex-wrap: wrap;
            }

            .custom-range {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<x-smartfeeder-sidebar active="dashboard" />

<main class="main">
<div class="container">

    <!-- PAGE HEADER -->
    <header class="page-header">

        <div>
            <h1>Dashboard</h1>
            <p class="subtitle">
                Feeder status and recent feeding activity.
            </p>
        </div>

        <div class="header-tools">

            <div class="datetime">
                <strong id="live-time">--:--:--</strong>
                <small id="live-date">Loading date...</small>
            </div>

            <a href="{{ route('manual-feeding.index') }}" class="button">
                Feeding Management
            </a>

        </div>

    </header>

    <!-- FEEDER OFFLINE WARNING -->
    @unless($isMachineOnline)
        <div class="notice notice-bad" role="status">
            <div>
                <strong>The feeder is offline.</strong>
                Check the ESP32's power and Wi-Fi, then refresh this page.
            </div>
        </div>
    @endunless

    <!-- TWO STATUS CARDS ONLY -->
    <section class="stats" aria-label="Current status">

        <article class="stat-card">

            <div class="stat-label">
                Feeder connection
            </div>

            <div
                id="deviceStat"
                class="stat-value {{ $isMachineOnline ? 'good' : 'bad' }}"
            >
                {{ $machineStatus }}
            </div>

            <div class="stat-note">
                Last heartbeat:
                {{ $machine?->last_seen?->format('M d, h:i A') ?? 'none recorded' }}
            </div>

        </article>

        <article class="stat-card">

            <div class="stat-label">
                Feedings today
            </div>

            <div class="stat-value">
                {{ $todayStats['total'] }}
            </div>

            <div class="stat-note">
                {{ $todayStats['completed'] }} completed,
                <span class="{{ $todayStats['failed'] ? 'bad' : '' }}">
                    {{ $todayStats['failed'] }} failed
                </span>
            </div>

        </article>

    </section>

    <!-- ANALYTICS PREPARATION -->
    @php
        $today = now()->toDateString();

        $ranges = [
            'Today' => 0,
            'Last 7 days' => 6,
            'Last 30 days' => 29
        ];

        $dailyMax = max(
            1,
            collect($analytics['daily'])->max('count') ?? 0
        );

        $dailyStep = max(
            1,
            (int) ceil(count($analytics['daily']) / 8)
        );

        $modes = [
            'manual' => 'Manual',
            'scheduled' => 'Scheduled',
            'other' => 'Other'
        ];

        $outcomes = [
            'completed' => 'Completed',
            'failed' => 'Failed',
            'other' => 'Other'
        ];

        $modeMax = max(1, ...array_values($analytics['modes']));

        $outcomeMax = max(1, ...array_values($analytics['outcomes']));
    @endphp

    <!-- ANALYTICS HEADER AND FILTERS -->
    <div class="section-title">

        <div>
            <h2>Feeding analytics</h2>

            <p>
                {{ \Carbon\Carbon::parse($filterFrom)->format('M j, Y') }}
                to
                {{ \Carbon\Carbon::parse($filterTo)->format('M j, Y') }}
            </p>
        </div>

        <div class="filters">

            @foreach($ranges as $label => $back)

                @php
                    $from = now()->subDays($back)->toDateString();
                @endphp

                <a
                    class="chip {{ $filterFrom === $from && $filterTo === $today ? 'is-active' : '' }}"
                    href="{{ route('dashboard', ['from' => $from, 'to' => $today]) }}"
                >
                    {{ $label }}
                </a>

            @endforeach

            <details class="custom-range">

                <summary>Custom range</summary>

                <form
                    class="filter-form"
                    method="GET"
                    action="{{ route('dashboard') }}"
                    aria-label="Filter feeding analytics by date"
                >

                    <label>
                        From
                        <input
                            type="date"
                            name="from"
                            value="{{ $filterFrom }}"
                            max="{{ $today }}"
                        >
                    </label>

                    <label>
                        To
                        <input
                            type="date"
                            name="to"
                            value="{{ $filterTo }}"
                            max="{{ $today }}"
                        >
                    </label>

                    <button type="submit">
                        Apply
                    </button>

                </form>

            </details>

        </div>

    </div>

    @if($errors->has('from') || $errors->has('to'))
        <p role="alert" class="notice notice-bad">
            {{ $errors->first('from') ?: $errors->first('to') }}
        </p>
    @endif

    <!-- FEEDING ANALYTICS CHARTS -->
    <section class="charts" aria-label="Feeding analytics">

        <article class="panel chart-panel">

            <h3>Feedings per day</h3>

            <p class="panel-sub">
                {{ number_format($analytics['rangeTotal']) }}
                total. Hover a bar for details.
            </p>

            <div
                class="bar-chart"
                role="img"
                aria-label="Daily feeding activity chart"
            >

                @foreach($analytics['daily'] as $day)

                    <div
                        class="bar-col"
                        title="{{ $day['label'] }}: {{ $day['count'] }} activities"
                    >

                        <span class="bar-count">
                            {{ $day['count'] > 0 ? $day['count'] : '' }}
                        </span>

                        <div class="bar-area">

                            <div
                                class="bar"
                                style="height:{{ $day['count'] > 0 ? max(3, (int) round($day['count'] / $dailyMax * 100)) : 0 }}%"
                            ></div>

                        </div>

                        <span class="bar-label">
                            {{ $loop->index % $dailyStep === 0 ? $day['label'] : '' }}
                        </span>

                    </div>

                @endforeach

            </div>

        </article>

        <!-- BREAKDOWN -->
        <article class="panel breakdown">

            <h3>Breakdown</h3>

            <h4>By mode</h4>

            <div class="compare-list">

                @foreach($modes as $key => $label)

                    @if($key !== 'other' || $analytics['modes'][$key] > 0)

                        <div class="compare-row">

                            <span>{{ $label }}</span>

                            <div class="track">

                                <div
                                    class="fill {{ $key === 'scheduled' ? 'blue' : '' }}"
                                    style="width:{{ round($analytics['modes'][$key] / $modeMax * 100) }}%"
                                ></div>

                            </div>

                            <strong>
                                {{ $analytics['modes'][$key] }}
                            </strong>

                        </div>

                    @endif

                @endforeach

            </div>

            <h4>By result</h4>

            <div class="compare-list">

                @foreach($outcomes as $key => $label)

                    @if($key !== 'other' || $analytics['outcomes'][$key] > 0)

                        <div class="compare-row">

                            <span>{{ $label }}</span>

                            <div class="track">

                                <div
                                    class="fill {{ $key === 'completed' ? 'green' : ($key === 'failed' ? 'red' : '') }}"
                                    style="width:{{ round($analytics['outcomes'][$key] / $outcomeMax * 100) }}%"
                                ></div>

                            </div>

                            <strong>
                                {{ $analytics['outcomes'][$key] }}
                            </strong>

                        </div>

                    @endif

                @endforeach

            </div>

        </article>

    </section>

    <!-- RECENT FEEDINGS -->
    <div class="section-title">

        <div>
            <h2>Recent feedings</h2>
        </div>

        <a class="link" href="{{ route('feeding-history.index') }}">
            View all records
        </a>

    </div>

    <section class="panel">

        @if($recentActivities->isEmpty())

            <div class="empty">
                No feedings recorded yet. Start one from Feeding Management
                and it will appear here.
            </div>

        @else

            <div class="table-wrap">

                <table class="activity-table">

                    <thead>
                        <tr>
                            <th>Date and time</th>
                            <th>Mode</th>
                            <th class="num">Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($recentActivities->take(5) as $activity)

                            <tr>

                                <td>
                                    {{ $activity->feeding_datetime?->format('M d, Y h:i A') ?? '-' }}
                                </td>

                                <td>
                                    {{ $activity->feeding_mode ? ucfirst(strtolower($activity->feeding_mode)) : 'Unspecified' }}
                                </td>

                                <td class="num">
                                    {{ $activity->duration_seconds !== null
                                        ? rtrim(rtrim(number_format((float) $activity->duration_seconds, 2), '0'), '.') . ' sec'
                                        : '-' }}
                                </td>

                                <td>

                                    <span class="status-pill {{ strtolower($activity->feeding_status) }}">
                                        {{ $activity->feeding_status
                                            ? ucfirst(strtolower($activity->feeding_status))
                                            : 'Unknown' }}
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

    <footer class="footer">
        SmartFeeder &copy; {{ now()->year }} | Chicken Feeding System
    </footer>

</div>
</main>

<!-- LIVE CLOCK -->
<script>
    const timeFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });

    const dateFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    function updateClock() {
        const now = new Date();

        document.getElementById('live-time').textContent =
            timeFormatter.format(now);

        document.getElementById('live-date').textContent =
            dateFormatter.format(now);
    }

    updateClock();

    setInterval(updateClock, 1000);
</script>

</body>
</html>
