
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings | Smart Chicken Feeder</title>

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
            min-height: 100vh;
            padding: 35px;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #718075;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #183b2b;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .description {
            color: #718075;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d8e0d8;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #34734c;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            background: #e3f5e8;
            color: #216b38;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .save-btn {
            background: #24633d;
            color: white;
        }

        .save-btn:hover {
            background: #183b2b;
        }

        .back-btn {
            background: #e8eee8;
            color: #25352a;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<x-smartfeeder-sidebar active="settings" />

<div class="container">

    <div class="header">
        <h1>Profile Settings</h1>
        <p>Manage your account information.</p>
    </div>

    <div class="card">

        <h2>Profile Information</h2>

        <p class="description">
            Update the email address associated with your account.
        </p>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('settings.profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', Auth::user()->email) }}"
                    maxlength="45"
                    required
                >

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn save-btn">
                    Save Changes
                </button>

                <a href="{{ route('settings.index') }}" class="btn back-btn">
                    Back to Settings
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
