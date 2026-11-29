<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$products = $db->getDBResult("SELECT * FROM products ORDER BY id");

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Administrare</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE ADMIN</h1>

    <nav>
        <a href="../index.php">Magazin</a>
        <a href="admin_home.php">Administrare</a>
        <a href="admin_add_product.php">Adauga parfum</a>
        <a href="logout_admin.php">Logout</a>
    </nav>
</header>

<h2 class="page-title">Administrare parfumuri</h2>

<div class="admin-container">

    <a class="btn" href="admin_add_product.php">
        Adauga parfum
    </a>

    <h2>Lista parfumurilor</h2>

    <table class="cart-table">

        <tr>
            <th>ID</th>
            <th>Nume</th>
            <th>Cod</th>
            <th>Imagine</th>
            <th>Pret</th>
            <th>Descriere</th>
            <th>Categorie</th>
            <th>Modificare</th>
            <th>Stergere</th>
        </tr>

        <?php foreach ($products as $product): ?>

            <tr>
                <td><?php echo $product['id']; ?></td>

                <td><?php echo htmlspecialchars($product['name']); ?></td>

                <td><?php echo htmlspecialchars($product['code']); ?></td>

                <td>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>">
                </td>

                <td><?php echo $product['price']; ?> lei</td>

                <td><?php echo htmlspecialchars($product['descriere']); ?></td>

                <td><?php echo htmlspecialchars($product['categorie']); ?></td>

                <td>
                    <a class="btn"
                       href="admin_edit_product.php?id=<?php echo $product['id']; ?>">
                        Modifica
                    </a>
                </td>

                <td>
                    <a class="btn-delete" style="text-decoration: none;"
                       href="admin_delete_product.php?id=<?php echo $product['id']; ?>">
                        Sterge
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Administrare magazin</p>
</footer>

</body>
</html>