<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring | SmartFeeder</title>

    <style>
        :root {
            --navy: #18345b;
            --blue: #244875;
            --page: #f2f6fa;
            --white: #fff;
            --text: #18345b;
            --muted: #647a93;
            --border: #d8e2ed;
            --green: #16804a;
            --red: #b93838;
            --amber: #d18b2c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--page);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .main {
            margin-left: 238px;
            width: calc(100% - 238px);
            min-width: 0;
            min-height: 100vh;
            padding: 34px;
        }

        .content {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .eyebrow {
            margin-bottom: 7px;
            color: var(--amber);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        h1 {
            font-size: 27px;
        }

        .subtitle {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 26px;
        }

        .card {
            min-width: 0;
            min-height: 150px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--white);
            box-shadow: 0 4px 14px #18345b0b;
        }

        .card-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .value {
            margin-top: 23px;
            font-size: 22px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .green {
            color: var(--green);
        }

        .red {
            color: var(--red);
        }

        .stamp {
            margin-top: 22px;
            color: var(--text);
            font-size: 15px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .footer {
            margin-top: 28px;
            color: var(--muted);
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .main {
                margin-left: 0;
                width: 100%;
                padding: 24px 16px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <x-smartfeeder-sidebar active="monitoring" />

    <main class="main">
        <div class="content">

            <div class="eyebrow">LIVE SYSTEM STATUS</div>

            <h1>Monitoring</h1>

            <p class="subtitle">
                Actual sensor reading and ESP32 heartbeat status.
            </p>

            <section class="cards" aria-label="Current monitoring values">

                <article class="card">
                    <div class="card-label">FEED SENSOR</div>

                    <div class="value {{ $sensorStatus === 'FEED DETECTED' ? 'green' : 'red' }}">
                        {{ $sensorStatus }}
                    </div>

                    <p class="subtitle">{{ $sensorMessage }}</p>
                </article>

                <article class="card">
                    <div class="card-label">LAST SENSOR UPDATE</div>

                    <div class="stamp">
                        {{ $sensorUpdatedAt
                            ? \Carbon\Carbon::parse($sensorUpdatedAt)->format('M d, Y h:i:s A')
                            : 'No reading yet' }}
                    </div>
                </article>

                <article class="card">
                    <div class="card-label">ESP32 CONNECTION</div>

                    <div class="value {{ $machineStatus === 'Online' ? 'green' : 'red' }}">
                        {{ $machineStatus }}
                    </div>
                </article>

            </section>

            <footer class="footer">
                SmartFeeder &copy; {{ date('Y') }}
            </footer>

        </div>
    </main>

</body>
</html>
