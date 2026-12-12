
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WearLable - Home</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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

        <li class="nav-login-mobile">
                @auth
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}">Login</a>
                @endauth
            </li>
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

<section class="hero" id="new">
    <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=2000&q=85">

    <div class="hero-content">
        <p>WEARLABLE / COLLECTION 2026</p>
        <h1>THE ART OF<br>EVERYDAY STYLE</h1>
        <p>Discover pieces made to become part of your story.</p>
        <a href="#collection" class="button">EXPLORE COLLECTION ↗</a>
    </div>
</section>

<section class="about" id="about">
    <p>A NEW POINT OF VIEW</p>
    <h2>Simple pieces.<br>Strong impressions.</h2>
    <p>
        WearLable menghadirkan pilihan pakaian modern
        dengan desain sederhana, nyaman, dan timeless.
    </p>
</section>

<section class="collection" id="collection">
    <div class="section-title">
        <div>
            <p>CURATED FOR YOU</p>
            <h2>THE COLLECTION</h2>
        </div>
        <a href="#products">VIEW ALL ↗</a>
    </div>

    <div class="collection-grid">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=85">
        <img src="https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?auto=format&fit=crop&w=900&q=85">
        <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=85">
    </div>
</section>

<section class="products" id="products">
    <p>LATEST ARRIVALS</p>
    <h2>NEW IN</h2>

    <div class="product-grid">

        @forelse ($products as $product)

            @php
                $imageUrl = $product->image
                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                        ? $product->image
                        : asset('storage/' . $product->image))
                    : '';
            @endphp

            <div class="product">

                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->nama }}">
                @else
                    <div class="no-image">
                        GAMBAR TIDAK TERSEDIA
                    </div>
                @endif

                <h3>{{ $product->nama }}</h3>

                <p>
                    {{ $product->deskripsi }}
                </p>

                <p>
                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                </p>

                <p>
                    Stok: {{ $product->stock }}
                </p>

                @if ($product->stock > 0)
                    <button
                        class="add-cart"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->nama }}"
                        data-description="{{ $product->deskripsi }}"
                        data-price="{{ $product->harga }}"
                        data-image="{{ $imageUrl }}"
                        data-stock="{{ $product->stock }}"
                    >
                        TAMBAH KE KERANJANG
                    </button>
                @else
                    <button class="add-cart" disabled>
                        STOK HABIS
                    </button>
                @endif

            </div>

        @empty

            <p class="empty-product">
                Belum ada produk tersedia.
            </p>

        @endforelse

    </div>
</section>

<section class="banner">
    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=1800&q=85">

    <div>
        <p>WEAR IT YOUR WAY</p>
        <h2>YOUR STYLE.<br>YOUR STORY.</h2>
        <a href="#products">SHOP THE EDIT ↗</a>
    </div>
</section>

<footer>
    <h2>WEARLABLE</h2>
    <p>Fashion. Simple. Timeless.</p>
    <p class="copyright">© 2026 WEARLABLE. ALL RIGHTS RESERVED.</p>
</footer>

<div id="toast" class="toast">
    <div class="toast-icon">✓</div>

    <div class="toast-content">
        <h4>Berhasil ditambahkan!</h4>
        <p id="toastMessage"></p>
    </div>

    <button onclick="closeToast()">×</button>
</div>

<script>

    (function () {
        const toggle = document.getElementById('menuToggle');
        const menu = document.getElementById('navMenu');

        function setOpen(open) {
            menu.classList.toggle('active', open);
            toggle.textContent = open ? '✕' : '☰';
            toggle.setAttribute('aria-expanded', open);
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        }

        toggle.addEventListener('click', function () {
            setOpen(!menu.classList.contains('active'));
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) setOpen(false);
        });
    })();

function getCart() {
    return JSON.parse(localStorage.getItem('wearlableCart')) || [];
}

function saveCart(cart) {
    localStorage.setItem('wearlableCart', JSON.stringify(cart));
}

function addToCart(product) {

    let cart = getCart();

    const existingProduct = cart.find(item =>
        String(item.id) === String(product.id)
    );

    if (existingProduct) {

        if (existingProduct.qty >= product.stock) {
            showToast('Jumlah produk sudah mencapai batas stok.');
            return;
        }

        existingProduct.qty += 1;

    } else {

        cart.push({
            id: product.id,
            name: product.name,
            color: product.description,
            price: product.price,
            image: product.image,
            size: 'M',
            qty: 1
        });

    }

    saveCart(cart);
    updateCartCount();

    showToast(product.name + ' berhasil ditambahkan ke keranjang.');
}

document.querySelectorAll('.add-cart[data-id]').forEach(button => {

    button.addEventListener('click', function() {

        const product = {
            id: this.dataset.id,
            name: this.dataset.name,
            description: this.dataset.description,
            price: Number(this.dataset.price),
            image: this.dataset.image,
            stock: Number(this.dataset.stock)
        };

        addToCart(product);

    });

});

function updateCartCount() {
    const cart = getCart();
    const total = cart.reduce((sum, item) => {
        return sum + Number(item.qty);
    }, 0);
    document.getElementById('cartCount').textContent = total;
}

function showToast(message) {
    const toast = document.getElementById('toast');
    document.getElementById('toastMessage').innerText = message;
    toast.classList.add('show');
    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(function() {
        closeToast();
    }, 3000);
}

function closeToast() {
    document.getElementById('toast').classList.remove('show');
}

const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');

menuToggle.addEventListener('click', function() {
    mainNav.classList.toggle('show');
});

updateCartCount();

</script>
</body>
</html>
