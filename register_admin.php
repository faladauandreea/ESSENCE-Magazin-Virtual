<?php

session_start();
require_once '../config/DBController.php';

$db = new DBController();

$admins = $db->getDBResult("SELECT id FROM admins");

if (!empty($admins) && !isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($username == "" || empty($_POST['password'])) {
        $error = "Completati toate campurile!";
    } else {
        $query = "INSERT INTO admins (username, password) VALUES (?, ?)";

        try {
            $db->updateDB($query, [$username, $password]);
            $success = "Inregistrare reusita!";
        } catch (Exception $e) {
            $error = "Eroare la inregistrare!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Register Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE ADMIN</h1>

    <nav>
        <a href="../index.php">Magazin</a>
        <a href="login_admin.php">Login Admin</a>

        <?php if (isset($_SESSION['admin_id'])): ?>
            <a href="admin_home.php">Administrare</a>
            <a href="logout_admin.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<div class="auth-container">

    <h2>Inregistrare administrator</h2>

    <p class="error"><?php echo $error; ?></p>
    <p class="success"><?php echo $success; ?></p>

    <form method="post">

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Parola:</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">
            Register
        </button>

    </form>

    <p>
        <a href="login_admin.php">Autentificare</a>
    </p>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Administrare magazin</p>
</footer>

</body>
</html>