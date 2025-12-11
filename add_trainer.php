<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Check if trainers table exists, if not create it
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'trainers'");
if (mysqli_num_rows($table_check) == 0) {
    $create_table = "
    CREATE TABLE trainers (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20),
        specialization VARCHAR(100),
        experience INT(3) DEFAULT 0,
        salary DECIMAL(10,2) DEFAULT 0.00,
        join_date DATE,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $create_table);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $experience = intval($_POST['experience']);
    $salary = floatval($_POST['salary']);
    $join_date = mysqli_real_escape_string($conn, $_POST['join_date']);
    $status = 'active';
    
    // Check if trainer already exists
    $check_query = "SELECT * FROM trainers WHERE email='$email' OR phone='$phone'";
    $check_result = mysqli_query($conn, $check_query);
    
    if ($check_result === false) {
        $error = "Database error: " . mysqli_error($conn);
    } else {
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Trainer with this email or phone already exists!";
        } else {
            // Insert new trainer
            $insert_query = "INSERT INTO trainers (name, email, phone, specialization, experience, salary, join_date, status) 
                            VALUES ('$name', '$email', '$phone', '$specialization', $experience, $salary, '$join_date', '$status')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = "Trainer added successfully!";
                // Clear form
                $_POST = array();
            } else {
                $error = "Error adding trainer: " . mysqli_error($conn);
            }
        }
    }
}

// Preserve form values for re-population
$name_val = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
$email_val = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
$phone_val = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
$experience_val = isset($_POST['experience']) ? htmlspecialchars($_POST['experience']) : '';
$salary_val = isset($_POST['salary']) ? htmlspecialchars($_POST['salary']) : '';
$join_date_val = isset($_POST['join_date']) ? htmlspecialchars($_POST['join_date']) : date('Y-m-d');
$specialization_val = isset($_POST['specialization']) ? htmlspecialchars($_POST['specialization']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Trainer - FitLife Gym</title>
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
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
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
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php"> Dashboard</a>
            <a href="manage_members.php"> Members</a>
            <a href="manage_trainers.php"> Trainers</a>
            <a href="manage_packages.php"> Packages</a>
            <a href="manage_payments.php">Payments</a>
            <a href="manage_attendance.php">Attendance</a>
       
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Add New Trainer</h1>
            <a href="manage_trainers.php" class="back-btn">← Back to Trainers</a>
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
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="<?php echo $name_val; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo $email_val; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" value="<?php echo $phone_val; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Specialization *</label>
                        <select name="specialization" required>
                            <option value="">Select Specialization</option>
                            <option value="Cardio" <?php echo $specialization_val == 'Cardio' ? 'selected' : ''; ?>>Cardio Training</option>
                            <option value="Strength" <?php echo $specialization_val == 'Strength' ? 'selected' : ''; ?>>Strength & Conditioning</option>
                            <option value="Yoga" <?php echo $specialization_val == 'Yoga' ? 'selected' : ''; ?>>Yoga Instructor</option>
                            <option value="CrossFit" <?php echo $specialization_val == 'CrossFit' ? 'selected' : ''; ?>>CrossFit</option>
                            <option value="Personal" <?php echo $specialization_val == 'Personal' ? 'selected' : ''; ?>>Personal Training</option>
                            <option value="Nutrition" <?php echo $specialization_val == 'Nutrition' ? 'selected' : ''; ?>>Nutrition & Diet</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Experience (years) *</label>
                        <input type="number" name="experience" min="0" max="50" value="<?php echo $experience_val; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Monthly Salary (Rs.) *</label>
                        <input type="number" name="salary" step="0.01" min="0" value="<?php echo $salary_val; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Join Date *</label>
                        <input type="date" name="join_date" value="<?php echo $join_date_val; ?>" required>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Add Trainer</button>
            </form>
        </div>
    </div>
</body>
</html>