
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Settings | Smart Chicken Feeder</title>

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

        .sidebar {
            width: 255px;
            background: #183b2b;
            color: white;
            padding: 25px 18px;
        }

        .sidebar h2 {
            font-size: 21px;
            margin-bottom: 35px;
        }

        .nav-link {
            display: block;
            color: #e4eee7;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #d9edb5;
            color: #183b2b;
        }

        .main {
            flex: 1;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .topbar p {
            color: #718076;
        }

        .device-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            margin-bottom: 18px;
        }

        .device-card h3 {
            margin-bottom: 18px;
        }

        .device-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 18px;
        }

        .info-box {
            background: #f5f7f2;
            padding: 13px;
            border-radius: 8px;
        }

        .info-box small {
            display: block;
            color: #718076;
            margin-bottom: 5px;
        }

        .status {
            font-weight: bold;
        }

        .online {
            color: #21864b;
        }

        .offline {
            color: #c0392b;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccd5cd;
            border-radius: 7px;
            margin-bottom: 12px;
        }

        button {
            background: #247344;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #183b2b;
        }

        .success {
            background: #e1f3e5;
            color: #216b38;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
            color: #718076;
        }

        @media(max-width: 750px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px;
            }

            .device-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <x-smartfeeder-sidebar active="settings" />

    <main class="main">

        <div class="topbar">
            <h1>Device Settings</h1>
            <p>View your registered IoT devices and update their names.</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($devices->isEmpty())
            <div class="empty">
                No registered IoT devices found in your account.
            </div>
        @else

            @foreach($devices as $device)

                <div class="device-card">

                    <h3>{{ $device->device_name }}</h3>

                    <div class="device-info">

                        <div class="info-box">
                            <small>Device ID</small>
                            <strong>{{ $device->device_id }}</strong>
                        </div>

                        <div class="info-box">
                            <small>Device Code</small>
                            <strong>{{ $device->device_code }}</strong>
                        </div>

                        <div class="info-box">
                            <small>Connection Status</small>
                            <strong class="status {{ $device->connection_status === 'Online' ? 'online' : 'offline' }}">
                                {{ $device->connection_status }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <small>Last Seen</small>
                            <strong>
                                {{ $device->last_seen_at ?? 'Not yet connected' }}
                            </strong>
                        </div>

                    </div>

                    <form action="{{ route('settings.device.update', $device->device_id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <label for="device_name_{{ $device->device_id }}">
                            Device Name
                        </label>

                        <input
                            type="text"
                            id="device_name_{{ $device->device_id }}"
                            name="device_name"
                            value="{{ old('device_name', $device->device_name) }}"
                            maxlength="100"
                            required
                        >

                        @error('device_name')
                            <div class="error">{{ $message }}</div>
                        @enderror

                        <button type="submit">Save Device Name</button>

                    </form>

                </div>

            @endforeach

        @endif

    </main>

</div>

</body>
</html>
