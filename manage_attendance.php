<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Delete record
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM attendance WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['message'] = "Attendance record deleted successfully!";
    header("Location: manage_attendance.php");
    exit();
}

// Check out a member
if (isset($_GET['checkout'])) {
    $id = intval($_GET['checkout']);
    $current_time = date('Y-m-d H:i:s');
    $stmt = mysqli_prepare($conn, "UPDATE attendance SET check_out = ? WHERE id = ? AND check_out IS NULL");
    mysqli_stmt_bind_param($stmt, "si", $current_time, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['message'] = "Member checked out successfully!";
    header("Location: manage_attendance.php");
    exit();
}

// Show success message
if (isset($_SESSION['message'])) {
    $success_message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Get filter values
$date_filter = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : date('Y-m-d');
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Check if required columns exist
$columns_check = mysqli_query($conn, "SHOW COLUMNS FROM attendance");
$columns = [];
while ($col = mysqli_fetch_assoc($columns_check)) {
    $columns[] = $col['Field'];
}

// Check if we have required columns
$has_user_id = in_array('user_id', $columns);
$has_check_in = in_array('check_in', $columns);

// Initialize variables
$attendance = false;
$today_count = 0;
$active_sessions_count = 0;
$active_members_count = 0;

if ($has_user_id && $has_check_in) {
    // Build the main attendance query with improved error handling
    $attendance_query = "
        SELECT 
            a.*,
            u.username,
            u.username AS member_name,
            CONCAT(u.username, ' (', u.username, ')') AS display_name
        FROM attendance a
        LEFT JOIN users u ON a.user_id = u.id
        WHERE DATE(a.check_in) = '$date_filter'
    ";

    
    if ($search) {
        $attendance_query .= " AND (u.username LIKE '%$search%' OR u.member_name LIKE '%$search%')";
    }
    
    $attendance_query .= " ORDER BY a.check_in DESC";
    $attendance = mysqli_query($conn, $attendance_query);
    
    if (!$attendance) {
        // Query failed, show error
        $error = "Query failed: " . mysqli_error($conn);
    }
    
    // Get today's attendance count
    $today_count_query = "SELECT COUNT(*) as count FROM attendance WHERE DATE(check_in) = '$date_filter'";
    $today_count_result = mysqli_query($conn, $today_count_query);
    if ($today_count_result) {
        $row = mysqli_fetch_assoc($today_count_result);
        $today_count = $row['count'] ?? 0;
    }
    
    // Get active members count (for reference)
    $active_members_query = "SELECT COUNT(*) as count FROM users WHERE membership_status = 'active' OR membership_status IS NULL";
    $active_members_result = mysqli_query($conn, $active_members_query);
    if ($active_members_result) {
        $row = mysqli_fetch_assoc($active_members_result);
        $active_members_count = $row['count'] ?? 0;
    }
    
    // Get currently checked in members (no checkout time)
    $active_sessions_query = "SELECT COUNT(*) as count FROM attendance WHERE DATE(check_in) = '$date_filter' AND check_out IS NULL";
    $active_sessions_result = mysqli_query($conn, $active_sessions_query);
    if ($active_sessions_result) {
        $row = mysqli_fetch_assoc($active_sessions_result);
        $active_sessions_count = $row['count'] ?? 0;
    }
} else {
    $error = "Database structure incomplete. Missing required columns in attendance table.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Attendance - FitLife Gym</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Poppins", sans-serif;
            background: #f5f6fa;
            color: #2c3e50;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: #2c3e50;
            padding: 20px;
            overflow-y: auto;
        }
        
        .sidebar .brand {
            color: #00e676;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .sidebar nav a {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #00e676;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
        }
        
        .btn {
            padding: 10px 20px;
            background: #00e676;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            display: inline-block;
        }
        
        .btn:hover {
            background: #03c95e;
        }
        
        .btn-checkout {
            padding: 8px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 12px;
            margin-right: 5px;
        }
        
        .btn-checkout:hover {
            background: #2980b9;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stats-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stats-card h3 {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stats-card .number {
            font-size: 48px;
            font-weight: 800;
            color: #00e676;
            margin-bottom: 10px;
        }
        
        .stats-card .subtext {
            font-size: 14px;
            color: #95a5a6;
        }
        
        .content-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .search-filter input,
        .search-filter select {
            padding: 10px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 5px;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
        }
        
        .search-filter input[type="text"] {
            flex: 1;
            min-width: 200px;
        }
        
        .search-filter button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th {
            background: #ecf0f1;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-present {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-absent {
            background: #f8d7da;
            color: #721c24;
        }
        
        .badge-checkedin {
            background: #cce5ff;
            color: #004085;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            font-size: 12px;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .no-data i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #bdc3c7;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .alert-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: inherit;
        }
        
        .fix-link {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }
        
        .fix-link:hover {
            background: #2980b9;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .search-filter {
                flex-direction: column;
                align-items: stretch;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
            <a href="manage_members.php"><i class="fas fa-users"></i> Members</a>
            <a href="manage_trainers.php"><i class="fas fa-dumbbell"></i> Trainers</a>
            <a href="manage_payments.php"><i class="fas fa-credit-card"></i> Payments</a>
            <a href="manage_attendance.php" class="active"><i class="fas fa-clipboard-check"></i> Attendance</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="logout.php" style="margin-top: 30px; background: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-clipboard-check"></i> Manage Attendance</h1>
            <div>
                <a href="mark_attendance.php" class="btn"><i class="fas fa-plus-circle"></i> Mark Attendance</a>
            </div>
        </div>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success" id="success-message">
                <span><i class="fas fa-check-circle"></i> <?php echo $success_message; ?></span>
                <button class="alert-close" onclick="document.getElementById('success-message').style.display='none'">&times;</button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <span><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></span>
                <a href="fix_database.php" class="fix-link">Fix Database</a>
            </div>
        <?php endif; ?>
        
        <div class="stats-container">
            <div class="stats-card">
                <h3>Today's Attendance</h3>
                <div class="number"><?php echo $today_count; ?></div>
                <div class="subtext"><?php echo date('M d, Y', strtotime($date_filter)); ?></div>
            </div>
            
            <div class="stats-card">
                <h3>Active Sessions</h3>
                <div class="number"><?php echo $active_sessions_count; ?></div>
                <div class="subtext">Currently Checked In</div>
            </div>
            
            <div class="stats-card">
                <h3>Active Members</h3>
                <div class="number"><?php echo $active_members_count; ?></div>
                <div class="subtext">Total Active Members</div>
            </div>
        </div>
        
        <div class="content-section">
            <form method="GET" class="search-filter">
                <input type="text" name="search" placeholder="Search by member name or username..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <input type="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                <button type="submit" class="btn"><i class="fas fa-search"></i> Filter</button>
                <a href="manage_attendance.php" class="btn" style="background: #95a5a6;">Reset</a>
            </form>
            
            <?php if ($has_user_id && $has_check_in): ?>
                <?php if ($attendance && mysqli_num_rows($attendance) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Member</th>
                                <th>Check In Time</th>
                                <th>Check Out Time</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($record = mysqli_fetch_assoc($attendance)): 
                                // Calculate duration safely
                                $duration = '-';
                                $status = 'Unknown';
                                
                                if (!empty($record['check_in'])) {
                                    if (!empty($record['check_out'])) {
                                        // Both check-in and check-out exist
                                        try {
                                            $check_in = new DateTime($record['check_in']);
                                            $check_out = new DateTime($record['check_out']);
                                            $duration_interval = $check_in->diff($check_out);
                                            $hours = $duration_interval->h;
                                            $minutes = $duration_interval->i;
                                            $duration = $hours . 'h ' . $minutes . 'm';
                                            $status = 'Completed';
                                        } catch (Exception $e) {
                                            $duration = 'Error';
                                            $status = 'Error';
                                        }
                                    } else {
                                        // Only check-in exists (active session)
                                        try {
                                            $check_in = new DateTime($record['check_in']);
                                            $now = new DateTime();
                                            $duration_interval = $check_in->diff($now);
                                            $hours = $duration_interval->h;
                                            $minutes = $duration_interval->i;
                                            $duration = $hours . 'h ' . $minutes . 'm (active)';
                                            $status = 'Checked In';
                                        } catch (Exception $e) {
                                            $duration = 'Active';
                                            $status = 'Checked In';
                                        }
                                    }
                                }
                            ?>
                                <tr>
                                    <td><?php echo $record['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($record['member_name'] ?? $record['username'] ?? 'Unknown Member'); ?></strong><br>
                                        <small style="color: #7f8c8d;">
                                            @<?php echo htmlspecialchars($record['username'] ?? 'N/A'); ?>
                                            (ID: <?php echo $record['user_id']; ?>)
                                        </small>
                                    </td>
                                    <td>
                                        <?php if (!empty($record['check_in'])): ?>
                                            <?php echo date('h:i A', strtotime($record['check_in'])); ?><br>
                                            <small style="color: #7f8c8d;"><?php echo date('M d', strtotime($record['check_in'])); ?></small>
                                        <?php else: ?>
                                            <span style="color: #e74c3c;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($record['check_out'])): ?>
                                            <?php echo date('h:i A', strtotime($record['check_out'])); ?><br>
                                            <small style="color: #7f8c8d;"><?php echo date('M d', strtotime($record['check_out'])); ?></small>
                                        <?php else: ?>
                                            <span style="color: #e74c3c; font-style: italic;">Not checked out</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $duration; ?></td>
                                    <td>
                                        <?php if ($status === 'Completed'): ?>
                                            <span class="badge badge-present">Completed</span>
                                        <?php elseif ($status === 'Checked In'): ?>
                                            <span class="badge badge-checkedin">Checked In</span>
                                        <?php else: ?>
                                            <span class="badge badge-absent"><?php echo $status; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (empty($record['check_out'])): ?>
                                            <a href="manage_attendance.php?checkout=<?php echo $record['id']; ?>" 
                                               class="btn-checkout" 
                                               onclick="return confirm('Mark checkout for <?php echo htmlspecialchars($record['member_name'] ?? $record['username'] ?? 'this member'); ?>?')">
                                               <i class="fas fa-sign-out-alt"></i> Check Out
                                            </a>
                                        <?php endif; ?>
                                        <a href="manage_attendance.php?delete=<?php echo $record['id']; ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this record?')">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-clipboard"></i>
                        <h3>No Attendance Records Found</h3>
                        <p>No attendance data for <?php echo date('M d, Y', strtotime($date_filter)); ?></p>
                        <a href="mark_attendance.php" class="btn" style="margin-top: 20px;">
                            <i class="fas fa-plus-circle"></i> Mark Attendance Now
                        </a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-database" style="color: #e74c3c;"></i>
                    <h3>Database Structure Issue</h3>
                    <p>The attendance table is missing required columns.</p>
                    <p>Please run the SQL queries below in phpMyAdmin:</p>
                    <div style="background: #2c3e50; color: #00e676; padding: 15px; border-radius: 5px; margin: 20px 0; font-family: monospace; text-align: left; overflow-x: auto;">
                        ALTER TABLE attendance ADD COLUMN IF NOT EXISTS user_id INT;<br>
                        UPDATE attendance SET user_id = 1 WHERE user_id IS NULL;<br>
                        ALTER TABLE attendance MODIFY COLUMN user_id INT NOT NULL;<br>
                        ALTER TABLE attendance ADD COLUMN IF NOT EXISTS check_in DATETIME;<br>
                        ALTER TABLE attendance ADD COLUMN IF NOT EXISTS check_out DATETIME;<br>
                        ALTER TABLE users ADD COLUMN IF NOT EXISTS member_name VARCHAR(100);<br>
                        UPDATE users SET member_name = username WHERE member_name IS NULL;
                    </div>
                    <a href="fix_database.php" class="btn" style="background: #3498db;">
                        <i class="fas fa-tools"></i> Auto-Fix Database
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Auto-refresh page every 60 seconds to update active sessions
        setTimeout(function() {
            location.reload();
        }, 60000);
        
        // Auto-hide success message after 5 seconds
        setTimeout(function() {
            var successMsg = document.getElementById('success-message');
            if (successMsg) {
                successMsg.style.display = 'none';
            }
        }, 5000);
    </script>
</body>
</html>