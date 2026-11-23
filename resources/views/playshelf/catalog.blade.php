<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - PlayShelf</title>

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

        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .catalog-header p {
            color: #AAB5CE;
            margin-top: 6px;
            font-size: 15px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .search-input,
        .category-select {
            background: #26345C;
            border: none;
            padding: 11px 16px;
            border-radius: 20px;
            color: #FFFFFF;
            outline: none;
            font-size: 14px;
        }

        .btn-filter {
            background: #FFB547;
            color: #10182C;
            border: none;
            padding: 11px 18px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-reset {
            background: #26345C;
            color: #EEF2FA;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 20px;
            font-size: 14px;
        }

        .categories {
            display: flex;
            gap: 10px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .category {
            background: #26345C;
            padding: 9px 18px;
            border-radius: 25px;
            color: #FFFFFF;
            text-decoration: none;
            font-size: 14px;
        }

        .category.active,
        .category:hover {
            background: #4C8DFF;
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
            height: 220px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            color: #FFFFFF;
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

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #AAB5CE;
            margin-top: 12px;
        }

        .rating {
            color: #FFB547;
            font-weight: bold;
        }

        .game-card h3 {
            margin: 8px 0;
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

        .btn-wish {
            background: #26345C;
            color: #EEF2FA;
            border: none;
            padding: 6px 10px;
            border-radius: 16px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-wish.saved {
            background: #FFB547;
            color: #10182C;
            font-weight: bold;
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
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('catalog') }}" class="active">Katalog</a>
            <a href="{{ route('wishlist') }}">Wishlist ({{ count($wishlistIds ?? []) }})</a>
        </div>
    </nav>

    <main class="container">
        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <div class="catalog-header">
            <div>
                <h1>Katalog Game PlayStation</h1>
                <p>Daftar game PS5 dan PS4 berdasarkan kategori dan judul.</p>
            </div>

            <form action="{{ route('catalog') }}" method="GET" class="filter-form">
                <input
                    type="text"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari judul atau PS5/PS4..."
                    class="search-input"
                >
                <select name="category" onchange="this.form.submit()" class="category-select">
                    <option value="all" {{ ($category ?? 'all') === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Aksi" {{ ($category ?? '') === 'Aksi' ? 'selected' : '' }}>Aksi</option>
                    <option value="Petualangan" {{ ($category ?? '') === 'Petualangan' ? 'selected' : '' }}>Petualangan</option>
                    <option value="Balap" {{ ($category ?? '') === 'Balap' ? 'selected' : '' }}>Balap</option>
                    <option value="Olahraga" {{ ($category ?? '') === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>
                <button type="submit" class="btn-filter">Filter</button>
                @if(($search ?? '') !== '' || ($category ?? 'all') !== 'all')
                    <a href="{{ route('catalog') }}" class="btn-reset">Reset</a>
                @endif
            </form>
        </div>

        @php
            $categories = ['Aksi', 'Petualangan', 'Balap', 'Olahraga'];
            $currentCategory = $category ?? 'all';
        @endphp

        <div class="categories">
            <a href="{{ route('catalog', ['q' => $search ?? '']) }}" class="category {{ strtolower($currentCategory) === 'all' ? 'active' : '' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat, 'q' => $search ?? '']) }}" class="category {{ strtolower($currentCategory) === strtolower($cat) ? 'active' : '' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        @if(count($items) > 0)
            <div class="game-grid">
                @foreach($items as $item)
                    @php
                        $isSaved = in_array($item->id, $wishlistIds ?? []);
                        $hasImg = $item->cover_image && file_exists(public_path('images/' . $item->cover_image));
                    @endphp
                    <div class="game-card">
                        <div>
                            <div class="game-cover {{ $hasImg ? '' : ($item->cover_class ?? 'cover-1') }}">
                                @if($hasImg)
                                    <img src="{{ asset('images/' . $item->cover_image) }}" alt="{{ $item->title }}">
                                @else
                                    {{ $item->category }}
                                @endif
                            </div>

                            <div class="meta-row">
                                <span>{{ $item->category }} • {{ $item->year }}</span>
                                <span class="rating">★ {{ $item->rating }}</span>
                            </div>

                            <h3>{{ $item->title }}</h3>
                            <p class="game-desc">{{ $item->desc }}</p>
                        </div>

                        <div class="card-footer">
                            <span class="platform">{{ $item->platform }}</span>
                            <div class="actions">
                                <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-wish {{ $isSaved ? 'saved' : '' }}">
                                        {{ $isSaved ? '★' : '+ Wish' }}
                                    </button>
                                </form>
                                <a href="{{ route('catalog.show', $item->slug) }}" class="detail-link">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-box">
                <p>Game yang cocok tidak ditemukan.</p>
                <a href="{{ route('catalog') }}">Tampilkan Semua Game</a>
            </div>
        @endif
    </main>

    <footer>
        PlayShelf - Website Daftar Game PlayStation
    </footer>

</body>
</html>