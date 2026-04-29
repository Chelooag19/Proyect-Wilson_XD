@extends('layouts.retro')

@section('content')
    <style>
        .desktop-icons {
            display: flex;
            gap: 30px;
            padding: 20px;
        }

        .desktop-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 90px;
            text-decoration: none;
            color: white;
            text-shadow: 1px 1px 3px black;
            padding: 10px 5px;
            border-radius: 4px;
            cursor: pointer;
        }

        .desktop-icon:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px dotted rgba(255, 255, 255, 0.6);
        }

        .icon-emoji {
            font-size: 40px;
            margin-bottom: 5px;
        }

        .desktop-icon span {
            font-size: 13px;
            text-align: center;
            font-weight: bold;
        }
    </style>

    <div class="desktop-icons">
        <a href="{{ route('os.lares') }}" class="desktop-icon">
            <div class="icon-emoji">☁️</div>
            <span>Lares downloads</span>
        </a>

        <a href="{{ route('panel.index') }}" class="desktop-icon">
            <div class="icon-emoji">⚙️</div>
            <span>Panel de control</span>
        </a>

        <a href="{{ route('os.musica') }}" class="desktop-icon">
            <div class="icon-emoji">🎵</div>
            <span>Música</span>
        </a>
    </div>
@endsection
