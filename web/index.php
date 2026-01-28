<?php
include_once 'includes/config.php';



$query = "SELECT * FROM products ORDER BY product_id DESC LIMIT 6";
$result = mysqli_query($conn, $query);
$featured_products = mysqli_fetch_all($result, MYSQLI_ASSOC);


$categories = ['Beauty', 'Home Decor', 'Accessories', 'Gifts'];
$category_products = [];
foreach ($categories as $category) {
    $query = "SELECT * FROM products WHERE category = '$category' LIMIT 4";
    $result = mysqli_query($conn, $query);
    $category_products[$category] = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Online Shopping</title>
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

    <section class="hero">
        <div class="container">
            <h1>Welcome to Purely Goods</h1>
            <p>Discover our handpicked collection of quality products, personally selected with care.</p>
            <a href="products.php" class="btn">Shop Now</a>
        </div>
    </section>

    <section class="products">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="product-grid">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo $product['name']; ?></h3>
                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                        <p class="product-description"><?php echo substr($product['description'], 0, 100) . '...'; ?></p>
                        <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="btn">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="products.php" class="btn">View All Products</a>
            </div>
        </div>
    </section>

    <section class="categories">
        <div class="container">
            <h2 class="section-title">Shop by Category</h2>
            
            <?php foreach ($categories as $index => $category): ?>
            <div class="category-section">
                <h3 class="category-title"><?php echo $category; ?></h3>
                <div class="product-grid">
                    <?php foreach ($category_products[$category] as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                        <div class="product-info">
                            <h3 class="product-title"><?php echo $product['name']; ?></h3>
                            <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                            <p class="product-description"><?php echo substr($product['description'], 0, 80) . '...'; ?></p>
                            <a href="product_details.php?id=<?php echo $product['product_id']; ?>" class="btn">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align: center; margin: 1rem 0 3rem;">
                    <a href="products.php?category=<?php echo $category; ?>" class="btn">View All <?php echo $category; ?></a>
                </div>
            </div>
            <?php endforeach; ?>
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