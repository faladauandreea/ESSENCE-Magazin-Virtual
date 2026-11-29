<?php

session_start();
require_once '../config/DBController.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new DBController();
    $member_id = $_SESSION['member_id'];

    $query = "DELETE FROM tbl_cart WHERE member_id = ?";

    $db->updateDB($query, [$member_id]);
}

header("Location: cart.php");
exit;