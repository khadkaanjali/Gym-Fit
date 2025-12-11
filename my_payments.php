<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all payments
$payments_query = "SELECT p.*, m.package_name, m.start_date, m.end_date 
                   FROM payments p 
                   LEFT JOIN memberships m ON p.membership_id = m.id 
                   WHERE p.user_id='$user_id' 
                   ORDER BY p.payment_date DESC";
$payments_result = mysqli_query($conn, $payments_query);

// Calculate payment statistics
$stats_query = "SELECT 
                COUNT(*) as total_payments,
                SUM(amount) as total_paid,
                MAX(payment_date) as last_payment
                FROM payments 
                WHERE user_id='$user_id'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment History - FitLife Gym</title>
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
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
        .payments-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }
        .payment-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .payment-table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        .payment-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-completed { background: #d4edda; color: #155724; }
        .payment-method {
            padding: 5px 12px;
            background: #e8f5e9;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .btn {
            padding: 8px 15px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .payment-receipt {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }
        .payment-receipt.active { display: flex; }
        .receipt-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
        }
        .close-receipt {
            float: right;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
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
            <a href="my_diet.php">Diet Plan</a>
            <a href="my_attendance.php">Attendance</a>
            <a href="logout.php" style="padding: 8px 20px; background: #e74c3c; color: white; border-radius: 8px;">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>Payment History </h1>
            <p>View all your payment transactions</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $stats['total_payments'] ?? 0; ?></div>
                <div>Total Payments</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value">Rs. <?php echo number_format($stats['total_paid'] ?? 0); ?></div>
                <div>Total Amount Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value">
                    <?php 
                    if ($stats['last_payment']) {
                        echo date('M d', strtotime($stats['last_payment']));
                    } else {
                        echo "N/A";
                    }
                    ?>
                </div>
                <div>Last Payment</div>
            </div>
        </div>
        
        <div class="payments-section">
            <h2>Payment History</h2>
            <?php if ($payments_result && mysqli_num_rows($payments_result) > 0): ?>
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Payment Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($payment = mysqli_fetch_assoc($payments_result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($payment['package_name'] ?? 'Membership Fee'); ?></strong>
                                <?php if ($payment['package_name']): ?>
                                    <br><small><?php echo date('M d, Y', strtotime($payment['start_date'])); ?> - <?php echo date('M d, Y', strtotime($payment['end_date'])); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="payment-method"><?php echo htmlspecialchars(ucfirst($payment['payment_method'])); ?></span>
                            </td>
                            <td><strong>Rs. <?php echo number_format($payment['amount']); ?></strong></td>
                            <td>
                                <span class="payment-status status-completed">COMPLETED</span>
                            </td>
                            <td>
                                <button class="btn" onclick="viewReceipt(<?php echo htmlspecialchars(json_encode($payment)); ?>)">View Receipt</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #7f8c8d; padding: 40px;">No payment records found</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Receipt Modal -->
    <div id="receiptModal" class="payment-receipt">
        <div class="receipt-content">
            <span class="close-receipt" onclick="closeReceipt()">&times;</span>
            <div style="text-align: center; margin-bottom: 30px;">
                <h2>Payment Receipt</h2>
                <p>FitLife Gym</p>
            </div>
            
            <div id="receiptDetails">
                <!-- Receipt content will be inserted here -->
            </div>
            
            <div style="margin-top: 30px; text-align: center;">
                <button class="btn" onclick="printReceipt()">Print Receipt</button>
            </div>
        </div>
    </div>
    
    <script>
        function viewReceipt(payment) {
            const receiptHtml = `
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Receipt ID:</span>
                    <span style="font-weight: 600;">FIT${payment.id.toString().padStart(6, '0')}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Payment Date:</span>
                    <span>${new Date(payment.payment_date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Description:</span>
                    <span>${payment.package_name || 'Membership Fee'}</span>
                </div>
                ${payment.start_date ? `
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Membership Period:</span>
                    <span>${new Date(payment.start_date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})} - ${new Date(payment.end_date).toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                </div>
                ` : ''}
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Payment Method:</span>
                    <span>${payment.payment_method.toUpperCase()}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Amount:</span>
                    <span style="color: #00e676; font-size: 18px; font-weight: 600;">रू ${parseFloat(payment.amount).toLocaleString()}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #ecf0f1;">
                    <span style="color: #7f8c8d;">Status:</span>
                    <span style="color: #27ae60; font-weight: 600;">COMPLETED</span>
                </div>
                <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #ecf0f1; text-align: center;">
                    <p style="color: #7f8c8d; font-size: 12px;">
                        This is an electronic receipt. No signature required.<br>
                        Thank you for your payment!
                    </p>
                </div>
            `;
            
            document.getElementById('receiptDetails').innerHTML = receiptHtml;
            document.getElementById('receiptModal').classList.add('active');
        }
        
        function closeReceipt() {
            document.getElementById('receiptModal').classList.remove('active');
        }
        
        function printReceipt() {
            const receiptContent = document.getElementById('receiptDetails').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Payment Receipt - FitLife Gym</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        @media print { .no-print { display: none; } }
                    </style>
                </head>
                <body>
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h2>FitLife Gym</h2>
                        <p>Payment Receipt</p>
                    </div>
                    ${receiptContent}
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.print()">Print</button>
                        <button onclick="window.close()">Close</button>
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('receiptModal');
            if (event.target === modal) {
                closeReceipt();
            }
        }
    </script>
</body>
</html>