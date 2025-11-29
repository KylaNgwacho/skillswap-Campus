<?php
require_once "includes/config.php";
if (!is_logged_in()) redirect("login.php");

$user = current_user();

// Search & category filter
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$cat    = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$sql = "SELECT s.id, s.title, s.description, s.level, s.hours_per_session, s.category, s.location_type,
               u.username, u.profile_pic
        FROM skills s
        JOIN users u ON s.user_id = u.id
        WHERE 1=1";

if ($search !== '') {
    $search_esc = '%' . mysqli_real_escape_string($conn, $search) . '%';
    $sql .= " AND (s.title LIKE '$search_esc' OR s.description LIKE '$search_esc')";
}
if ($cat !== '') {
    $cat_esc = mysqli_real_escape_string($conn, $cat);
    $sql .= " AND s.category = '$cat_esc'";
}

$sql .= " ORDER BY s.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Skills – CampusSkillSwap</title>
    <link rel="stylesheet" href="assets/css/style.css?v=100">
    <style>
        .badge-online { background:#1b5e20; color:white; padding:8px 16px; border-radius:30px; font-weight:bold; }
        .badge-public { background:#e65100; color:white; padding:8px 16px; border-radius:30px; font-weight:bold; }
    </style>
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
    <h2 style="color:#5A3E2B;margin:50px 0 30px;text-align:center;">Find Someone to Teach You</h2>

    <!-- Search Bar -->
    <form method="GET" style="margin:40px 0;text-align:center;">
        <input type="text" name="q" placeholder="Search skills... (e.g. Calculus, Guitar, Python)" 
               value="<?=htmlspecialchars($search)?>" style="width:70%;max-width:500px;padding:16px;font-size:1.1em;">
        <br><br>
        <select name="cat" style="padding:14px;font-size:1em;">
            <option value="">All Categories</option>
            <option <?=($cat=='Academic')?'selected':''?>>Academic</option>
            <option <?=($cat=='Music')?'selected':''?>>Music</option>
            <option <?=($cat=='Sports')?'selected':''?>>Sports</option>
            <option <?=($cat=='Design')?'selected':''?>>Design</option>
            <option <?=($cat=='Languages')?'selected':''?>>Languages</option>
            <option <?=($cat=='Coding')?'selected':''?>>Coding</option>
            <option <?=($cat=='Other')?'selected':''?>>Other</option>
        </select>
        <button type="submit" class="btn" style="padding:14px 30px;margin-left:10px;">Search</button>
    </form>

    <!-- Skills Grid -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:30px;margin-top:20px;">
        <?php while($s = mysqli_fetch_assoc($result)): ?>
            <div class="card" style="padding:25px;">
                <img src="uploads/<?=$s['profile_pic']?>" class="profile-img" style="float:left;margin-right:18px;">
                <strong style="font-size:1.2em;"><?=htmlspecialchars($s['username'])?></strong><br><br>

                <h3 style="margin:15px 0;color:#5A3E2B;"><?=htmlspecialchars($s['title'])?></h3>
                <p style="color:#444;margin-bottom:20px;">
                    <?=nl2br(htmlspecialchars(substr($s['description'],0,120)))?>...
                </p>

                <div style="margin:15px 0;font-size:0.95em;color:#5A3E2B;">
                    Level: <strong><?=htmlspecialchars($s['level'] ?: 'Not set')?></strong><br>
                    Session: <strong><?=$s['hours_per_session']?> hour<?=$s['hours_per_session']>1?'s':''?></strong><br>
                    Category: <strong><?=$s['category']?></strong>
                </div>

                <!-- Location Badge -->
                <?php if($s['location_type'] === 'online_only'): ?>
                    <div class="badge-online">Online Only</div>
                <?php else: ?>
                    <div class="badge-public">In-Person (Public Places)</div>
                <?php endif; ?>

                <div style="margin-top:25px;">
                    <a href="skill.php?id=<?=$s['id']?>" class="btn" 
                       style="width:100%;text-align:center;padding:16px;font-size:1.2em;background:#4CAF50;">
                        Request This Skill
                    </a>
                </div>
                <div style="clear:both;"></div>
            </div>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <div style="grid-column:1/-1;text-align:center;padding:60px;">
                <h3>No skills found</h3>
                <p>Be the first to post one or try different search!</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>