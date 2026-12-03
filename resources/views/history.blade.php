<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WearLable</title>
    <link rel="stylesheet" href="css/style.css">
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


</body>
</html>