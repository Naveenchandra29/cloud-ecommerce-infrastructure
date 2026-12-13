<?php
require_once '/etc/shopsphere-db.php';

$result = $conn->query("SELECT * FROM products ORDER BY product_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopSphere | Online Shopping</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f6fa; color: #222; }
        header {
            background: #172554; color: white; padding: 22px 7%;
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { font-size: 28px; }
        header span { color: #38bdf8; }
        nav a { color: white; text-decoration: none; margin-left: 22px; }
        .hero {
            padding: 65px 8%; text-align: center;
            background: linear-gradient(120deg, #1e3a8a, #0284c7);
            color: white;
        }
        .hero h2 { font-size: 38px; margin-bottom: 15px; }
        .hero p { font-size: 17px; }
        .products { padding: 45px 7%; }
        .products h2 { text-align: center; margin-bottom: 30px; }
        .grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }
        .card {
            background: white; padding: 25px; border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
        }
        .card .icon { font-size: 42px; margin-bottom: 15px; }
        .card h3 { margin-bottom: 10px; }
        .category { color: #64748b; margin-bottom: 12px; }
        .price { color: #0284c7; font-size: 22px; font-weight: bold; }
        .stock { margin-top: 10px; color: #15803d; }
        footer {
            background: #172554; color: white; text-align: center;
            padding: 22px; margin-top: 35px;
        }
        @media(max-width:600px) {
            header { flex-direction: column; gap: 12px; }
            .hero h2 { font-size: 28px; }
        }
    </style>
</head>
<body>
<header>
    <h1>Shop<span>Sphere</span></h1>
    <nav>
        <a href="#">Home</a>
        <a href="#products">Products</a>
        <a href="#footer">Contact</a>
    </nav>
</header>

<section class="hero">
    <h2>Discover Your Next Favourite</h2>
    <p>Explore quality products at amazing prices.</p>
</section>

<section class="products" id="products">
    <h2>Featured Products</h2>
    <div class="grid">
        <?php while ($product = $result->fetch_assoc()): ?>
        <div class="card">
            <div class="icon">🛍️</div>
            <h3><?= htmlspecialchars($product['product_name']) ?></h3>
            <p class="category"><?= htmlspecialchars($product['category']) ?></p>
            <p class="price">₹<?= number_format($product['price'], 2) ?></p>
            <p class="stock">Available stock: <?= (int)$product['stock'] ?></p>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<footer id="footer">
    <p>© 2026 ShopSphere | Powered by AWS Cloud Infrastructure</p>
</footer>
</body>
</html>
