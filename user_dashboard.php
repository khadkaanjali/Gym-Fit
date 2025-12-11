<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];

// Get user data
$user_query = "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($conn, $username) . "'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("User not found in database");
}

// Get current membership
$membership_query = "SELECT * FROM memberships 
                    WHERE user_id='" . $user['id'] . "' 
                    AND payment_status='paid'
                    ORDER BY end_date DESC LIMIT 1";
$membership_result = mysqli_query($conn, $membership_query);
$current_membership = mysqli_fetch_assoc($membership_result);

// Get attendance this month
$current_month = date('Y-m');
$attendance_month_query = "SELECT COUNT(DISTINCT DATE(check_in_time)) as attendance_count 
                          FROM attendance 
                          WHERE user_id='" . $user['id'] . "' 
                          AND DATE_FORMAT(check_in_time, '%Y-%m') = '$current_month'";
$attendance_month_result = mysqli_query($conn, $attendance_month_query);
$attendance_month = mysqli_fetch_assoc($attendance_month_result);

// Get workout streak
$streak_query = "WITH consecutive_days AS (
    SELECT DATE(check_in_time) as workout_date,
           DATE(check_in_time) - INTERVAL ROW_NUMBER() OVER (ORDER BY DATE(check_in_time)) DAY as grp
    FROM attendance
    WHERE user_id='" . $user['id'] . "'
    GROUP BY DATE(check_in_time)
)
SELECT COUNT(*) as streak_length,
       MAX(workout_date) as last_workout
FROM consecutive_days
GROUP BY grp
ORDER BY streak_length DESC
LIMIT 1";
$streak_result = mysqli_query($conn, $streak_query);
$streak_data = mysqli_fetch_assoc($streak_result);

// Get last visit
$last_visit_query = "SELECT MAX(check_in_time) as last_visit 
                     FROM attendance 
                     WHERE user_id='" . $user['id'] . "'";
$last_visit_result = mysqli_query($conn, $last_visit_query);
$last_visit = mysqli_fetch_assoc($last_visit_result);

// Get recent payments
$recent_payments_query = "SELECT p.*, m.package_name 
                         FROM payments p 
                         LEFT JOIN memberships m ON p.membership_id = m.id 
                         WHERE p.user_id='" . $user['id'] . "' 
                         ORDER BY p.payment_date DESC 
                         LIMIT 3";
$recent_payments_result = mysqli_query($conn, $recent_payments_query);

// Get upcoming classes
$upcoming_classes_query = "SELECT * FROM classes 
                          WHERE class_date >= CURDATE() 
                          ORDER BY class_date ASC, class_time ASC 
                          LIMIT 3";
$upcoming_classes_result = mysqli_query($conn, $upcoming_classes_query);

// Get total workouts
$total_workouts_query = "SELECT COUNT(*) as total FROM workouts WHERE user_id='" . $user['id'] . "'";
$total_workouts_result = mysqli_query($conn, $total_workouts_query);
$total_workouts = mysqli_fetch_assoc($total_workouts_result);

