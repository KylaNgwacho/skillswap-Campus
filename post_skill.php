<?php
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$user = current_user();
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level       = $_POST['level'] ?? '';
    $hours       = (float)($_POST['hours'] ?? 1);
    $category    = $_POST['category'] ?? '';
    $location    = $_POST['location_type'] ?? 'online_only';

    if (empty($title) || empty($description) || empty($level) || empty($category)) {
        $error = "Please fill all fields";
    } else {
        $title       = mysqli_real_escape_string($conn, $title);
        $description = mysqli_real_escape_string($conn, $description);
        $level       = mysqli_real_escape_string($conn, $level);
        $category    = mysqli_real_escape_string($conn, $category);
        $location    = mysqli_real_escape_string($conn, $location);

        $sql = "INSERT INTO skills 
                (user_id, title, description, category, hours_per_session, level, location_type) 
                VALUES ({$user['id']}, '$title', '$description', '$category', $hours, '$level', '$location')";

        if (mysqli_query($conn, $sql)) {
            $success = "Skill posted successfully! Students can now request it";
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Skill – CampusSkillSwap</title>
    <link rel="stylesheet" href="assets/css/style.css?v=50">
</head>
<body>
<header>
    <div class="container">
        <h1>CampusSkillSwap</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="browse.php">Browse</a>
            <a href="post_skill.php">Post Skill</a>
            <a href="my_requests.php">Requests</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <h2 style="color:#5A3E2B;margin:50px 0 30px;text-align:center;">Post Your Skill (100% Free)</h2>

    <?php if($success): ?>
        <div style="background:#d4edda;color:#155724;padding:20px;border-radius:12px;text-align:center;font-weight:bold;margin:20px 0;">
            <?=$success?>
        </div>
    <?php endif; ?>

    <?php if($error): ?>
        <div style="background:#f8d7da;color:#721c24;padding:20px;border-radius:12px;margin:20px 0;">
            <?=$error?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <input type="text" name="title" placeholder="Skill Title (e.g. Calculus, Guitar, Python)" required maxlength="100">

            <textarea name="description" rows="6" placeholder="What can you teach? Be clear and friendly :)" required></textarea>

            <select name="level" required>
                <option value="">Your Teaching Level</option>
                <option>Beginner Friendly</option>
                <option>Intermediate</option>
                <option>Expert</option>
            </select>

            <select name="hours" required>
                <option value="">How long is one session?</option>
                <?php for($i=0.5; $i<=4; $i+=0.5): ?>
                    <option value="<?=$i?>"><?=$i?> hour<?=$i>1?'s':''?></option>
                <?php endfor; ?>
            </select>

            <select name="category" required>
                <option value="">Category</option>
                <option>Academic</option>
                <option>Music</option>
                <option>Sports</option>
                <option>Design</option>
                <option>Languages</option>
                <option>Coding</option>
                <option>Other</option>
            </select>

            <p style="font-weight:bold;margin:35px 0 15px;">Where will you teach?</p>
            <label style="display:block;background:#e8f5e8;padding:20px;border-radius:12px;margin:12px 0;">
                <input type="radio" name="location_type" value="online_only" checked required>
                <strong>Online Only</strong> (Zoom, Google Meet, WhatsApp)
            </label>
            <label style="display:block;background:#fff3e0;padding:20px;border-radius:12px;margin:12px 0;">
                <input type="radio" name="location_type" value="public_place">
                <strong>In-Person</strong> – Public places only (library, café, field)
            </label>

            <button type="submit" class="btn" style="width:100%;padding:22px;font-size:1.7em;margin-top:40px;background:#4CAF50;">
                Post Skill – Free Barter
            </button>
        </form>
    </div>
</div>
</body>
</html>