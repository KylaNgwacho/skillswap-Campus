<?php require_once "includes/config.php";
if (is_logged_in()) redirect("index.php");

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $username = mysqli_real_escape_string($conn, $username);
    $email    = mysqli_real_escape_string($conn, $email);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$pass')";
    if (mysqli_query($conn, $sql)) {
        $new_id = mysqli_insert_id($conn);
        if ($new_id == 1) {
            mysqli_query($conn, "UPDATE users SET is_admin = 1 WHERE id = 1");
        }
        redirect("login.php?reg=1");
    } else {
        $error = "Username or email already exists!";
    }
}
?>

<!DOCTYPE html>
<html><head><title>Register</title>
<link rel="stylesheet" href="assets/css/style.css"></head>
<body><div class="container">
<h2>Register</h2>
<?php if($error) echo "<p style='color:#cf6679'>$error</p>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn">Create Account</button>
</form>
<p>Have account? <a href="login.php">Login here</a></p>
</div></body></html>