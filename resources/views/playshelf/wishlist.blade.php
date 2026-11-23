<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - PlayShelf</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0B1224;
            color: #EEF2FA;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: #141E38;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #4C8DFF;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
        }

        .nav-menu a {
            color: #EEF2FA;
            text-decoration: none;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #4C8DFF;
        }

        .container {
            width: 86%;
            margin: auto;
            flex: 1;
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .alert {
            background: #1E335C;
            border-left: 4px solid #FFB547;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header p {
            color: #AAB5CE;
            margin-top: 6px;
            font-size: 15px;
        }

        .game-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .game-card {
            background: #151F3A;
            padding: 14px;
            border-radius: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .game-cover {
            height: 145px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            color: #FFFFFF;
            overflow: hidden;
        }

        .game-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cover-1 {
            background: linear-gradient(135deg, #2868FF, #173B83);
        }

        .cover-2 {
            background: linear-gradient(135deg, #9255F5, #49228D);
        }

        .cover-3 {
            background: linear-gradient(135deg, #FFB547, #C75A26);
        }

        .game-card h3 {
            margin: 12px 0 6px;
            font-size: 18px;
        }

        .game-desc {
            color: #AAB5CE;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px solid #26345C;
        }

        .platform {
            display: inline-block;
            background: #4C8DFF;
            color: #07152E;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-remove {
            background: #3A1D2B;
            color: #FF8FA3;
            border: none;
            padding: 6px 10px;
            border-radius: 16px;
            font-size: 12px;
            cursor: pointer;
        }

        .detail-link {
            color: #FFB547;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .empty-box {
            background: #151F3A;
            padding: 36px;
            border-radius: 14px;
            text-align: center;
        }

        .empty-box a {
            display: inline-block;
            margin-top: 12px;
            color: #4C8DFF;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #AAB5CE;
            border-top: 1px solid #26345C;
        }

        @media (max-width: 700px) {
            .navbar {
                justify-content: center;
            }

            .nav-menu {
                gap: 15px;
                font-size: 14px;
            }

            .container {
                width: 92%;
            }

            .game-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .game-cover {
                height: 110px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">
            Play<span>Shelf</span>
        </div>

        <div class="nav-menu">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('catalog') }}">Katalog</a>
            <a href="{{ route('wishlist') }}" class="active">Wishlist ({{ count($games) }})</a>
        </div>
    </nav>

    <main class="container">
        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <div class="page-header">
            <h1>Wishlist Saya</h1>
            <p>Daftar game PlayStation yang kamu simpan.</p>
        </div>

        @if(count($games) > 0)
            <div class="game-grid">
                @foreach($games as $game)
                    @php
                        $hasImg = $game->cover_image && file_exists(public_path('images/' . $game->cover_image));
                    @endphp
                    <div class="game-card">
                        <div>
                            <div class="game-cover {{ $game->cover_class ?? 'cover-1' }}">
                                @if($hasImg)
                                    <img src="{{ asset('images/' . $game->cover_image) }}" alt="{{ $game->title }}">
                                @else
                                    {{ $game->category }}
                                @endif
                            </div>

                            <h3>{{ $game->title }}</h3>
                            <p class="game-desc">{{ $game->desc }}</p>
                        </div>

                        <div class="card-footer">
                            <span class="platform">{{ $game->platform }}</span>
                            <div class="actions">
                                <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-remove">Hapus</button>
                                </form>
                                <a href="{{ route('catalog.show', $game->slug) }}" class="detail-link">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-box">
                <p>Wishlist kamu masih kosong.</p>
                <a href="{{ route('catalog') }}">Jelajahi Katalog Game</a>
            </div>
        @endif
    </main>

    <footer>
        PlayShelf - Website Daftar Game PlayStation
    </footer>

</body>
</html>