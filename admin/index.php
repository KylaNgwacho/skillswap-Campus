<?php
require_once "../includes/config.php";
if (!is_logged_in()) redirect("../login.php");

$user = current_user();
if ($user['is_admin'] != 1) die("Access denied");

// Quick stats
$total_users  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$total_skills = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM skills"))['c'];

// Delete skill
if (isset($_GET['delete_skill'])) {
    $sid = (int)$_GET['delete_skill'];
    mysqli_query($conn, "DELETE FROM skills WHERE id = $sid");
    redirect("index.php");
}

// Make/Remove admin
if (isset($_GET['make_admin'])) {
    $uid = (int)$_GET['make_admin'];
    if ($uid != $user['id']) mysqli_query($conn, "UPDATE users SET is_admin=1 WHERE id=$uid");
    redirect("index.php");
}
if (isset($_GET['remove_admin'])) {
    $uid = (int)$_GET['remove_admin'];
    if ($uid != $user['id']) mysqli_query($conn, "UPDATE users SET is_admin=0 WHERE id=$uid");
    redirect("index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel – SkillSwap</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=9">
    <style>
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin:30px 0; }
        .stat { background:#D7C1A3; padding:25px; border-radius:16px; text-align:center; font-size:1.4em; }
        .stat h3 { font-size:2.5em; margin:0; color:#5A3E2B; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:14px; text-align:left; border-bottom:1px solid #ccc; }
        th { background:#5A3E2B; color:#F5EDE2; }
        .badge-online { background:#1b5e20; color:white; padding:6px 12px; border-radius:20px; font-size:0.9em; }
        .badge-public { background:#e65100; color:white; padding:6px 12px; border-radius:20px; font-size:0.9em; }
    </style>
</head>
<body>
<div class="container">
    <h2 style="color:#5A3E2B;">Admin Panel – <?=htmlspecialchars($user['username'])?></h2>
    <p><a href="../index.php">Back to Site</a> | <a href="../logout.php">Logout</a></p>

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <h3><?=$total_users?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat">
            <h3><?=$total_skills?></h3>
            <p>Total Skills Offered</p>
        </div>
    </div>

    <!-- ALL SKILLS -->
    <h3>All Skills on Platform</h3>
    <table>
        <tr>
            <th>#</th>
            <th>Teacher</th>
            <th>Skill</th>
            <th>Level</th>
            <th>Hours</th>
            <th>Location</th>
            <th>Action</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "
            SELECT s.*, u.username, u.full_name,
                   COALESCE(s.level, 'Not set') AS level,
                   COALESCE(s.location_type, 'online_only') AS location_type
            FROM skills s 
            JOIN users u ON s.user_id = u.id 
            ORDER BY s.created_at DESC
        ");
        $no = 1;
        while($s = mysqli_fetch_assoc($res)):
        ?>
        <tr>
            <td><?=$no++?></td>
            <td><strong><?=htmlspecialchars($s['username'])?></strong><br>
                <?=htmlspecialchars($s['full_name'] ?: '')?></td>
            <td><strong><?=htmlspecialchars($s['title'])?></strong><br>
                <small><?=nl2br(htmlspecialchars(substr($s['description'],0,80)))?>...</small></td>
            <td><?=htmlspecialchars($s['level'])?></td>
            <td><?=$s['hours_per_session']?>h</td>
            <td>
                <?php if($s['location_type'] == 'online_only'): ?>
                    <span class="badge-online">Online Only</span>
                <?php else: ?>
                    <span class="badge-public">Public Places Only</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="?delete_skill=<?=$s['id']?>" 
                   class="btn-danger" style="padding:8px 12px;font-size:0.9em;"
                   onclick="return confirm('Delete this skill?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- USER MANAGEMENT (same as before) -->
    <h3 style="margin-top:50px;">User Management</h3>
    <table>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th></tr>
        <?php
        $ures = mysqli_query($conn, "SELECT id, username, email, is_admin FROM users ORDER BY id");
        while($u = mysqli_fetch_assoc($ures)):
        ?>
        <tr>
            <td><?=$u['id']?></td>
            <td><?=htmlspecialchars($u['username'])?></td>
            <td><?=htmlspecialchars($u['email'])?></td>
            <td><?= $u['is_admin'] ? '<b style="color:#5A3E2B">Admin</b>' : 'User' ?></td>
            <td>
                <?php if($u['id'] != $user['id']): ?>
                    <?php if($u['is_admin']): ?>
                        <a href="?remove_admin=<?=$u['id']?>">Remove Admin</a>
                    <?php else: ?>
                        <a href="?make_admin=<?=$u['id']?>">Make Admin</a>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>