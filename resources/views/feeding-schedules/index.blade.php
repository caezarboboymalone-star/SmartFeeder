<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feeding Management | SmartFeeder</title>

    <style>
        :root {
            --navy: #172B4D;
            --blue: #203B63;
            --blue2: #2D527F;
            --page: #F3F5F8;
            --surface: #fff;
            --text: #1F2937;
            --muted: #566275;
            --border: #DFE5ED;
            --red: #B83225;
            --red-bg: #FCEAE6;
            --green: #267347;
            --green-bg: #E6F3EA;
            --warn: #8B581E;
            --warn-bg: #FFF5E8;
            --shadow: 0 2px 10px rgba(23,43,77,.06);
            --fs-sm: 12px;
            --fs-md: 14px;
            --fs-lg: 16px;
            --fs-xl: 22px;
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
            font-family: system-ui, -apple-system, "Segoe UI",
                Roboto, Arial, sans-serif;
            font-size: var(--fs-md);
            line-height: 1.5;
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
            max-width: 1100px;
            margin: 0 auto;
        }

        .page-header {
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

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            border: 1px solid;
        }

        .alert-success {
            background: var(--green-bg);
            color: var(--green);
            border-color: #C9DDCE;
        }

        .alert-warning {
            background: var(--warn-bg);
            color: var(--warn);
            border-color: #F0D5B1;
        }

        .alert-error {
            background: var(--red-bg);
            color: #7D241B;
            border-color: #EFC1B8;
        }

        .alert ul {
            margin: 6px 0 0 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: var(--gap);
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px;
        }

        .panel h2 {
            font-size: var(--fs-lg);
            color: var(--navy);
        }

        .panel-sub {
            margin-top: 2px;
            color: var(--muted);
            font-size: var(--fs-md);
        }

        .status-banner {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 20px;
            padding: 16px;
            border-radius: 10px;
            border: 1px solid;
        }

        .status-banner .dot {
            flex: 0 0 12px;
            height: 12px;
            margin-top: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-banner strong {
            display: block;
            font-size: var(--fs-lg);
        }

        .status-banner span.msg {
            display: block;
            margin-top: 2px;
            font-size: var(--fs-md);
            color: var(--text);
        }

        .status-banner.ready {
            background: var(--green-bg);
            border-color: #C9DDCE;
            color: var(--green);
        }

        .feed-button {
            width: 100%;
            min-height: 56px;
            margin-top: 24px;
            border: 0;
            border-radius: 10px;
            background: var(--blue2);
            color: #fff;
            font: inherit;
            font-size: var(--fs-lg);
            font-weight: 700;
            cursor: pointer;
            transition: background .15s;
        }

        .feed-button:hover:not(:disabled) {
            background: var(--blue);
        }

        .feed-button:disabled {
            background: #C5CDD8;
            color: #fff;
            cursor: not-allowed;
        }

        .hint {
            margin-top: 10px;
            color: var(--muted);
            font-size: var(--fs-sm);
            text-align: center;
        }

        .schedule {
            list-style: none;
            margin-top: 16px;
        }

        .schedule li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #EEF1F5;
        }

        .schedule li:last-child {
            border-bottom: 0;
        }

        .schedule span {
            color: var(--muted);
        }

        .schedule strong {
            font-variant-numeric: tabular-nums;
        }

        .note {
            margin-top: 12px;
            color: var(--muted);
            font-size: var(--fs-sm);
        }

        details.how {
            margin-top: var(--gap);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        details.how summary {
            padding: 18px 28px;
            cursor: pointer;
            font-weight: 700;
            color: var(--navy);
            list-style: none;
        }

        details.how summary::-webkit-details-marker {
            display: none;
        }

        details.how summary::after {
            content: "+";
            float: right;
            color: var(--muted);
            font-size: var(--fs-lg);
        }

        details.how[open] summary::after {
            content: "\2212";
        }

        details.how .body {
            padding: 0 28px 22px;
            color: var(--muted);
            line-height: 1.7;
        }

        details.how ul {
            margin: 8px 0 0 18px;
        }

        .footer {
            padding: 32px 0 8px;
            color: #6B7788;
            text-align: center;
            font-size: var(--fs-sm);
        }

        @media(max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 720px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .panel {
                padding: 20px;
            }

            details.how summary {
                padding: 16px 20px;
            }

            details.how .body {
                padding: 0 20px 18px;
            }
        }
    </style>
</head>

<body>

<x-smartfeeder-sidebar active="feeding" />

<main class="main">
    <div class="container">

        <header class="page-header">
            <h1>Feeding Management</h1>
            <p class="subtitle">
                Manage manual feeding and view the daily feeding schedule.
            </p>
        </header>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- WARNING MESSAGE --}}
        @if(session('warning'))
            <div class="alert alert-warning" role="status">
                {{ session('warning') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid">

            {{-- MANUAL FEEDING --}}
            <section class="panel" aria-labelledby="manualTitle">

                <h2 id="manualTitle">Manual Feeding</h2>

                <p class="panel-sub">
                    Send a manual feeding command to the ESP32.
                    The result will be saved in Feeding Records.
                </p>

                <div class="status-banner ready" role="status">
                    <span class="dot"></span>

                    <div>
                        <strong>Ready for manual feeding</strong>

                        <span class="msg">
                            The FEED NOW button is available.
                            The outlet sensor checks for feed passage
                            during the dispensing operation.
                        </span>
                    </div>
                </div>

                <form
                    id="manualFeedForm"
                    method="POST"
                    action="{{ route('feeding.manual') }}"
                >
                    @csrf

                    <button
                        id="manualFeedButton"
                        type="submit"
                        class="feed-button"
                    >
                        FEED NOW
                    </button>

                    <p class="hint">
                        Servo dispensing duration: 0.8 seconds.
                    </p>
                </form>

            </section>

            {{-- AUTOMATIC FEEDING SCHEDULE --}}
            <section class="panel" aria-labelledby="scheduleTitle">

                <h2 id="scheduleTitle">Daily Feeding Schedule</h2>

                <p class="panel-sub">
                    Automatic feeding times configured by the system.
                </p>

                <ul class="schedule">
                    <li>
                        <span>Morning</span>
                        <strong>7:00 AM</strong>
                    </li>

                    <li>
                        <span>Noon</span>
                        <strong>12:00 PM</strong>
                    </li>

                    <li>
                        <span>Afternoon</span>
                        <strong>4:30 PM</strong>
                    </li>
                </ul>

                <p class="note">
                    Automatic feeding runs independently of manual feeding.
                    These times cannot be changed on this page.
                </p>

            </section>

        </div>

        {{-- HOW IT WORKS --}}
        <details class="how">

            <summary>How manual feeding works</summary>

            <div class="body">

                <p>
                    When you press FEED NOW, the website sends a
                    manual feeding command to the ESP32.
                </p>

                <ul>
                    <li>
                        The ESP32 receives the manual feeding command.
                    </li>

                    <li>
                        The servo opens the dispenser for 0.8 seconds.
                    </li>

                    <li>
                        The IR sensor monitors the dispenser outlet
                        during the dispensing operation.
                    </li>

                    <li>
                        The servo returns to its closed position.
                    </li>

                    <li>
                        The ESP32 reports the servo operation and
                        feed detection result to the website.
                    </li>

                    <li>
                        Feeding results are saved in Feeding Records.
                    </li>
                </ul>

            </div>

        </details>

        <footer class="footer">
            SmartFeeder &copy; {{ date('Y') }} |
            Smart IoT-Based Chicken Feeding and Monitoring Management System
        </footer>

    </div>
</main>

<script>
(() => {

    const form = document.getElementById('manualFeedForm');
    const button = document.getElementById('manualFeedButton');

    if (!form || !button) {
        return;
    }

    let submitting = false;

    form.addEventListener('submit', (event) => {

        if (submitting) {
            event.preventDefault();
            return;
        }

        const confirmed = confirm(
            'Send a manual feeding command to the SmartFeeder?'
        );

        if (!confirmed) {
            event.preventDefault();
            return;
        }

        submitting = true;

        button.disabled = true;
        button.textContent = 'SENDING COMMAND...';

    });

})();
</script>

</body>
</html>
