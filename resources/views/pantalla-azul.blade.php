<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error de Sistema</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #245EDC;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 15%;
        }

        .sad-face {
            font-size: 140px;
            margin-bottom: 20px;
            line-height: 1;
        }

        h1 {
            font-size: 45px;
            margin-bottom: 30px;
            font-weight: normal;
        }

        p {
            font-size: 22px;
            line-height: 1.5;
            margin-bottom: 60px;
            max-width: 900px;
        }

        .btn-return {
            background-color: white;
            color: #245EDC;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            align-self: flex-end;
        }

        .btn-return:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>

    <div class="sad-face">:(</div>

    <h1>Disco sin espacio</h1>

    <p>Tu almacenamiento en disco solo soporta 3 canciones, si quieres descargar nuevas canciones deberás eliminar
        algunas de las anteriores.</p>

    <a href="{{ route('os.inicio') }}" class="btn-return">Volver al inicio</a>

</body>

</html>
