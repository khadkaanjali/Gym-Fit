<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Handle Create
if (isset($_POST['add_class'])) {
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $instructor = mysqli_real_escape_string($conn, $_POST['instructor']);
    $schedule_date = mysqli_real_escape_string($conn, $_POST['schedule_date']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
    
    $insert_query = "INSERT INTO class_schedule (class_name, instructor, schedule_date, start_time, end_time, capacity) 
                     VALUES ('$class_name', '$instructor', '$schedule_date', '$start_time', '$end_time', '$capacity')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success = "Class added successfully!";
    } else {
        $error = "Error adding class: " . mysqli_error($conn);
    }
}

// Handle Update
if (isset($_POST['update_class'])) {
    $class_id = mysqli_real_escape_string($conn, $_POST['class_id']);
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $instructor = mysqli_real_escape_string($conn, $_POST['instructor']);
    $schedule_date = mysqli_real_escape_string($conn, $_POST['schedule_date']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
    
    $update_query = "UPDATE class_schedule SET 
                     class_name='$class_name', 
                     instructor='$instructor', 
                     schedule_date='$schedule_date', 
                     start_time='$start_time', 
                     end_time='$end_time', 
                     capacity='$capacity' 
                     WHERE id='$class_id'";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Class updated successfully!";
    } else {
        $error = "Error updating class: " . mysqli_error($conn);
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM class_schedule WHERE id='$delete_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        $success = "Class deleted successfully!";
    } else {
        $error = "Error deleting class: " . mysqli_error($conn);
    }
}

// Handle Registration
if (isset($_GET['register'])) {
    $class_id = mysqli_real_escape_string($conn, $_GET['register']);
    
    // Check if already registered
    $check_query = "SELECT * FROM class_registrations WHERE user_id='$user_id' AND class_id='$class_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "You are already registered for this class!";
    } else {
        // Check class capacity
        $class_query = "SELECT * FROM class_schedule WHERE id='$class_id'";
        $class_result = mysqli_query($conn, $class_query);
        $class = mysqli_fetch_assoc($class_result);
        
        $reg_query = "SELECT COUNT(*) as count FROM class_registrations WHERE class_id='$class_id'";
        $reg_result = mysqli_query($conn, $reg_query);
        $reg_count = mysqli_fetch_assoc($reg_result);
        
        if ($reg_count['count'] >= $class['capacity']) {
            $error = "Class is full!";
        } else {
            $register_query = "INSERT INTO class_registrations (user_id, class_id) VALUES ('$user_id', '$class_id')";
            if (mysqli_query($conn, $register_query)) {
                $success = "Successfully registered for class!";
            } else {
                $error = "Error registering for class: " . mysqli_error($conn);
            }
        }
    }
}

// Get class for editing
$edit_class = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = "SELECT * FROM class_schedule WHERE id='$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);
    if ($edit_result) {
        $edit_class = mysqli_fetch_assoc($edit_result);
    }
}

// Get all classes with proper error handling
$class_query = "SELECT * FROM class_schedule ORDER BY schedule_date, start_time";
$class_result = mysqli_query($conn, $class_query);

if ($class_result === false) {
    error_log("Class schedule query failed: " . mysqli_error($conn));
    $error = "There was an error loading the class schedule. Please try again later.";
    $class_result = false; // Mark as failed
}

// Get registered classes
$registered_query = "SELECT cs.* FROM class_schedule cs 
                     JOIN class_registrations cr ON cs.id = cr.class_id 
                     WHERE cr.user_id = '$user_id' 
                     ORDER BY cs.schedule_date, cs.start_time";
