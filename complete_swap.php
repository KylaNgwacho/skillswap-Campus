<?php
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$user = current_user();

if (isset($_GET['complete'])) {
    $request_id = (int)$_GET['complete'];
    
    $req = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT r.*, s.user_id AS teacher_id 
        FROM requests r 
        JOIN skills s ON r.skill_id = s.id 
        WHERE r.id = $request_id AND r.status = 'accepted'
    "));
    
    if ($req && $user['id'] == $req['teacher_id']) {
        $points = 10;
        
        mysqli_query($conn, "UPDATE users SET points = points + $points WHERE id = {$user['id']}");
        mysqli_query($conn, "INSERT INTO point_transactions (from_user, to_user, skill_id, points) 
                             VALUES ({$req['from_user']}, {$user['id']}, {$req['skill_id']}, $points)");
        mysqli_query($conn, "UPDATE requests SET status='completed' WHERE id=$request_id");
        
        echo "<script>alert('Swap completed! You earned $points Campus Points!'); window.location='my_requests.php';</script>";
        exit;
    }
}
redirect("my_requests.php");
?>