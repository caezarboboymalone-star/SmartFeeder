
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Smart Chicken Feeder</title>

    <style>
        :root {
            --primary: #8F411C;
            --secondary: #A35935;
            --accent: #B07559;
            --soft: #C1937C;
            --beige: #D7B9AA;
            --background: #F8F3EF;
            --white: #FFFFFF;
            --text: #38271F;
            --muted: #80695C;
            --border: #E6D5CA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at top left, #EADBD2, transparent 40%),
                var(--background);
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
        }

        /* MAIN CONTAINER */

        .register-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 1050px;
            min-height: 700px;
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(90, 55, 35, 0.16);
            border: 1px solid var(--border);
        }

        /* LEFT PANEL */

        .left-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px 40px;
            color: var(--white);
            background:
                radial-gradient(circle at 15% 20%,
                    rgba(255,255,255,.13) 0 50px,
                    transparent 52px),
                radial-gradient(circle at 85% 75%,
                    rgba(255,255,255,.10) 0 75px,
                    transparent 77px),
                linear-gradient(
                    145deg,
                    var(--primary),
                    var(--secondary),
                    #704214
                );
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            top: 25%;
            left: -150px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
        }

        .left-content,
        .developer-section,
        .left-brand {
            position: relative;
            z-index: 2;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 13px;
            font-size: 26px;
        }

        .left-brand h2 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .left-brand p {
            font-size: 11px;
            color: #F0D9CC;
        }

        .left-content {
            margin: 55px 0;
        }

        .chicken-illustration {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 160px;
            height: 160px;
            margin-bottom: 28px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 35px;
            font-size: 85px;
            transform: rotate(-5deg);
        }

        .left-content h1 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 14px;
            max-width: 390px;
        }

        .left-content p {
            max-width: 370px;
            color: #F4DED2;
            font-size: 14px;
            line-height: 1.8;
        }

        .feature-note {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 25px;
            padding: 10px 14px;
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,.22);
            background: rgba(255,255,255,.10);
            font-size: 11px;
            color: #FFFFFF;
        }

        /* DEVELOPERS */

        .developer-section {
            border-top: 1px solid rgba(255,255,255,.25);
            padding-top: 20px;
        }

        .developer-section h3 {
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 15px;
            color: #F3DACC;
        }

        .developer-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px 12px;
        }

        .developer-list span {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.17);
            color: white;
            font-size: 10px;
        }

        /* RIGHT PANEL */

        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
            background: var(--white);
        }

        .register-content {
            width: 100%;
            max-width: 360px;
        }

        .form-heading {
            margin-bottom: 27px;
        }

        .form-heading .small-label {
            color: var(--accent);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-size: 29px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-heading p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ERROR MESSAGES */

        .error-box {
            padding: 13px 15px;
            background: #FFF0ED;
            border: 1px solid #E8B6A9;
            border-radius: 8px;
            color: #A33A2B;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .error-box ul {
            padding-left: 18px;
            margin-top: 7px;
        }

        .error-box li {
            margin: 5px 0;
        }

        .field-error {
            color: #B33A2B;
            font-size: 11px;
            margin-top: 6px;
        }

        /* FORM FIELDS */

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--soft);
            font-size: 16px;
        }

        input {
            width: 100%;
            padding: 13px 15px 13px 43px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #FFFEFD;
            color: var(--text);
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(176,117,89,.13);
        }

        input::placeholder {
            color: #B3A49B;
        }

        .password-input {
            padding-right: 65px;
        }

        /* PASSWORD VISIBILITY */

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--secondary);
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
            padding: 5px;
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        /* REGISTER BUTTON */

        .register-button {
            width: 100%;
            padding: 15px;
            margin-top: 5px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(
                110deg,
                var(--primary),
                var(--secondary)
            );
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .register-button:hover {
            background: var(--primary);
            box-shadow: 0 6px 15px rgba(143,65,28,.20);
            transform: translateY(-2px);
        }

        /* LOGIN LINK */

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--primary);
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* FOOTER */

        .right-footer {
            margin-top: 30px;
            padding-top: 17px;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .register-container {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 420px;
                padding: 30px;
            }

            .left-content {
                margin: 35px 0;
            }

            .chicken-illustration {
                width: 105px;
                height: 105px;
                font-size: 60px;
                margin-bottom: 18px;
            }

            .left-content h1 {
                font-size: 25px;
            }

            .right-panel {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .left-panel {
                padding: 25px 22px;
            }

            .left-content h1 {
                font-size: 22px;
            }

            .developer-list span {
                font-size: 9px;
            }

            .right-panel {
                padding: 32px 22px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <!-- LEFT PANEL -->
    <section class="left-panel">

        <!-- BRAND -->
        <div class="left-brand">

            <div class="brand-logo">🐔</div>

            <div>
                <h2>SmartFeeder</h2>
                <p>Chicken Feeding Management</p>
            </div>

        </div>

        <!-- INTRODUCTION -->
        <div class="left-content">

            <div class="chicken-illustration">
                🐓
            </div>

            <h1>Smart Feeding.<br>Better Management.</h1>

            <p>
                An intelligent IoT-based chicken feeding
                and monitoring management system designed
                to make broiler feeding more convenient,
                organized, and efficient.
            </p>

            <div class="feature-note">
                <span>⚙</span>
                IoT Monitoring & AI Feed Prediction
            </div>

        </div>

        <!-- DEVELOPERS -->
        <div class="developer-section">

            <h3>DEVELOPED BY</h3>

            <div class="developer-list">

                <span>Jimlie Alcasid</span>
                <span>Juliane Cabato</span>
                <span>Marlie Ordaniza</span>
                <span>Caezar Malone</span>
                <span>Ridgher Hasan</span>
                <span>Jorge Teves</span>

            </div>

        </div>

    </section>


    <!-- RIGHT PANEL -->
    <section class="right-panel">

        <div class="register-content">

            <!-- FORM HEADING -->
            <div class="form-heading">

                <div class="small-label">
                    SMARTFEEDER ACCOUNT
                </div>

                <h2>Create Account</h2>

                <p>
                    Register your administrator account
                    to access the SmartFeeder system.
                </p>

            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="error-box">

                    <strong>Please check the following:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- REGISTRATION FORM -->
            <form action="{{ route('register') }}" method="POST">

                @csrf

                <!-- FULL NAME -->
                <div class="form-group">

                    <label for="name">Full Name</label>

                    <div class="input-wrapper">

                        <span class="input-icon">👤</span>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                    </div>

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email">Email Address</label>

                    <div class="input-wrapper">

                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            maxlength="45"
                            autocomplete="email"
                            required
                        >

                    </div>

                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-wrapper">

                        <span class="input-icon">🔒</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="Create a password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                        >
                            SHOW
                        </button>

                    </div>

                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">

                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">🔒</span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="password-input"
                            placeholder="Confirm your password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)"
                        >
                            SHOW
                        </button>

                    </div>

                </div>

                <!-- SUBMIT -->
                <button type="submit" class="register-button">
                    CREATE ACCOUNT →
                </button>

            </form>

            <!-- LOGIN LINK -->
            <div class="login-link">

                Already have an account?

                <a href="{{ route('login') }}">
                    Sign in here
                </a>

            </div>

            <!-- FOOTER -->
            <div class="right-footer">

                Smart IoT-Based Chicken Feeding and
                Monitoring Management System

                <br>

                © {{ date('Y') }} SmartFeeder. All rights reserved.

            </div>

        </div>

    </section>

</div>


<!-- PASSWORD VISIBILITY -->
<script>
    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === 'password') {

            input.type = 'text';
            button.textContent = 'HIDE';

        } else {

            input.type = 'password';
            button.textContent = 'SHOW';

        }

    }
</script>

</body>
</html>
