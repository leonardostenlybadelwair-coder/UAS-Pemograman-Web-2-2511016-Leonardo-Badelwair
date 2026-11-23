<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->title }} - PlayShelf</title>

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
            max-width: 820px;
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
            margin-bottom: 18px;
            font-size: 14px;
        }

        .back-link {
            display: inline-block;
            color: #4C8DFF;
            text-decoration: none;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .detail-card {
            background: #151F3A;
            border-radius: 16px;
            overflow: hidden;
            padding: 20px;
        }

        .detail-cover {
            height: 210px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
            color: #FFFFFF;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .detail-cover img {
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

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .platform {
            background: #4C8DFF;
            color: #07152E;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .badge {
            background: #26345C;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .rating {
            color: #FFB547;
            font-weight: bold;
        }

        .title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 28px;
        }

        .btn-wish {
            background: #26345C;
            color: #EEF2FA;
            border: none;
            padding: 9px 16px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-wish.saved {
            background: #FFB547;
            color: #10182C;
            font-weight: bold;
        }

        .short-desc {
            font-size: 16px;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .full-desc {
            color: #AAB5CE;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #AAB5CE;
            border-top: 1px solid #26345C;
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
            <a href="{{ route('wishlist') }}">Wishlist</a>
        </div>
    </nav>

    <main class="container">
        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <a href="{{ route('catalog') }}" class="back-link">← Kembali ke Katalog</a>

        @php
            $hasImg = $item->cover_image && file_exists(public_path('images/' . $item->cover_image));
        @endphp

        <div class="detail-card">
            <div class="detail-cover {{ $item->cover_class ?? 'cover-1' }}">
                @if($hasImg)
                    <img src="{{ asset('images/' . $item->cover_image) }}" alt="{{ $item->title }}">
                @else
                    {{ $item->title }}
                @endif
            </div>

            <div class="badges">
                <span class="platform">{{ $item->platform }}</span>
                <span class="badge">Kategori: {{ $item->category }}</span>
                <span class="badge">Tahun: {{ $item->year }}</span>
                <span class="rating">★ {{ $item->rating }} / 5.0</span>
            </div>

            <div class="title-row">
                <h1>{{ $item->title }}</h1>
                <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-wish {{ ($inWishlist ?? false) ? 'saved' : '' }}">
                        {{ ($inWishlist ?? false) ? '★ Tersimpan di Wishlist' : '+ Tambah ke Wishlist' }}
                    </button>
                </form>
            </div>

            <p class="short-desc">{{ $item->desc }}</p>
            <p class="full-desc">{{ $item->full_desc }}</p>
        </div>
    </main>

    <footer>
        PlayShelf - Website Daftar Game PlayStation
    </footer>

</body>
</html>