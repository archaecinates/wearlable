<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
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
<!-- ISI = name, email,password -->
<main class = "login-container">
    <div class = "login-card">
        <div class="login-heading">
            <h1>Login</h1>
        </div>
        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class = "form-group">
                <label for="name">Nama</label>
                <input type="name" id="name" name="name" placeholder="Jan Doe" required>
            </div>

            <div class = "form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Jando@gmail.com" required>
            </div>

            <div class = "form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            @if($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <button type="submit" class="btn-login">Login</button> 

    </div>
</main>
</body>
</html>