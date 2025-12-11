<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Get all members for dropdown
$members_query = "SELECT id, username FROM users WHERE status='active' ORDER BY username";
$members = mysqli_query($conn, $members_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = intval($_POST['member_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);
    $payment_for = mysqli_real_escape_string($conn, $_POST['payment_for']);
    $status = 'completed';
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
    
    $insert_query = "INSERT INTO payments (member_id, amount, payment_method, payment_date, payment_for, status, remarks) 
                    VALUES ($member_id, $amount, '$payment_method', '$payment_date', '$payment_for', '$status', '$remarks')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success = "Payment recorded successfully!";
        $_POST = array();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Payment - FitLife Gym</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fa;
            color: #333;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            padding: 20px;
            overflow-y: auto;
        }
        
        .sidebar .logo {
            color: #00e676;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .sidebar nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .sidebar nav a:hover {
            background: #00e676;
            color: #2c3e50;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
            color: #333;
        }
        
        .back-btn {
            background: #3498db;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-btn:hover {
            background: #2980b9;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 800px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #00e676;
        }
        
        .submit-btn {
            background: #00e676;
            color: #2c3e50;
            padding: 12px 40px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #03c95e;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php"> Dashboard</a>
            <a href="manage_members.php">Members</a>
            <a href="manage_trainers.php"> Trainers</a>
            <a href="manage_packages.php">Packages</a>
            <a href="manage_payments.php"> Payments</a>
            <a href="manage_attendance.php"> Attendance</a>
          
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Record Payment</h1>
            <a href="manage_payments.php" class="back-btn">← Back to Payments</a>
        </div>
        
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Select Member *</label>
                        <select name="member_id" required>
                            <option value="">Choose a member</option>
                            <?php 
                            $members = mysqli_query($conn, $members_query);
                            while($member = mysqli_fetch_assoc($members)): 
                            ?>
                                <option value="<?php echo $member['id']; ?>">
                                    <?php echo htmlspecialchars($member['username']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Amount (Rs.) *</label>
                        <input type="number" name="amount" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Date *</label>
                        <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="">Select Method</option>
                            <option value="Cash">Cash</option>
                            <option value="E-Sewa">E-Sewa</option>
                            <option value="Khalti">Khalti</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Card">Card Payment</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment For *</label>
                        <select name="payment_for" required>
                            <option value="">Select Type</option>
                            <option value="Monthly Membership">Monthly Membership</option>
                            <option value="Quarterly Membership">Quarterly Membership</option>
                            <option value="Annual Membership">Annual Membership</option>
                            <option value="Personal Training">Personal Training</option>
                            <option value="Registration Fee">Registration Fee</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Remarks</label>
                        <textarea name="remarks" placeholder="Any additional notes..."></textarea>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Record Payment</button>
            </form>
        </div>
    </div>
</body>
</html>