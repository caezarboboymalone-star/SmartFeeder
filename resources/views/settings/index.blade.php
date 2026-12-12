<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | SmartFeeder</title>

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
        .sidebar {
            width: 238px;
            flex: 0 0 238px;
            background: #192f52;
            color: #fff;
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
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
            font-size: 18px;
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
            margin-bottom: 25px;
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

        /* SETTINGS GRID */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .setting-card {
            display: block;
            background: #fff;
            border: 1px solid #d8e2ee;
            border-radius: 14px;
            padding: 22px;
            min-width: 0;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 2px 8px rgba(24, 49, 83, .025);
            transition: .2s;
        }

        .setting-card:hover {
            transform: translateY(-2px);
            border-color: #9db5d0;
            box-shadow: 0 5px 14px rgba(24, 49, 83, .08);
        }

        .setting-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf2f8;
            font-size: 19px;
            margin-bottom: 14px;
        }

        .setting-card h2 {
            font-size: 15px;
            font-weight: 700;
            color: #183153;
            margin-bottom: 7px;
        }

        .setting-card p {
            color: #71849c;
            font-size: 11px;
            line-height: 1.5;
            margin-bottom: 17px;
        }

        .setting-link {
            display: inline-flex;
            align-items: center;
            background: #31577f;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            transition: .15s;
        }

        .setting-card:hover .setting-link {
            background: #203e63;
        }

        footer {
            text-align: center;
            color: #8192a6;
            font-size: 10px;
            padding: 22px 0 0;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .settings-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 760px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                padding: 16px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .nav-label {
                margin-top: 10px;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-link {
                margin: 0;
            }

            .sidebar-spacer {
                display: none;
            }

            .sidebar-user {
                margin-top: 15px;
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
        }

        @media(max-width: 480px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <x-smartfeeder-sidebar active="settings" />

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="page-header">
            <div>
                <div class="eyebrow">System Configuration</div>
                <h1>Settings</h1>
                <p class="subtitle">
                    Manage your account, IoT device, and system preferences.
                </p>
            </div>

            <div class="date-box">
                <strong>{{ now('Asia/Manila')->format('h:i:s A') }}</strong>
                <span>{{ now('Asia/Manila')->format('l, F d, Y') }}</span>
                <span>Philippine Standard Time (PHT)</span>
            </div>
        </header>

        <section class="settings-grid">

            <!-- PROFILE SETTINGS -->
            <a href="{{ route('settings.profile') }}" class="setting-card">
                <div class="setting-icon">👤</div>
                <h2>Profile Settings</h2>
                <p>Manage your account information and email address.</p>
                <span class="setting-link">Manage Profile →</span>
            </a>

            <!-- CHANGE PASSWORD -->
            <a href="{{ route('settings.password') }}" class="setting-card">
                <div class="setting-icon">🔒</div>
                <h2>Change Password</h2>
                <p>Update your password to keep your account secure.</p>
                <span class="setting-link">Change Password →</span>
            </a>

            <!-- DEVICE SETTINGS -->
            <a href="{{ route('settings.device') }}" class="setting-card">
                <div class="setting-icon">📡</div>
                <h2>Device Settings</h2>
                <p>Manage your smart feeder device information and configuration.</p>
                <span class="setting-link">Device Settings →</span>
            </a>

            <!-- SYSTEM PREFERENCES -->
            <a href="{{ route('settings.preferences') }}" class="setting-card">
                <div class="setting-icon">⚙️</div>
                <h2>System Preferences</h2>
                <p>Manage your system display and notification preferences.</p>
                <span class="setting-link">System Preferences →</span>
            </a>

        </section>

        <footer>
            SmartFeeder © {{ now('Asia/Manila')->format('Y') }} |
            Smart IoT-Based Chicken Feeding and Monitoring Management System
        </footer>

    </main>
</div>
</body>
</html>
