<?php
require_once 'config.php';
requireLogin();

// Handle check-in/check-out
if (isset($_POST['check_in'])) {
    $member_id = sanitize($_POST['member_id']);
    $today = date('Y-m-d');
    
    // Check if already checked in today
    $check_sql = "SELECT id FROM attendance WHERE member_id='$member_id' AND attendance_date='$today'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO attendance (member_id, attendance_date, check_in_time) 
                VALUES ('$member_id', '$today', NOW())";
        mysqli_query($conn, $sql);
        $success = "Checked in successfully!";
    } else {
        $error = "Already checked in today!";
    }
}

if (isset($_POST['check_out'])) {
    $attendance_id = sanitize($_POST['attendance_id']);
    $sql = "UPDATE attendance SET check_out_time=NOW() WHERE id='$attendance_id'";
    mysqli_query($conn, $sql);
    $success = "Checked out successfully!";
}

// Get today's attendance
$today = date('Y-m-d');
$attendance_sql = "SELECT a.*, m.full_name, m.phone 
                   FROM attendance a 
                   JOIN members m ON a.member_id = m.id 
                   WHERE a.attendance_date='$today' 
                   ORDER BY a.check_in_time DESC";
$attendance_result = mysqli_query($conn, $attendance_sql);

// Get active members for quick check-in
$active_sql = "SELECT * FROM members WHERE membership_expiry >= '$today' ORDER BY full_name";
$active_result = mysqli_query($conn, $active_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Nepal Gym</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">
            <h1>🏋️‍♂️ नेपाल जिम</h1>
        </div>
        <div class="user-info">
            <span>Welcome, <?php echo $_SESSION['full_name']; ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="sidebar">
        <nav class="nav-menu">
            <a href="members.php" class="nav-item"> Members</a>
            <a href="attendance.php" class="nav-item active">Attendance</a>
            <a href="payments.php" class="nav-item"> Payments</a>
            <a href="reports.php" class="nav-item">Reports</a>
        </nav>
    </div>
    
    <div class="main-content">
        <?php if(isset($success)): ?>
            <div class="success-alert"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="error-alert"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <h2>Today's Attendance (<?php echo date('F j, Y'); ?>)</h2>
            
            <div class="quick-checkin">
                <h3>Quick Check-in</h3>
                <form method="POST" class="inline-form">
                    <div class="form-group">
                        <select name="member_id" required>
                            <option value="">Select Member</option>
                            <?php while($member = mysqli_fetch_assoc($active_result)): ?>
                                <option value="<?php echo $member['id']; ?>">
                                    <?php echo htmlspecialchars($member['full_name']); ?> (<?php echo $member['phone']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" name="check_in" class="submit-btn">Check In</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="table-container" style="margin-top: 30px;">
            <div class="table-header">
                <h2>Today's Attendance Records</h2>
                <span>Total Present: <?php echo mysqli_num_rows($attendance_result); ?></span>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($attendance_result)): 
                        $duration = '';
                        if ($row['check_out_time']) {
                            $check_in = strtotime($row['check_in_time']);
                            $check_out = strtotime($row['check_out_time']);
                            $diff = $check_out - $check_in;
                            $hours = floor($diff / 3600);
                            $minutes = floor(($diff % 3600) / 60);
                            $duration = $hours . "h " . $minutes . "m";
                        }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo date('h:i A', strtotime($row['check_in_time'])); ?></td>
                        <td>
                            <?php echo $row['check_out_time'] ? date('h:i A', strtotime($row['check_out_time'])) : 'Not checked out'; ?>
                        </td>
                        <td><?php echo $duration; ?></td>
                        <td>
                            <?php if(!$row['check_out_time']): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="attendance_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="check_out" class="delete-btn">Check Out</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>