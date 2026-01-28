<?php

include_once 'includes/config.php';


function getAllProducts() {
    global $conn;
    $query = "SELECT * FROM products ORDER BY product_id DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function getProductById($id) {
    global $conn;
    $id = (int)$id;
    $query = "SELECT * FROM products WHERE product_id = $id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}


function getProductsByCategory($category) {
    global $conn;
    $category = sanitize($category);
    $query = "SELECT * FROM products WHERE category = '$category' ORDER BY product_id DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function searchProducts($keyword) {
    global $conn;
    $keyword = sanitize($keyword);
    $query = "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%' ORDER BY product_id DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function addProduct($data) {
    global $conn;
    
    $name = sanitize($data['name']);
    $description = sanitize($data['description']);
    $price = (float)$data['price'];
    $stock_quantity = (int)$data['stock_quantity'];
    $category = sanitize($data['category']);
    $image_path = sanitize($data['image_path']);
    
    $query = "INSERT INTO products (name, description, price, stock_quantity, category, image_path) 
              VALUES ('$name', '$description', $price, $stock_quantity, '$category', '$image_path')";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_insert_id($conn);
    } else {
        return false;
    }
}


function updateProduct($id, $data) {
    global $conn;
    
    $id = (int)$id;
    $name = sanitize($data['name']);
    $description = sanitize($data['description']);
    $price = (float)$data['price'];
    $stock_quantity = (int)$data['stock_quantity'];
    $category = sanitize($data['category']);
    $image_path = sanitize($data['image_path']);
    
    $query = "UPDATE products 
              SET name = '$name', 
                  description = '$description', 
                  price = $price, 
                  stock_quantity = $stock_quantity, 
                  category = '$category', 
                  image_path = '$image_path' 
              WHERE product_id = $id";
    
    return mysqli_query($conn, $query);
}


function deleteProduct($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "DELETE FROM products WHERE product_id = $id";
    
    return mysqli_query($conn, $query);
}


function getAllCategories() {
    global $conn;
    $query = "SELECT DISTINCT category FROM products ORDER BY category";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}




function registerUser($data) {
    global $conn;
    
    $username = sanitize($data['username']);
    $email = sanitize($data['email']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT); 
    $first_name = sanitize($data['first_name']);
    $last_name = sanitize($data['last_name']);
    
 
    $check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        return false; 
    }
    
    $query = "INSERT INTO users (username, password, email, first_name, last_name) 
              VALUES ('$username', '$password', '$email', '$first_name', '$last_name')";
    
    if (mysqli_query($conn, $query)) {
        return mysqli_insert_id($conn);
    } else {
        return false;
    }
}


function loginUser($username, $password) {
    global $conn;
    
    $username = sanitize($username);
    
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        
        if (password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            return true;
        }
    }
    
    return false;
}


function getUserById($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "SELECT user_id, username, email, first_name, last_name, is_admin FROM users WHERE user_id = $id";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}


function updateUserProfile($id, $data) {
    global $conn;
    
    $id = (int)$id;
    $email = sanitize($data['email']);
    $first_name = sanitize($data['first_name']);
    $last_name = sanitize($data['last_name']);
    
    $query = "UPDATE users 
              SET email = '$email', 
                  first_name = '$first_name', 
                  last_name = '$last_name' 
              WHERE user_id = $id";
    
    return mysqli_query($conn, $query);
}


function changeUserPassword($id, $new_password) {
    global $conn;
    
    $id = (int)$id;
    $password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $query = "UPDATE users SET password = '$password' WHERE user_id = $id";
    
    return mysqli_query($conn, $query);
}



function createOrder($user_id, $items, $total_amount, $shipping_address) {
    global $conn;
    
    $user_id = (int)$user_id;
    $total_amount = (float)$total_amount;
    $shipping_address = sanitize($shipping_address);
    
   
    mysqli_begin_transaction($conn);
    
    try {
     
        $query = "INSERT INTO orders (user_id, total_amount, shipping_address) 
                  VALUES ($user_id, $total_amount, '$shipping_address')";
        
        if (!mysqli_query($conn, $query)) {
            throw new Exception("Error creating order");
        }
        
        $order_id = mysqli_insert_id($conn);
        
      
        foreach ($items as $item) {
            $product_id = (int)$item['product_id'];
            $quantity = (int)$item['quantity'];
            $price_per_unit = (float)$item['price'];
            
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price_per_unit) 
                      VALUES ($order_id, $product_id, $quantity, $price_per_unit)";
            
            if (!mysqli_query($conn, $query)) {
                throw new Exception("Error adding order items");
            }
            
           
            $update_stock = "UPDATE products 
                             SET stock_quantity = stock_quantity - $quantity 
                             WHERE product_id = $product_id";
            
            if (!mysqli_query($conn, $update_stock)) {
                throw new Exception("Error updating product stock");
            }
        }
        
       
        mysqli_commit($conn);
        return $order_id;
        
    } catch (Exception $e) {
        
        mysqli_rollback($conn);
        return false;
    }
}


function getOrdersByUser($user_id) {
    global $conn;
    
    $user_id = (int)$user_id;
    $query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function getOrderById($order_id) {
    global $conn;
    
    $order_id = (int)$order_id;
    $query = "SELECT * FROM orders WHERE order_id = $order_id";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}


function getOrderItems($order_id) {
    global $conn;
    
    $order_id = (int)$order_id;
    $query = "SELECT oi.*, p.name, p.image_path 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id = $order_id";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function updateOrderStatus($order_id, $status) {
    global $conn;
    
    $order_id = (int)$order_id;
    $status = sanitize($status);
    
    $query = "UPDATE orders SET status = '$status' WHERE order_id = $order_id";
    
    return mysqli_query($conn, $query);
}
?>