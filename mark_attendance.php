<?php
session_start();
include("inc.php");

// ------------------ AUTH CHECK ------------------
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// ------------------ ATTENDANCE FORM HANDLING ------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);
    $action  = $_POST['action'];
    $current_time = date('Y-m-d H:i:s');

    if ($action == 'checkin') {
        $stmt = mysqli_prepare($conn, 
            "INSERT INTO attendance (user_id, check_in_time) VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "is", $user_id, $current_time);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['message'] = "Check-in recorded successfully!";

    } else {
        $stmt = mysqli_prepare($conn, 
            "UPDATE attendance 
             SET check_out_time = ? 
             WHERE user_id = ? AND check_out_time IS NULL 
             ORDER BY check_in_time DESC LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "si", $current_time, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['message'] = "Check-out recorded successfully!";
    }

    header("Location: mark_attendance.php");
    exit();
}

// ------------------ FETCH MEMBERS ------------------
$members_query = "
    SELECT id, username, username AS display_name 
    FROM users 
    ORDER BY username
";
$members_result = mysqli_query($conn, $members_query);

if (!$members_result) {
    die('Members query error: ' . mysqli_error($conn));
}

// ------------------ FIXED QUERY: TODAY'S ATTENDANCE ------------------
$today_checkins_query = "
    SELECT a.*, u.username AS member_name
    FROM attendance a
    LEFT JOIN users u ON a.user_id = u.id
    WHERE DATE(a.check_in_time) = CURDATE()
    ORDER BY a.check_in_time DESC
";
$today_checkins = mysqli_query($conn, $today_checkins_query);

if (!$today_checkins) {
    die("Today's activity query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance - FitLife Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: #f5f6fa; 
            padding: 20px; 
            margin: 0;
        }
        .container { max-width: 1200px; margin: auto; }
        .header { 
            background: #2c3e50; 
            color: white; 
            padding: 20px; 
            border-radius: 10px 10px 0 0; 
            text-align: center;
        }
        .content { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 20px; 
            margin-top: 20px; 
        }
        @media (max-width: 768px) {
            .content { grid-template-columns: 1fr; }
        }
        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .member { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 15px; 
            border-bottom: 1px solid #eee; 
        }
        .member:last-child { border-bottom: none; }
        .btn {
            padding: 8px 15px; 
            border: none;
            border-radius: 5px; 
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-checkin { 
            background: #00e676; 
            color: #2c3e50; 
        }
        .btn-checkout { 
            background: #3498db; 
            color: white; 
        }
        .status-badge {
            padding: 5px 10px; 
            border-radius: 15px; 
            font-size: 12px;
            font-weight: 600;
        }
        .checked-in { 
            background: #d4edda; 
            color: #155724; 
        }
        .checked-out { 
            background: #cce5ff; 
            color: #004085; 
        }
        .back-link { 
            margin-top: 20px; 
            display: inline-block; 
            color: #3498db; 
            text-decoration: none; 
            font-weight: 500;
        }
        .back-link:hover { text-decoration: underline; }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-clipboard-check"></i> Mark Attendance</h1>
        <p><?php echo date('l, F j, Y'); ?></p>
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message"><?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?></div>
        <?php endif; ?>
    </div>

    <div class="content">
        <!-- ACTIVE MEMBERS LIST -->
        <div class="card">
            <h2>Active Members</h2>
            <?php if ($members_result && mysqli_num_rows($members_result) > 0): ?>
                <?php while($member = mysqli_fetch_assoc($members_result)): ?>
                    <?php
                    // FIXED: Use prepared statement for security and correct column name
                    $stmt = mysqli_prepare($conn, 
                        "SELECT id FROM attendance 
                         WHERE user_id = ? 
                         AND DATE(check_in_time) = CURDATE() 
                         AND check_out_time IS NULL"
                    );
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "i", $member['id']);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        $is_checked_in = $result && mysqli_num_rows($result) > 0;
                        mysqli_stmt_close($stmt);
                    } else {
                        $is_checked_in = false;
                    }
                    ?>
                    <div class="member">
                        <div>
                            <strong><?php echo htmlspecialchars($member['display_name']); ?></strong><br>
                            <small>@<?php echo htmlspecialchars($member['username']); ?></small>
                        </div>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="user_id" value="<?php echo $member['id']; ?>">
                            <?php if ($is_checked_in): ?>
                                <input type="hidden" name="action" value="checkout">
                                <button type="submit" class="btn btn-checkout">Check Out</button>
                                <span class="status-badge checked-in">Checked In</span>
                            <?php else: ?>
                                <input type="hidden" name="action" value="checkin">
                                <button type="submit" class="btn btn-checkin">Check In</button>
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No active members found.</p>
            <?php endif; ?>
        </div>

        <!-- TODAY'S ACTIVITY -->
        <div class="card">
            <h2>Today's Activity</h2>
            <?php if ($today_checkins && mysqli_num_rows($today_checkins) > 0): ?>
                <?php mysqli_data_seek($today_checkins, 0); // Reset result pointer ?>
                <?php while($record = mysqli_fetch_assoc($today_checkins)): ?>
                    <div class="member">
                        <div>
                            <strong><?php echo htmlspecialchars($record['member_name']); ?></strong><br>
                            <small>
                                <?php echo date('h:i A', strtotime($record['check_in_time'])); ?>
                                <?php if ($record['check_out_time']): ?>
                                    → <?php echo date('h:i A', strtotime($record['check_out_time'])); ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        <span class="status-badge 
                            <?php echo $record['check_out_time'] ? 'checked-out' : 'checked-in'; ?>">
                            <?php echo $record['check_out_time'] ? 'Checked Out' : 'Checked In'; ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No activity today.</p>
            <?php endif; ?>
        </div>
    </div>

    <a class="back-link" href="manage_attendance.php">← Back to Attendance Management</a>
</div>
</body>
</html>
