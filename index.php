<?php

session_start();

$categorii = [
    "Femei" => "pozafemei.avif",
    "Barbati" => "pozabarbati.webp",
    "Unisex" => "pozaunisex.webp",
    "Seturi cadou" => "pozaset.webp"
];

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Magazin de parfumuri</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE</h1>

    <nav>
        <a href="index.php">Acasa</a>

        <?php if (isset($_SESSION['member_id'])): ?>

            <a href="cart/cart.php">Cosul meu</a>
            <a href="cart/orders.php">Comenzile mele</a>
            <a href="auth/logout.php">Logout</a>

        <?php else: ?>

            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>

        <?php endif; ?>

        <a href="admin/login_admin.php">Admin</a>
    </nav>
</header>

<section class="hero">
    <h2>Descopera parfumul care te reprezinta</h2>
    <p>Eleganta si rafinament in fiecare picatura.</p>
</section>

<h2 style="text-align: center;">Categorii de parfumuri</h2>

<section class="categories">

    <?php foreach ($categorii as $categorie => $imagine): ?>

        <div class="category">

            <a href="shop/products.php?categorie=<?php echo urlencode($categorie); ?>">

                <img src="assets/images/<?php echo $imagine; ?>"
                     alt="<?php echo $categorie; ?>">

                <h3><?php echo $categorie; ?></h3>

                <p>Descopera colectia</p>

            </a>

        </div>

    <?php endforeach; ?>

</section>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>