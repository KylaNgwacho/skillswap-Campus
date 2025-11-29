<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "skillswap_db");
if (!$conn) die("DB Error");

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    if (!is_logged_in()) return null;
    global $conn;
    $id = $_SESSION['user_id'];
    $q = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    return mysqli_fetch_assoc($q);
}
?>