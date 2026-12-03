<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WearLable</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/checkout.css">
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
        <a href="/login">Login</a>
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

                        <div class="product-item">
                            <img
                                src="https://placehold.co/170x200/e9e9e2/333333?text=Product"
                                alt="Basic T-Shirt"
                                class="product-image">

                            <div class="product-details">
                                <h3>Basic T-Shirt</h3>
                                <p>Black / Size M</p>
                                <p>Qty: 1</p>
                                <div class="product-price">Rp120.000</div>
                            </div>
                        </div>

                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp120.000</span>
                        </div>

                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>Rp10.000</span>
                        </div>

                        <div class="summary-total">
                            <span>Total</span>
                            <strong>Rp130.000</strong>
                        </div>

                        <button type="submit" class="btn-checkout">Buat Pesanan</button>
                    </section>
                </aside>

            </div>
        </form>
    </main>
</body>
</html>