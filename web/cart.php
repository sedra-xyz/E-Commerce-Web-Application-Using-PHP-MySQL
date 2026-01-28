<?php
include_once 'includes/config.php';
include 'includes/functions.php';


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$message = '';
if (isset($_GET['add']) && !empty($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    $product = getProductById($product_id);
    
    if ($product) {
       
        $found = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['product_id'] == $product_id) {
                $_SESSION['cart'][$key]['quantity']++;
                $found = true;
                break;
            }
        }
        
   
        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => 1,
                'image_path' => $product['image_path']
            ];
        }
        
        $message = displayAlert('Product added to cart successfully');
    }
}


if (isset($_GET['remove']) && !empty($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    
  
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    
    $message = displayAlert('Product removed from cart');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        
        if ($quantity <= 0) {
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['product_id'] == $product_id) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
        } else {
           
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['product_id'] == $product_id) {
                    $_SESSION['cart'][$key]['quantity'] = $quantity;
                    break;
                }
            }
        }
    }
    
    
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    
    $message = displayAlert('Cart updated successfully');
}


$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=cart.php');
    }
    
    $user_id = $_SESSION['user_id'];
    $shipping_address = isset($_POST['shipping_address']) ? sanitize($_POST['shipping_address']) : '';
    
    if (empty($shipping_address)) {
        $message = displayAlert('Please enter a shipping address', 'danger');
    } else {
       
        $order_id = createOrder($user_id, $_SESSION['cart'], $cart_total, $shipping_address);
        
        if ($order_id) {
           
            $_SESSION['cart'] = [];
            
           
            redirect('order_confirmation.php?id=' . $order_id);
        } else {
            $message = displayAlert('Failed to create order. Please try again.', 'danger');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - <?php echo SITE_NAME; ?></title>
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
            <h1>Shopping Cart</h1>
        </div>
    </section>

    <section class="cart-section">
        <div class="container">
            <?php echo $message; ?>
            
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <p>Your cart is empty.</p>
                    <a href="products.php" class="btn">Continue Shopping</a>
                </div>
            <?php else: ?>
                <form action="cart.php" method="POST">
                    <div class="cart-table-container">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $item): ?>
                                    <tr>
                                        <td class="cart-product">
                                            <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['name']; ?>" class="cart-product-img">
                                            <div class="cart-product-info">
                                                <h3><?php echo $item['name']; ?></h3>
                                            </div>
                                        </td>
                                        <td><?php echo formatPrice($item['price']); ?></td>
                                        <td>
                                            <div class="quantity-control">
                                                <button type="button" class="quantity-btn" data-action="decrement">-</button>
                                                <input type="number" name="quantity[<?php echo $item['product_id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input" data-item-id="<?php echo $item['product_id']; ?>">
                                                <button type="button" class="quantity-btn" data-action="increment">+</button>
                                            </div>
                                        </td>
                                        <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                        <td>
                                            <a href="cart.php?remove=<?php echo $item['product_id']; ?>" class="btn btn-sm btn-danger">Remove</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                    <td colspan="2"><strong class="cart-total"><?php echo formatPrice($cart_total); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="cart-actions">
                        <button type="submit" name="update_cart" class="btn">Update Cart</button>
                        <a href="products.php" class="btn">Continue Shopping</a>
                    </div>
                    
                    <div class="checkout-section">
                        <h2>Checkout</h2>
                        <div class="form-group">
                            <label for="shipping_address" class="form-label">Shipping Address</label>
                            <textarea id="shipping_address" name="shipping_address" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="checkout" class="btn btn-primary">Proceed to Checkout</button>
                    </div>
                </form>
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
