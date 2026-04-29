@extends('layouts.retro')

@section('content')
    <style>
        .games-container {
            background-color: white;
            padding: 30px;
            min-height: 300px;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: flex-start;
        }

        .game-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100px;
            text-align: center;
            cursor: pointer;
        }

        .game-item:hover {
            opacity: 0.7;
        }

        .game-icon-img {
            font-size: 40px;
            margin-bottom: 10px;
            color: #000;
        }

        .game-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #333;
        }
    </style>

    <div class="window">
        <div class="title-bar">
            <span>Juegos</span>
        </div>

        <div class="games-container">
            @foreach ($juegos as $juego)
                <div class="game-item">
                    <div class="game-icon-img">
                        @if ($loop->index == 0)
                            🚗
                        @elseif($loop->index == 1)
                            🏰
                        @elseif($loop->index == 2)
                            🃏
                        @else
                            🎮
                        @endif
                    </div>
                    <span class="game-title">{{ $juego->titulo }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection
