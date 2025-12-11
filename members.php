<?php
require_once 'config.php';
requireLogin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    $sql = "DELETE FROM members WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Member deleted successfully!";
    } else {
        $error = "Error deleting member: " . mysqli_error($conn);
    }
}

// Fetch all members
$sql = "SELECT * FROM members ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$total_members = mysqli_num_rows($result);

// Count active members (membership not expired)
$today = date('Y-m-d');
$active_sql = "SELECT COUNT(*) as active FROM members WHERE membership_expiry >= '$today'";
$active_result = mysqli_query($conn, $active_sql);
$active_row = mysqli_fetch_assoc($active_result);
$active_members = $active_row['active'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - Nepal Gym</title>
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
            <a href="members.php" class="nav-item active">👥 Members</a>
            <a href="attendance.php" class="nav-item">📅 Attendance</a>
            <a href="payments.php" class="nav-item">💰 Payments</a>
            <a href="reports.php" class="nav-item">📊 Reports</a>
        </nav>
    </div>
    
    <div class="main-content">
        <?php if(isset($success)): ?>
            <div class="success-alert"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="error-alert"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Members</h3>
                <div class="number"><?php echo $total_members; ?></div>
                <div class="trend">+5 this month</div>
            </div>
            <div class="card">
                <h3>Active Members</h3>
                <div class="number"><?php echo $active_members; ?></div>
                <div class="trend"><?php echo round(($active_members/$total_members)*100, 2); ?>% active</div>
            </div>
            <div class="card">
                <h3>Monthly Revenue</h3>
                <div class="number">रु 2,45,000</div>
                <div class="trend">+12% from last month</div>
            </div>
            <div class="card">
                <h3>Today's Attendance</h3>
                <div class="number">42</div>
                <div class="trend">75% of active members</div>
            </div>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2>Members List</h2>
                <a href="add_member.php" class="add-btn">+ Add New Member</a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Membership Type</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $status = $row['membership_expiry'] >= $today ? 'Active' : 'Expired';
                        $status_class = $status == 'Active' ? 'status-active' : 'status-expired';
                    ?>
                    <tr>
                        <td>#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo $row['membership_type']; ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['membership_expiry'])); ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                        <td class="action-btns">
                            <a href="edit_member.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" 
                               onclick="return confirm('Are you sure?')">Delete</a>
                            <a href="view_member.php?id=<?php echo $row['id']; ?>" class="view-btn">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
    // Add status styling
    const style = document.createElement('style');
    style.textContent = `
        .status-active {
            background: #c6f6d5;
            color: #22543d;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .status-expired {
            background: #fed7d7;
            color: #9b2c2c;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>