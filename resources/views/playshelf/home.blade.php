<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayShelf - Game PlayStation</title>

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

        .search {
            background: #26345C;
            border: none;
            padding: 11px 18px;
            border-radius: 20px;
            color: white;
            outline: none;
        }

        .container {
            width: 86%;
            margin: auto;
        }

        .hero {
            margin-top: 35px;
            padding: 55px 40px;
            border-radius: 18px;
            background: linear-gradient(120deg, #2455D9, #713BE2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .hero h1 {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #FFB547;
            color: #10182C;
            padding: 13px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }

        .hero-image {
            width: 230px;
            height: 220px;
            border-radius: 15px;
            background: #0B1224;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #EEF2FA;
            font-weight: bold;
            overflow: hidden;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .categories {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .category {
            background: #26345C;
            padding: 10px 20px;
            border-radius: 25px;
            color: white;
            text-decoration: none;
        }

        .category.active,
        .category:hover {
            background: #4C8DFF;
        }

        .section-title {
            margin-top: 35px;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .game-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            padding-bottom: 50px;
        }

        .game-card {
            background: #151F3A;
            padding: 12px;
            border-radius: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .game-cover {
            height: 220px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 17px;
            font-weight: bold;
            color: white;
            overflow: hidden;
            background: #0B1224;
        }

        .game-cover img {
            width: 100%;
            height: 100%;
            object-fit: contain;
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
            margin: 13px 0 8px;
        }

        .game-card h3 a {
            color: #EEF2FA;
            text-decoration: none;
        }

        .game-card h3 a:hover {
            color: #4C8DFF;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }

        .platform {
            display: inline-block;
            background: #4C8DFF;
            color: #07152E;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-wish {
            background: #26345C;
            color: #EEF2FA;
            border: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-wish.saved {
            background: #FFB547;
            color: #10182C;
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

            .hero {
                padding: 30px 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero h1 {
                font-size: 27px;
            }

            .hero-image {
                width: 100%;
                height: 180px;
            }

            .game-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .game-cover {
                height: 170px;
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
            <a href="{{ route('home') }}" class="active">Beranda</a>
            <a href="{{ route('catalog') }}">Katalog</a>
            <a href="{{ route('wishlist') }}">Wishlist ({{ count($wishlistIds ?? []) }})</a>
        </div>

        <form action="{{ route('catalog') }}" method="GET">
            <input
                type="text"
                name="q"
                class="search"
                placeholder="Cari game..."
            >
        </form>
    </nav>

    <main class="container">

        <section class="hero">
            <div>
                <h1>Game Unggulan Bulan Ini</h1>
                <p>Jelajahi ratusan game PS5 dan PS4</p>
                <a href="{{ route('catalog') }}" class="btn">Lihat Katalog</a>
            </div>

            <div class="hero-image">
                @if(file_exists(public_path('images/uncharted-4.jpg')))
                    <img src="{{ asset('images/uncharted-4.jpg') }}" alt="Uncharted 4">
                @elseif(file_exists(public_path('images/hero-ps.jpg')))
                    <img src="{{ asset('images/hero-ps.jpg') }}" alt="Game Unggulan">
                @else
                    PlayStation
                @endif
            </div>
        </section>

        <div class="categories">
            <a href="{{ route('catalog') }}" class="category active">Semua</a>
            <a href="{{ route('catalog', ['category' => 'Aksi']) }}" class="category">Aksi</a>
            <a href="{{ route('catalog', ['category' => 'Petualangan']) }}" class="category">Petualangan</a>
            <a href="{{ route('catalog', ['category' => 'Balap']) }}" class="category">Balap</a>
            <a href="{{ route('catalog', ['category' => 'Olahraga']) }}" class="category">Olahraga</a>
        </div>

        <h2 class="section-title">Rilis Terbaru</h2>

        <div class="game-grid">
            @foreach(($latestGames ?? []) as $game)
                @php
                    $isSaved = in_array($game->id, $wishlistIds ?? []);
                    $hasImg = $game->cover_image && file_exists(public_path('images/' . $game->cover_image));
                @endphp
                <div class="game-card">
                    <div>
                        <div class="game-cover {{ $hasImg ? '' : ($game->cover_class ?? 'cover-1') }}">
                            @if($hasImg)
                                <img src="{{ asset('images/' . $game->cover_image) }}" alt="{{ $game->title }}">
                            @else
                                {{ $game->category }}
                            @endif
                        </div>

                        <h3>
                            <a href="{{ route('catalog.show', $game->slug) }}">{{ $game->title }}</a>
                        </h3>
                    </div>

                    <div class="card-bottom">
                        <span class="platform">{{ $game->platform }}</span>
                        <form action="{{ route('wishlist.toggle', $game->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-wish {{ $isSaved ? 'saved' : '' }}">
                                {{ $isSaved ? '★ Tersimpan' : '+ Wishlist' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

    </main>

    <footer>
        PlayShelf - Website Daftar Game PlayStation
    </footer>

</body>
</html>