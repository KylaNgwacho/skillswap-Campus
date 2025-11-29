<?php 
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$skill_id = (int)$_GET['id'];
$user = current_user();

$skill = mysqli_fetch_assoc(mysqli_query($conn, "SELECT s.*, u.username AS owner_name, u.id AS owner_id 
    FROM skills s JOIN users u ON s.user_id = u.id WHERE s.id = $skill_id"));

$is_owner = ($user['id'] == $skill['owner_id']);

// Auto-create request so chat opens immediately
if (!$is_owner) {
    $exists = mysqli_num_rows(mysqli_query($conn, "SELECT 1 FROM requests WHERE skill_id = $skill_id AND from_user = {$user['id']}"));
    if (!$exists) {
        mysqli_query($conn, "INSERT INTO requests (from_user, to_user, skill_id, message, status) 
                             VALUES ({$user['id']}, {$skill['owner_id']}, $skill_id, 'Hi! I want to learn your skill', 'pending')");
    }
    $req = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM requests WHERE skill_id = $skill_id AND from_user = {$user['id']}"));
    $request_id = $req['id'];
}
?>

<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title><?=$skill['title']?></title>
<link rel="stylesheet" href="assets/css/style.css?v=30"></head><body>
<div class="container">
    <h2><?=$skill['title']?></h2>
    <p>By <strong><?=$skill['owner_name']?></strong></p>
    <p><?=nl2br(htmlspecialchars($skill['description']))?></p>

    <?php if($is_owner): ?>
        <div style="background:#e3f2fd;padding:20px;border-radius:12px;">
            <h3>Someone requested your skill! Check <a href="my_requests.php">My Requests</a></h3>
        </div>
    <?php else: ?>
        <div style="background:#fff3e0;padding:30px;border-radius:15px;text-align:center;margin:30px 0;">
            <p style="font-size:1.4em;">
                Request sent! Waiting for <?=$skill['owner_name']?> to reply<br><br>
                If they don't want to swap, they can offer to teach you for <strong>KSh 300</strong>
            </p>
            <a href="chat/chat.php?request_id=<?=$request_id?>" class="btn" style="padding:20px;font-size:1.6em;">
                Open Chat Now
            </a>
        </div>
    <?php endif; ?>
</div>
</body></html>