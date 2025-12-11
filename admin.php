<?php
require_once 'config.php';
check_login();

// Only admin can access this page
if (!is_admin()) {
    header("Location: user.php");
    exit();
}

// Handle member deletion
if (isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $sql = "DELETE FROM members WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Member deleted successfully!";
    } else {
        $error = "Error deleting member!";
    }
}

// Get statistics
$total_members = mysqli_query($conn, "SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
$active_members = mysqli_query($conn, "SELECT COUNT(*) as count FROM members WHERE status='Active'")->fetch_assoc()['count'];
$total_users = mysqli_query($conn, "SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$today = date('Y-m-d');
$today_attendance = mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance WHERE date='$today'")->fetch_assoc()['count'];

// Get all members
$members_result = mysqli_query($conn, "SELECT * FROM members ORDER BY id DESC");

// Get recent payments
$payments_result = mysqli_query($conn, "SELECT p.*, m.name FROM payments p JOIN members m ON p.member_id = m.id ORDER BY p.id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nepal Gym</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="container header-content">
            <div class="logo">
                <span>🏋️</span> Nepal Gym
            </div>
            <ul class="nav-menu">
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="admin.php?page=members">Members</a></li>
                <li><a href="admin.php?page=attendance">Attendance</a></li>
                <li><a href="admin.php?page=payments">Payments</a></li>
                <li><a href="admin.php?page=users">Users</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="container">
        <?php if(isset($message)): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="dashboard-header">
            <h1>Welcome, <?php echo $_SESSION['fullname']; ?> (Admin)</h1>
            <p>Today's Date: <?php echo date('F j, Y'); ?></p>
        </div>

        <!-- Statistics Cards -->
        <div class="card-container">
            <div class="card">
                <h3>Total Members</h3>
                <div class="number"><?php echo $total_members; ?></div>
            </div>
            
            <div class="card">
                <h3>Active Members</h3>
                <div class="number"><?php echo $active_members; ?></div>
            </div>
            
            <div class="card">
                <h3>Today's Attendance</h3>
                <div class="number"><?php echo $today_attendance; ?></div>
            </div>
            
            <div class="card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="table-container">
            <h2>Quick Actions</h2>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="admin.php?page=add_member" class="btn">Add New Member</a>
                <a href="admin.php?page=take_attendance" class="btn btn-success">Take Attendance</a>
                <a href="admin.php?page=record_payment" class="btn btn-warning">Record Payment</a>
                <a href="admin.php?page=users" class="btn">Manage Users</a>
            </div>
        </div>

        <!-- Members List -->
        <div class="table-container">
            <h2>Recent Members</h2>
            <a href="admin.php?page=add_member" class="btn" style="margin-bottom:10px;">+ Add New Member</a>
            
            <table class="table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Membership</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                
                <?php while($member = mysqli_fetch_assoc($members_result)): ?>
                <tr>
                    <td><?php echo $member['id']; ?></td>
                    <td><?php echo $member['name']; ?></td>
                    <td><?php echo $member['phone']; ?></td>
                    <td><?php echo $member['membership_type']; ?></td>
                    <td>
                        <span style="color:<?php echo $member['status']=='Active'?'green':'red';?>">
                            <?php echo $member['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="admin.php?page=edit_member&id=<?php echo $member['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="?delete=<?php echo $member['id']; ?>" class="btn btn-danger" 
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- Recent Payments -->
        <div class="table-container">
            <h2>Recent Payments</h2>
            <table class="table">
                <tr>
                    <th>Member</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Method</th>
                </tr>
                
                <?php while($payment = mysqli_fetch_assoc($payments_result)): ?>
                <tr>
                    <td><?php echo $payment['name']; ?></td>
                    <td>रु <?php echo $payment['amount']; ?></td>
                    <td><?php echo $payment['payment_date']; ?></td>
                    <td><?php echo $payment['payment_method']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>