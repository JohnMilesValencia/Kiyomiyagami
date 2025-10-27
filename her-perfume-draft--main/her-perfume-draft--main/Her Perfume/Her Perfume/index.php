<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Her Perfumes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="shortcut icon" href="/assets/img/Her Perfume - Logo.jpg" type="image/x-icon">
    
    <style>
        :root {
            --light-grey-bg: #F8F8F8;
            --dark-grey: #DDDDDD;
            --black: #1A1A1A;
            --gold: #B8860B;
            --gold-hover: #D4AF37;
            --white: #FFFFFF;
            --font-primary: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--light-grey-bg); 
            color: var(--black); 
            line-height: 1.6;
            min-height: 100vh;
        }

        a {
            color: var(--black);
            text-decoration: none;
            transition: color 0.3s;
        }

        a:hover {
            color: var(--gold-hover);
        }

        .section-padding {
            padding: 100px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1, h2 {
            font-weight: 700;
            text-transform: uppercase;
            color: var(--gold); 
            letter-spacing: 0.25em; 
            margin-bottom: 20px;
        }

        h1 {
            font-size: 3.8rem;
        }

        h2 {
            font-size: 2.2rem;
            text-align: center;
            margin-bottom: 60px; 
        }

        .sub-headline {
            font-weight: 300;
            letter-spacing: 0.2em;
            color: var(--black);
            font-size: 1rem;
            margin-bottom: 10px;
        }
        
        header {
            background-color: var(--light-grey-bg); 
            padding: 20px 5%;
            position: relative; 
            width: 100%;
            border-bottom: 1px solid var(--dark-grey);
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
        }

        nav ul li {
            margin-left: 40px;
        }
        

        nav ul li.cart-icon,
        nav ul li.account-icon {
            margin-left: 20px; 
        }

        nav ul li a {
            text-transform: uppercase;
            font-size: 1rem;
            letter-spacing: 0.1em;
            padding-bottom: 5px;
            border-bottom: 1px solid transparent;
            color: var(--black); 
        }

        nav ul li a:hover {
            color: var(--gold-hover); 
            border-color: var(--gold-hover);
        }

        .cart-icon a,
        .account-icon a {
            font-size: 1.2rem;
            padding-bottom: 0; 
            border-bottom: none;
        }

        #hero {
            min-height: 70vh; 
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: var(--dark-grey); 
        }

        .hero-content {
            color: var(--black);
            padding: 40px;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .cta-button {
            display: inline-block;
            background-color: var(--gold); 
            border: 2px solid var(--gold);
            color: var(--white); 
            padding: 14px 40px; 
            text-transform: uppercase;
            font-weight: 400;
            letter-spacing: 0.15em;
            transition: background-color 0.3s, color 0.3s, transform 0.2s; 
        }

        .cta-button:hover {
            background-color: transparent;
            color: var(--gold-hover);
            border-color: var(--gold-hover);
            transform: translateY(-2px);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); 
            gap: 60px;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .product-card {
            background-color: var(--white); 
            padding: 30px; 
            border: 1px solid var(--dark-grey);
            display: flex;
            flex-direction: column;
            align-items: center; 
            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s; 
        }
        
        .product-card:hover {
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05); 
            border-color: var(--gold); 
        }

        .product-card img {
            width: 90%; 
            max-width: 300px; 
            height: auto;
            max-height: 350px;
            object-fit: contain; 
            margin-bottom: 20px;
            display: block; 
            margin-left: auto;
            margin-right: auto;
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

        footer {
            background-color: var(--black); 
            padding: 50px 5%; 
            text-align: center;
            margin-top: auto; 
            color: var(--light-grey-bg); 
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-content p {
            margin-bottom: 20px;
        }

        .footer-icons-group {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px; 
        }

        .social-links {
            display: flex;
            align-items: center;
            gap: 15px;
            order: 2; 
        }

        .payment-methods {
            display: flex;
            align-items: center;
            gap: 15px;
            order: 1;
            margin-bottom: 10px;
        }
        
        .payment-methods span {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--dark-grey);
            font-weight: 700;
        }
        
        .social-links a, .payment-methods i {
            color: var(--gold-hover); 
            font-size: 1.7rem; 
            transition: color 0.3s;
        }

        .gcash-logo {
            width: auto;
            height: 30px; 
            vertical-align: middle;
            margin-top: -3px; 
        }
        
        .payment-methods .bank-transfer-icon {
            font-size: 1.5rem;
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
        <section id="hero" class="section-padding">
            <div class="hero-content">
                <p class="sub-headline">The New Collection</p>
                <h1>Her Perfumes</h1>
                <p>For every version of HER.</p>
                <a href="#new-arrivals" class="cta-button">Discover Our Scents</a>
            </div>
        </section>

        <section id="new-arrivals" class="section-padding">
            <h2>Best Sellers</h2>
            <div class="product-grid">
                <div class="product-card">
                    <img src="assets/img/Golden Hour - BEST SELLER (1).jpg" alt="Golden Hour Perfume Bottle">
                    <h3>Golden Hour</h3>
                    <p class="price">PHP 255.00 SRP</p>
                    <a href="product.php?id=goldenhour" class="view-details">Shop Now &rarr;</a>
                </div>
                <div class="product-card">
                    <img src="assets/img/Cotton Haze - BEST SELLER (2).jpg" alt="Cotton Haze Perfume Bottle">
                    <h3>Cotton Haze</h3>
                    <p class="price">PHP 255.00 SRP</p>
                    <a href="product.php?id=cottonhaze" class="view-details">Shop Now &rarr;</a>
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