<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SmartFeeder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5eee9;
            padding: 25px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.12);
        }

        .brand-panel {
            width: 50%;
            background: linear-gradient(145deg, #873f20, #ad6138);
            color: white;
            padding: 45px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-name {
            display: flex