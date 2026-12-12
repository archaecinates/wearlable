<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - WearLable</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/history.css') }}">
</head>
<body>

@php
    // Supaya halaman tidak error kalau route belum mengirim $orders
    $orders = $orders ?? collect();

    // Label dan kelas untuk tiap status pesanan
    $statusLabels = [
        'pending'    => 'Menunggu pembayaran',
        'diproses'   => 'Diproses',
        'dikirim'    => 'Dikirim',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<header>
    <nav class="navbar">
        <div class="nav-logo">
            <a href="/dashboard">
                <img src="{{ asset('img/logo.png') }}" alt="WearLable">
            </a>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>

        <ul class="nav-menu" id="navMenu">
            <li><a href="/dashboard">Home</a></li>
            <li><a href="/cart">Cart</a></li>
            <li><a href="/history">History</a></li>
        </ul>

        <div class="nav-login">
            @auth
                <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ url('/login') }}">Login</a>
            @endauth
        </div>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <h1>Riwayat pesanan</h1>
        <p>Semua pesanan yang pernah kamu buat di WearLable.</p>
    </div>

    <section class="order-list">

        @forelse ($orders as $order)

            @php
                $status = strtolower($order->status ?? 'pending');
                $statusLabel = $statusLabels[$status] ?? ucfirst($status);
            @endphp

            <article class="order-card">

                <div class="order-head">
                    <div>
                        <h2>Pesanan #{{ $order->id }}</h2>
                        <p>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</p>
                    </div>

                    <span class="status status-{{ $status }}">{{ $statusLabel }}</span>
                </div>

                <div class="order-items">
                    @foreach ($order->items as $item)

                        @php
                            $imageUrl = $item->image
                                ? (\Illuminate\Support\Str::startsWith($item->image, ['http://', 'https://'])
                                    ? $item->image
                                    : asset('storage/' . $item->image))
                                : '';
                        @endphp

                        <div class="order-item">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $item->nama }}">
                            @else
                                <div class="no-image">Tidak ada gambar</div>
                            @endif

                            <div class="item-info">
                                <h3>{{ $item->nama }}</h3>
                                <p>{{ $item->quantity }} × Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                            </div>

                            <strong class="item-subtotal">
                                Rp{{ number_format($item->harga * $item->quantity, 0, ',', '.') }}
                            </strong>
                        </div>

                    @endforeach
                </div>

                <div class="order-foot">
                    <span>Total pesanan</span>
                    <strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>

            </article>

        @empty

            <div class="empty-history">
                <h2>Belum ada pesanan</h2>
                <p>Pesanan yang kamu buat akan muncul di sini.</p>
                <a href="/dashboard" class="shop-button">Mulai belanja</a>
            </div>

        @endforelse

    </section>

</main>

<footer>
    <h2>WEARLABLE</h2>
    <p>Modern essentials for everyday living.</p>
    <p class="copyright">© 2026 WEARLABLE. ALL RIGHTS RESERVED.</p>
</footer>

<script>
    // MENU MOBILE
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    menuToggle.addEventListener('click', function () {
        navMenu.classList.toggle('active');
    });
</script>

</body>
</html>