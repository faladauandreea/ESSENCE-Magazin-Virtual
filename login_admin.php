<?php

session_start();
require_once '../config/DBController.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new DBController();
    $query = "SELECT id, password FROM admins WHERE username = ?";
    $admin = $db->getDBResult($query, [$username]);

    if ($admin && password_verify($password, $admin[0]['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin[0]['id'];

        header("Location: admin_home.php");
        exit;
    } else {
        $error = "Username sau parola incorecta!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE ADMIN</h1>

    <nav>
        <a href="../index.php">Magazin</a>
        <a href="login_admin.php">Login Admin</a>
        <a href="register_admin.php">Register Admin</a>
    </nav>
</header>

<div class="auth-container">

    <h2>Autentificare administrator</h2>

    <p class="error"><?php echo $error; ?></p>

    <form method="post">

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Parola:</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">
            Login
        </button>

    </form>

    <p>
        <a href="register_admin.php">Creeaza cont de administrator</a>
    </p>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Administrare magazin</p>
</footer>

</body>
</html>