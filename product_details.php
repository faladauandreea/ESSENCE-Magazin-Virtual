<?php

session_start();
require_once '../config/DBController.php';

$db = new DBController();

$id = $_GET['id'] ?? 0;

$products = $db->getDBResult(
    "SELECT * FROM products WHERE id = ?", [$id]
);

if (empty($products)) {
    die("Produsul nu exista!");
}

$product = $products[0];

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Detalii parfum</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE</h1>

    <nav>
        <a href="../index.php">Acasa</a>

        <?php if (isset($_SESSION['member_id'])): ?>
            <a href="../cart/cart.php">Cosul meu</a>
            <a href="../auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<a class="back-link"
   href="products.php?categorie=<?php echo urlencode($product['categorie']); ?>">
    &larr; Inapoi la produse
</a>

<section class="product-details">

    <img src="<?php echo htmlspecialchars($product['image']); ?>">

    <div class="product-info">

        <h2><?php echo htmlspecialchars($product['name']); ?></h2>

        <p>Cod: <?php echo htmlspecialchars($product['code']); ?></p>

        <p>Categorie: <?php echo htmlspecialchars($product['categorie']); ?></p>

        <p><?php echo htmlspecialchars($product['descriere']); ?></p>

        <p class="price">
            <?php echo $product['price']; ?> lei
        </p>

        <form method="post" action="../cart/addToCart.php">

            <input type="hidden" name="product_id"
                   value="<?php echo $product['id']; ?>">

            Cantitate:
            <input type="number" name="quantity"
                   value="1" min="1" required>

            <br><br>

            <button class="btn" type="submit">
                Adauga in cos
            </button>

        </form>

    </div>

</section>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>