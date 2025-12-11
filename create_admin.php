<?php
// create_admin.php
session_start();
include("inc.php");

// Check if admin already exists
$check_query = "SELECT id FROM users WHERE username = 'admin' AND role = 'admin'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
    die("<h3>Admin user already exists! <a href='login.php'>Go to Login</a></h3>");
}

// Generate password hash for 'admin123'
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert admin user
$insert_query = "INSERT INTO users (
    username, 
    password, 
    email, 
    phone, 
    address, 
    emergency_contact, 
    blood_group, 
    height, 
    weight, 
    user_type, 
    membership_status, 
    membership_type, 
    membership_expires, 
    role,
    created_at
) VALUES (
    'admin',
    '$hashed_password',
    'admin@fitlife.com',
    '9876543210',
    'FitLife Gym Headquarters, Kathmandu',
    '9800000000',
    'O+',
    175.50,
    70.50,
    'admin',
    'Active',
    'Premium Admin',
    DATE_ADD(CURDATE(), INTERVAL 365 DAY),
    'admin',
    NOW()
)";

if (mysqli_query($conn, $insert_query)) {
    $admin_id = mysqli_insert_id($conn);
    echo "<h2 style='color: green;'>✅ Admin Created Successfully!</h2>";
    echo "<p><strong>Admin ID:</strong> $admin_id</p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><strong>Email:</strong> admin@fitlife.com</p>";
    echo "<p><strong>Role:</strong> admin</p>";
    echo "<p><strong>User Type:</strong> admin</p>";
    echo "<br>";
    echo "<a href='login.php' style='background: #00e676; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Login</a>";
} else {
    echo "<h2 style='color: red;'>Error creating admin: " . mysqli_error($conn) . "</h2>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin - FitLife Gym</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        // The PHP output will appear here
        ?>
    </div>
</body>
</html>