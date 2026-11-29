<?php

session_start();
require_once '../config/DBController.php';

$db = new DBController();

$categorie = $_GET['categorie'] ?? '';

$query = "SELECT * FROM products WHERE categorie = ?";
$products = $db->getDBResult($query, [$categorie]);

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Parfumuri</title>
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

<h2 class="page-title">
    Parfumuri - <?php echo htmlspecialchars($categorie); ?>
</h2>

<?php if (empty($products)): ?>
    <p class="empty-message">
        Nu exista produse in aceasta categorie.
    </p>
<?php endif; ?>

<section class="products">

    <?php foreach ($products as $product): ?>

        <div class="product">

            <img src="<?php echo htmlspecialchars($product['image']); ?>">

            <h3><?php echo htmlspecialchars($product['name']); ?></h3>

            <p class="price">
                <?php echo $product['price']; ?> lei
            </p>

            <a class="btn"
               href="product_details.php?id=<?php echo $product['id']; ?>">
                Vezi detalii
            </a>

        </div>

    <?php endforeach; ?>

</section>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>