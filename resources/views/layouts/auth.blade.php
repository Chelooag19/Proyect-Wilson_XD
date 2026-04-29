<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wilson XD - @yield('title')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            background-color: #5A7EDC;
            color: white;
        }

        .top-bar {
            height: 15vh;
            background-color: #003399;
        }

        .bottom-bar {
            height: 15vh;
            background-color: #003399;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 50px;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            display: flex;
            width: 80%;
            max-width: 900px;
        }

        .left-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-end;
            padding-right: 40px;
            text-align: right;
            border-right: 1px solid rgba(255, 255, 255, 0.3);

        }

        .right-side {
            flex: 1;
            padding-left: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-win {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            margin-left: auto;
        }

        .logo-win div {
            background-color: white;
        }

        .logo-win div:nth-child(1) {
            border-bottom-right-radius: 20%;
        }

        .logo-win div:nth-child(2) {
            border-bottom-left-radius: 20%;
        }

        .logo-win div:nth-child(3) {
            border-top-right-radius: 20%;
        }

        .logo-win div:nth-child(4) {
            border-top-left-radius: 20%;
        }

        h1 {
            font-size: 48px;
            font-weight: normal;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            color: #E0E0E0;
            max-width: 300px;
            margin-left: auto;
        }

        .auth-box {
            background-color: rgba(0, 0, 0, 0.05);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 300px;
        }

        .auth-box img {
            width: 80px;
            height: 80px;
            border-radius: 5px;
            border: 2px solid white;
            display: block;
            margin: 0 auto 20px auto;
        }

        .input-group {
            margin-bottom: 10px;
        }

        .input-group input {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .btn {
            background-color: #319A31;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 14px;
        }

        .btn:hover {
            background-color: #288028;
        }

        .btn-blue {
            background-color: #0055E5;
        }

        .btn-blue:hover {
            background-color: #0044B8;
        }

        .link-bottom {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }

        .link-bottom:hover {
            text-decoration: underline;
        }

        .error-msg {
            background: #ff4d4d;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="top-bar"></div>

    <div class="main-content">
        <div class="container">
            <div class="left-side">
                <div class="logo-win">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
                <h1>Wilson XD</h1>
                <p>Para comenzar, haz clic en tu nombre de usuario e ingresa tu contraseña.</p>
            </div>
            <div class="right-side">
                @yield('content')
            </div>
        </div>
    </div>

    <div class="bottom-bar">
        @yield('bottom-link')
    </div>
</body>

</html>
