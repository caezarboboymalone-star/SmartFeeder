<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics | SmartFeeder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f2f5f9;
            color: #183153;
            font-size: 13px;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar{
    width:238px;
    flex:0 0 238px;
    background:#192f52;
    color:#fff;
    padding:26px 18px;
    display:flex;
    flex-direction:column;
    height:100vh;
    min-height:100vh;
    position:sticky;
    top:0;
    align-self:flex-start;
    overflow-y:auto;
}

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 8px 38px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #f8ecd9;
            color: #192f52;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
        }

        .brand-sub {
            font-size: 10px;
            color: #d7e0ed;
            margin-top: 3px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: #b8c8dc;
            margin: 0 10px 13px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            min-height: 41px;
            padding: 0 12px;
            margin: 0 0 5px;
            border-radius: 10px;
            color: #f2f6fb;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .15s;
        }

        .nav-link:hover {
            background: #29466d;
        }

        .nav-link.active {
            background: #f8ecd9;
            color: #192f52;
        }

        .sidebar-spacer {
            flex: 1;
            min-height: 28px;
        }

        .sidebar-user {
            border-top: 1px solid #405674;
            padding: 17px 9px 0;
            font-size: 12px;
            font-weight: 700;
        }

        .sidebar-user small {
            display: block;
            font-size: 10px;
            font-weight: 400;
            color: #d3deeb;
            margin-top: 4px;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            min-width: 0;
            padding: 27px 34px 18px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 22px;
        }

        .eyebrow {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            color: #d58b2c;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        h1 {
            font-size: 25px;
            color: #183153;
            line-height: 1.2;
        }

        .subtitle {
            font-size: 12px;
            color: #657b96;
            margin-top: 6px;
        }

        .date-box {
            background: #fff;
            border: 1px solid #d8e2ee;
            border-radius: 12px;
            padding: 11px 14px;
            min-width: 185px;
            text-align: right;
            color: #183153;
        }

        .date-box strong {
            font-size: 13px;
            color: #a64b1d;
        }

        .date-box span {
            display: block;
            font-size: 10px;
            color: #6c8098;
            margin-top: 4px;
        }

        /* PANELS */
        .panel {
            background: #fff;
            border: 1px solid #d8e2ee;
            border-radius: 14px;
            padding: 19px 21px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(24,49,83,.025);
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 700;
            color: #183153;
        }

        .muted {
            font-size: 11px;
            color: #71849c;
            line-height: 1.5;
        }

        /* FILTER */
        .filter-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .filter-controls {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        select,
        .btn {
            height: 38px;
            border-radius: 9px;
            font-size: 12px;
        }

        select {
            border: 1px solid #d6e0ec;
            background: #fff;
            color: #183153;
            padding: 0 12px;
            min-width: 155px;
        }

        .btn {
            border: 0;
            background: #31577f;
            color: #fff;
            padding: 0 17px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn:hover {
            background: #203e63;
        }

        /* SUMMARY CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #d8e2ee;
            border-radius: 13px;
            padding: 17px 18px;
            min-width: 0;
        }

        .stat-label {
            font-size: 11px;
            color: #617894;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 750;
            color: #183153;
            line-height: 1.15;
        }

        .stat-value.green {
            color: #16804b;
        }

        .stat-value.red {
            color: #c43e3e;
        }

        .stat-note {
            font-size: 10px;
            color: #8495a9;
            margin-top: 7px;
        }

        /* CHART AND SYSTEM SUMMARY */
        .two-column {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(300px, .8fr);
            gap: 16px;
        }

        .bar-row {
            display: grid;
            grid-template-columns: 76px minmax(60px, 1fr) 75px;
            gap: 10px;
            align-items: center;
            margin: 12px 0;
            font-size: 11px;
            color: #536b87;
        }

        .bar-track {
            height: 10px;
            background: #edf2f7;
            border-radius: 20px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #31577f;
            border-radius: 20px;
            min-width: 0;
        }

        .bar-value {
            text-align: right;
            font-weight: 700;
            color: #183153;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .info-item {
            background: #f4f7fb;
            border: 1px solid #e3eaf2;
            border-radius: 10px;
            padding: 13px;
        }

        .info-item span {
            display: block;
            color: #6d8199;
            font-size: 10px;
            margin-bottom: 7px;
        }

        .info-item strong {
            font-size: 17px;
            color: #183153;
        }

        /* TABLES */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th,
        td {
            padding: 12px 11px;
            text-align: left;
            border-bottom: 1px solid #edf1f6;
            font-size: 11px;
            white-space: nowrap;
        }

        th {
            background: #f5f8fb;
            color: #617894;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .35px;
            font-weight: 700;
        }

        td {
            color: #294361;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.completed {
            background: #e4f4e9;
            color: #16804b;
        }

        .status.failed {
            background: #fde9e8;
            color: #bd3434;
        }

        .status.other {
            background: #edf1f5;
            color: #61748b;
        }

        /* PAGINATION FIX */
        .pagination {
            margin-top: 16px;
            font-size: 11px;
            width: 100%;
            overflow: hidden;
        }

        .pagination nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination svg {
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle;
        }

        .pagination a,
        .pagination span {
            font-size: 12px;
        }

        .pagination a {
            text-decoration: none;
        }

        .pagination > nav > div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
        }

        .pagination button {
            cursor: pointer;
        }

        /* EMPTY STATE AND FOOTER */
        .empty {
            padding: 20px;
            text-align: center;
            color: #8292a6;
            font-size: 12px;
        }

        footer {
            text-align: center;
            color: #8192a6;
            font-size: 10px;
            padding: 7px 0 0;
        }

        /* RESPONSIVE */
        @media(max-width:1100px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .two-column {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:760px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 16px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .nav-label {
                margin-top: 10px;
            }

            .sidebar-user {
                margin-top: 12px;
            }

            .main {
                padding: 20px 14px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .date-box {
                text-align: left;
            }

            .filter-row {
                align-items: flex-start;
            }

            .filter-controls {
                width: 100%;
            }

            .filter-controls select {
                flex: 1;
            }
        }

        @media(max-width:480px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .filter-controls {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-controls select,
            .filter-controls .btn {
                width: 100%;
            }

            .pagination nav {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <x-smartfeeder-sidebar active="reports" />

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- HEADER -->
        <header class="page-header">
            <div>
                <div class="eyebrow">Performance Overview</div>
                <h1>Reports &amp; Analytics</h1>
                <p class="subtitle">
                    Review recorded feeding activities and outcomes.
                </p>
            </div>

            <div class="date-box">
                <strong>{{ now('Asia/Manila')->format('h:i:s A') }}</strong>
                <span>{{ now('Asia/Manila')->format('l, F d, Y') }}</span>
                <span>Philippine Standard Time (PHT)</span>
            </div>
        </header>

        <!-- REPORT FILTER -->
        <section class="panel">
            <form method="GET" action="{{ route('reports.index') }}" class="filter-row">

                <div>
                    <div class="panel-title">Feeding Report Period</div>
                    <p class="muted" style="margin-top:5px">
                        {{ $startDate->format('M d, Y') }} – {{ $endDate->format('M d, Y') }}
                    </p>
                </div>

               <div class="filter-controls">
    <select name="period" aria-label="Report period" onchange="this.form.submit()">
        <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Daily Report</option>
        <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Weekly Report</option>
        <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Monthly Report</option>
    </select>
</div>
            </form>
        </section>

        <!-- SUMMARY CARDS -->
        <section class="cards">

            <div class="stat-card">
                <div class="stat-label">Total Feeding Activities</div>
                <div class="stat-value">{{ number_format($totalFeedings) }}</div>
                <div class="stat-note">All recorded feeding attempts</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Completed Feedings</div>
                <div class="stat-value green">{{ number_format($successfulFeedings) }}</div>
                <div class="stat-note">Successfully completed operations</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Failed Feedings</div>
                <div class="stat-value red">{{ number_format($failedFeedings) }}</div>
                <div class="stat-note">Unsuccessful feeding operations</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Selected Period</div>
                <div class="stat-value" style="font-size:19px">{{ ucfirst($period) }}</div>
                <div class="stat-note">{{ $startDate->format('M d') }} – {{ $endDate->format('M d, Y') }}</div>
            </div>

        </section>

        <!-- FEEDING ACTIVITY DETAILS -->
        <section class="panel">

            <div class="panel-heading">
                <div>
                    <div class="panel-title">Feeding Activity Details</div>
                    <p class="muted">
                        Manual and automatic feeding records within the selected period
                    </p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>Feeding Mode</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $record)

                            @php
                                $recordStatus = strtolower((string)$record->feeding_status);
                            @endphp

                            <tr>
                                <td>
                                    {{ $record->feeding_datetime
                                        ? \Carbon\Carbon::parse($record->feeding_datetime)->format('M d, Y h:i A')
                                        : '—' }}
                                </td>

                                <td>
                                    {{ ucfirst(strtolower((string)$record->feeding_mode)) }}
                                </td>

                                <td>
                                    {{ number_format((float)$record->duration_seconds, 2) }} sec
                                </td>

                                <td>
                                    <span class="status {{ $recordStatus === 'completed' ? 'completed' : ($recordStatus === 'failed' ? 'failed' : 'other') }}">
                                        {{ $record->feeding_status }}
                                    </span>
                                </td>

                                <td>{{ $record->remarks ?: '—' }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    No feeding records found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- CORRECTED PAGINATION -->
            <div class="pagination">
                {{ $records->links() }}
            </div>

        </section>

        <footer>
            SmartFeeder © {{ now('Asia/Manila')->format('Y') }}
            | Chicken Feeding System
        </footer>

    </main>
</div>
</body>
</html>
