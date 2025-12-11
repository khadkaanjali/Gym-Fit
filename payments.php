<?php
require_once 'config.php';
requireLogin();

// Handle payment addition
if (isset($_POST['add_payment'])) {
    $member_id = sanitize($_POST['member_id']);
    $amount = sanitize($_POST['amount']);
    $payment_date = sanitize($_POST['payment_date']);
    $payment_method = sanitize($_POST['payment_method']);
    $payment_for_month = sanitize($_POST['payment_for_month']);
    $remarks = sanitize($_POST['remarks']);
    
    $sql = "INSERT INTO payments (member_id, amount, payment_date, payment_method, payment_for_month, remarks) 
            VALUES ('$member_id', '$amount', '$payment_date', '$payment_method', '$payment_for_month', '$remarks')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Payment recorded successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Fetch all payments
$payments_sql = "SELECT p.*, m.full_name, m.phone 
                 FROM payments p 
                 JOIN members m ON p.member_id = m.id 
                 ORDER BY p.payment_date DESC";
$payments_result = mysqli_query($conn, $payments_sql);

// Get active members for payment
$active_sql = "SELECT * FROM members WHERE membership_expiry >= CURDATE() ORDER BY full_name";
$active_result = mysqli_query($conn, $active_sql);

// Calculate monthly revenue
$current_month = date('Y-m-01');
$revenue_sql = "SELECT SUM(amount) as monthly_revenue FROM payments WHERE payment_for_month >= '$current_month'";
$revenue_result = mysqli_query($conn, $revenue_sql);
$revenue_row = mysqli_fetch_assoc($revenue_result);
$monthly_revenue = $revenue_row['monthly_revenue'] ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - Nepal Gym</title>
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
            <a href="members.php" class="nav-item">👥 Members</a>
            <a href="attendance.php" class="nav-item">📅 Attendance</a>
            <a href="payments.php" class="nav-item active">💰 Payments</a>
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
                <h3>Monthly Revenue</h3>
                <div class="number">रु <?php echo number_format($monthly_revenue); ?></div>
                <div class="trend"><?php echo date('F Y'); ?></div>
            </div>
            <div class="card">
                <h3>Today's Collection</h3>
                <div class="number">रु 15,500</div>
                <div class="trend">5 payments today</div>
            </div>
            <div class="card">
                <h3>Pending Payments</h3>
                <div class="number">12</div>
                <div class="trend">रु 36,000 due</div>
            </div>
        </div>
        
        <div class="form-container">
            <h2>Record New Payment</h2>
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="member_id">Member *</label>
                        <select id="member_id" name="member_id" required>
                            <option value="">Select Member</option>
                            <?php while($member = mysqli_fetch_assoc($active_result)): ?>
                                <option value="<?php echo $member['id']; ?>">
                                    <?php echo htmlspecialchars($member['full_name']); ?> (<?php echo $member['phone']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">Amount (रु) *</label>
                        <input type="number" step="0.01" id="amount" name="amount" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_date">Payment Date *</label>
                        <input type="date" id="payment_date" name="payment_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_for_month">Payment For Month *</label>
                        <input type="month" id="payment_for_month" name="payment_for_month" 
                               value="<?php echo date('Y-m'); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="payment_method">Payment Method *</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="Cash">Cash</option>
                        <option value="Khalti">Khalti</option>
                        <option value="Esewa">Esewa</option>
                        <option value="Card">Card</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="remarks">Remarks</label>
                    <textarea id="remarks" name="remarks" rows="2"></textarea>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" name="add_payment" class="submit-btn">Record Payment</button>
                </div>
            </form>
        </div>
        
        <div class="table-container" style="margin-top: 30px;">
            <div class="table-header">
                <h2>Payment History</h2>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>For Month</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($payments_result)): ?>
                    <tr>
                        <td><?php echo date('Y-m-d', strtotime($row['payment_date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td>रु <?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo $row['payment_method']; ?></td>
                        <td><?php echo date('F Y', strtotime($row['payment_for_month'])); ?></td>
                        <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>