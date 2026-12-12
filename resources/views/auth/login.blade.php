<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Smart Chicken Feeder</title>

    <style>
        :root {
            --navy-950: #172B4D;
            --navy-900: #203B63;
            --navy-800: #2D527F;
            --gold: #B87522;
            --gold-light: #F8EBD8;
            --page: #F3F5F8;
            --surface: #FFFFFF;
            --text: #202B3A;
            --muted: #718096;
            --border: #DFE5ED;
            --shadow: 0 15px 45px rgba(23, 43, 77, .12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background: var(--page);
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
        }

        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .left-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px 40px;
            color: #FFFFFF;
            background: linear-gradient(135deg, #203B63 0%, #172B4D 72%, #263B5C 100%);
            border-top: 4px solid #D99436;
        }

        .left-panel::before,
        .left-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .left-panel::before { width: 350px; height: 350px; top: 25%; left: -150px; }
        .left-panel::after { width: 260px; height: 260px; bottom: -100px; right: -100px; }

        .left-content, .developer-section, .left-brand { position: relative; z-index: 2; }
        .left-brand { display: flex; align-items: center; gap: 12px; }
        .brand-logo {
            width: 48px; height: 48px; display: grid; place-items: center;
            background: var(--gold-light); color: var(--navy-900);
            border: 1px solid rgba(255,255,255,.25); border-radius: 13px; font-size: 26px;
        }
        .left-brand h2 { font-size: 20px; margin-bottom: 4px; letter-spacing: -.4px; }
        .left-brand p { font-size: 11px; color: #B8C7DA; }
        .left-content { margin: 55px 0; }
        .chicken-illustration {
            display: flex; align-items: center; justify-content: center;
            width: 160px; height: 160px; margin-bottom: 28px;
            background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.18);
            border-radius: 25px; font-size: 85px; transform: rotate(-3deg);
        }
        .left-content h1 { font-size: 30px; line-height: 1.3; margin-bottom: 14px; max-width: 390px; letter-spacing: -.7px; }
        .left-content p { max-width: 370px; color: #CBD6E6; font-size: 13px; line-height: 1.8; }
        .feature-note {
            display: inline-flex; align-items: center; gap: 9px; margin-top: 25px;
            padding: 10px 14px; border-radius: 30px; border: 1px solid rgba(255,255,255,.20);
            background: rgba(255,255,255,.10); font-size: 11px; color: #F4D8AD;
        }

        .developer-section { border-top: 1px solid rgba(255,255,255,.18); padding-top: 20px; }
        .developer-section h3 { font-size: 10px; letter-spacing: 1.8px; margin-bottom: 15px; color: #B8C7DA; }
        .developer-list { display: flex; flex-wrap: wrap; gap: 9px 10px; }
        .developer-list span {
            display: inline-block; padding: 7px 10px; border-radius: 20px;
            background: rgba(255,255,255,.09); border: 1px solid rgba(255,255,255,.14);
            color: #E8EEF7; font-size: 10px;
        }

        .right-panel { display: flex; align-items: center; justify-content: center; padding: 45px; background: var(--surface); }
        .login-content { width: 100%; max-width: 360px; }
        .form-heading { margin-bottom: 32px; }
        .form-heading .small-label { color: var(--gold); font-size: 10px; font-weight: 800; letter-spacing: 1.5px; margin-bottom: 12px; }
        .form-heading h2 { font-size: 29px; color: var(--navy-950); margin-bottom: 10px; letter-spacing: -.7px; }
        .form-heading p { font-size: 13px; color: var(--muted); line-height: 1.6; }

        .error-box {
            padding: 13px 15px; background: #FCEAE6; border: 1px solid #E8B9AE;
            border-radius: 9px; color: #B83225; font-size: 12px; margin-bottom: 20px;
        }
        .error-box p { margin-top: 5px; }
        .form-group { margin-bottom: 22px; }
        label { display: block; margin-bottom: 9px; font-size: 12px; font-weight: 700; color: var(--text); }
        .input-wrapper { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #8797AB; font-size: 16px; }
        input {
            width: 100%; padding: 14px 15px 14px 43px; border: 1px solid var(--border);
            border-radius: 8px; background: #FFFFFF; color: var(--text); font-size: 13px;
            outline: none; transition: .2s;
        }
        input:focus { border-color: var(--navy-800); box-shadow: 0 0 0 3px rgba(45,82,127,.12); }
        input::placeholder { color: #9AA7B7; }
        .password-input { padding-right: 65px; }
        .toggle-password {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; color: var(--navy-800); font-size: 10px;
            font-weight: 800; cursor: pointer; padding: 5px;
        }
        .toggle-password:hover { color: var(--gold); }
        .login-button {
            width: 100%; padding: 15px; margin-top: 5px; border: 0; border-radius: 8px;
            background: var(--navy-800); color: #FFFFFF; font-size: 12px; font-weight: 800;
            letter-spacing: .2px; cursor: pointer; transition: .2s;
        }
        .login-button:hover { background: var(--navy-950); box-shadow: 0 6px 15px rgba(23,43,77,.18); transform: translateY(-1px); }
        .register-link { text-align: center; margin-top: 25px; font-size: 12px; color: var(--muted); }
        .register-link a { color: var(--gold); font-weight: 800; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }
        .right-footer { margin-top: 35px; padding-top: 18px; border-top: 1px solid var(--border); text-align: center; color: #8794A5; font-size: 10px; line-height: 1.7; }

        @media (max-width: 850px) {
            .login-container { max-width: 520px; grid-template-columns: 1fr; }
            .left-panel { min-height: 420px; padding: 30px; }
            .left-content { margin: 35px 0; }
            .chicken-illustration { width: 105px; height: 105px; font-size: 60px; margin-bottom: 18px; }
            .left-content h1 { font-size: 25px; }
            .right-panel { padding: 40px 30px; }
        }
        @media (max-width: 480px) {
            body { padding: 15px; }
            .left-panel { padding: 25px 22px; }
            .left-content h1 { font-size: 22px; }
            .developer-list span { font-size: 9px; }
            .right-panel { padding: 32px 22px; }
            .form-heading h2 { font-size: 25px; }
        }
    </style>
</head>

<body>

<div class="login-container">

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

        <div class="login-content">

            <!-- FORM HEADING -->
            <div class="form-heading">

                <div class="small-label">
                    SMARTFEEDER ACCOUNT
                </div>

                <h2>Welcome Back!</h2>

                <p>
                    Sign in to your account to access
                    your chicken feeding management dashboard.
                </p>

            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="error-box">

                    <strong>Unable to log in:</strong>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>
            @endif

            <!-- LOGIN FORM -->
            <form action="{{ route('login') }}" method="POST">

                @csrf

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
                            autocomplete="email"
                            required
                        >

                    </div>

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
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            SHOW
                        </button>

                    </div>

                </div>

                <!-- SUBMIT -->
                <button type="submit" class="login-button">
                    SIGN IN TO DASHBOARD →
                </button>

            </form>

            <!-- REGISTER LINK -->
            <div class="register-link">

                Don't have an account?

                <a href="{{ route('register') }}">
                    Create an account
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
    function togglePassword() {

        const password = document.getElementById('password');
        const button = document.querySelector('.toggle-password');

        if (password.type === 'password') {

            password.type = 'text';
            button.textContent = 'HIDE';

        } else {

            password.type = 'password';
            button.textContent = 'SHOW';

        }

    }
</script>

</body>
</html>
