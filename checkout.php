<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['member_id'];

$query = "SELECT username, email FROM users WHERE id = ?";
$users = $db->getDBResult($query, [$member_id]);

if (empty($users)) {
    header("Location: ../auth/login.php");
    exit;
}

$user = $users[0];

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

foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Finalizare comanda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE</h1>

    <nav>
        <a href="../index.php">Acasa</a>
        <a href="cart.php">Cosul meu</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<h2 class="page-title">Finalizare comanda</h2>

<div class="checkout-container">

    <h2>Datele clientului</h2>

    <p>
        <strong>Username:</strong>
        <?php echo htmlspecialchars($user['username']); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($user['email'] ?? 'Nespecificat'); ?>
    </p>

    <h2>Produsele comandate</h2>

    <table class="cart-table">

        <tr>
            <th>Produs</th>
            <th>Pret</th>
            <th>Cantitate</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($cart_items as $item): ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($item['name']); ?>
                </td>

                <td>
                    <?php echo $item['price']; ?> lei
                </td>

                <td>
                    <?php echo $item['quantity']; ?>
                </td>

                <td>
                    <?php echo number_format(
                        $item['price'] * $item['quantity'], 2
                    ); ?> lei
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

    <div class="checkout-total">

        <h2>Total: <?php echo number_format($total, 2); ?> lei</h2>

        <form method="post" action="create_checkout_session.php">
            <button type="submit" class="btn">
                Plateste online cu Stripe
            </button>
        </form>

        <a href="cart.php" class="btn">
            Inapoi la cos
        </a>

    </div>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>