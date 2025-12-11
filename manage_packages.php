<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM packages WHERE id = $id");
    header("Location: manage_packages.php");
    exit();
}


$packages_query = "SELECT * FROM packages ORDER BY id DESC";
$packages = mysqli_query($conn, $packages_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Packages - FitLife Gym</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
        }
        
        .btn {
            padding: 10px 20px;
            background: #00e676;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            display: inline-block;
        }
        
        .btn:hover {
            background: #03c95e;
        }
        
        .content-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .package-card {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 25px;
            transition: all 0.3s;
        }
        
        .package-card:hover {
            border-color: #00e676;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,230,118,0.2);
        }
        
        .package-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 22px;
        }
        
        .package-price {
            font-size: 32px;
            font-weight: 800;
            color: #00e676;
            margin: 15px 0;
        }
        
        .package-duration {
            color: #7f8c8d;
            margin-bottom: 15px;
        }
        
        .package-features {
            list-style: none;
            margin: 20px 0;
        }
        
        .package-features li {
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
            color: #555;
        }
        
        .package-features li:last-child {
            border-bottom: none;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .action-buttons a {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            font-size: 14px;
            flex: 1;
            text-align: center;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">FitLife Admin</div>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="manage_members.php"> Members</a>
            <a href="manage_trainers.php">Trainers</a>
            <a href="manage_packages.php" class="active">Packages</a>
            <a href="manage_payments.php">Payments</a>
            <a href="manage_attendance.php">Attendance</a>
            <a href="settings.php">Settings</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Packages</h1>
            <a href="add_package.php" class="btn"> Add New Package</a>
        </div>
        
        <div class="content-section">
            <div class="packages-grid">
                <?php if ($packages && mysqli_num_rows($packages) > 0): ?>
                    <?php while($package = mysqli_fetch_assoc($packages)): ?>
                        <div class="package-card">
                            <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                            <div class="package-price">रू <?php echo number_format($package['price'], 2); ?></div>
                            <div class="package-duration"><?php echo htmlspecialchars($package['duration_months']); ?></div>
                            <ul class="package-features">
                                <?php 
                                $features = explode(',', $package['features'] ?? 'Standard access,Gym equipment');
                                foreach($features as $feature): 
                                ?>
                                    <li>✓ <?php echo htmlspecialchars(trim($feature)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="action-buttons">
                                <a href="edit_package.php?id=<?php echo $package['id']; ?>" class="btn-edit">Edit</a>
                                <a href="manage_packages.php?delete=<?php echo $package['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this package?')">Delete</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
                        <p style="font-size: 18px; color: #7f8c8d;">No packages found. Add your first package!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>