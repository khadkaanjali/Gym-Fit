<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Initialize variables
$total_members = 0;
$total_trainers = 0;
$attendance_month = 0;
$total_packages = 0;
$payments_month = 0;


// Get counts from database with error handling
// Total members (from users table)
$members_query = "SELECT COUNT(*) as total FROM users";
$members_result = mysqli_query($conn, $members_query);
if ($members_result) {
    $row = mysqli_fetch_assoc($members_result);
    $total_members = $row['total'] ?? 0;
}

// Total trainers
$trainers_query = "SELECT COUNT(*) as total FROM trainers";
$trainers_result = mysqli_query($conn, $trainers_query);
if ($trainers_result) {
    $row = mysqli_fetch_assoc($trainers_result);
    $total_trainers = $row['total'] ?? 0;
}

// Attendance this month
$current_month = date('Y-m');
$attendance_query = "SELECT COUNT(*) as total FROM attendance WHERE DATE_FORMAT(check_in, '%Y-%m') = '$current_month'";
$attendance_result = mysqli_query($conn, $attendance_query);
if ($attendance_result) {
    $row = mysqli_fetch_assoc($attendance_result);
    $attendance_month = $row['total'] ?? 0;
}

// Total packages (from memberships table)
$packages_query = "SELECT COUNT(*) as total FROM memberships";
$packages_result = mysqli_query($conn, $packages_query);
if ($packages_result) {
    $row = mysqli_fetch_assoc($packages_result);
    $total_packages = $row['total'] ?? 0;
}

// Total payments this month
$payments_query = "SELECT SUM(amount) as total FROM payments WHERE DATE_FORMAT(payment_date, '%Y-%m') = '$current_month'";
$payments_result = mysqli_query($conn, $payments_query);
if ($payments_result) {
    $row = mysqli_fetch_assoc($payments_result);
    $payments_month = $row['total'] ?? 0;
}



// Get recent payments for payment history
$recent_payments = null;
$recent_payments_query = "SELECT p.*, u.username 
                         FROM payments p 
                         LEFT JOIN users u ON p.user_id = u.id 
                         ORDER BY p.payment_date DESC 
                         LIMIT 5";
$recent_payments_result = mysqli_query($conn, $recent_payments_query);
if ($recent_payments_result) {
    $recent_payments = $recent_payments_result;
}

// Get today's attendance
$today = date('Y-m-d');
$today_attendance = null;
$today_attendance_query = "SELECT a.*, u.username 
                          FROM attendance a 
                          LEFT JOIN users u ON a.user_id = u.id 
                          WHERE DATE(a.check_in) = '$today' 
                          ORDER BY a.check_in DESC 
                          LIMIT 5";
$today_attendance_result = mysqli_query($conn, $today_attendance_query);
if ($today_attendance_result) {
    $today_attendance = $today_attendance_result;
}

