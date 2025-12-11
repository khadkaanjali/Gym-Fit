<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Handle Create
if (isset($_POST['add_workout'])) {
    $workout_name = mysqli_real_escape_string($conn, $_POST['workout_name']);
    $workout_type = mysqli_real_escape_string($conn, $_POST['workout_type']);
    $sets = mysqli_real_escape_string($conn, $_POST['sets']);
    $reps = mysqli_real_escape_string($conn, $_POST['reps']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $workout_date = mysqli_real_escape_string($conn, $_POST['workout_date']);
    
    $insert_query = "INSERT INTO workouts (user_id, workout_name, workout_type, sets, reps, weight, duration, notes, workout_date) 
                     VALUES ('$user_id', '$workout_name', '$workout_type', '$sets', '$reps', '$weight', '$duration', '$notes', '$workout_date')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success = "Workout added successfully!";
    } else {
        $error = "Error adding workout: " . mysqli_error($conn);
    }
}

// Handle Update
if (isset($_POST['update_workout'])) {
    $workout_id = mysqli_real_escape_string($conn, $_POST['workout_id']);
    $workout_name = mysqli_real_escape_string($conn, $_POST['workout_name']);
    $workout_type = mysqli_real_escape_string($conn, $_POST['workout_type']);
    $sets = mysqli_real_escape_string($conn, $_POST['sets']);
    $reps = mysqli_real_escape_string($conn, $_POST['reps']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $workout_date = mysqli_real_escape_string($conn, $_POST['workout_date']);
    
    $update_query = "UPDATE workouts SET 
                     workout_name='$workout_name', 
                     workout_type='$workout_type', 
                     sets='$sets', 
                     reps='$reps', 
                     weight='$weight', 
                     duration='$duration', 
                     notes='$notes',
                     workout_date='$workout_date'
                     WHERE id='$workout_id' AND user_id='$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Workout updated successfully!";
    } else {
        $error = "Error updating workout: " . mysqli_error($conn);
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM workouts WHERE id='$delete_id' AND user_id='$user_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        $success = "Workout deleted successfully!";
    } else {
        $error = "Error deleting workout: " . mysqli_error($conn);
    }
}

// Get workout for editing
$edit_workout = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = "SELECT * FROM workouts WHERE id='$edit_id' AND user_id='$user_id'";
    $edit_result = mysqli_query($conn, $edit_query);
    $edit_workout = mysqli_fetch_assoc($edit_result);
}

// Get all workouts
$workouts_query = "SELECT * FROM workouts WHERE user_id='$user_id' ORDER BY workout_date DESC";
$workouts_result = mysqli_query($conn, $workouts_query);

// Calculate statistics
$total_workouts = mysqli_num_rows($workouts_result);
$total_sets = 0;
$total_duration = 0;
$week_workouts = 0;

// Get current week workouts
$week_query = "SELECT COUNT(*) as count FROM workouts WHERE user_id='$user_id' AND WEEK(workout_date) = WEEK(CURDATE())";
$week_result = mysqli_query($conn, $week_query);
$week_data = mysqli_fetch_assoc($week_result);
$week_workouts = $week_data['count'];

