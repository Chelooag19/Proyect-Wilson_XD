@extends('layouts.retro')

@section('content')
    <style>
        .app-content {
            background-color: white;
            padding: 20px;
            height: 400px;
            display: flex;
            flex-direction: column;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        th {
            font-weight: bold;
        }

        .icon-col {
            width: 30px;
            font-size: 18px;
            text-align: center;
        }

        .action-col {
            width: 50px;
            text-align: center;
        }

        .btn-download {
            background: none;
            border: none;
            font-size: 20px;
            color: #66ccff;
            cursor: pointer;
            transition: transform 0.1s;
        }

        .btn-download:hover {
            transform: scale(1.2);
            color: #0099cc;
        }

        .check-icon {
            font-size: 20px;
            color: #28a745;
        }

        .disk-usage-container {
            margin-top: auto;
            align-self: flex-end;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            font-size: 14px;
        }

        .progress-bar-bg {
            width: 200px;
            height: 25px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            position: relative;
        }

        .progress-bar-fill {
            height: 100%;
            background-color: #FF9933;
            display: flex;
            align-items: center;
            justify-content: center;
            color: black;
            font-weight: bold;
        }

        .progress-zero {
            position: absolute;
            width: 100%;
            text-align: center;
            color: #666;
            line-height: 25px;
        }
    </style>

    <div class="window">
        <div class="title-bar">
            <span>Lares downloads</span>
            <a href="{{ route('os.inicio') }}" class="close-btn">X</a>
        </div>

        <div class="app-content">
            <div style="overflow-y: auto; flex-grow: 1;">
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Titulo</th>
                            <th>Artista</th>
                            <th>Fecha de creación</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($canciones as $cancion)
                            <tr>
                                <td class="icon-col">🎵</td>
                                <td>{{ $cancion->titulo }}</td>
                                <td>{{ $cancion->artista }}</td>
                                <td>{{ $cancion->created_at->format('Y-m-d H:i') }}</td>
                                <td class="action-col">
                                    @if (in_array($cancion->id, $misCancionesIds))
                                        <span class="check-icon">✅</span>
                                    @else
                                        <form action="{{ route('lares.descargar', $cancion->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-download" title="Descargar">⏬</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="disk-usage-container">
                Uso de disco
                <div class="progress-bar-bg">
                    @if ($porcentajeDisco > 0)
                        <div class="progress-bar-fill" style="width: {{ $porcentajeDisco }}%;">
                            {{ round($porcentajeDisco) }} %
                        </div>
                    @else
                        <div class="progress-zero">0 %</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
