<?php

session_start();
require_once '../config/DBController.php';

$product_id = (int)($_POST['product_id'] ?? $_SESSION['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? $_SESSION['quantity'] ?? 0);

if ($product_id <= 0 || $quantity <= 0) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['member_id'])) {
    $_SESSION['product_id'] = $product_id;
    $_SESSION['quantity'] = $quantity;

    header("Location: ../auth/login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['member_id'];

$products = $db->getDBResult(
    "SELECT * FROM products WHERE id = ?", [$product_id]
);

if (empty($products)) {
    die("Produsul nu exista!");
}

$items = $db->getDBResult(
    "SELECT * FROM tbl_cart WHERE product_id = ? AND member_id = ?",
    [$product_id, $member_id]
);

if (empty($items)) {
    $query = "INSERT INTO tbl_cart (product_id, quantity, member_id)
              VALUES (?, ?, ?)";

    $db->updateDB($query, [$product_id, $quantity, $member_id]);
} else {
    $query = "UPDATE tbl_cart SET quantity = quantity + ?
              WHERE product_id = ? AND member_id = ?";

    $db->updateDB($query, [$quantity, $product_id, $member_id]);
}

unset($_SESSION['product_id']);
unset($_SESSION['quantity']);

header("Location: cart.php");
exit;