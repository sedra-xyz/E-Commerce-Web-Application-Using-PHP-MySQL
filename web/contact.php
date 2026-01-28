<?php
include_once 'includes/config.php';


$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? sanitize($_POST['subject']) : '';
    $message_text = isset($_POST['message']) ? sanitize($_POST['message']) : '';
    
   
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = displayAlert('Please fill in all fields', 'danger');
    } else {
       
        $message = displayAlert('Thank you for your message! We will get back to you soon.', 'success');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo SITE_NAME; ?></title>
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
            <h1>Contact Us</h1>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>We'd love to hear from you! Whether you have a question about our products, need help with an order, or want to provide feedback, we're here to assist you personally.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <h3>Email</h3>
                        <p>info@purelygoods.com</p>
                    </div>
                    <div class="contact-item">
                        <h3>Phone</h3>
                        <p>+966 50 123 4567</p>
                    </div>
                    <div class="contact-item">
                        <h3>Address</h3>
                        <p>Al Rawdah District, Jeddah, Saudi Arabia</p>
                    </div>
                    <div class="contact-item">
                        <h3>Business Hours</h3>
                        <p>Sunday - Thursday: 9am - 5pm</p>
                        <p>Friday - Saturday: Closed</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <?php echo $message; ?>
                <form action="contact.php" method="POST" class="needs-validation">
                    <div class="form-group">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Your Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <h3>How can I track my order?</h3>
                    <p>Once your order has been shipped, you will receive a tracking number via email. You can use this number to track your package on our website or directly on the carrier's website.</p>
                </div>
                <div class="faq-item">
                    <h3>What is your return policy?</h3>
                    <p>We offer a 30-day return policy for most items. Products must be in their original condition with all tags and packaging. Please visit our Returns page for more details.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you ship internationally?</h3>
                    <p>Currently, we focus on delivering within Saudi Arabia to ensure the best service quality. We offer fast shipping throughout the Kingdom with special rates for Jeddah residents.</p>
                </div>
                <div class="faq-item">
                    <h3>How can I change or cancel my order?</h3>
                    <p>If you need to change or cancel your order, please contact us as soon as possible. We can usually accommodate changes if the order hasn't been processed yet.</p>
                </div>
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
