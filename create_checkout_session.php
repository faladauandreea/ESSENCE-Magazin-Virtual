<?php

session_start();

require_once '../config/DBController.php';
require_once '../config/stripe_config.php';
require_once '../vendor/autoload.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: checkout.php");
    exit;
}

$db = new DBController();
$conn = $db->getConnection();

$member_id = $_SESSION['member_id'];

$query = "SELECT p.id, p.name, p.price, c.quantity
          FROM tbl_cart c
          JOIN products p ON c.product_id = p.id
          WHERE c.member_id = ?";

$cart_items = $db->getDBResult($query, [$member_id]);

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

$total = 0;
$line_items = [];

foreach ($cart_items as $item) {

    $unit_amount = (int) round($item['price'] * 100);
    $total += $unit_amount * $item['quantity'];

    $line_items[] = [
        'price_data' => [
            'currency' => 'ron',
            'product_data' => [
                'name' => $item['name']
            ],
            'unit_amount' => $unit_amount
        ],
        'quantity' => (int) $item['quantity']
    ];
}

try {

    $conn->beginTransaction();

    $query = "INSERT INTO orders (member_id, total, status)
              VALUES (?, ?, ?)";

    $db->updateDB($query, [
        $member_id,
        $total / 100,
        'pending'
    ]);

    $order_id = $conn->lastInsertId();

    foreach ($cart_items as $item) {

        $query = "INSERT INTO order_items
                  (order_id, product_id, product_name, quantity, price)
                  VALUES (?, ?, ?, ?, ?)";

        $db->updateDB($query, [
            $order_id,
            $item['id'],
            $item['name'],
            $item['quantity'],
            $item['price']
        ]);
    }

    $stripe = new \Stripe\StripeClient($stripe_secret_key);

    $checkout_session = $stripe->checkout->sessions->create([
        'allowed_payment_method_types' => ['card'],
        'line_items' => $line_items,
        'mode' => 'payment',
        'client_reference_id' => (string) $order_id,
        'metadata' => [
            'order_id' => (string) $order_id
        ],
        'success_url' => 'http://localhost/magazin-virtual/cart/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'http://localhost/magazin-virtual/cart/cancel.php'
    ]);

    $query = "UPDATE orders
              SET stripe_session_id = ?
              WHERE id = ?";

    $db->updateDB($query, [
        $checkout_session->id,
        $order_id
    ]);

    $conn->commit();

    header("Location: " . $checkout_session->url, true, 303);
    exit;

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());

    echo "Eroare la initierea platii!";
}

?>