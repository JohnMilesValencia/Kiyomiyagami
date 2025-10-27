<?php
// fragrances.php - All Fragrances Page with Category Filter UI/UX (Updated for Women's/Men's Categories)

// Data Structure (Simulated product data, now categorized by Gender)
$products = [
    ['id' => 'goldenhour', 'name' => 'Golden Hour', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Golden Hour - BEST SELLER (1).jpg', 'category' => 'Womens'],
    ['id' => 'cottonhaze', 'name' => 'Cotton Haze', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Cotton Haze - BEST SELLER (2).jpg', 'category' => 'Womens'],
    ['id' => 'morninglight', 'name' => 'Morning Light', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Morning Light - Womens.png', 'category' => 'Womens'],
    ['id' => 'midnightglow', 'name' => 'Midnight Glow', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Midnight Glow - Womens.png', 'category' => 'Womens'],
    ['id' => 'crystalbloom', 'name' => 'Crystal Bloom', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Crystal Bloom - Womens.png', 'category' => 'Womens'],
    ['id' => 'blushpetals', 'name' => 'Blush Petals', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Blush Petals - Womens.png', 'category' => 'Womens'],
    ['id' => 'imperium', 'name' => 'Imperium', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Imperium - Mens.png', 'category' => 'Mens'],
    ['id' => 'velox', 'name' => 'Velox', 'price' => 'PHP 255.00 SRP', 'img' => 'assets/img/Velox - Mens.png', 'category' => 'Mens']
];

// Determine the active filter (for highlighting/filtering)
$filter = isset($_GET['category']) ? $_GET['category'] : 'all';

// Simple filtering logic
$filtered_products = $products;
if ($filter !== 'all') {
    $filtered_products = array_filter($products, function($product) use ($filter) {
        return $product['category'] === $filter;
    });
}

// Fixed categories for the filter sidebar
$categories = ['Womens', 'Mens'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Fragrances | Her Perfumes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="shortcut icon" href="/assets/img/Her Perfume - Logo.jpg" type="image/x-icon">
    
    <style>
        /* Shared Variables & Global Styles (Copied from index.php) */
        :root {
            --light-grey-bg: #F8F8F8;
            --dark-grey: #DDDDDD;
            --black: #1A1A1A;
            --gold: #B8860B;
            --gold-hover: #D4AF37;
            --white: #FFFFFF;
            --font-primary: 'Poppins', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: var(--font-primary); 
            background-color: var(--light-grey-bg); 
            color: var(--black); 
            line-height: 1.6; 
            min-height: 100vh; 
            /* REMOVED: padding-top: 61px; because the header is no longer fixed */
        }
        a { color: var(--black); text-decoration: none; transition: color 0.3s; }
        a:hover { color: var(--gold-hover); }

        .section-padding { padding: 50px 5%; max-width: 1200px; margin: 0 auto; }
        
        /* --- HEADER/NAV STYLES (MATCHES THE PROVIDED SIMPLE HEADER) --- */
        header { 
            background-color: var(--light-grey-bg); 
            padding: 20px 5%; /* Adjusted padding to match the simpler header */
            border-bottom: 1px solid var(--dark-grey); 
            /* REMOVED: FIXED POSITIONING */
            position: relative; /* Set to relative/static for normal flow */
            width: 100%; 
            z-index: 10; 
        }

        nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        
        .logo a {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--black); 
            letter-spacing: 0.2em;
        }
        
        .logo i {
            color: var(--gold);
            margin-right: 5px;
        }

        nav ul { 
            list-style: none; 
            display: flex; 
            /* REMOVED: flex-grow: 1; justify-content: center; */
            align-items: center;
        }
        
        /* UPDATED MARGINS FOR SIMPLE FLOW */
        nav ul li { 
            margin-left: 40px; /* Only margin-left for simple spacing */
            margin-right: 0;
        }
        
        nav ul li:nth-child(3) { /* The 'Contact' link */
            /* Removed large margin-right here */
            margin-right: 0; 
        }

        nav ul li.cart-icon,
        nav ul li.account-icon {
             /* Use margin to separate the icons from the links and each other */
            margin-left: 20px; 
        }
        
        nav ul li a { 
            text-transform: uppercase; 
            font-size: 1rem; /* Slightly larger font size */
            letter-spacing: 0.1em; 
            padding-bottom: 5px; 
            border-bottom: 1px solid transparent; 
            color: var(--black); 
        }

        nav ul li a:hover { 
            color: var(--gold-hover); 
            border-color: var(--gold-hover); 
        }

        /* UPDATED ICON LINK STYLES */
        .cart-icon a,
        .account-icon a { 
            font-size: 1.2rem; /* Slightly smaller icon size */
            padding-bottom: 0; 
            border-bottom: none;
        }
        /* END Header/Nav Styles */

        /* Typography */
        h2 { font-weight: 700; text-transform: uppercase; color: var(--gold); font-size: 2.2rem; text-align: center; letter-spacing: 0.25em; margin-bottom: 40px; }

        /* === FRAGRANCES PAGE LAYOUT === */
        #fragrance-main {
            display: flex;
            gap: 40px;
            padding: 50px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* 1. Filter Sidebar */
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            padding: 20px;
            background-color: var(--white);
            border: 1px solid var(--dark-grey);
            height: fit-content;
        }

        .sidebar h3 {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--black);
            margin-bottom: 20px;
            border-bottom: 2px solid var(--dark-grey);
            padding-bottom: 10px;
        }

        .category-list {
            list-style: none;
        }

        .category-list li a {
            display: block;
            padding: 8px 0;
            font-size: 0.95rem;
            letter-spacing: 0.05em;
            color: var(--black);
            transition: color 0.2s, font-weight 0.2s;
        }
        
        .category-list li a:hover {
            color: var(--gold);
        }

        /* Active Filter Highlight */
        .category-list li a.active {
            color: var(--gold);
            font-weight: 700;
        }

        /* 2. Product Grid Container */
        .product-list-container {
            flex-grow: 1;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }

        /* Product Card Styles (Consistent with index.php) */
        .product-card {
            background-color: var(--white); 
            padding: 30px; 
            border: 1px solid var(--dark-grey);
            display: flex;
            flex-direction: column;
            align-items: center; 
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s; 
        }
        
        .product-card:hover {
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05); 
            border-color: var(--gold); 
        }

        .product-card img {
            width: 90%; 
            max-width: 200px; 
            height: auto;
            max-height: 250px;
            object-fit: contain; 
            margin-bottom: 20px;
        }

        .product-card h3 {
            color: var(--black); 
            font-size: 1.2rem;
            letter-spacing: 0.15em;
            margin-bottom: 8px;
        }

        .price {
            color: var(--gold); 
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .view-details {
            color: var(--black);
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .view-details:hover {
            color: var(--gold-hover);
        }

        /* Footer Styles (Copied from index.php) */
        footer { background-color: var(--black); padding: 50px 5%; text-align: center; margin-top: 50px; color: var(--light-grey-bg); }
        .footer-content { max-width: 1200px; margin: 0 auto; }
        .footer-content p { margin-bottom: 20px; }
        .footer-icons-group { display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 20px; }
        .social-links { display: flex; align-items: center; gap: 15px; order: 2; }
        .payment-methods { display: flex; align-items: center; gap: 15px; order: 1; margin-bottom: 10px; }
        .payment-methods span { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--dark-grey); font-weight: 700; }
        .social-links a, .payment-methods i { color: var(--gold-hover); font-size: 1.7rem; transition: color 0.3s; }
        .gcash-logo { width: auto; height: 30px; vertical-align: middle; margin-top: -3px; }
        .payment-methods .bank-transfer-icon { font-size: 1.5rem; }

        /* Responsive adjustments */
        @media (max-width: 900px) {
            #fragrance-main {
                flex-direction: column;
                gap: 20px;
            }
            .sidebar {
                width: 100%;
                padding: 15px;
            }
            .sidebar h3 {
                text-align: center;
            }
            .category-list {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            .category-list li {
                margin: 5px 10px;
            }
            .category-list li a {
                padding: 5px 10px;
                border-radius: 5px;
            }
            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php">
                <i class="fas fa-flask"></i> HER.
                </a>
            </div>
            <ul>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="fragrances.php">All Fragrances</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="cart-icon"><a href="cart.php" title="Shopping Cart"><i class="fas fa-shopping-bag"></i></a></li> 
                <li class="account-icon"><a href="account.php" title="My Account/Profile"><i class="fas fa-user-circle"></i></a></li> 
            </ul>
        </nav>
    </header>

    <main>
        <section class="section-padding" style="padding-bottom: 0;">
            <h2>Explore Our Fragrances</h2>
        </section>

        <section id="fragrance-main">
            <aside class="sidebar">
                <h3>Shop By</h3>
                <ul class="category-list">
                    <li><a href="fragrances.php?category=all" class="<?= $filter === 'all' ? 'active' : '' ?>">All Products</a></li>
                    
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="fragrances.php?category=<?= urlencode($cat) ?>" class="<?= $filter === $cat ? 'active' : '' ?>">
                                <?= htmlspecialchars($cat) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="product-list-container">
                <div class="product-grid">
                    <?php if (!empty($filtered_products)): ?>
                        <?php foreach ($filtered_products as $product): ?>
                            <div class="product-card">
                                <img src="<?= $product['img'] ?>" alt="<?= $product['name'] ?> Perfume Bottle">
                                <h3><?= $product['name'] ?></h3>
                                <p class="price"><?= $product['price'] ?></p>
                                <a href="product.php?id=<?= $product['id'] ?>" class="view-details">Buy Now &rarr;</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="grid-column: 1 / -1; text-align: center; padding: 50px;">No fragrances found in the selected category.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Her Perfumes. All Rights Reserved.</p>
            
            <div class="footer-icons-group">
                <div class="payment-methods">
                    <span>We Accept:</span>
                    <img src="assets/img/Gcash Logo.png" alt="GCash Logo" class="gcash-logo" title="GCash">
                    <i class="fas fa-university bank-transfer-icon" title="Bank Transfer"></i>
                </div>
                <div class="social-links">
                    <a href="https://www.facebook.com/profile.php?id=61577625359040" target="_blank" title="Follow us on Facebook">
                        <i class="fab fa-facebook-square"></i>
                    </a>
                    <a href="https://www.instagram.com/herperfumeph/?hl=en" target="_blank" title="Follow us on Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>