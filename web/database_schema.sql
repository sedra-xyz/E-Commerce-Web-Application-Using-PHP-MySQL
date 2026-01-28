
CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;


CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_per_unit DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
);


INSERT IGNORE INTO users (username, password, email, first_name, last_name, is_admin) VALUES
('admin', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'admin@example.com', 'Admin', 'User', TRUE),
('john_doe', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'john@example.com', 'John', 'Doe', FALSE),
('jane_smith', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'jane@example.com', 'Jane', 'Smith', FALSE);


INSERT IGNORE INTO categories (name, description) VALUES
('Electronics', 'Electronic devices and accessories'),
('Clothing', 'Apparel and fashion items'),
('Books', 'Books, e-books, and publications'),
('Home & Kitchen', 'Home appliances and kitchen items'),
('Beauty', 'Skincare and beauty products'),
('Home Decor', 'Decorative items for home spaces'),
('Gifts', 'Perfect items for gifting'),
('Accessories', 'Fashion and daily use accessories');


INSERT IGNORE INTO products (name, description, price, stock_quantity, category, image_path) VALUES
-- Electronics
('Smartphone X', 'Latest smartphone with advanced features', 799.99, 50, 'Electronics', 'images/smartphone_x.jpg'),
('Laptop Pro', 'High-performance laptop for professionals', 1299.99, 30, 'Electronics', 'images/laptop_pro.jpg'),
('Wireless Earbuds', 'Premium wireless earbuds with noise cancellation', 149.99, 100, 'Electronics', 'images/wireless_earbuds.jpg'),
('Smart Watch', 'Fitness and health tracking smart watch', 199.99, 45, 'Electronics', 'images/smart_watch.jpg'),


('T-shirt Basic', 'Comfortable cotton t-shirt', 19.99, 200, 'Clothing', 'images/tshirt_basic.jpg'),
('Jeans Classic', 'Classic blue jeans for everyday wear', 49.99, 150, 'Clothing', 'images/jeans_classic.jpg'),
('Winter Jacket', 'Warm winter jacket with hood', 129.99, 60, 'Clothing', 'images/winter_jacket.jpg'),


('Programming 101', 'Introduction to programming concepts', 29.99, 75, 'Books', 'images/programming_101.jpg'),
('Cooking Essentials', 'Guide to essential cooking techniques', 24.99, 60, 'Books', 'images/cooking_essentials.jpg'),


('Coffee Maker', 'Automatic coffee maker with timer', 89.99, 40, 'Home & Kitchen', 'images/coffee_maker.jpg'),
('Blender Pro', 'High-speed blender for smoothies and more', 69.99, 35, 'Home & Kitchen', 'images/blender_pro.jpg'),
('Desk Lamp', 'Adjustable LED desk lamp', 39.99, 80, 'Home & Kitchen', 'images/desk_lamp.jpg'),


('Organic Face Cream', 'Nourishing cream for radiant skin, made with natural ingredients', 24.99, 60, 'Beauty', 'images/products/face-cream.jpg'),
('Matte Lipstick Set', 'Long-lasting, vibrant lipstick shades', 29.99, 100, 'Beauty', 'images/products/lipstick.jpg'),
('Hair Serum', 'Frizz-control serum with argan oil for smooth hair', 19.99, 40, 'Beauty', 'images/products/hair-serum.jpg'),


('Minimalist Wall Clock', 'Elegant clock with modern design for living rooms', 39.99, 20, 'Home Decor', 'images/products/wall-clock.jpg'),
('Ceramic Flower Vase', 'Handcrafted vase ideal for dining tables or shelves', 22.50, 35, 'Home Decor', 'images/products/flower-vase.jpg'),
('Throw Pillow Set', 'Set of 3 cozy pillows with geometric patterns', 34.99, 50, 'Home Decor', 'images/products/pillows.jpg'),


('Personalized Mug', 'Custom mug with photo or text option', 12.99, 75, 'Gifts', 'images/products/custom-mug.jpg'),
('Gift Box Set', 'Curated gift box with chocolates and skincare', 44.99, 30, 'Gifts', 'images/products/gift-box.jpg'),
('Birthday Candle Pack', 'Decorative scented candles for special occasions', 18.00, 60, 'Gifts', 'images/products/birthday-candles.jpg'),


('Leather Wallet', 'Slim RFID-blocking wallet with multiple card slots', 27.99, 45, 'Accessories', 'images/products/wallet.jpg'),
('Sunglasses', 'UV-protective aviator sunglasses with case', 21.49, 70, 'Accessories', 'images/products/sunglasses.jpg'),
('Tote Bag', 'Eco-friendly canvas tote with modern design', 16.99, 55, 'Accessories', 'images/products/tote-bag.jpg');


INSERT IGNORE INTO orders (user_id, total_amount, status, shipping_address) VALUES
(2, 849.98, 'delivered', '123 Main St, Anytown, AN 12345'),
(3, 94.98, 'shipped', '456 Oak Ave, Somewhere, SW 67890'),
(2, 199.99, 'processing', '123 Main St, Anytown, AN 12345');


INSERT IGNORE INTO order_items (order_id, product_id, quantity, price_per_unit) VALUES
(1, 1, 1, 799.99),
(1, 3, 1, 49.99),
(2, 6, 1, 29.99),
(2, 7, 1, 24.99),
(2, 4, 2, 19.99),
(3, 10, 1, 199.99);
