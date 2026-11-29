<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new DBController();
$member_id = $_SESSION['member_id'];

$query = "SELECT p.name, p.price, p.image, c.quantity, c.id
          FROM tbl_cart c
          JOIN products p ON c.product_id = p.id
          WHERE c.member_id = ?";

$cart_items = $db->getDBResult($query, [$member_id]);

$total = 0;

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Cosul meu</title>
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

<h2 class="page-title">Cosul meu de cumparaturi</h2>

<div class="cart-container">

    <?php if (empty($cart_items)): ?>

        <p class="empty-message">Cosul de cumparaturi este gol.</p>

    <?php else: ?>

        <table class="cart-table">
            <tr>
                <th>Imagine</th>
                <th>Produs</th>
                <th>Pret</th>
                <th>Cantitate</th>
                <th>Subtotal</th>
                <th>Stergere</th>
            </tr>

            <?php foreach ($cart_items as $item): ?>

                <?php
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                ?>

                <tr>
                    <td>
                        <img src="<?php echo htmlspecialchars($item['image']); ?>">
                    </td>

                    <td>
                        <?php echo htmlspecialchars($item['name']); ?>
                    </td>

                    <td>
                        <?php echo $item['price']; ?> lei
                    </td>

                    <td>
                        <form method="post" action="updateCart.php">

                            <input type="hidden" name="cart_id"
                                   value="<?php echo $item['id']; ?>">

                            <input type="number" name="quantity"
                                   value="<?php echo $item['quantity']; ?>"
                                   min="1" required>

                            <button class="btn" type="submit">
                                Actualizeaza
                            </button>

                        </form>
                    </td>

                    <td>
                        <?php echo number_format($subtotal, 2); ?> lei
                    </td>

                    <td>
                        <form method="post" action="removeFromCart.php">

                            <input type="hidden" name="cart_id"
                                   value="<?php echo $item['id']; ?>">

                            <button class="btn-delete" type="submit">
                                Sterge
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

        <div class="cart-total">

            <h2>Total: <?php echo number_format($total, 2); ?> lei</h2>

            <form method="post" action="emptyCart.php">
                <button class="btn-delete" type="submit">
                    Goleste cosul
                </button>
            </form>

            <a href="checkout.php" class="btn">
                Finalizeaza comanda
            </a>

        </div>

    <?php endif; ?>

    <a class="btn" href="../index.php">
        Continua cumparaturile
    </a>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>