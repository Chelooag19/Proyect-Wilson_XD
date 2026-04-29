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

        .btn-delete {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #555;
            transition: transform 0.1s;
        }

        .btn-delete:hover {
            transform: scale(1.2);
            color: red;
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
            <span>Música</span>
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
                        @forelse($canciones as $cancion)
                            <tr>
                                <td class="icon-col">🎵</td>
                                <td>{{ $cancion->titulo }}</td>
                                <td>{{ $cancion->artista }}</td>
                                <td>{{ $cancion->created_at->format('Y-m-d H:i') }}</td>
                                <td class="action-col">
                                    <form action="{{ route('musica.eliminar', $cancion->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-delete" title="Eliminar">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                                    No has descargado ninguna canción. <br> ¡Visita Lares Downloads para empezar!
                                </td>
                            </tr>
                        @endforelse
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
