<?php
include_once 'includes/config.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="index.php" class="logo">
                <span>Purely Goods</span>
            </a>
            <button class="mobile-menu-btn">☰</button>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="account.php">My Account</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                    <li><a href="cart.php">Cart</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>About Us</h1>
        </div>
    </section>

    <section class="about-content">
        <div class="container">
            <div class="about-section">
                <h2>Our Story</h2>
                <p>Purely Goods was founded in 2023 by two best friends, Sara and Layla, with a passion for bringing high-quality, carefully curated products to customers in Saudi Arabia. What started as a small dream in a Jeddah apartment has blossomed into a boutique online shopping experience that feels personal and authentic.</p>
                
                <p>Our journey began when we noticed a gap in the market for thoughtfully selected products that combine quality, style, and affordability. As two young Saudi women with a shared vision, we decided to create the shopping experience we always wanted but couldn't find.</p>
            </div>
            
            <div class="about-section">
                <h2>Our Mission</h2>
                <p>At Purely Goods, our mission is to provide a personal, warm shopping experience with products we genuinely love and believe in. We personally test every item before adding it to our collection, ensuring that each product meets our high standards.</p>
                
                <p>We strive to:</p>
                <ul>
                    <li>Handpick every product with care and attention to detail</li>
                    <li>Create a shopping experience that feels like buying from a friend</li>
                    <li>Support local artisans and businesses whenever possible</li>
                    <li>Make quality products accessible to everyone</li>
                    <li>Build a community of customers who share our values</li>
                </ul>
            </div>
            
            <div class="about-section">
                <h2>Meet the Founders</h2>
                <p>Sara and Layla met during university and quickly bonded over their shared love for design, quality craftsmanship, and entrepreneurship. Sara's background in business and Layla's eye for design complement each other perfectly, creating the foundation for Purely Goods.</p>
                
                <p>We're not a big corporation with hundreds of employees – we're two friends who personally handle everything from product selection to customer service. When you contact us, you're talking directly to the founders who care deeply about your satisfaction.</p>
            </div>
            
            <div class="about-section">
                <h2>Our Commitment to Quality</h2>
                <p>Quality is the cornerstone of Purely Goods. We don't just sell products; we curate a collection of items we would want in our own homes. Before any product makes it to our website, it goes through a thorough evaluation process where we personally test it for quality, functionality, and value.</p>
                
                <p>We stand behind everything we sell with our personal guarantee. If you're not completely satisfied with your purchase, we'll make it right – that's our promise to you as fellow shoppers who understand the importance of trust.</p>
            </div>
            
            <div class="about-section">
                <h2>A Personal Touch</h2>
                <p>Shopping at Purely Goods is different from other online stores. We add handwritten thank-you notes to every package, respond personally to customer inquiries, and are constantly seeking feedback to improve. This personal approach has helped us build a loyal community of customers who feel more like friends.</p>
                
                <p>We believe that even in the digital age, shopping can and should feel personal, warm, and human. That's the Purely Goods difference.</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Purely Goods</h3>
                    <p>Your trusted source for quality products, personally selected with care and delivered with a personal touch.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Return Policy</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <ul>
                        <li>Email: info@purelygoods.com</li>
                        <li>Phone: +966 50 123 4567</li>
                        <li>Address: Al Rawdah District, Jeddah, Saudi Arabia</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Purely Goods. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
