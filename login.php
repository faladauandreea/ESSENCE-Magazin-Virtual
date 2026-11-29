<?php

session_start();
require_once '../config/DBController.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new DBController();
    $query = "SELECT id, password FROM users WHERE username = ?";
    $user = $db->getDBResult($query, [$username]);

    if ($user && password_verify($password, $user[0]['password'])) {
        session_regenerate_id(true);
        $_SESSION['member_id'] = $user[0]['id'];

        if (isset($_SESSION['product_id'])) {
            header("Location: ../cart/addToCart.php");
        } else {
            header("Location: ../index.php");
        }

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
    <title>ESSENCE - Autentificare</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>ESSENCE</h1>

    <nav>
        <a href="../index.php">Acasa</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<div class="auth-container">

    <h2>Autentificare</h2>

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
        Nu ai cont?
        <a href="register.php">Creeaza un cont</a>
    </p>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>