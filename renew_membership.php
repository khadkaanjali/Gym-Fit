<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data
$user_query = "SELECT * FROM users WHERE id='$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get current membership
$current_membership_query = "SELECT * FROM memberships WHERE user_id='$user_id' ORDER BY end_date DESC LIMIT 1";
$current_membership_result = mysqli_query($conn, $current_membership_query);
$current_membership = mysqli_fetch_assoc($current_membership_result);

// Handle membership renewal/purchase
$success = "";
$error = "";
if (isset($_POST['purchase_membership'])) {
    $package_name = mysqli_real_escape_string($conn, $_POST['package_name']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $duration_months = mysqli_real_escape_string($conn, $_POST['duration_months']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Calculate start and end dates
    $start_date = date('Y-m-d');
    if ($current_membership) {
        $current_end = strtotime($current_membership['end_date']);
        $today = time();
        if ($current_end > $today) {
            $start_date = date('Y-m-d', $current_end);
        }
    }
    
    $end_date = date('Y-m-d', strtotime($start_date . " + $duration_months months"));
    
    // Insert new membership
    $insert_membership = "INSERT INTO memberships (user_id, package_name, amount, start_date, end_date, payment_method) 
                          VALUES ('$user_id', '$package_name', '$amount', '$start_date', '$end_date', '$payment_method')";
    
    if (mysqli_query($conn, $insert_membership)) {
        $membership_id = mysqli_insert_id($conn);
        
        // Insert payment record
        $insert_payment = "INSERT INTO payments (user_id, membership_id, amount, payment_method, payment_date) 
                          VALUES ('$user_id', '$membership_id', '$amount', '$payment_method', NOW())";
        
        mysqli_query($conn, $insert_payment);
        
        $success = "Membership requested successfully! Your membership will be active from " . date('M d, Y', strtotime($start_date) ) . " to " . date('M d, Y', strtotime($end_date)). ". Please wait for approval";
    } else {
        $error = "Error purchasing membership: " . mysqli_error($conn);
    }
}

$package_sql = "SELECT * FROM packages";
$package_result = mysqli_query($conn, $package_sql);
$packages = [];

while(($row = mysqli_fetch_assoc($package_result))) {
    $packages[] = [
        'name' => $row['name'],
        'price' => $row['price'],
        'duration' => $row['duration_months'],
        'features' => $row['feature_text']
    ];
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Renew Membership - FitLife Gym</title>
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
            max-width: 1400px;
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
        .current-membership {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .membership-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .package-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }
        .package-card.popular { border: 3px solid #00e676; }
        .popular-badge {
            position: absolute;
            top: 20px;
            right: -10px;
            background: #00e676;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .package-name {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        .package-price {
            font-size: 42px;
            font-weight: 800;
            color: #00e676;
            margin-bottom: 10px;
        }
        .package-features {
            list-style: none;
            padding: 0;
            margin-bottom: 25px;
        }
        .package-features li {
            padding: 10px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        .package-features li:before {
            content: "✓";
            color: #00e676;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn {
            padding: 15px 30px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            text-align: center;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
        }
        .close-modal {
            float: right;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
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
            <h1> Renew Membership</h1>
            <p>Choose the perfect plan for your fitness journey</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($current_membership): ?>
        <div class="current-membership">
            <h2>Current Membership Status</h2>
            <div class="membership-info">
                <div class="info-item">
                    <div>Plan</div>
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($current_membership['package_name']); ?></div>
                </div>
                <div class="info-item">
                    <div>Status</div>
                    <div style="font-weight: 600; color: <?php echo (strtotime($current_membership['end_date']) > time()) ? '#27ae60' : '#e74c3c'; ?>">
                        <?php echo (strtotime($current_membership['end_date']) > time()) ? 'Active' : 'Expired'; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div>Start Date</div>
                    <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($current_membership['start_date'])); ?></div>
                </div>
                <div class="info-item">
                    <div>End Date</div>
                    <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($current_membership['end_date'])); ?></div>
                </div>
                <div class="info-item">
                    <div>Amount Paid</div>
                    <div style="font-weight: 600;">Rs <?php echo number_format($current_membership['amount']); ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div style="background: white; border-radius: 15px; padding: 40px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h2 style="margin-bottom: 25px;">Available Membership Packages</h2>
            <div class="packages-grid">
                <?php foreach ($packages as $index => $package): ?>
                <div class="package-card <?php echo ($package['name'] == 'Standard') ? 'popular' : ''; ?>">
                    <?php if ($package['name'] == 'Standard'): ?>
                        <div class="popular-badge">POPULAR</div>
                    <?php endif; ?>
                    
                    <div class="package-name"><?php echo $package['name']; ?></div>
                    <div class="package-price">Rs <?php echo number_format($package['price']); ?></div>
                    <div style="color: #7f8c8d; margin-bottom: 25px;"><?php echo $package['duration']; ?> <?php echo $package['duration'] > 1 ? 'Months' : 'Month'; ?></div>
                    
                    <ul class="package-features">
                            <li><?php echo $package['features']; ?></li>
                    </ul>
                    
                    <button class="btn" onclick="openPurchaseModal('<?php echo $package['name']; ?>', <?php echo $package['price']; ?>, <?php echo $package['duration']; ?>)">
                        Purchase Now
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Purchase Modal -->
    <div id="purchaseModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closePurchaseModal()">&times;</span>
            <div style="margin-bottom: 25px;">
                <h2>Complete Purchase</h2>
                <p>Confirm your membership purchase</p>
            </div>
            
            <form method="POST">
                <input type="hidden" name="package_name" id="modal_package_name">
                <input type="hidden" name="amount" id="modal_amount">
                <input type="hidden" name="duration_months" id="modal_duration">
                
                <div class="form-group">
                    <label>Package</label>
                    <input type="text" id="display_package" readonly style="background: #f8f9fa;">
                </div>
                
                <div class="form-group">
                    <label>Amount</label>
                    <input type="text" id="display_amount" readonly style="background: #f8f9fa;">
                </div>
                
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" id="display_duration" readonly style="background: #f8f9fa;">
                </div>
                
                <div class="form-group">
                    <label>Payment Method *</label>
                    <select name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="cash">Cash</option>
                        <option value="esewa">eSewa</option>
                        <option value="khalti">Khalti</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="submit" name="purchase_membership" class="btn">Confirm Purchase</button>
                    <button type="button" class="btn" style="background: #e74c3c;" onclick="closePurchaseModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openPurchaseModal(packageName, amount, duration) {
            document.getElementById('modal_package_name').value = packageName;
            document.getElementById('modal_amount').value = amount;
            document.getElementById('modal_duration').value = duration;
            
            document.getElementById('display_package').value = packageName;
            document.getElementById('display_amount').value = 'Rs' + amount.toLocaleString();
            document.getElementById('display_duration').value = duration + (duration > 1 ? ' Months' : ' Month');
            
            document.getElementById('purchaseModal').classList.add('active');
        }
        
        function closePurchaseModal() {
            document.getElementById('purchaseModal').classList.remove('active');
        }
        
        window.onclick = function(event) {
            let modal = document.getElementById('purchaseModal');
            if (event.target == modal) {
                closePurchaseModal();
            }
        }
    </script>
</body>
</html>