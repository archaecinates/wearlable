<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WearLable</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>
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
            <h1>Almost yours</h1>
            <p>Lengkapi informasi berikut untuk menyelesaikan pesananmu</p>
        </div>

        <form action="#" method="POST">
            <div class="checkout-layout">
                <div>
                    <section class="card">
                        <div class="card-heading">
                            <div class="number">01</div>
                            <h2>Informasi Pengiriman</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nama Penerima</label>
                                <input type="text" id="name"
                                    name="name" placeholder="Nama lengkap">
                            </div>

                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="tel" id="phone"
                                    name="phone" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Alamat Lengkap</label>
                            <textarea id="address" name="address"
                                placeholder="Nama jalan, nomor rumah, RT/RW"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">Kota</label>
                                <input type="text" id="city"
                                    name="city" placeholder="Kota tujuan">
                            </div>

                            <div class="form-group">
                                <label for="postal">Kode Pos</label>
                                <input type="text" id="postal"
                                    name="postal" placeholder="Kode pos">
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <div class="card-heading">
                            <div class="number">02</div>
                            <h2>Metode Pembayaran</h2>
                        </div>

                        <label class="payment-option">
                            <input type="radio" name="payment" value="transfer">
                            <div class="payment-info">
                                <strong>Transfer Bank</strong>
                                <small>BCA, BRI, BNI, Mandiri</small>
                            </div>
                            <span class="payment-icon"></span>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment" value="qris">
                            <div class="payment-info">
                                <strong>QRIS</strong>
                                <small>Scan menggunakan aplikasi pembayaran</small>
                            </div>
                            <span class="payment-icon"></span>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment" value="cod">
                            <div class="payment-info">
                                <strong>Cash on Delivery</strong>
                                <small>Bayar saat barang diterima</small>
                            </div>
                            <span class="payment-icon"></span>
                        </label>
                    </section>
                </div>

                <aside>
                    <section class="card summary-card">
                        <h2 class="summary-title">Your order.</h2>

                       @forelse ($cartItems as $item)
                            <div class="product-item">
                                <img src="{{ asset('img/' . $item->image) }}" alt="{{ $item->nama }}" class="product-image">

                            <div class="product-details">
                                <h3>{{ $item->nama }}</h3>
                                <p>Qty: {{ $item->quantity }}</p>

                            <div class="product-price">
                                Rp{{ number_format($item->harga * $item->quantity, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <p>Keranjang kamu masih kosong.</p>
                    @endforelse

                       <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp{{ number_format($cartItems->sum('harga'), 0, ',', '.') }}</span>
                        </div>

                       @php
                            $shipping = 10000;
                            $grandTotal = $total + $shipping;
                        @endphp

                          <div class="summary-row">
                            <span>Shipping</span>
                            <span>Rp{{ number_format($shipping, 0, ',', '.') }}</span>
                        </div>

                        <div class="summary-total">
                            <span>Total</span>
                            <span>Rp{{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="btn-checkout">Buat Pesanan</button>
                    </section>
                </aside>

            </div>
        </form>
    </main>
    <footer>
    <h2>WEARLABLE</h2>
    <p>Fashion. Simple. Timeless.</p>
    <p class="copyright">© 2026 WEARLABLE. ALL RIGHTS RESERVED.</p>
</footer>
</body>
</html>