<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['member_id'];

$query = "SELECT * FROM orders
          WHERE member_id = ?
          AND status = 'paid'
          ORDER BY created_at DESC";

$orders = $db->getDBResult($query, [$member_id]);

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Comenzile mele</title>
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

<h2 class="page-title">Comenzile mele</h2>

<div class="orders-container">

    <?php if (empty($orders)): ?>

        <p class="empty-message">
            Nu ai nicio comanda finalizata.
        </p>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <?php

            $query = "SELECT * FROM order_items
                      WHERE order_id = ?";

            $items = $db->getDBResult($query, [$order['id']]);

            ?>

            <div class="order-card">

                <h2>Comanda #<?php echo $order['id']; ?></h2>

                <p>
                    Data:
                    <?php echo $order['created_at']; ?>
                </p>

                <p class="success">Status: Achitata</p>

                <table class="cart-table">

                    <tr>
                        <th>Produs</th>
                        <th>Pret</th>
                        <th>Cantitate</th>
                        <th>Subtotal</th>
                    </tr>

                    <?php foreach ($items as $item): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($item['product_name']); ?>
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

                <h3 class="order-total">
                    Total: <?php echo number_format($order['total'], 2); ?> lei
                </h3>

            </div>

        <?php endforeach; ?>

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