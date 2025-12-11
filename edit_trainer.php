<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if (!isset($_GET['id'])) {
    header("Location: manage_trainers.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $experience = intval($_POST['experience']);
    $salary = floatval($_POST['salary']);
    $join_date = mysqli_real_escape_string($conn, $_POST['join_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE trainers SET 
                    name='$name', 
                    email='$email', 
                    phone='$phone', 
                    specialization='$specialization', 
                    experience=$experience, 
                    salary=$salary,
                    join_date='$join_date',
                    status='$status'
                    WHERE id=$id";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Trainer updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

$trainer_query = "SELECT * FROM trainers WHERE id=$id";
$trainer_result = mysqli_query($conn, $trainer_query);

if (!$trainer_result || mysqli_num_rows($trainer_result) == 0) {
    header("Location: manage_trainers.php");
    exit();
}

$trainer = mysqli_fetch_assoc($trainer_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trainer - FitLife Gym</title>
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
            <a href="manage_members.php"> Members</a>
            <a href="manage_trainers.php"> Trainers</a>
            <a href="manage_packages.php"> Packages</a>
            <a href="manage_payments.php"> Payments</a>
            <a href="manage_attendance.php"> Attendance</a>
           
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Edit Trainer</h1>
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
                        <input type="text" name="name" value="<?php echo htmlspecialchars($trainer['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($trainer['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($trainer['phone']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Specialization *</label>
                        <select name="specialization" required>
                            <option value="Cardio" <?php echo ($trainer['specialization'] == 'Cardio') ? 'selected' : ''; ?>>Cardio Training</option>
                            <option value="Strength" <?php echo ($trainer['specialization'] == 'Strength') ? 'selected' : ''; ?>>Strength & Conditioning</option>
                            <option value="Yoga" <?php echo ($trainer['specialization'] == 'Yoga') ? 'selected' : ''; ?>>Yoga Instructor</option>
                            <option value="CrossFit" <?php echo ($trainer['specialization'] == 'CrossFit') ? 'selected' : ''; ?>>CrossFit</option>
                            <option value="Personal" <?php echo ($trainer['specialization'] == 'Personal') ? 'selected' : ''; ?>>Personal Training</option>
                            <option value="Nutrition" <?php echo ($trainer['specialization'] == 'Nutrition') ? 'selected' : ''; ?>>Nutrition & Diet</option>
                            <option value="Zumba" <?php echo ($trainer['specialization'] == 'Zumba') ? 'selected' : ''; ?>>Zumba Dance</option>
                            <option value="HIIT" <?php echo ($trainer['specialization'] == 'HIIT') ? 'selected' : ''; ?>>HIIT Training</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Experience (years) *</label>
                        <input type="number" name="experience" min="0" max="50" value="<?php echo $trainer['experience']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Monthly Salary (Rs.) *</label>
                        <input type="number" name="salary" step="0.01" min="0" value="<?php echo $trainer['salary']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Join Date *</label>
                        <input type="date" name="join_date" value="<?php echo $trainer['join_date']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="active" <?php echo ($trainer['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($trainer['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Update Trainer</button>
            </form>
        </div>
    </div>
</body>
</html>