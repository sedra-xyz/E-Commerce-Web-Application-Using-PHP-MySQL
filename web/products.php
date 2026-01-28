
<?php
include_once 'includes/config.php';


$query = "SELECT * FROM products";

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category = sanitize($_GET['category']);
    $query .= " WHERE category = '$category'";
} elseif (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sanitize($_GET['search']);
    $query .= " WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
}

$query .= " ORDER BY product_id DESC";
$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);


$cat_query = "SELECT DISTINCT category FROM products ORDER BY category";
$cat_result = mysqli_query($conn, $cat_query);
$categories = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo SITE_NAME; ?></title>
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
            <h1>Our Products</h1>
        </div>
    </section>

    <section class="products-page">
        <div class="container">
            <div class="products-filters">
                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Search products...">
                    <button id="search-btn" class="btn">Search</button>
                </div>
                <div class="category-filter">
                    <h3>Categories</h3>
                    <ul>
                        <li><a href="products.php">All Categories</a></li>
                        <?php foreach ($categories as $cat): ?>
                        <li><a href="products.php?category=<?php echo urlencode($cat['category']); ?>"><?php echo $cat['category']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <div class="products-content">
                <?php if (isset($_GET['category'])): ?>
                <h2>Category: <?php echo htmlspecialchars($_GET['category']); ?></h2>
                <?php elseif (isset($_GET['search'])): ?>
                <h2>Search Results for: <?php echo htmlspecialchars($_GET['search']); ?></h2>
                <?php else: ?>
                <h2>All Products</h2>
                <?php endif; ?>
                
                <?php if (empty($products)): ?>
                <p>No products found.</p>
                <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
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
                <?php endif; ?>
            </div>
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
