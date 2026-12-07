
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - WearLable</title>
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>
<body>

<header class="header">
    <a href="/dashboard" class="logo">WEARLABLE</a>

    <nav>
        <a href="/dashboard">Home</a>
        <a href="/dashboard">Shop</a>
        <a href="/history">History</a>
        <a href="/cart">Keranjang</a>
    </nav>
</header>

<main class="container">

    <h1>KERANJANG BELANJA</h1>
    <p class="subtitle">Cek kembali produk yang kamu pilih.</p>

    <div class="cart-layout">

        <!-- DAFTAR PRODUK -->
        <section class="cart-items" id="cartItems">
        </section>

        <!-- RINGKASAN PESANAN -->
        <aside class="summary">
            <h2>RINGKASAN PESANAN</h2>

            <div class="summary-row">
                <span>Subtotal</span>
                <span id="subtotal">Rp0</span>
            </div>

            <div class="summary-row">
                <span>Ongkos Kirim</span>
                <span id="shipping">Rp0</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span id="total">Rp0</span>
            </div>

            <a href="/checkout" class="checkout-button">
                LANJUT KE CHECKOUT →
            </a>
        </aside>

    </div>

    <a href="/dashboard" class="continue-button">
        ← Lanjut Belanja
    </a>

</main>

<footer>
    <h2>WEARLABLE</h2>
    <p>Fashion. Simple. Timeless.</p>
    <p class="copyright">© 2026 WEARLABLE. ALL RIGHTS RESERVED.</p>
</footer>

<script>

    // BIAYA PENGIRIMAN
    const shippingCost = 15000;

    // FORMAT HARGA RUPIAH
    function formatRupiah(number) {
        return "Rp" + number.toLocaleString("id-ID");
    }

    // AMBIL DATA KERANJANG
    function getCart() {
        return JSON.parse(localStorage.getItem("wearlableCart")) || [];
    }

    // SIMPAN DATA KERANJANG
    function saveCart(cart) {
        localStorage.setItem("wearlableCart", JSON.stringify(cart));
    }

    // TAMPILKAN PRODUK
    function displayCart() {

        const cart = getCart();
        const cartItems = document.getElementById("cartItems");

        cartItems.innerHTML = "";

        // JIKA KERANJANG KOSONG
        if (cart.length === 0) {

            cartItems.innerHTML = `
                <div class="empty-cart">
                    <h2>Keranjang Kamu Masih Kosong</h2>
                    <p>Yuk, temukan produk favoritmu di WearLable.</p>
                    <a href="/dashboard" class="continue-button">
                        MULAI BELANJA →
                    </a>
                </div>
            `;

            updateTotal();
            return;
        }

        // TAMPILKAN SETIAP PRODUK
        cart.forEach((item, index) => {

            const cartItem = document.createElement("div");

            cartItem.className = "cart-item";

            cartItem.innerHTML = `
                <img src="${item.image}" alt="${item.name}">

                <div class="product-info">
                    <h3>${item.name}</h3>
                    <p>Warna: ${item.color} | Ukuran: ${item.size}</p>
                    <strong>${formatRupiah(item.price)}</strong>
                </div>

                <div class="quantity">
                    <button onclick="changeQty(${index}, -1)">−</button>
                    <span>${item.qty}</span>
                    <button onclick="changeQty(${index}, 1)">+</button>
                </div>

                <strong class="item-total">
                    ${formatRupiah(item.price * item.qty)}
                </strong>

                <button class="delete" onclick="removeItem(${index})">
                    ×
                </button>
            `;

            cartItems.appendChild(cartItem);

        });

        updateTotal();
    }

    // UBAH JUMLAH PRODUK
    function changeQty(index, amount) {

        let cart = getCart();

        cart[index].qty += amount;

        if (cart[index].qty < 1) {
            return;
        }

        saveCart(cart);
        displayCart();
    }

    // HAPUS PRODUK
    function removeItem(index) {

        let cart = getCart();

        cart.splice(index, 1);

        saveCart(cart);
        displayCart();
    }

    // HITUNG TOTAL PESANAN
    function updateTotal() {

        const cart = getCart();

        let subtotal = 0;

        cart.forEach(item => {
            subtotal += item.price * item.qty;
        });

        const shipping = cart.length > 0 ? shippingCost : 0;

        document.getElementById("subtotal").textContent =
            formatRupiah(subtotal);

        document.getElementById("shipping").textContent =
            formatRupiah(shipping);

        document.getElementById("total").textContent =
            formatRupiah(subtotal + shipping);
    }

    // JALANKAN SAAT HALAMAN DIBUKA
    displayCart();

</script>

</body>
</html>
