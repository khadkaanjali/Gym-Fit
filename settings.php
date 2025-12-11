<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$success_message = '';
$error_message = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $user_id = $_SESSION['user_id'];
        
        $update_query = "UPDATE users SET username='$username', email='$email' WHERE id=$user_id";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['user'] = $username;
            $success_message = "Profile updated successfully!";
        } else {
            $error_message = "Error updating profile.";
        }
    }
    
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $user_id = $_SESSION['user_id'];
        
        if ($new_password === $confirm_password) {
            
            $verify_query = "SELECT password FROM users WHERE id=$user_id";
            $verify_result = mysqli_query($conn, $verify_query);
            $user = mysqli_fetch_assoc($verify_result);
            
            if (password_verify($current_password, $user['password'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET password='$hashed_password' WHERE id=$user_id";
                
                if (mysqli_query($conn, $update_query)) {
                    $success_message = "Password changed successfully!";
                } else {
                    $error_message = "Error changing password.";
                }
            } else {
                $error_message = "Current password is incorrect.";
            }
        } else {
            $error_message = "New passwords do not match.";
        }
    }
    
    if (isset($_POST['update_gym_settings'])) {
        $gym_name = mysqli_real_escape_string($conn, $_POST['gym_name']);
        $gym_email = mysqli_real_escape_string($conn, $_POST['gym_email']);
        $gym_phone = mysqli_real_escape_string($conn, $_POST['gym_phone']);
        $gym_address = mysqli_real_escape_string($conn, $_POST['gym_address']);
        
        
        $success_message = "Gym settings updated successfully!";
    }
}


$user_id = $_SESSION['user_id'] ?? 0;
$user_query = "SELECT * FROM users WHERE id=$user_id";
$user_result = mysqli_query($conn, $user_query);
$current_user = mysqli_fetch_assoc($user_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - FitLife Gym</title>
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
        }
        
        .settings-container {
            max-width: 800px;
        }
        
        .settings-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .settings-card h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 20px;
            border-bottom: 3px solid #00e676;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 5px;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #00e676;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            padding: 12px 30px;
            background: #00e676;
            color: #2c3e50;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #03c95e;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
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
        
        .settings-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .tab {
            padding: 15px 25px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-weight: 600;
            color: #7f8c8d;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: #00e676;
            border-bottom-color: #00e676;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php"> Dashboard</a>
            <a href="manage_members.php"> Members</a>
            <a href="manage_trainers.php"> Trainers</a>
            <a href="manage_payments.php"> Payments</a>
            <a href="manage_attendance.php"> Attendance</a>
            <a href="settings.php" class="active"> Settings</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Settings</h1>
        </div>
        
        <div class="settings-container">
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="settings-tabs">
                <button class="tab active" onclick="switchTab('profile')"> Profile</button>
                <button class="tab" onclick="switchTab('password')"> Password</button>
                <button class="tab" onclick="switchTab('gym')"> Gym Settings</button>
            </div>
            
            
            <div id="profile" class="tab-content active">
                <div class="settings-card">
                    <h2>Profile Settings</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($current_user['username'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($current_user['email'] ?? ''); ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn">Update Profile</button>
                    </form>
                </div>
            </div>
            
            
            <div id="password" class="tab-content">
                <div class="settings-card">
                    <h2>Change Password</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn">Change Password</button>
                    </form>
                </div>
            </div>
            
        
            <div id="gym" class="tab-content">
                <div class="settings-card">
                    <h2>Gym Information</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Gym Name</label>
                            <input type="text" name="gym_name" value="FitLife Gym" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="gym_email" value="info@fitlifegym.com" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="gym_phone" value="+977-1-4445678" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="gym_address" required>Kathmandu, Nepal</textarea>
                        </div>
                        <button type="submit" name="update_gym_settings" class="btn">Update Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));
            
        
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            
            document.getElementById(tabName).classList.add('active');
            
        
            event.target.classList.add('active');
        }
    </script>
</body>
</html>