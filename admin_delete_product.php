<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    if (isset($_POST['confirm'])) {
        $db = new DBController();

        $query = "DELETE FROM products WHERE id = ?";
        $db->updateDB($query, [$id]);

        header("Location: admin_home.php");
        exit;
    }
} else {
    header("Location: admin_home.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Stergere parfum</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE ADMIN</h1>

    <nav>
        <a href="../index.php">Magazin</a>
        <a href="admin_home.php">Administrare</a>
        <a href="logout_admin.php">Logout</a>
    </nav>
</header>

<div class="auth-container">

    <h2>Stergere parfum</h2>

    <p>Esti sigur ca vrei sa stergi acest parfum?</p>

    <form method="post">

        <button class="btn-delete" type="submit" name="confirm">
            Da, sterge
        </button>

        <a class="back-link" href="admin_home.php">
            Anuleaza
        </a>

    </form>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Administrare magazin</p>
</footer>

</body>
</html>