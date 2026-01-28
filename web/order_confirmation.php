<?php
include_once 'includes/config.php';
include 'includes/functions.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('account.php');
}

$order_id = (int)$_GET['id'];
$order = getOrderById($order_id);


if (!$order || (!isAdmin() && $order['user_id'] != $_SESSION['user_id'])) {
    redirect('account.php');
}


$order_items = getOrderItems($order_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - <?php echo SITE_NAME; ?></title>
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
            <h1>Order Confirmation</h1>
        </div>
    </section>

    <section class="order-confirmation">
        <div class="container">
            <div class="alert alert-success">
                <h2>Thank you for your order!</h2>
                <p>Your order has been placed successfully. We'll process it as soon as possible.</p>
            </div>
            
            <div class="order-details">
                <h2>Order #<?php echo $order_id; ?></h2>
                <div class="order-meta">
                    <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
                    <p><strong>Status:</strong> <span class="order-status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
                    <p><strong>Total:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
                    <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
                </div>
                
                <h3>Order Items</h3>
                <div class="order-items">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td class="order-product">
                                        <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['name']; ?>" class="order-product-img">
                                        <div class="order-product-info">
                                            <h4><?php echo $item['name']; ?></h4>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($item['price_per_unit']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo formatPrice($item['price_per_unit'] * $item['quantity']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <div class="order-actions">
                <a href="index.php" class="btn">Continue Shopping</a>
                <a href="account.php" class="btn">My Account</a>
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
