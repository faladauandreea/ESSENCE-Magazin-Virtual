<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$id = $_GET['id'] ?? 0;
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
        $query = "UPDATE products SET name = ?, code = ?,
                  image = ?, price = ?, descriere = ?,
                  categorie = ? WHERE id = ?";

        $db->updateDB($query, [
            $name, $code, $image, $price,
            $descriere, $categorie, $id
        ]);

        header("Location: admin_home.php");
        exit;
    }
}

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
    <title>ESSENCE - Modifica parfum</title>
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

    <h2>Modifica parfum</h2>

    <p class="error"><?php echo $error; ?></p>

    <form method="post">

        <label>Nume:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($product['name']); ?>" required>

        <label>Cod:</label>
        <input type="text" name="code"
               value="<?php echo htmlspecialchars($product['code']); ?>" required>

        <label>Imagine:</label>
        <input type="text" name="image"
               value="<?php echo htmlspecialchars($product['image']); ?>" required>

        <label>Pret:</label>
        <input type="number" name="price"
               step="0.01" min="0.01"
               value="<?php echo $product['price']; ?>" required>

        <label>Descriere:</label>
        <textarea name="descriere" required><?php echo htmlspecialchars($product['descriere']); ?></textarea>

        <label>Categorie:</label>

        <select name="categorie">
            <?php
            $categorii = ["Femei", "Barbati", "Unisex", "Seturi cadou"];

            foreach ($categorii as $categorie) {
                if ($product['categorie'] == $categorie) {
                    echo "<option selected>$categorie</option>";
                } else {
                    echo "<option>$categorie</option>";
                }
            }
            ?>
        </select>

        <button class="btn" type="submit" name="submit">
            Salveaza modificarile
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