// Debug: Check if tables exist
$check_tables = mysqli_query($conn, "SHOW TABLES");
$tables = [];
while ($row = mysqli_fetch_array($check_tables)) {
    $tables[] = $row[0];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - FitLife Gym</title>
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
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header .welcome {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: 800;
            color: #2c3e50;
        }
        
        .stat-card.members {
            border-top: 4px solid #3498db;
        }
        
        .stat-card.members .icon {
            color: #3498db;
        }
        
        .stat-card.trainers {
            border-top: 4px solid #e74c3c;
        }
        
        .stat-card.trainers .icon {
            color: #e74c3c;
        }
        
        .stat-card.attendance {
            border-top: 4px solid #f39c12;
        }
        
        .stat-card.attendance .icon {
            color: #f39c12;
        }
        
        .stat-card.packages {
            border-top: 4px solid #9b59b6;
        }
        
        .stat-card.packages .icon {
            color: #9b59b6;
        }
        
        .stat-card.payments {
            border-top: 4px solid #1abc9c;
        }
        
        .stat-card.payments .icon {
            color: #1abc9c;
        }
        
        .stat-card.equipment {
            border-top: 4px solid #e67e22;
        }
        
        .stat-card.equipment .icon {
            color: #e67e22;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .content-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .content-card .card-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .content-card .card-header a {
            color: #00e676;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
        }
        
        .content-card .card-body {
            padding: 20px;
        }
        
        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .recent-table th {
            text-align: left;
            padding: 12px 0;
            border-bottom: 2px solid #ecf0f1;
            color: #2c3e50;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .recent-table td {
            padding: 12px 0;
            border-bottom: 1px solid #ecf0f1;
            font-size: 13px;
        }
        
        .recent-table tr:last-child td {
            border-bottom: none;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .quick-actions {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .quick-actions h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            font-size: 18px;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .action-btn:hover {
            background: #00e676;
            color: white;
            border-color: #00e676;
            transform: translateY(-3px);
        }
        
        .action-btn .icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .action-btn .text {
            font-size: 12px;
            font-weight: 500;
            text-align: center;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #7f8c8d;
        }
        
        .empty-state p {
            margin-top: 10px;
        }
        
        .debug-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #856404;
        }
        
        .debug-info h4 {
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .debug-info ul {
            list-style: none;
            padding-left: 0;
        }
        
        .debug-info li {
            margin-bottom: 5px;
            padding: 5px;
            background: #fff;
            border-radius: 3px;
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
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php" class="active"> Dashboard</a>
            <a href="manage_members.php"> Members</a>
            <a href="manage_trainers.php"> Trainers</a>
            <a href="manage_packages.php"> Packages</a>
            <a href="manage_payments.php"> Payments</a>
            <a href="manage_attendance.php"> Attendance</a>
            <a href="logout.php"> Log Out </a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div class="welcome">Welcome back! Here's what's happening with your gym today.</div>
        </div>
        
        
        <div class="stats-grid">
            <div class="stat-card members">
                <div class="icon"></div>
                <h3>Total Members</h3>
                <div class="number"><?php echo $total_members; ?></div>
            </div>
            
            <div class="stat-card trainers">
                <div class="icon"></div>
                <h3>Total Trainers</h3>
                <div class="number"><?php echo $total_trainers; ?></div>
            </div>
            
            <div class="stat-card attendance">
                <div class="icon"></div>
                <h3>Attendance This Month</h3>
                <div class="number"><?php echo $attendance_month; ?></div>
            </div>
            
            <div class="stat-card packages">
                <div class="icon"></div>
                <h3>Packages</h3>
                <div class="number"><?php echo $total_packages; ?></div>
            </div>
            
            <div class="stat-card payments">
                <div class="icon"></div>
                <h3>Payments This Month</h3>
                <div class="number">Rs. <?php echo number_format($payments_month, 2); ?></div>
            </div>
            
            
        </div>
        
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="add_member.php" class="action-btn">
                    <div class="icon"></div>
                    <div class="text">Add Member</div>
                </a>
                <a href="mark_attendance.php" class="action-btn">
                    <div class="icon"></div>
                    <div class="text">Mark Attendance</div>
                </a>
                <a href="record_payment.php" class="action-btn">
                    <div class="icon"></div>
                    <div class="text">Record Payment</div>
                </a>
                <a href="add_trainer.php" class="action-btn">
                    <div class="icon"></div>
                    <div class="text">Add Trainer</div>
                </a>
            </div>
        </div>
        
        <div class="content-grid">
            <div class="content-card">
                <div class="card-header">
                    Recent Payments
                    <a href="manage_payments.php">View All →</a>
                </div>
                <div class="card-body">
                    <?php if ($recent_payments && mysqli_num_rows($recent_payments) > 0): ?>
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($payment = mysqli_fetch_assoc($recent_payments)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($payment['username'] ?? 'N/A'); ?></td>
                                        <td>रू <?php echo number_format($payment['amount'], 2); ?></td>
                                        <td><?php echo date('M d', strtotime($payment['payment_date'])); ?></td>
                                        <td>
                                            <?php 
                                            $status = $payment['status'] ?? 'pending';
                                            $badge_class = 'badge-warning';
                                            if ($status == 'completed') $badge_class = 'badge-success';
                                            if ($status == 'failed') $badge_class = 'badge-danger';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No recent payments found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="content-card">
                <div class="card-header">
                    Today's Attendance
                    <a href="manage_attendance.php">View All →</a>
                </div>
                <div class="card-body">
                    <?php if ($today_attendance && mysqli_num_rows($today_attendance) > 0): ?>
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($att = mysqli_fetch_assoc($today_attendance)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($att['username'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('h:i A', strtotime($att['check_in'])); ?></td>
                                        <td>
                                            <?php 
                                            echo $att['check_out'] ? date('h:i A', strtotime($att['check_out'])) : '--:--';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($att['check_out']): ?>
                                                <span class="badge badge-success">Completed</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Active</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No attendance recorded for today</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Simple JavaScript to refresh page every 60 seconds for real-time updates
        setTimeout(function() {
            window.location.reload();
        }, 60000);
    </script>
</body>
</html>