<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- ========== SIDEBAR ========== -->
<div class="sidebar">
    <div class="logo">UserPanel</div>

    <a href="dashboard.php" class="active">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="user_profile.php">
        <i class="fa fa-user"></i> My Profile
    </a>

    <a href="massage.php">
        <i class="fa fa-envelope"></i> Messages
    </a>

    <a href="settings.php">
        <i class="fa fa-gear"></i> Settings
    </a>

    <a href="logout.php" class="logout">
        <i class="fa fa-sign-out"></i> Logout
    </a>
</div>

<!-- ========== MAIN CONTENT ========== -->
<div class="main">

    <!-- TOP BAR -->
    <div class="topbar">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?> 👋</h2>

        <div class="user">
            <img src="https://i.pravatar.cc/40" alt="User">
            <span>USER</span>
        </div>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="cards">
        <div class="card">
            <h3>Profile Views</h3>
            <p>1,245</p>
        </div>

        <div class="card">
            <h3>Messages</h3>
            <p>18</p>
        </div>

        <div class="card">
            <h3>Reviews</h3>
            <p>07</p>
        </div>

        <div class="card">
            <h3>Notifications</h3>
            <p>12</p>
        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="section">
        <h2>Recent Activities</h2>

        <table>
            <tr>
                <th>Date</th>
                <th>Activity</th>
                <th>Status</th>
            </tr>

            <tr>
                <td>12 Jan</td>
                <td>Profile Updated</td>
                <td class="success">Completed</td>
            </tr>

            <tr>
                <td>11 Jan</td>
                <td>Password Changed</td>
                <td class="success">Completed</td>
            </tr>

            <tr>
                <td>10 Jan</td>
                <td>New Message</td>
                <td class="pending">Pending</td>
            </tr>
        </table>
    </div>

    <!-- INFO -->
    <div class="section">
        <h2>Dashboard Overview</h2>
        <p>
            This user dashboard allows you to manage your profile, track activities,
            read messages, and stay updated with system notifications.
            The interface is designed for simplicity, speed, and clarity.
        </p>
    </div>

</div>

</body>
</html>
