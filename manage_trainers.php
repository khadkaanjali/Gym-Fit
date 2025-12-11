<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM trainers WHERE id = $id");
    header("Location: manage_trainers.php");
    exit();
}


$search = isset($_GET['search']) ? $_GET['search'] : '';
$trainers_query = "SELECT * FROM trainers WHERE 1=1";
if ($search) {
    $search = mysqli_real_escape_string($conn, $search);
    $trainers_query .= " AND (name LIKE '%$search%' OR specialization LIKE '%$search%')";
}
$trainers_query .= " ORDER BY id DESC";
$trainers = mysqli_query($conn, $trainers_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Trainers - FitLife Gym</title>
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
        
        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .search-filter input {
            padding: 10px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 5px;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
            flex: 1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th {
            background: #ecf0f1;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .action-buttons a {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            font-size: 12px;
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
            <a href="admin_dashboard.php"> Dashboard</a>
            <a href="manage_members.php">Members</a>
            <a href="manage_trainers.php" class="active"> Trainers</a>
            <a href="manage_payments.php"> Payments</a>
            <a href="manage_attendance.php"> Attendance</a>
            <a href="settings.php"> Settings</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Trainers</h1>
            <a href="add_trainer.php" class="btn">Add New Trainer</a>
        </div>
        
        <div class="content-section">
            <form method="GET" class="search-filter">
                <input type="text" name="search" placeholder="Search by name or specialization..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn"> Search</button>
            </form>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Specialization</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($trainers && mysqli_num_rows($trainers) > 0): ?>
                        <?php while($trainer = mysqli_fetch_assoc($trainers)): ?>
                            <tr>
                                <td><?php echo $trainer['id']; ?></td>
                                <td><?php echo htmlspecialchars($trainer['name']); ?></td>
                                <td><?php echo htmlspecialchars($trainer['email']); ?></td>
                                <td><?php echo htmlspecialchars($trainer['phone'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge"><?php echo htmlspecialchars($trainer['specialization'] ?? 'General'); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($trainer['experience'] ?? '0'); ?> years</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_trainer.php?id=<?php echo $trainer['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="manage_trainers.php?delete=<?php echo $trainer['id']; ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this trainer?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No trainers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>