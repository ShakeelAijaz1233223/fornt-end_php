<?php
// massages.php
session_start();
$host = "localhost";
$db = "home";
$user = "root";
$pass = "";

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle AJAX actions
if (isset($_POST['action'])) {
    $massage_id = intval($_POST['massage_id']);
    $user_id = intval($_SESSION['user_id']); // Assume user is logged in

    if ($_POST['action'] === 'like') {
        $conn->query("UPDATE massages SET likes = likes + 1 WHERE id = $massage_id");
        echo "liked";
    }
    if ($_POST['action'] === 'report') {
        $conn->query("UPDATE massages SET reports = reports + 1 WHERE id = $massage_id");
        echo "reported";
    }
    if ($_POST['action'] === 'commit' && isset($_POST['comment'])) {
        $comment = $conn->real_escape_string($_POST['comment']);
        $conn->query("INSERT INTO massage_commits (massage_id, user_id, comment) VALUES ($massage_id, $user_id, '$comment')");
        echo "committed";
    }
    exit;
}

// Fetch massages
$result = $conn->query("SELECT m.*, u.name FROM massages m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Massages</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h1>Massages</h1>

<div id="massages">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="massage" data-id="<?= $row['id'] ?>">
            <p><strong><?= htmlspecialchars($row['name']) ?>:</strong> <?= htmlspecialchars($row['message']) ?></p>
            <p>Likes: <span class="likes"><?= $row['likes'] ?></span> | Reports: <span class="reports"><?= $row['reports'] ?></span></p>
            <button class="like">Like</button>
            <button class="report">Report</button>
            <br>
            <input type="text" class="commit-comment" placeholder="Add a comment">
            <button class="commit">Commit</button>
        </div>
        <hr>
    <?php endwhile; ?>
</div>

<script>
$(document).ready(function() {
    $('.like').click(function() {
        let div = $(this).closest('.massage');
        let id = div.data('id');
        $.post('massages.php', {action: 'like', massage_id: id}, function() {
            let likes = div.find('.likes');
            likes.text(parseInt(likes.text()) + 1);
        });
    });

    $('.report').click(function() {
        let div = $(this).closest('.massage');
        let id = div.data('id');
        $.post('massages.php', {action: 'report', massage_id: id}, function() {
            let reports = div.find('.reports');
            reports.text(parseInt(reports.text()) + 1);
        });
    });

    $('.commit').click(function() {
        let div = $(this).closest('.massage');
        let id = div.data('id');
        let comment = div.find('.commit-comment').val();
        if (comment.trim() === '') return alert("Comment cannot be empty");
        $.post('massages.php', {action: 'commit', massage_id: id, comment: comment}, function() {
            alert("Comment committed!");
            div.find('.commit-comment').val('');
        });
    });
});
</script>
</body>
</html>