// Calculate totals
if ($workouts_result) {
    mysqli_data_seek($workouts_result, 0); // Reset pointer
    while($workout = mysqli_fetch_assoc($workouts_result)) {
        $total_sets += $workout['sets'];
        $total_duration += $workout['duration'];
    }
    mysqli_data_seek($workouts_result, 0); // Reset pointer again
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Workouts - FitLife Gym</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
        .btn-danger { background: #e74c3c; }
        .btn-secondary { background: #95a5a6; }
        .btn-small { padding: 8px 16px; font-size: 14px; }
        .workout-table {
            background: white;
            border-radius: 15px;
            padding: 40px;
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
        .workout-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .type-strength { background: #e3f2fd; color: #1565c0; }
        .type-cardio { background: #fff3e0; color: #e65100; }
        .type-flexibility { background: #f3e5f5; color: #6a1b9a; }
        .type-sports { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="brand">FitLife Gym</div>
        <nav>
            <a href="user_dashboard.php">Dashboard</a>
            <a href="my_profile.php">My Profile</a>
            <a href="my_workouts.php">Workouts</a>
            <a href="my_attendance.php">Attendance</a>
            <a href="logout.php" style="padding: 8px 20px; background: #e74c3c; color: white; border-radius: 8px;">Logout</a>
        </nav>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1> My Workouts</h1>
            <p>Track and manage your workout routines</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $total_workouts; ?></div>
                <div>Total Workouts</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $total_sets; ?></div>
                <div>Total Sets</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $total_duration; ?> min</div>
                <div>Total Duration</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"></div>
                <div class="stat-value"><?php echo $week_workouts; ?></div>
                <div>This Week</div>
            </div>
        </div>
        
        <div class="form-section">
            <h2><?php echo $edit_workout ? ' Edit Workout' : ' Add New Workout'; ?></h2>
            <form method="POST">
                <?php if ($edit_workout): ?>
                    <input type="hidden" name="workout_id" value="<?php echo $edit_workout['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Workout Name *</label>
                        <input type="text" name="workout_name" value="<?php echo $edit_workout ? htmlspecialchars($edit_workout['workout_name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Workout Type *</label>
                        <select name="workout_type" required>
                            <option value="">Select Type</option>
                            <option value="strength" <?php echo ($edit_workout && $edit_workout['workout_type'] == 'strength') ? 'selected' : ''; ?>>Strength</option>
                            <option value="cardio" <?php echo ($edit_workout && $edit_workout['workout_type'] == 'cardio') ? 'selected' : ''; ?>>Cardio</option>
                            <option value="flexibility" <?php echo ($edit_workout && $edit_workout['workout_type'] == 'flexibility') ? 'selected' : ''; ?>>Flexibility</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Sets</label>
                        <input type="number" name="sets" value="<?php echo $edit_workout ? $edit_workout['sets'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Reps</label>
                        <input type="number" name="reps" value="<?php echo $edit_workout ? $edit_workout['reps'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Weight (kg)</label>
                        <input type="number" name="weight" value="<?php echo $edit_workout ? $edit_workout['weight'] : ''; ?>" step="0.5">
                    </div>
                    <div class="form-group">
                        <label>Duration (minutes)</label>
                        <input type="number" name="duration" value="<?php echo $edit_workout ? $edit_workout['duration'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Workout Date *</label>
                        <input type="date" name="workout_date" value="<?php echo $edit_workout ? $edit_workout['workout_date'] : date('Y-m-d'); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes"><?php echo $edit_workout ? htmlspecialchars($edit_workout['notes']) : ''; ?></textarea>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 15px;">
                    <button type="submit" name="<?php echo $edit_workout ? 'update_workout' : 'add_workout'; ?>" class="btn">
                        <?php echo $edit_workout ? 'Update Workout' : 'Add Workout'; ?>
                    </button>
                    <?php if ($edit_workout): ?>
                        <a href="my_workouts.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="workout-table">
            <h2>Workout History</h2>
            <?php if ($workouts_result && mysqli_num_rows($workouts_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Workout Name</th>
                            <th>Type</th>
                            <th>Sets</th>
                            <th>Reps</th>
                            <th>Weight</th>
                            <th>Duration</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($workout = mysqli_fetch_assoc($workouts_result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($workout['workout_date'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($workout['workout_name']); ?></strong></td>
                            <td>
                                <span class="workout-badge type-<?php echo $workout['workout_type']; ?>">
                                    <?php echo ucfirst($workout['workout_type']); ?>
                                </span>
                            </td>
                            <td><?php echo $workout['sets'] ?: '-'; ?></td>
                            <td><?php echo $workout['reps'] ?: '-'; ?></td>
                            <td><?php echo $workout['weight'] ? $workout['weight'] . ' kg' : '-'; ?></td>
                            <td><?php echo $workout['duration'] ? $workout['duration'] . ' min' : '-'; ?></td>
                            <td><?php echo htmlspecialchars(substr($workout['notes'], 0, 30)) . (strlen($workout['notes']) > 30 ? '...' : ''); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="?edit=<?php echo $workout['id']; ?>" class="btn btn-secondary btn-small">Edit</a>
                                    <a href="?delete=<?php echo $workout['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this workout?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #7f8c8d; padding: 40px;">No workouts recorded yet. Start by adding your first workout!</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>