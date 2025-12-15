<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CARLOS POGI SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }
        header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-img {
            height: 60px;
            transition: transform 0.3s;
        }
        .logo-img:hover {
            transform: scale(1.05);
        }
        .nav-links a {
            margin-left: 2.5rem;
            text-decoration: none;
            color: #555;
            font-weight: 500;
            font-size: 1.1rem;
            transition: color 0.4s, border-bottom 0.4s;
            padding-bottom: 5px;
        }
        .nav-links a:hover {
            color: #000;
            border-bottom: 2px solid #000;
        }
        .cart-icon {
            width: 32px;
            height: 32px;
            transition: transform 0.3s, opacity 0.3s;
        }
        .cart-icon:hover {
            transform: scale(1.2);
            opacity: 0.8;
        }
        main {
            min-height: 70vh;
            padding: 5rem 0;
        }
        .hero-box, .content-box {
            background: #fff;
            border-radius: 12px;
            padding: 3rem;
            margin: 2rem auto;
            max-width: 1000px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            border: 1px solid #eee;
            text-align: center;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 4rem;
        }
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border: 1px solid #eee;
            text-align: center;
            transition: transform 0.4s, box-shadow 0.4s;
        }
        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .product-card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }
        .product-card h3 {
            padding: 1.5rem 1rem 0.5rem;
            font-size: 1.4rem;
        }
        .product-card p {
            padding: 0 1rem 1.5rem;
            font-weight: 500;
            color: #000;
        }
        footer {
            background-color: #111;
            color: #ddd;
            padding: 3rem 0;
            margin-top: 5rem;
            font-size: 0.95rem;
        }
        footer .container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        footer a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        footer a:hover {
            color: #fff;
        }
        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 1rem; }
            .nav-links { margin-top: 1rem; }
            .nav-links a { margin: 0 1.2rem; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <img src="https://i.pinimg.com/736x/25/7d/36/257d3658f5c87f706a1ee9404e7519ef.jpg" alt="CARLOS POGI SHOP Logo" class="logo-img">
                <div class="nav-links">
                    <a href="/">Home</a>
                    <a href="/about">About</a>
                    <a href="/contact">Contact</a>
                    <img src="https://static.vecteezy.com/system/resources/previews/053/716/761/non_2x/minimalist-shopping-cart-icon-on-a-transparent-background-perfect-for-illustrating-ecommerce-retail-or-online-shopping-concepts-png.png" alt="Cart" class="cart-icon">
                </div>
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div>&copy; 2025 CARLOS POGI SHOP. All rights reserved.</div>
            <div>
                <a href="/">Home</a> |
                <a href="/about">About</a> |
                <a href="/contact">Contact</a>
            </div>
        </div>
    </footer>
</body>
</html>