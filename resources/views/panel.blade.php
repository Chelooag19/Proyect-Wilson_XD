@extends('layouts.retro')

@section('content')
    <style>
        .panel-content {
            padding: 20px;
            background-color: white;
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        .panel-section {
            margin-bottom: 30px;
        }

        .panel-section h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
        }

        .options-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .img-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: transform 0.2s;
            position: relative;
        }

        .img-btn:hover {
            transform: scale(1.05);
        }

        .img-btn img {
            width: 150px;
            height: 90px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .avatar-img {
            width: 80px !important;
            height: 80px !important;
            object-fit: contain !important;
        }

        .badge-actual {
            background-color: #cc0000;
            color: white;
            text-align: center;
            font-weight: bold;
            padding: 5px 0;
            width: 100%;
            margin-top: -5px;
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
            transition: width 0.3s;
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
            <span>Panel de control</span>
            <a href="{{ route('os.inicio') }}" class="close-btn">X</a>
        </div>

        <div class="panel-content">

            <div class="panel-section">
                <h3>Fondo de escritorio</h3>
                <div class="options-grid">
                    @foreach (['bliss.jpg', 'vista.jpg', 'linux.jpg'] as $fondo)
                        <form action="{{ route('panel.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="wallpaper" value="{{ $fondo }}">
                            <button type="submit" class="img-btn">
                                <img src="{{ asset('img/' . $fondo) }}" alt="Fondo">
                                @if ($user->wallpaper == $fondo)
                                    <div class="badge-actual">Actual</div>
                                @endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <div class="panel-section">
                <h3>Avatar</h3>
                <div class="options-grid">
                    @foreach (['msn.png', 'pato.png'] as $avatar)
                        <form action="{{ route('panel.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="avatar" value="{{ $avatar }}">
                            <button type="submit" class="img-btn">
                                <img src="{{ asset('img/' . $avatar) }}" class="avatar-img" alt="Avatar">
                                @if ($user->avatar == $avatar)
                                    <div class="badge-actual">Actual</div>
                                @endif
                            </button>
                        </form>
                    @endforeach
                </div>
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
