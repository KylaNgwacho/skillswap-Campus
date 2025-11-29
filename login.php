<?php 
require_once "includes/config.php";

if (is_logged_in()) redirect("index.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $pass  = $_POST['password'];

    $login = mysqli_real_escape_string($conn, $login);

    $sql = "SELECT * FROM users WHERE username = '$login' OR email = '$login' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            redirect("index.php");
        }
    }
    $error = "Wrong username/email or password";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login – SkillSwap</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Welcome Back</h2>
    <?php if($error) echo "<p style='color:#cf6679'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="login" placeholder="Username or Email" required autocomplete="off">
        <input type="password" name="password" placeholder="Password" required autocomplete="off">
        <button type="submit" class="btn">Login</button>
    </form>

    <p>No account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>