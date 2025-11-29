<?php
require_once "../includes/config.php";

if (!is_logged_in()) {
    header("Location: ../login.php");
    exit;
}

$request_id = (int)($_GET['request_id'] ?? 0);
$user       = current_user();
$user_id    = $user['id'];

// Get request + skill
$req = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT r.*, s.title, s.user_id AS teacher_id
    FROM requests r
    JOIN skills s ON r.skill_id = s.id
    WHERE r.id = $request_id
"));

if (!$req || ($user_id != $req['from_user'] && $user_id != $req['to_user'])) {
    die("Access denied");
}

$is_teacher = ($user_id == $req['teacher_id']);

// === ALL POST ACTIONS + REDIRECT (THIS KILLS RESUBMIT FOREVER) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Offer 10 points
    if (isset($_POST['offer_points']) && $is_teacher) {
        $msg = "Hi! I'm not interested in swapping, but you can pay me 10 Campus Points and I'll teach you '{$req['title']}'. Deal?";
        mysqli_query($conn, "INSERT INTO messages (request_id, sender_id, message) VALUES ($request_id, $user_id, '" . mysqli_real_escape_string($conn, $msg) . "')");
    }

    // Pay 10 points
    if (isset($_POST['pay_points'])) {
        if ($user['points'] >= 10) {
            $points = 10;
            mysqli_query($conn, "UPDATE users SET points = points - $points WHERE id = $user_id");
            mysqli_query($conn, "UPDATE users SET points = points + $points WHERE id = {$req['teacher_id']}");
            mysqli_query($conn, "INSERT INTO point_transactions (from_user, to_user, skill_id, points) VALUES ($user_id, {$req['teacher_id']}, {$req['skill_id']}, $points)");
            mysqli_query($conn, "UPDATE requests SET status='completed' WHERE id=$request_id");
            $msg = "Thank you! I just paid 10 Campus Points for '{$req['title']}'!";
            mysqli_query($conn, "INSERT INTO messages (request_id, sender_id, message) VALUES ($request_id, $user_id, '" . mysqli_real_escape_string($conn, $msg) . "')");
        }
    }

    // Send normal message
    if (!empty(trim($_POST['msg'] ?? ''))) {
        $msg = trim($_POST['msg']);
        mysqli_query($conn, "INSERT INTO messages (request_id, sender_id, message) VALUES ($request_id, $user_id, '" . mysqli_real_escape_string($conn, $msg) . "')");
    }

    // THIS LINE IS THE FINAL FIX — NO RESUBMIT EVER
    header("Location: chat.php?request_id=$request_id");
    exit;
}

// Load messages
$messages = mysqli_query($conn, "
    SELECT m.*, u.username 
    FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.request_id = $request_id 
    ORDER BY m.sent_at ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chat – <?=htmlspecialchars($req['title'])?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=999999999999">
</head>
<body style="background:#F5EDE2;margin:0;">
<div style="max-width:900px;margin:30px auto;padding:20px;">

    <div style="background:#5A3E2B;color:white;padding:30px;border-radius:15px;text-align:center;margin-bottom:30px;">
        <h2>Chat: <?=htmlspecialchars($req['title'])?></h2>
        <p>Points: <strong><?=$user['points']?></strong> | 
           <a href="../my_requests.php" style="color:white;">Back to Requests</a>
        </p>
    </div>

    <?php if($is_teacher && $req['status'] != 'completed'): ?>
    <div style="background:#fff8e0;padding:35px;border-radius:20px;text-align:center;border:4px solid #ff9800;margin:30px 0;">
        <form method="post">
            <button type="submit" name="offer_points" style="background:#8B4513;color:white;padding:20px 70px;font-size:1.8em;border:none;border-radius:15px;cursor:pointer;">
                Offer for 10 Campus Points
            </button>
        </form>
    </div>
    <?php endif; ?>

    <div style="background:white;height:520px;overflow-y:auto;padding:30px;border-radius:15px;border:3px solid #D7C1A3;margin:30px 0;" id="messages">
        <?php while($m = mysqli_fetch_assoc($messages)): ?>
            <div style="margin:18px 0;padding:20px;border-radius:25px;max-width:75%;word-wrap:break-word;
                        background:<?= $m['sender_id']==$user_id ? '#8B4513' : '#D7C1A3' ?>;
                        color:<?= $m['sender_id']==$user_id ? 'white' : '#3B2F2F' ?>;
                        margin-left:<?= $m['sender_id']==$user_id ? 'auto' : '0' ?>;">
                <strong><?=htmlspecialchars($m['username'])?>:</strong><br>
                <?=nl2br(htmlspecialchars($m['message']))?>
                <br><small><?=date("M d H:i", strtotime($m['sent_at']))?></small>

                <?php if(
                    $m['sender_id'] != $user_id && 
                    stripos($m['message'], '10 Campus Points') !== false &&
                    $user['points'] >= 10 &&
                    $req['status'] != 'completed'
                ): ?>
                    <div style="margin-top:20px;">
                        <form method="post">
                            <button type="submit" name="pay_points" style="background:#4CAF50;color:white;padding:16px 40px;font-size:1.5em;border:none;border-radius:15px;cursor:pointer;">
                                Pay 10 Campus Points Now
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <form method="post">
        <textarea name="msg" placeholder="Type your message here..." required style="width:100%;height:150px;padding:20px;border:3px solid #D7C1A3;border-radius:15px;font-size:1.2em;"></textarea>
        <button type="submit" style="width:100%;padding:20px;margin-top:15px;background:#5A3E2B;color:white;font-size:1.6em;border:none;border-radius:15px;cursor:pointer;">
            Send Message
        </button>
    </form>
</div>

<script>
    document.getElementById('messages').scrollTop = document.getElementById('messages').scrollHeight;
</script>
</body>
</html>