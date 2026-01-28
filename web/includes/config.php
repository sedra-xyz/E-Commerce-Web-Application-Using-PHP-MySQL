<?php


if (defined('CONFIG_INCLUDED')) {
    return;
}
define('CONFIG_INCLUDED', true);


define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_db');


$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


define('SITE_NAME', 'Purely Goods');
define('SITE_URL', 'http://localhost/webapp');


function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
}

function displayAlert($message, $type = 'success') {
    return "<div class='alert alert-$type'>$message</div>";
}

function formatPrice($price) {
    return number_format($price, 2) . ' SAR';
}
?>