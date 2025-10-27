<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Her Perfumes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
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
            display: flex;
            flex-direction: column;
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

        #register-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: var(--dark-grey); 
            min-height: 70vh;
        }

        .register-container {
            background-color: var(--white); 
            padding: 40px;
            border: 1px solid var(--dark-grey);
            max-width: 400px;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
        }

        .register-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            border-color: var(--gold);
        }

        .register-container h2 {
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .register-form {
            display: flex;
            flex-direction: column;
        }

        .register-form input {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid var(--dark-grey);
            border-radius: 0;
            font-family: var(--font-primary);
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .register-form input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .register-form button {
            display: inline-block;
            background-color: var(--gold); 
            border: 2px solid var(--gold);
            color: var(--white); 
            padding: 14px 40px; 
            text-transform: uppercase;
            font-weight: 400;
            letter-spacing: 0.15em;
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
            cursor: pointer;
            width: 100%;
        }

        .register-form button:hover {
            background-color: transparent;
            color: var(--gold-hover);
            border-color: var(--gold-hover);
            transform: translateY(-2px);
        }

        .login-link {
            margin-top: 20px;
            font-size: 0.9rem;
            text-align: center;
        }

        .login-link a {
            color: var(--gold);
        }

        .login-link a:hover {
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
                <a href="#"><i class="fas fa-crown"></i> HER.</a>
            </div>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Shop</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                <li class="cart-icon"><a href="#"><i class="fas fa-shopping-cart"></i></a></li>
                <li class="account-icon"><a href="#"><i class="fas fa-user"></i></a></li>
            </ul>
        </nav>
    </header>

    <section id="register-section">
        <div class="register-container">
            <h2>Register</h2>
            <form class="register-form" action="#" method="post">
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit">Register</button>
            </form>
            <div class="login-link">
                <a href="#">Already have an account? Login here</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; Her Perfumes. All Rights Reserved.</p>
            <div class="footer-icons-group">
                <div class="payment-methods">
                    <span>We Accept:</span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <img src="assets/img/Gcash Logo.png" alt="GCash" class="gcash-logo">
                    <i class="fas fa-university bank-transfer-icon"></i>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>