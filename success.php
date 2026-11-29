<?php

session_start();

require_once '../config/DBController.php';
require_once '../config/stripe_config.php';
require_once '../config/email_config.php';
require_once '../vendor/autoload.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (empty($_GET['session_id'])) {
    header("Location: cart.php");
    exit;
}

$db = new DBController();
$conn = $db->getConnection();

$member_id = $_SESSION['member_id'];
$session_id = $_GET['session_id'];

$success = false;
$message = "";
$order = null;
$email_sent = false;

try {

    $stripe = new \Stripe\StripeClient($stripe_secret_key);

    $checkout_session = $stripe->checkout->sessions->retrieve(
        $session_id
    );

    $conn->beginTransaction();

    $query = "SELECT * FROM orders
              WHERE stripe_session_id = ?
              AND member_id = ?
              FOR UPDATE";

    $orders = $db->getDBResult($query, [
        $session_id,
        $member_id
    ]);

    if (empty($orders)) {
        throw new Exception("Comanda nu a fost gasita!");
    }

    $order = $orders[0];

    if ($checkout_session->payment_status != 'paid'
        || $checkout_session->currency != 'ron'
        || $checkout_session->amount_total != round($order['total'] * 100)) {

        throw new Exception("Plata nu a fost confirmata!");
    }

    $new_payment = false;

    if ($order['status'] == 'pending') {

        $query = "UPDATE orders
                  SET status = ?
                  WHERE id = ?";

        $db->updateDB($query, [
            'paid',
            $order['id']
        ]);

        $query = "SELECT * FROM order_items
                  WHERE order_id = ?";

        $items = $db->getDBResult($query, [$order['id']]);

        foreach ($items as $item) {

            $query = "DELETE FROM tbl_cart
                      WHERE member_id = ?
                      AND product_id = ?
                      AND quantity <= ?";

            $db->updateDB($query, [
                $member_id,
                $item['product_id'],
                $item['quantity']
            ]);

            $query = "UPDATE tbl_cart
                      SET quantity = quantity - ?
                      WHERE member_id = ?
                      AND product_id = ?
                      AND quantity > ?";

            $db->updateDB($query, [
                $item['quantity'],
                $member_id,
                $item['product_id'],
                $item['quantity']
            ]);
        }

        $new_payment = true;

    } elseif ($order['status'] != 'paid') {

        throw new Exception("Statusul comenzii este invalid!");
    }

    $conn->commit();

    $success = true;
    $message = "Plata a fost efectuata cu succes!";

    if ($new_payment) {

        $query = "SELECT username, email
                  FROM users WHERE id = ?";

        $users = $db->getDBResult($query, [$member_id]);

        if (!empty($users) && !empty($users[0]['email'])) {

            $user = $users[0];

            $to = $user['email'];
            $subject = "Confirmare comanda ESSENCE";

            $email_message = "Buna, " . $user['username'] . "!\n\n"
                . "Iti multumim pentru comanda ta!\n"
                . "Numar comanda: " . $order['id'] . "\n"
                . "Total achitat: " . $order['total'] . " lei\n"
                . "Plata a fost confirmata cu succes.\n\n"
                . "Cu drag,\n"
                . "Echipa ESSENCE";

            $headers = "From: " . $email_sender;

            $email_sent = mail(
                $to,
                $subject,
                $email_message,
                $headers
            );
        }
    }

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());

    if (!$success) {
        $message = "Comanda nu a putut fi confirmata!";
    }
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Confirmare comanda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE</h1>

    <nav>
        <a href="../index.php">Acasa</a>
        <a href="cart.php">Cosul meu</a>
        <a href="orders.php">Comenzile mele</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="payment-result">

    <?php if ($success): ?>

        <h2 class="success">Plata reusita!</h2>

        <p><?php echo $message; ?></p>

        <p>
            Numar comanda:
            <?php echo $order['id']; ?>
        </p>

        <p>
            Total achitat:
            <?php echo number_format($order['total'], 2); ?> lei
        </p>

        <?php if ($email_sent): ?>

            <p>Ti-am trimis un email de confirmare.</p>

        <?php endif; ?>

        <p>Iti multumim ca ai ales ESSENCE!</p>

    <?php else: ?>

        <h2 class="error">Eroare!</h2>
        <p><?php echo $message; ?></p>

    <?php endif; ?>

    <a href="../index.php" class="btn">
        Continua cumparaturile
    </a>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>