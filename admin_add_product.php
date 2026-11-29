<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$error = "";

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $code = trim($_POST['code']);
    $image = trim($_POST['image']);
    $price = $_POST['price'];
    $descriere = trim($_POST['descriere']);
    $categorie = $_POST['categorie'];

    if ($name == "" || $code == "" || $image == "" ||
        $price == "" || $descriere == "" || $categorie == "") {
        $error = "Completati toate campurile!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Pretul trebuie sa fie pozitiv!";
    } else {
        $db = new DBController();

        $query = "INSERT INTO products
                  (name, code, image, price, descriere, categorie)
                  VALUES (?, ?, ?, ?, ?, ?)";

        $db->updateDB($query, [
            $name, $code, $image, $price, $descriere, $categorie
        ]);

        header("Location: admin_home.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Adauga parfum</title>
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

<div class="admin-form">

    <h2>Adauga parfum</h2>

    <p class="error"><?php echo $error; ?></p>

    <form method="post">

        <label>Nume:</label>
        <input type="text" name="name" required>

        <label>Cod:</label>
        <input type="text" name="code" required>

        <label>Imagine:</label>
        <input type="text" name="image" required>

        <label>Pret:</label>
        <input type="number" name="price"
               step="0.01" min="0.01" required>

        <label>Descriere:</label>
        <textarea name="descriere" required></textarea>

        <label>Categorie:</label>
        <select name="categorie">
            <option value="Femei">Femei</option>
            <option value="Barbati">Barbati</option>
            <option value="Unisex">Unisex</option>
            <option value="Seturi cadou">Seturi cadou</option>
        </select>

        <button class="btn" type="submit" name="submit">
            Adauga parfum
        </button>

    </form>

    <a class="back-link" href="admin_home.php">
        Inapoi la administrare
    </a>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Administrare magazin</p>
</footer>

</body>
</html>