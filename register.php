<?php

require_once '../config/DBController.php';
require_once '../config/email_config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($username == "" || $email == "" || empty($_POST['password'])) {
        $error = "Completati toate campurile!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresa de email este invalida!";
    } else {
        $db = new DBController();

        $query = "INSERT INTO users (username, email, password)
                  VALUES (?, ?, ?)";

        try {
            $db->updateDB($query, [$username, $email, $password]);
            $success = "Inregistrare reusita!";
        } catch (Exception $e) {
            $error = "Username-ul sau adresa de email exista deja!";
        }

        if ($success != "") {
            $to = $email;
            $subject = "Bun venit la ESSENCE!";

            $message = "Buna, " . $username . "!\n\n"
                     . "Iti multumim ca ti-ai creat un cont la ESSENCE.\n"
                     . "Te invitam sa descoperi colectia noastra de parfumuri.\n\n"
                     . "Cu drag,\n"
                     . "Echipa ESSENCE";

            $headers = "From: " . $email_sender;

            if (mail($to, $subject, $message, $headers)) {
                $success = "Inregistrare reusita! Verifica adresa de email.";
            } else {
                $success = "Inregistrare reusita, dar emailul nu a putut fi trimis.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>ESSENCE - Inregistrare</title>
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

    <h2>Creeaza un cont</h2>

    <p class="error"><?php echo $error; ?></p>
    <p class="success"><?php echo $success; ?></p>

    <form method="post">

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Parola:</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">
            Register
        </button>

    </form>

    <p>
        Ai deja cont?
        <a href="login.php">Autentifica-te</a>
    </p>

</div>

<footer>
    <p>&copy; 2026 ESSENCE - Magazin de parfumuri</p>
</footer>

</body>
</html>