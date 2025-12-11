<?php
require_once 'config.php';
check_login();

// Only regular users can access this page
if (is_admin()) {
    header("Location: admin.php");
    exit();
}

// Get user's information
$user_id = $_SESSION['user_id'];
$user_sql = "SELECT * FROM users WHERE id='$user_id'";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Nepal Gym</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="container header-content">
            <div class="logo">
                <span>🏋️</span> Nepal Gym
            </div>
            <ul class="nav-menu">
                <li><a href="user.php">Dashboard</a></li>
                <li><a href="user.php?page=profile">My Profile</a></li>
                <li><a href="user.php?page=attendance">My Attendance</a></li>
                <li><a href="user.php?page=payments">My Payments</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo $_SESSION['fullname']; ?></h1>
            <p>Member Dashboard</p>
        </div>

        <!-- User Info Card -->
        <div class="card-container">
            <div class="card">
                <h3>My Information</h3>
                <p><strong>Name:</strong> <?php echo $user['fullname']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
                <p><strong>Member Since:</strong> <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div class="card">
                <h3>Gym Schedule</h3>
                <p><strong>Open Time:</strong> 5:00 AM - 10:00 PM</p>
                <p><strong>Days:</strong> Everyday</p>
                <p><strong>Location:</strong> Kathmandu, Nepal</p>
                <p><strong>Contact:</strong> 01-4000000</p>
            </div>
        </div>

        <!-- Quick Actions for User -->
        <div class="table-container">
            <h2>Quick Actions</h2>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="user.php?page=profile" class="btn">Update Profile</a>
                <a href="user.php?page=attendance" class="btn btn-success">View Attendance</a>
                <a href="user.php?page=payments" class="btn btn-warning">View Payments</a>
            </div>
        </div>

        <!-- Gym Announcements -->
        <div class="table-container">
            <h2>Gym Announcements</h2>
            <div class="message info">
                <h4>🏆 Fitness Competition</h4>
                <p>Annual fitness competition on Dec 25. Register now!</p>
            </div>
            
            <div class="message info">
                <h4>📅 Holiday Notice</h4>
                <p>Gym will be closed on Dashain (Oct 10-15)</p>
            </div>
            
            <div class="message info">
                <h4>🆕 New Equipment</h4>
                <p>New treadmill and weight machines installed!</p>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="table-container">
            <h2>Need Help?</h2>
            <p>Contact Gym Management:</p>
            <p>📞 Phone: 01-4000000, 9800000000</p>
            <p>📧 Email: info@nepalgym.com</p>
            <p>📍 Location: Kathmandu, Nepal</p>
        </div>
    </div>
</body>
</html>