$registered_result = mysqli_query($conn, $registered_query);
if ($registered_result === false) {
    error_log("Registered classes query failed: " . mysqli_error($conn));
    $registered_result = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Schedule - FitLife Gym</title>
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
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn {
            padding: 12px 30px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: #3498db; }
        .btn-danger { background: #e74c3c; }
        .btn-secondary { background: #95a5a6; }
        .btn-small { padding: 8px 16px; font-size: 14px; }
        .btn-success { background: #2ecc71; }
        .schedule-table {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
        }
        td { padding: 15px; border-bottom: 1px solid #dee2e6; }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .action-buttons { display: flex; gap: 10px; }
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-available { background: #d4edda; color: #155724; }
        .status-full { background: #f8d7da; color: #721c24; }
        .status-registered { background: #d1ecf1; color: #0c5460; }
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #dee2e6;
        }
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
            border-bottom: 3px solid transparent;
        }
        .tab.active {
            color: #00e676;
            border-bottom: 3px solid #00e676;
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
    <div class="navbar">
        <div class="brand">FitLife Gym</div>
        <nav>
            <a href="user_dashboard.php">Dashboard</a>
            <a href="my_profile.php">My Profile</a>
            <a href="my_workouts.php">Workouts</a>
            <a href="my_diet.php">Diet Plan</a>
            <a href="class_schedule.php">Class Schedule</a>
            <a href="my_attendance.php">Attendance</a>
            <a href="logout.php" style="padding: 8px 20px; background: #e74c3c; color: white; border-radius: 8px;">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1> Class Schedule</h1>
            <p>View and register for fitness classes</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($_SESSION['user_type'] == 'admin'): ?>
        <div class="form-section">
            <h2><?php echo $edit_class ? ' Edit Class' : ' Add New Class'; ?></h2>
            <form method="POST">
                <?php if ($edit_class): ?>
                    <input type="hidden" name="class_id" value="<?php echo $edit_class['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Class Name *</label>
                        <input type="text" name="class_name" value="<?php echo $edit_class ? htmlspecialchars($edit_class['class_name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Instructor *</label>
                        <input type="text" name="instructor" value="<?php echo $edit_class ? htmlspecialchars($edit_class['instructor']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Schedule Date *</label>
                        <input type="date" name="schedule_date" value="<?php echo $edit_class ? $edit_class['schedule_date'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Start Time *</label>
                        <input type="time" name="start_time" value="<?php echo $edit_class ? $edit_class['start_time'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>End Time *</label>
                        <input type="time" name="end_time" value="<?php echo $edit_class ? $edit_class['end_time'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Capacity *</label>
                        <input type="number" name="capacity" value="<?php echo $edit_class ? $edit_class['capacity'] : ''; ?>" min="1" required>
                    </div>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 15px;">
                    <button type="submit" name="<?php echo $edit_class ? 'update_class' : 'add_class'; ?>" class="btn">
                        <?php echo $edit_class ? 'Update Class' : 'Add Class'; ?>
                    </button>
                    <?php if ($edit_class): ?>
                        <a href="class_schedule.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="tabs">
            <div class="tab active" onclick="showTab('all-classes')">All Classes</div>
            <div class="tab" onclick="showTab('my-classes')">My Registered Classes</div>
        </div>
        
        <div id="all-classes" class="tab-content active">
            <div class="schedule-table">
                <h2>Available Classes</h2>
                <?php if ($class_result !== false && mysqli_num_rows($class_result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th>Instructor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Capacity</th>
                                <th>Available</th>
                                <th>Status</th>
                                <?php if ($_SESSION['user_type'] == 'member'): ?>
                                    <th>Action</th>
                                <?php endif; ?>
                                <?php if ($_SESSION['user_type'] == 'admin'): ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Reset pointer to beginning
                            mysqli_data_seek($class_result, 0);
                            while($class = mysqli_fetch_assoc($class_result)): 
                                // Check if user is registered for this class
                                $is_registered = false;
                                if ($registered_result !== false) {
                                    mysqli_data_seek($registered_result, 0);
                                    while($reg = mysqli_fetch_assoc($registered_result)) {
                                        if ($reg['id'] == $class['id']) {
                                            $is_registered = true;
                                            break;
                                        }
                                    }
                                }
                                
                                // Get registration count
                                $reg_count_query = "SELECT COUNT(*) as count FROM class_registrations WHERE class_id='{$class['id']}'";
                                $reg_count_result = mysqli_query($conn, $reg_count_query);
                                $reg_count = $reg_count_result ? mysqli_fetch_assoc($reg_count_result) : ['count' => 0];
                                $available = $class['capacity'] - $reg_count['count'];
                                $is_full = $available <= 0;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['instructor']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($class['schedule_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($class['start_time'])) . ' - ' . date('g:i A', strtotime($class['end_time'])); ?></td>
                                <td><?php echo $class['capacity']; ?></td>
                                <td><?php echo $available; ?></td>
                                <td>
                                    <?php if ($is_registered): ?>
                                        <span class="status-badge status-registered">Registered</span>
                                    <?php elseif ($is_full): ?>
                                        <span class="status-badge status-full">Full</span>
                                    <?php else: ?>
                                        <span class="status-badge status-available">Available</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($_SESSION['user_type'] == 'member'): ?>
                                    <td>
                                        <?php if (!$is_registered && !$is_full): ?>
                                            <a href="?register=<?php echo $class['id']; ?>" class="btn btn-success btn-small" onclick="return confirm('Register for this class?')">Register</a>
                                        <?php elseif ($is_registered): ?>
                                            <span class="btn btn-secondary btn-small" style="cursor: default;">Registered</span>
                                        <?php else: ?>
                                            <span class="btn btn-danger btn-small" style="cursor: default;">Full</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                                <?php if ($_SESSION['user_type'] == 'admin'): ?>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="?edit=<?php echo $class['id']; ?>" class="btn btn-secondary btn-small">Edit</a>
                                            <a href="?delete=<?php echo $class['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this class?')">Delete</a>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php elseif ($class_result === false): ?>
                    <p style="text-align: center; color: #e74c3c; padding: 40px; background: #f8d7da; border-radius: 8px;">
                        Error loading class schedule. Please try again later or contact support.
                    </p>
                <?php else: ?>
                    <p style="text-align: center; color: #7f8c8d; padding: 40px;">No classes scheduled yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div id="my-classes" class="tab-content">
            <div class="schedule-table">
                <h2>My Registered Classes</h2>
                <?php if ($registered_result !== false && mysqli_num_rows($registered_result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th>Instructor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($registered_result, 0);
                            while($class = mysqli_fetch_assoc($registered_result)): 
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['instructor']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($class['schedule_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($class['start_time'])) . ' - ' . date('g:i A', strtotime($class['end_time'])); ?></td>
                                <td><span class="status-badge status-registered">Registered</span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php elseif ($registered_result === false): ?>
                    <p style="text-align: center; color: #e74c3c; padding: 40px; background: #f8d7da; border-radius: 8px;">
                        Error loading registered classes. Please try again later.
                    </p>
                <?php else: ?>
                    <p style="text-align: center; color: #7f8c8d; padding: 40px;">You haven't registered for any classes yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>