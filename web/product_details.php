<?php
include_once 'includes/config.php';
include 'includes/functions.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('products.php');
}

$product_id = (int)$_GET['id'];
$product = getProductById($product_id);


if (!$product) {
    redirect('products.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="index.php" class="logo">
                <span>ShopEasy</span>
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
            <h1><?php echo $product['name']; ?></h1>
        </div>
    </section>

    <section class="product-details">
        <div class="container">
            <div class="product-details-container">
                <div class="product-image">
                    <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>">
                </div>
                <div class="product-info">
                    <h2><?php echo $product['name']; ?></h2>
                    <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php echo $product['description']; ?></p>
                    </div>
                    <div class="product-meta">
                        <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
                        <p><strong>Availability:</strong> <?php echo ($product['stock_quantity'] > 0) ? 'In Stock (' . $product['stock_quantity'] . ' available)' : 'Out of Stock'; ?></p>
                    </div>
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <div class="product-actions">
                            <a href="cart.php?add=<?php echo $product['product_id']; ?>" class="btn btn-primary add-to-cart-btn" data-product-id="<?php echo $product['product_id']; ?>">Add to Cart</a>
                        </div>
                    <?php else: ?>
                        <div class="product-actions">
                            <button class="btn btn-disabled" disabled>Out of Stock</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="related-products">
        <div class="container">
            <h2 class="section-title">Related Products</h2>
            <?php
           
            $category = $product['category'];
            $query = "SELECT * FROM products WHERE category = '$category' AND product_id != $product_id LIMIT 4";
            $result = mysqli_query($conn, $query);
            $related_products = mysqli_fetch_all($result, MYSQLI_ASSOC);
            ?>
            
            <?php if (!empty($related_products)): ?>
                <div class="product-grid">
                    <?php foreach ($related_products as $related): ?>
                        <div class="product-card">
                            <img src="<?php echo $related['image_path']; ?>" alt="<?php echo $related['name']; ?>" class="product-img">
                            <div class="product-info">
                                <h3 class="product-title"><?php echo $related['name']; ?></h3>
                                <p class="product-price"><?php echo formatPrice($related['price']); ?></p>
                                <p class="product-description"><?php echo substr($related['description'], 0, 100) . '...'; ?></p>
                                <a href="product_details.php?id=<?php echo $related['product_id']; ?>" class="btn">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No related products found.</p>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>ShopEasy</h3>
                    <p>Your one-stop shop for all your needs. Quality products, competitive prices, and excellent customer service.</p>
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
                        <li>Email: info@shopeasy.com</li>
                        <li>Phone: (123) 456-7890</li>
                        <li>Address: 123 Main St, Anytown, AN 12345</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ShopEasy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>