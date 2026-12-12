<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feeding Records | SmartFeeder</title>

    <style>
        :root {
            --navy: #1d385e;
            --navy-dark: #172f50;
            --blue: #315987;
            --background: #f1f4f8;
            --white: #ffffff;
            --text: #1c3558;
            --muted: #71819a;
            --border: #dce4ef;
            --green: #16804b;
            --red: #c73535;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .sidebar {
            position: fixed;
            width: 238px;
            height: 100vh;
            background: var(--navy-dark);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 38px;
        }

        .brand-icon {
            background: #f7ead8;
            color: var(--navy);
            border-radius: 12px;
            padding: 10px;
            font-size: 23px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 18px;
            font-weight: bold;
        }

        .brand-subtitle {
            font-size: 10px;
            margin-top: 4px;
        }

        .menu-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #c4d0df;
            margin-bottom: 12px;
        }

        .nav-link {
            display: block;
            text-decoration: none;
            color: white;
            padding: 13px 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #f7ead8;
            color: var(--navy-dark);
            font-weight: bold;
        }

        .sidebar-user {
            margin-top: auto;
            border-top: 1px solid #405674;
            padding-top: 18px;
            font-size: 12px;
            font-weight: bold;
        }

        .sidebar-user small {
            display: block;
            font-weight: normal;
            margin-top: 5px;
            color: #d0d9e5;
        }

        .main {
            margin-left: 238px;
            padding: 38px 34px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: #d58b2d;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .subtitle {
            font-size: 13px;
            color: var(--muted);
        }

        .section {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow: 0 5px 18px rgba(24, 49, 80, .035);
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .section-description {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            min-height: 135px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 17px;
        }

        .summary-value {
            font-size: 29px;
            font-weight: bold;
            color: var(--navy);
        }

        .summary-note {
            color: var(--muted);
            font-size: 11px;
            margin-top: 9px;
        }

        .success-value {
            color: var(--green);
        }

        .failed-value {
            color: var(--red);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            height: 43px;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 0 12px;
            background: white;
            color: var(--text);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--blue);
        }

        .btn {
            border: none;
            border-radius: 9px;
            padding: 13px 18px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 43px;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--navy-dark);
        }

        .btn-light {
            background: #e9eef5;
            color: var(--navy);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #f5f7fa;
        }

        th {
            text-align: left;
            padding: 15px 13px;
            color: #60738e;
            font-size: 10px;
            letter-spacing: .5px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #e8edf3;
            font-size: 12px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-completed {
            color: var(--green);
            background: #e4f2e9;
        }

        .status-failed {
            color: var(--red);
            background: #fbe7e7;
        }

        .status-other {
            color: #9a6a16;
            background: #fff3d8;
        }

        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: var(--muted);
            font-size: 13px;
        }

        .pagination-area {
            margin-top: 20px;
            font-size: 12px;
        }

        .pagination-area nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination-area svg {
            width: 16px;
            height: 16px;
        }

        .pagination-area a,
        .pagination-area span {
            display: inline-block;
            padding: 7px 11px;
            margin: 2px;
            border-radius: 6px;
            text-decoration: none;
        }

        .pagination-area a {
            background: #edf1f6;
            color: var(--navy);
        }

        .pagination-area span[aria-current="page"] {
            background: var(--blue);
            color: white;
        }

        .footer {
            text-align: right;
            color: var(--muted);
            font-size: 11px;
            padding: 15px 0;
        }

        @media (max-width: 1050px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar-user {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .summary-grid {
                grid-template-columns: 1fr 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>


<x-smartfeeder-sidebar active="feeding-records" />

<main class="main">

    <header class="page-header">
        <div>
            <div class="eyebrow">FEEDING OPERATIONS</div>
            <h1>Feeding Records</h1>
            <p class="subtitle">
                View and monitor all manual and automatic feeding activities.
            </p>
        </div>
    </header>

    <!-- SUMMARY CARDS -->

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">Total Feedings</div>
            <div class="summary-value">
                {{ number_format($totalFeedings) }}
            </div>
            <div class="summary-note">Recorded feeding activities</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Completed Feedings</div>
            <div class="summary-value success-value">
                {{ number_format($successfulFeedings) }}
            </div>
            <div class="summary-note">Successfully completed operations</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Failed Feedings</div>
            <div class="summary-value failed-value">
                {{ number_format($failedFeedings) }}
            </div>
            <div class="summary-note">Unsuccessful feeding operations</div>
        </div>

    </div>

    <!-- SEARCH AND FILTER -->

    <section class="section">

        <h2 class="section-title">Search and Filter Records</h2>

        <p class="section-description">
            Find specific feeding activities using the available filters.
        </p>

        <form method="GET" action="{{ url('/feeding-history') }}">

            <div class="filter-grid">

                <div class="form-group">
                    <label for="search">SEARCH</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Search mode or remarks..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="date">FEEDING DATE</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        class="form-control"
                        value="{{ request('date') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="status">STATUS</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="completed" @selected(request('status') === 'completed')>
                            Completed
                        </option>
                        <option value="failed" @selected(request('status') === 'failed')>
                            Failed
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="feeding_mode">FEEDING MODE</label>
                    <select
                        name="feeding_mode"
                        id="feeding_mode"
                        class="form-control"
                    >
                        <option value="">All Modes</option>
                        <option value="MANUAL" @selected(request('feeding_mode') === 'MANUAL')>
                            Manual
                        </option>
                        <option value="AUTOMATIC" @selected(request('feeding_mode') === 'AUTOMATIC')>
                            Automatic
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ url('/feeding-history') }}" class="btn btn-light">
                    Reset
                </a>

            </div>

        </form>

    </section>

    <!-- FEEDING RECORDS TABLE -->

    <section class="section">

        <h2 class="section-title">Feeding History Records</h2>

        <p class="section-description">
            Complete history of recorded feeding operations.
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Date and Time</th>
                        <th>Feeding Mode</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($records as $record)

                        @php
                            $status = strtolower($record->feeding_status ?? 'pending');

                            $statusClass = match($status) {
                                'completed' => 'status-completed',
                                'failed' => 'status-failed',
                                default => 'status-other',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $record->feeding_datetime
                                    ? \Carbon\Carbon::parse($record->feeding_datetime)->format('M d, Y h:i A')
                                    : '—' }}
                            </td>

                            <td>
                                {{ ucfirst(strtolower($record->feeding_mode ?? '—')) }}
                            </td>

                            <td>
                                {{ number_format((float) ($record->duration_seconds ?? 0), 2) }}
                                seconds
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                {{ $record->remarks ?: '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                No feeding records found.
                                Feeding activities will appear here once recorded.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-area">
            {{ $records->links() }}
        </div>

    </section>

    <footer class="footer">
        SmartFeeder © 2026 | Smart IoT-Based Chicken Feeding and Monitoring Management System
    </footer>

</main>

</body>
</html>
