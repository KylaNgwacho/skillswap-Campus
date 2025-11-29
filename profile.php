<?php 
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$user = current_user();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $bio       = trim($_POST['bio']);

    $full_name = mysqli_real_escape_string($conn, $full_name);
    $bio       = mysqli_real_escape_string($conn, $bio);

    // Profile picture upload
    $profile_pic = $user['profile_pic'];
    if (!empty($_FILES['photo']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['photo']['size'] < 3000000) {
            $new_name = $user['id'] . "_" . time() . ".$ext";
            move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/$new_name");
            $profile_pic = $new_name;
        }
    }

    mysqli_query($conn, "UPDATE users SET full_name='$full_name', bio='$bio', profile_pic='$profile_pic' WHERE id={$user['id']}");
    redirect("profile.php?updated=1");
}

// Get only YOUR skills + request counts
$skills = mysqli_query($conn, "
    SELECT s.*, 
           COUNT(r.id) AS total_requests,
           SUM(CASE WHEN r.status='pending' THEN 1 ELSE 0 END) AS pending_requests,
           SUM(CASE WHEN r.status='accepted' THEN 1 ELSE 0 END) AS accepted_requests
    FROM skills s
    LEFT JOIN requests r ON s.id = r.skill_id
    WHERE s.user_id = {$user['id']}
    GROUP BY s.id
    ORDER BY s.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile – SkillSwap</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <div class="container">
        <h1>SkillSwap</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="browse.php">Browse</a>
            <a href="post_skill.php">Post Skill</a>
            <a href="my_requests.php">My Requests</a>
            <a href="profile.php">Profile</a>
            <?php if($user['is_admin'] == 1): ?>
                <a href="admin/index.php">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <h2>My Profile</h2>
    <?php if(isset($_GET['updated'])) echo "<p style='color:#03dac6'>Profile updated!</p>"; ?>

    <div class="card" style="overflow:hidden;">
        <img src="uploads/<?=$user['profile_pic']?>" style="width:120px;height:120px;border-radius:50%;float:left;margin-right:20px;object-fit:cover;">
        <h3><?=htmlspecialchars($user['username'])?></h3>
        <p><strong><?=htmlspecialchars($user['full_name'] ?: 'No name set')?></strong></p>
        <p><?=nl2br(htmlspecialchars($user['bio'] ?: 'No bio yet'))?></p>
        <div style="clear:both;"></div>
    </div>

    <!-- Edit Profile Form -->
    <div class="card">
        <h3>Edit Profile</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="full_name" placeholder="Full Name" value="<?=htmlspecialchars($user['full_name']??'')?>">
            <textarea name="bio" rows="4" placeholder="Tell us about yourself..."><?=htmlspecialchars($user['bio']??'')?></textarea>
            <p><strong>Change Photo</strong> (optional)</p>
            <input type="file" name="photo" accept="image/*">
            <button type="submit" class="btn" style="margin-top:10px;">Save Changes</button>
        </form>
    </div>

    <!-- My Skills + Request Stats -->
    <h3>My Skills (<?=mysqli_num_rows($skills)?> posted)</h3>
    <?php if(mysqli_num_rows($skills) == 0): ?>
        <div class="card"><p>You haven't posted any skills yet. <a href="post_skill.php">Post your first one!</a></p></div>
    <?php else: ?>
        <?php while($s = mysqli_fetch_assoc($skills)): ?>
            <div class="card">
                <h3><?=htmlspecialchars($s['title'])?></h3>
                <p><?=nl2br(htmlspecialchars($s['description']))?></p>
                <small>Category: <?=$s['category']?> • <?=$s['hours_per_session']?> hour(s)/session</small>

                <div style="margin-top:15px; padding:10px; background:#1a1a1a; border-radius:6px;">
                    <strong>Requests Received:</strong> <?=$s['total_requests']?> total  
                    • <span style="color:#ffeb3b;">Pending: <?=$s['pending_requests']?></span>  
                    • <span style="color:#03dac6;">Accepted: <?=$s['accepted_requests']?></span>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>
</body>
</html>