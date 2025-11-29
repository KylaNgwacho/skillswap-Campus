<?php require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");
$user = current_user();
?>
<!DOCTYPE html>
<html><head><title>SkillSwap</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><div class="container">
    <h1>SkillSwap</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="browse.php">Browse Skills</a>
        <a href="post_skill.php">Post Skill</a>
        <a href="my_requests.php">My Requests</a>
        <a href="profile.php">Profile</a>
        <?php if ($user['is_admin'] == 1): ?>
            <a href="admin/index.php">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </nav>
</div></header>

<div class="container">
    <h2>Hello, <?=htmlspecialchars($user['username'])?>!</h2>
    <p>Swap skills • No money • Just time and knowledge</p>
    <div class="card"><p><a href="post_skill.php" class="btn">Offer a Skill</a> <a href="browse.php" class="btn">Find Skills</a></p></div>
</div>
</body></html>