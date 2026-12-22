<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['delete'])) {
    $id = (int) $_POST['id'];
    $conn->query("DELETE FROM products WHERE id = $id");
    $_SESSION['product_added'] = 'Product deleted successfully!';
}

header("Location: products.php");
exit();