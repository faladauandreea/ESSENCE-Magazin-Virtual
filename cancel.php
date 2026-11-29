<?php

session_start();

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Plata anulata</title>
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

<div class="payment-result">

    <h2 class="error">Plata anulata!</h2>

    <p>Ai renuntat la efectuarea platii.</p>

    <p>Produsele tale au ramas in cosul de cumparaturi.</p>

    <p>Poti incerca din nou oricand.</p>

    <a href="checkout.php" class="btn">
        Incearca din nou
    </a>

    <a href="cart.php" class="btn">
        Inapoi la cos
    </a>

    <a href="../index.php" class="btn">
        Continua cumparaturile
    </a>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>