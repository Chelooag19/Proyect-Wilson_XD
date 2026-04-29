<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wilson XD</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Aquí cargamos dinámicamente el fondo de la base de datos del usuario logueado */
            background-image: url('{{ asset('img/' . Auth::user()->wallpaper) }}');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            flex-direction: column;
            /* Para empujar la barra al fondo */
            overflow: hidden;
        }

        .desktop {
            flex-grow: 1;
            position: relative;
            padding: 20px;
        }

        /* --- NUEVA BARRA DE TAREAS INFERIOR --- */
        .taskbar {
            height: 40px;
            background-color: #245EDC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }

        .start-btn {
            background-color: #319A31;
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            font-size: 16px;
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            box-shadow: inset -1px 0px 3px rgba(0, 0, 0, 0.3);
        }

        .start-btn:hover {
            background-color: #288028;
        }

        .logout-form {
            margin-right: 15px;
        }

        .logout-btn {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: normal;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logout-btn:hover {
            text-decoration: underline;
            font-weight: bold;
        }

        /* --- CLASES TRANSVERSALES PARA LAS VENTANAS --- */
        .window {
            background-color: white;
            width: 80%;
            max-width: 800px;
            margin: 40px auto;
            border-radius: 4px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .title-bar {
            background-color: #D3E3FD;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            border-bottom: 1px solid #ccc;
        }

        .close-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            width: 24px;
            height: 24px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .close-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>

<body>

    <div class="desktop">
        @yield('content')
    </div>

    <div class="taskbar">
        <a href="{{ route('os.inicio') }}" class="start-btn">
            <span>🪟 Inicio</span>
        </a>

        <div style="display: flex; align-items: center; gap: 10px; margin-right: 15px;">
            <span style="color: white; font-size: 13px; font-weight: bold;">
                {{ Auth::user()->name }}
            </span>
            <img src="{{ asset('img/' . Auth::user()->avatar) }}"
                style="width: 30px; height: 30px; border-radius: 3px; border: 1px solid white;">

            <form action="{{ route('logout') }}" method="POST" class="logout-form" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Cerrar sesión ➔</button>
            </form>
        </div>
    </div>

</body>

</html>
