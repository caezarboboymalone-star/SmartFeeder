
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>System Preferences | Smart Chicken Feeder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #f5f7f2;
            color: #25352a;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            min-width: 255px;
            background: #183b2b;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 35px;
            padding: 0 10px;
        }

        .sidebar nav a {
            display: block;
            color: #dce8df;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #d9edb5;
            color: #183b2b;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #365746;
        }

        .logout-button {
            width: 100%;
            display: block;
            color: #dce8df;
            background: transparent;
            border: none;
            text-align: left;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #d9edb5;
            color: #183b2b;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 35px;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .topbar p {
            color: #718074;
            font-size: 14px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 18px;
            color: #28583e;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* PREFERENCES CARD */
        .preferences-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            border: 1px solid #e7ece5;
            max-width: 850px;
        }

        .section-title {
            color: #183b2b;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .section-description {
            color: #718074;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .preference-section {
            padding: 20px 0;
            border-bottom: 1px solid #e7ece5;
        }

        .preference-section:first-child {
            padding-top: 0;
        }

        .preference-section:last-of-type {
            border-bottom: none;
        }

        /* DISPLAY MODE */
        .mode-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .mode-option {
            flex: 1;
            min-width: 150px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 1px solid #dce5d9;
            border-radius: 8px;
            cursor: pointer;
            transition: .2s;
        }

        .mode-option:hover {
            border-color: #80a96b;
            background: #f8fbf5;
        }

        .mode-option input {
            accent-color: #28583e;
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .mode-option span {
            font-size: 14px;
            font-weight: 600;
        }

        /* NOTIFICATION SETTINGS */
        .notification-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eef1ec;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-info h3 {
            font-size: 15px;
            color: #25352a;
            margin-bottom: 5px;
        }

        .notification-info p {
            color: #718074;
            font-size: 13px;
            line-height: 1.4;
        }

        /* TOGGLE SWITCH */
        .switch {
            position: relative;
            display: inline-block;
            width: 48px;
            min-width: 48px;
            height: 26px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: #c8d0c6;
            transition: .3s;
            border-radius: 30px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background: white;
            transition: .3s;
            border-radius: 50%;
        }

        .switch input:checked + .slider {
            background: #28583e;
        }

        .switch input:checked + .slider:before {
            transform: translateX(22px);
        }

        .switch input:focus-visible + .slider {
            outline: 2px solid #80a96b;
            outline-offset: 3px;
        }

        /* BUTTON */
        .button-container {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
        }

        .save-button {
            background: #183b2b;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .save-button:hover {
            background: #28583e;
        }

        /* ALERTS */
        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success-alert {
            background: #e3f3df;
            color: #245c32;
            border: 1px solid #c5e5bd;
        }

        .error-alert {
            background: #fde8e7;
            color: #a12e2a;
            border: 1px solid #f5c6c4;
        }

        .validation-error {
            color: #b42318;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
                min-width: 210px;
            }

            .main {
                padding: 25px 20px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .sidebar nav a {
                margin-bottom: 0;
            }

            .main {
                padding: 20px 15px;
            }

            .preferences-card {
                padding: 20px;
            }

            .notification-item {
                align-items: flex-start;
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

        <a href="{{ route('settings.index') }}" class="back-link">
            ← Back to Settings
        </a>

        <div class="topbar">
            <h1>System Preferences</h1>
            <p>Customize your display mode and notification settings.</p>
        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert success-alert">
                {{ session('success') }}
            </div>
        @endif


        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="alert error-alert">
                <strong>Please check the following:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- PREFERENCES FORM -->
        <div class="preferences-card">

            <form action="{{ route('settings.preferences.update') }}"
                  method="POST">

                @csrf
                @method('PATCH')


                <!-- DISPLAY MODE -->
                <div class="preference-section">

                    <h2 class="section-title">🎨 Display Mode</h2>

                    <p class="section-description">
                        Choose your preferred display appearance.
                    </p>

                    <div class="mode-options">

                        <label class="mode-option">

                            <input
                                type="radio"
                                name="display_mode"
                                value="Light"
                                {{ old('display_mode', $preferences->display_mode) == 'Light' ? 'checked' : '' }}
                            >

                            <span>☀️ Light Mode</span>

                        </label>


                        <label class="mode-option">

                            <input
                                type="radio"
                                name="display_mode"
                                value="Dark"
                                {{ old('display_mode', $preferences->display_mode) == 'Dark' ? 'checked' : '' }}
                            >

                            <span>🌙 Dark Mode</span>

                        </label>

                    </div>

                    @error('display_mode')
                        <div class="validation-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- NOTIFICATION SETTINGS -->
                <div class="preference-section">

                    <h2 class="section-title">🔔 Notification Settings</h2>

                    <p class="section-description">
                        Choose which system notifications you want to enable.
                    </p>


                    <!-- FEEDING NOTIFICATIONS -->
                    <div class="notification-item">

                        <div class="notification-info">
                            <h3>Feeding Notifications</h3>

                            <p>
                                Receive notifications about feeding activities
                                and feeding records.
                            </p>
                        </div>

                        <label class="switch">

                            <input
                                type="checkbox"
                                name="feeding_notifications"
                                value="1"
                                {{ old('feeding_notifications', $preferences->feeding_notifications) ? 'checked' : '' }}
                            >

                            <span class="slider"></span>

                        </label>

                    </div>


                    <!-- DEVICE NOTIFICATIONS -->
                    <div class="notification-item">

                        <div class="notification-info">
                            <h3>Device Notifications</h3>

                            <p>
                                Receive alerts about smart feeder device
                                connection and status.
                            </p>
                        </div>

                        <label class="switch">

                            <input
                                type="checkbox"
                                name="device_notifications"
                                value="1"
                                {{ old('device_notifications', $preferences->device_notifications) ? 'checked' : '' }}
                            >

                            <span class="slider"></span>

                        </label>

                    </div>

                </div>


                <!-- SAVE BUTTON -->
                <div class="button-container">

                    <button type="submit" class="save-button">
                        💾 Save Preferences
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
