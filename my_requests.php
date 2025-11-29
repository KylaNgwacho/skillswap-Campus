<?php
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$user = current_user();
$user_id = $user['id'];

// Get all requests (sent + received)
$requests = mysqli_query($conn, "
    SELECT r.*, s.title AS skill_title, 
           u1.username AS other_user,
           (r.from_user = $user_id) AS i_requested
    FROM requests r
    JOIN skills s ON r.skill_id = s.id
    JOIN users u1 ON (CASE WHEN r.from_user = $user_id THEN r.to_user ELSE r.from_user END) = u1.id
    WHERE r.from_user = $user_id OR r.to_user = $user_id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>My Requests</title>
<link rel="stylesheet" href="assets/css/style.css?v=300"></head><body>
<header><div class="container">
    <h1>CampusSkillSwap</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="browse.php">Browse</a>
        <a href="post_skill.php">Post Skill</a>
        <a href="my_requests.php">Requests</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div style="position:absolute;top:15px;right:20px;background:#8B4513;color:white;padding:10px 30px;border-radius:30px;font-weight:bold;">
        Points: <?=$user['points']?>
    </div>
</div></header>

<div class="container">
    <h2 style="color:#5A3E2B;margin:50px 0 30px;">My Requests & Offers</h2>

    <?php while($r = mysqli_fetch_assoc($requests)): ?>
        <div class="card" style="margin:25px 0;padding:25px;">
            <?php if($r['i_requested']): ?>
                <p>You requested to learn: <strong><?=htmlspecialchars($r['skill_title'])?></strong></p>
                <p>From: <strong><?=htmlspecialchars($r['other_user'])?></strong></p>
            <?php else: ?>
                <p><strong><?=htmlspecialchars($r['other_user'])?></strong> wants to learn: <strong><?=htmlspecialchars($r['skill_title'])?></strong></p>
            <?php endif; ?>

            <p>Status: 
                <strong style="color:<?= $r['status']=='completed'?'#1b5e20':($r['status']=='accepted'?'#4CAF50':'#ff9800') ?>">
                    <?=ucfirst($r['status'])?>
                </strong>
            </p>

            <?php if($r['status'] == 'accepted' && !$r['i_requested']): // Teacher sees button ?>
                <a href="complete_swap.php?complete=<?=$r['id']?>" 
                   class="btn" style="background:#4CAF50;color:white;padding:18px 40px;font-size:1.5em;margin-top:15px;display:inline-block;">
                    Complete Swap → Earn 10 Points
                </a>
            <?php endif; ?>

            <div style="margin-top:15px;">
                <a href="chat/chat.php?request_id=<?=$r['id']?>" class="btn">Open Chat</a>
            </div>
        </div>
    <?php endwhile; ?>

    <?php if(mysqli_num_rows($requests) == 0): ?>
        <div class="card" style="text-align:center;padding:50px;">
            <h3>No requests yet</h3>
            <p>Post a skill or browse to get started!</p>
        </div>
    <?php endif; ?>
</div>
</body></html>