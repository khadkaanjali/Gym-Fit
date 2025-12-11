<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Handle Check-In
if (isset($_POST['check_in'])) {
    $check_in_time = date('Y-m-d H:i:s');
    // Check if already checked in today
    $check_query = "SELECT * FROM attendance WHERE user_id='$user_id' AND DATE(check_in_time) = CURDATE() AND check_out_time IS NULL";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "You are already checked in today!";
    } else {
        $insert_query = "INSERT INTO attendance (user_id, check_in_time) VALUES ('$user_id', '$check_in_time')";
        if (mysqli_query($conn, $insert_query)) {
            $success = "Checked in successfully!";
        } else {
            $error = "Error checking in: " . mysqli_error($conn);
        }
    }
}

// Handle Check-Out
if (isset($_POST['check_out'])) {
    $attendance_id = mysqli_real_escape_string($conn, $_POST['attendance_id']);
    $check_out_time = date('Y-m-d H:i:s');
    $update_query = "UPDATE attendance SET check_out_time='$check_out_time' WHERE id='$attendance_id' AND user_id='$user_id'";
    if (mysqli_query($conn, $update_query)) {
        $success = "Checked out successfully!";
    } else {
        $error = "Error checking out: " . mysqli_error($conn);
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM attendance WHERE id='$delete_id' AND user_id='$user_id'";
    if (mysqli_query($conn, $delete_query)) {
        $success = "Attendance record deleted successfully!";
    } else {
        $error = "Error deleting record: " . mysqli_error($conn);
    }
}

// Check if user is currently checked in
$current_checkin_query = "SELECT * FROM attendance WHERE user_id='$user_id' AND check_out_time IS NULL ORDER BY check_in_time DESC LIMIT 1";
$current_checkin_result = mysqli_query($conn, $current_checkin_query);
$current_checkin = mysqli_fetch_assoc($current_checkin_result);

// Get attendance records
$attendance_query = "SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY check_in_time DESC";
$attendance_result = mysqli_query($conn, $attendance_query);

// Get statistics
$total_visits = mysqli_num_rows($attendance_result);
$current_month = date('Y-m');
$month_visits_query = "SELECT COUNT(*) as count FROM attendance WHERE user_id='$user_id' AND DATE_FORMAT(check_in_time, '%Y-%m') = '$current_month'";
$month_visits_result = mysqli_query($conn, $month_visits_query);
$month_visits = mysqli_fetch_assoc($month_visits_result)['count'];

// Calculate average duration
$avg_duration_query = "SELECT AVG(TIMESTAMPDIFF(MINUTE, check_in_time, check_out_time)) as avg_duration FROM attendance WHERE user_id='$user_id' AND check_out_time IS NOT NULL";
$avg_duration_result = mysqli_query($conn, $avg_duration_query);
$avg_duration = mysqli_fetch_assoc($avg_duration_result)['avg_duration'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance - FitLife Gym</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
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
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-icon { font-size: 40px; margin-bottom: 10px; }
        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #00e676;
            margin-bottom: 5px;
        }
        .checkin-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .btn {
            padding: 15px 40px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-danger { background: #e74c3c; }
        .btn-small { padding: 8px 16px; font-size: 14px; }
        .attendance-table {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
        }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .action-buttons { display: flex; gap: 10px; }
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
            <a href="logout.php" style="padding: 8px 20px; background: #e74c3c; color: white; border-radius: 8px;">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1> My Attendance</h1>
            <p>Track your gym visits and workout duration</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $total_visits; ?></div>
                <div>Total Visits</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $month_visits; ?></div>
                <div>This Month</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $avg_duration ? round($avg_duration) : 0; ?> min</div>
                <div>Avg Duration</div>
            </div>
        </div>
        
        <div class="checkin-section">
            <?php if ($current_checkin): ?>
                <div style="font-size: 24px; font-weight: 600; color: #27ae60; margin-bottom: 20px;">
                     Currently Checked In
                </div>
                <p>Checked in at: <?php echo date('g:i A', strtotime($current_checkin['check_in_time'])); ?></p>
                <form method="POST" style="margin-top: 20px;">
                    <input type="hidden" name="attendance_id" value="<?php echo $current_checkin['id']; ?>">
                    <button type="submit" name="check_out" class="btn btn-danger">Check Out Now</button>
                </form>
            <?php else: ?>
                <div style="font-size: 24px; font-weight: 600; color: #e74c3c; margin-bottom: 20px;">
                     Not Checked In
                </div>
                <p>Ready to start your workout?</p>
                <form method="POST" style="margin-top: 20px;">
                    <button type="submit" name="check_in" class="btn">Check In Now</button>
                </form>
            <?php endif; ?>
        </div>
        
        <div class="attendance-table">
            <h2>Attendance History</h2>
            <?php if ($attendance_result && mysqli_num_rows($attendance_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($record = mysqli_fetch_assoc($attendance_result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($record['check_in_time'])); ?></td>
                            <td><?php echo date('g:i A', strtotime($record['check_in_time'])); ?></td>
                            <td>
                                <?php 
                                if ($record['check_out_time']) {
                                    echo date('g:i A', strtotime($record['check_out_time']));
                                } else {
                                    echo '<span style="color: #f39c12;">In Progress</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($record['check_out_time']) {
                                    $duration = round((strtotime($record['check_out_time']) - strtotime($record['check_in_time'])) / 60);
                                    echo $duration . " min";
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="?delete=<?php echo $record['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this record?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #7f8c8d; padding: 40px;">No attendance records found. Start by checking in!</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>