// Get total calories burned (estimated)
$calories_query = "SELECT SUM(duration * 10) as calories_burned FROM workouts WHERE user_id='" . $user['id'] . "'";
$calories_result = mysqli_query($conn, $calories_query);
$calories_burned = mysqli_fetch_assoc($calories_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - FitLife Gym</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #2c3e50;
        }
        
        .navbar {
            background: rgba(255,255,255,0.95);
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar .brand {
            color: #00e676;
            font-size: 24px;
            font-weight: 800;
        }
        
        .navbar nav a {
            color: #2c3e50;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .navbar nav a:hover {
            color: #00e676;
        }
        
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .welcome-section h1 {
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .welcome-section p {
            color: #7f8c8d;
            font-size: 18px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: linear-gradient(135deg, #00e676, #03c95e);
            color: white;
        }
        
        .stat-title {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-details {
            font-size: 14px;
            color: #95a5a6;
        }
        
        .membership-status {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .membership-status .stat-value {
            color: white;
        }
        
        .membership-status .stat-title {
            color: rgba(255,255,255,0.8);
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .status-active {
            background: rgba(0,230,118,0.2);
            color: #00e676;
        }
        
        .status-expired {
            background: rgba(231,76,60,0.2);
            color: #e74c3c;
        }
        
        .status-warning {
            background: rgba(241,196,15,0.2);
            color: #f1c40f;
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .action-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .action-icon {
            font-size: 48px;
            margin-bottom: 20px;
            color: #00e676;
        }
        
        .action-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .action-description {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            font-size: 16px;
        }
        
        .btn:hover {
            background: #03c95e;
        }
        
        .btn-small {
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-secondary {
            background: #95a5a6;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .recent-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .recent-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .recent-card h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 24px;
            border-bottom: 3px solid #00e676;
            padding-bottom: 10px;
        }
        
        .recent-item {
            padding: 15px 0;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .recent-item:last-child {
            border-bottom: none;
        }
        
        .item-info h4 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .item-info p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .item-amount {
            font-weight: 600;
            font-size: 18px;
            color: #00e676;
        }
        
        .no-data {
            text-align: center;
            color: #7f8c8d;
            padding: 30px;
            font-style: italic;
        }
        
        .progress-bar {
            height: 8px;
            background: #ecf0f1;
            border-radius: 4px;
            margin-top: 10px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #00e676, #03c95e);
            border-radius: 4px;
            transition: width 0.3s;
        }
        
        .progress-warning {
            background: linear-gradient(90deg, #f1c40f, #e67e22);
        }
        
        .progress-danger {
            background: linear-gradient(90deg, #e74c3c, #c0392b);
        }
        
        .membership-info {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }
        
        .membership-info p {
            margin-bottom: 8px;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .quick-stat {
            text-align: center;
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        
        .quick-value {
            font-size: 24px;
            font-weight: 700;
            color: white;
        }
        
        .quick-label {
            font-size: 12px;
            color: rgba(255,255,255,0.8);
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="brand">FitLife Gym</div>
        <nav>
            <a href="user_dashboard.php">Dashboard</a>
            <a href="my_profile.php">My Profile</a>
            <a href="my_workouts.php">Workouts</a>
            <a href="my_attendance.php">Attendance</a>
            <a href="logout.php" class="btn btn-danger btn-small">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($user['username']); ?>! </h1>
            <p>Here's what's happening with your fitness journey today.</p>
        </div>
        
        <div class="stats-grid">
            <!-- Membership Status Card -->
            <div class="stat-card membership-status">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">MEMBERSHIP STATUS</div>
                        <div class="stat-value">
                            <?php 
                            if ($current_membership) {
                                echo htmlspecialchars($current_membership['package_name']);
                            } else {
                                echo "No Active Membership";
                            }
                            ?>
                        </div>
                    </div>
                    <!-- <div class="stat-icon"></div> -->
                </div>
                
                <?php if ($current_membership): ?>
                    <?php 
                    $end_date = strtotime($current_membership['end_date']);
                    $today = time();
                    $days_left = ceil(($end_date - $today) / (60 * 60 * 24));
                    ?>
                    <div class="quick-stats">
                        <div class="quick-stat">
                            <div class="quick-value"><?php echo $days_left; ?></div>
                            <div class="quick-label">Days Left</div>
                        </div>
                        <div class="quick-stat">
                            <div class="quick-value">Rs <?php echo number_format($current_membership['amount']); ?></div>
                            <div class="quick-label">Amount Paid</div>
                        </div>
                    </div>
                    
                    <div class="progress-bar">
                        <?php 
                        $membership_duration = ceil((strtotime($current_membership['end_date']) - strtotime($current_membership['start_date'])) / (60 * 60 * 24));
                        $progress_days = $membership_duration - $days_left;
                        $progress_percentage = ($progress_days / $membership_duration) * 100;
                        
                        $progress_class = '';
                        if ($days_left <= 3) {
                            $progress_class = 'progress-danger';
                        } elseif ($days_left <= 7) {
                            $progress_class = 'progress-warning';
                        }
                        ?>
                        <div class="progress-fill <?php echo $progress_class; ?>" style="width: <?php echo min($progress_percentage, 100); ?>%"></div>
                    </div>
                    
                    <div class="membership-info">
                        <p>Valid until: <?php echo date('M d, Y', $end_date); ?></p>
                        <p>
                            Status: 
                            <span class="status-badge 
                                <?php 
                                if ($days_left <= 0) {
                                    echo 'status-expired';
                                } elseif ($days_left <= 3) {
                                    echo 'status-warning';
                                } else {
                                    echo 'status-active';
                                }
                                ?>">
                                <?php 
                                if ($days_left <= 0) {
                                    echo 'EXPIRED';
                                } elseif ($days_left <= 3) {
                                    echo 'EXPIRING SOON';
                                } else {
                                    echo 'ACTIVE';
                                }
                                ?>
                            </span>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="membership-info">
                        <p>You don't have an active membership. Renew now to continue using the gym.</p>
                        <a href="renew_membership.php" class="btn">Renew Membership</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Attendance This Month Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">ATTENDANCE THIS MONTH</div>
                        <div class="stat-value"><?php echo $attendance_month['attendance_count'] ?? 0; ?> days</div>
                    </div>
                    <!-- <div class="stat-icon">hello</div> -->
                </div>
                <div class="stat-details">
                    <?php 
                    $days_in_month = date('t');
                    $attendance_percentage = ($attendance_month['attendance_count'] ?? 0) / $days_in_month * 100;
                    ?>
                    <p>Target: 20 days this month</p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo min($attendance_percentage, 100); ?>%"></div>
                    </div>
                </div>
            </div>
            
            <!-- Workout Streak Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">WORKOUT STREAK</div>
                        <div class="stat-value"><?php echo $streak_data['streak_length'] ?? 0; ?> days</div>
                    </div>
                    <!-- <div class="stat-icon"></div> -->
                </div>
                <div class="stat-details">
                    <?php if ($streak_data && $streak_data['last_workout']): ?>
                        <p>Last workout: <?php echo date('M d', strtotime($streak_data['last_workout'])); ?></p>
                        <?php 
                        $today = date('Y-m-d');
                        $last_workout = date('Y-m-d', strtotime($streak_data['last_workout']));
                        $days_since = (strtotime($today) - strtotime($last_workout)) / (60 * 60 * 24);
                        ?>
                        <?php if ($days_since > 1): ?>
                            <p style="color: #e74c3c;">Streak might be broken</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>Start your streak today!</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Last Visit Card -->
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">LAST VISIT</div>
                        <div class="stat-value">
                            <?php 
                            if ($last_visit['last_visit']) {
                                echo date('M d', strtotime($last_visit['last_visit']));
                            } else {
                                echo "Never";
                            }
                            ?>
                        </div>
                    </div>
                    <!-- <div class="stat-icon"></div> -->
                </div>
                <div class="stat-details">
                    <?php if ($last_visit['last_visit']): ?>
                        <p>Time: <?php echo date('g:i A', strtotime($last_visit['last_visit'])); ?></p>
                        <?php 
                        $last_visit_date = date('Y-m-d', strtotime($last_visit['last_visit']));
                        $today = date('Y-m-d');
                        $days_since = (strtotime($today) - strtotime($last_visit_date)) / (60 * 60 * 24);
                        ?>
                        <p>
                            <?php 
                            if ($days_since == 0) {
                                echo "Today";
                            } elseif ($days_since == 1) {
                                echo "Yesterday";
                            } else {
                                echo "$days_since days ago";
                            }
                            ?>
                        </p>
                    <?php else: ?>
                        <p>Time to start your fitness journey!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="action-grid">
            <div class="action-card" onclick="window.location.href='renew_membership.php'">
                <div class="action-icon"></div>
                <div class="action-title">Renew Membership</div>
                <div class="action-description">Extend or upgrade your gym membership plan</div>
                <a href="renew_membership.php" class="btn">Renew Now</a>
            </div>
            
            <div class="action-card" onclick="window.location.href='book_trainer.php'">
                <div class="action-icon"></div>
                <div class="action-title">Book Trainer</div>
                <div class="action-description">Schedule personal training sessions</div>
                <a href="book_trainer.php" class="btn">Book Now</a>
            </div>
            
            <div class="action-card" onclick="window.location.href='class_schedule.php'">
                <div class="action-icon"></div>
                <div class="action-title">View Classes</div>
                <div class="action-description">Browse and book fitness classes</div>
                <a href="class_schedule.php" class="btn">View Schedule</a>
            </div>
            
            <div class="action-card" onclick="window.location.href='my_payments.php'">
                <div class="action-icon"></div>
                <div class="action-title">Payment History</div>
                <div class="action-description">View your payment records and receipts</div>
                <a href="my_payments.php" class="btn">View History</a>
            </div>
        </div>
        
        <div class="recent-section">
            <!-- Recent Payments -->
            <div class="recent-card">
                <h2>Recent Payments</h2>
                <?php if ($recent_payments_result && mysqli_num_rows($recent_payments_result) > 0): ?>
                    <?php while($payment = mysqli_fetch_assoc($recent_payments_result)): ?>
                        <div class="recent-item">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($payment['package_name'] ?? 'Membership Fee'); ?></h4>
                                <p><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?> • <?php echo htmlspecialchars($payment['payment_method']); ?></p>
                            </div>
                            <div class="item-amount">Rs <?php echo number_format($payment['amount']); ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">No recent payments found</div>
                <?php endif; ?>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="my_payments.php" class="btn btn-secondary">View All Payments</a>
                </div>
            </div>
            
            <!-- Upcoming Classes -->
            <div class="recent-card">
                <h2>Upcoming Classes</h2>
                <?php if ($upcoming_classes_result && mysqli_num_rows($upcoming_classes_result) > 0): ?>
                    <?php while($class = mysqli_fetch_assoc($upcoming_classes_result)): ?>
                        <div class="recent-item">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($class['class_name']); ?></h4>
                                <p>
                                    <?php echo date('M d', strtotime($class['class_date'])); ?> • 
                                    <?php echo date('g:i A', strtotime($class['class_time'])); ?> • 
                                    <?php echo htmlspecialchars($class['instructor_name']); ?>
                                </p>
                            </div>
                            <div class="item-amount">
                                <span class="status-badge status-active" style="font-size: 10px; padding: 4px 8px;">
                                    <?php echo htmlspecialchars($class['class_type']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">No upcoming classes scheduled</div>
                <?php endif; ?>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="class_schedule.php" class="btn btn-secondary">View All Classes</a>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats Footer -->
        <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="text-align: center; padding: 15px;">
                    <div style="font-size: 28px; font-weight: 800; color: #00e676;"><?php echo $total_workouts['total']; ?></div>
                    <div style="color: #7f8c8d; font-size: 14px;">Total Workouts</div>
                </div>
                <div style="text-align: center; padding: 15px;">
                    <div style="font-size: 28px; font-weight: 800; color: #00e676;">
                        <?php 
                        if ($current_membership) {
                            echo $days_left ?? 0;
                        } else {
                            echo "0";
                        }
                        ?>
                    </div>
                    <div style="color: #7f8c8d; font-size: 14px;">Membership Days Left</div>
                </div>
                <div style="text-align: center; padding: 15px;">
                    <div style="font-size: 28px; font-weight: 800; color: #00e676;"><?php echo $streak_data['streak_length'] ?? 0; ?></div>
                    <div style="color: #7f8c8d; font-size: 14px;">Current Streak</div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-refresh dashboard every 60 seconds
        setTimeout(function() {
            location.reload();
        }, 60000);
        
        // Add click animations to cards
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
        
        // Display motivational message based on time
        const hour = new Date().getHours();
        let greeting;
        if (hour < 12) greeting = "Good morning";
        else if (hour < 18) greeting = "Good afternoon";
        else greeting = "Good evening";
        
        // Update welcome message
        document.querySelector('.welcome-section h1').textContent = `${greeting}, <?php echo htmlspecialchars($user['username']); ?>! `;
    </script>
</body>
</html>