<?php
session_start();
include("inc.php");

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_trainer'])) {
    $trainer_id = mysqli_real_escape_string($conn, $_POST['trainer_id']);
    $session_date = mysqli_real_escape_string($conn, $_POST['session_date']);
    $session_time = mysqli_real_escape_string($conn, $_POST['session_time']);
    $session_type = mysqli_real_escape_string($conn, $_POST['session_type']);
    
    $insert_query = "INSERT INTO trainer_bookings (user_id, trainer_id, session_date, session_time, session_type, status) 
                     VALUES ('$user_id', '$trainer_id', '$session_date', '$session_time', '$session_type', 'pending')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_message = "Trainer session booked successfully! Waiting for confirmation.";
    } else {
        $error_message = "Error booking session: " . mysqli_error($conn);
    }
}

// Fetch all trainers
$trainers_query = "SELECT * FROM trainers WHERE status='active' ORDER BY name ASC";
$trainers_result = mysqli_query($conn, $trainers_query);

// Fetch user's bookings
$bookings_query = "SELECT tb.*, t.name as trainer_name, t.specialization 
                   FROM trainer_bookings tb 
                   JOIN trainers t ON tb.trainer_id = t.id 
                   WHERE tb.user_id='$user_id' 
                   ORDER BY tb.session_date DESC, tb.session_time DESC";
$bookings_result = mysqli_query($conn, $bookings_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Trainer - FitLife Gym</title>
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
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .trainers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .trainer-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .trainer-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
            color: white;
        }
        .trainer-name {
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 5px;
        }
        .trainer-specialization {
            color: #00e676;
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #00e676;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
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
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .bookings-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .booking-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #00e676;
        }
        .booking-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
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
            <h1>Book a Personal Trainer</h1>
            <p>Choose from our certified trainers and schedule your session</p>
        </div>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <h2 style="color: white; margin-bottom: 20px;">Available Trainers</h2>
        
        <div class="trainers-grid">
            <?php if ($trainers_result && mysqli_num_rows($trainers_result) > 0): ?>
                <?php while($trainer = mysqli_fetch_assoc($trainers_result)): ?>
                <div class="trainer-card">
                    <div class="trainer-avatar"></div>
                    <div class="trainer-name"><?php echo htmlspecialchars($trainer['name']); ?></div>
                    <div class="trainer-specialization"><?php echo htmlspecialchars($trainer['specialization']); ?></div>
                    
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ecf0f1;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px;">
                            <span>Experience:</span>
                            <span style="font-weight: 600;"><?php echo $trainer['experience']; ?> years</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px;">
                            <span>Rate:</span>
                            <span style="font-weight: 600;">Rs.<?php echo number_format($trainer['hourly_rate']); ?>/hour</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span>Available:</span>
                            <span style="font-weight: 600;"><?php echo htmlspecialchars($trainer['available_days']); ?></span>
                        </div>
                    </div>
                    
                    <button class="btn" onclick="openBookingModal(<?php echo $trainer['id']; ?>, '<?php echo addslashes($trainer['name']); ?>', <?php echo $trainer['hourly_rate']; ?>)">
                        Book Session
                    </button>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="background: white; border-radius: 15px; padding: 40px; text-align: center; color: #7f8c8d;">
                    No trainers available at the moment
                </div>
            <?php endif; ?>
        </div>
        
        <div class="bookings-section">
            <h2>Your Bookings</h2>
            <?php if ($bookings_result && mysqli_num_rows($bookings_result) > 0): ?>
                <?php while($booking = mysqli_fetch_assoc($bookings_result)): ?>
                <div class="booking-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
                        <div style="font-size: 18px; font-weight: 600;"><?php echo htmlspecialchars($booking['trainer_name']); ?></div>
                        <div class="booking-status status-<?php echo $booking['status']; ?>">
                            <?php echo strtoupper($booking['status']); ?>
                        </div>
                    </div>
                    <div style="color: #7f8c8d; font-size: 14px;">
                        <div><strong>Specialization:</strong> <?php echo htmlspecialchars($booking['specialization']); ?></div>
                        <div><strong>Session Type:</strong> <?php echo htmlspecialchars($booking['session_type']); ?></div>
                        <div><strong>Date:</strong> <?php echo date('F d, Y', strtotime($booking['session_date'])); ?></div>
                        <div><strong>Time:</strong> <?php echo date('g:i A', strtotime($booking['session_time'])); ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #7f8c8d;">No bookings yet. Book your first session above!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <div>
                <span class="close-modal" onclick="closeBookingModal()">&times;</span>
                <h2>Book Training Session</h2>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="trainer_id" id="modal_trainer_id">
                
                <div class="form-group">
                    <label>Trainer</label>
                    <input type="text" id="modal_trainer_name" readonly>
                </div>
                
                <div class="form-group">
                    <label>Session Type</label>
                    <select name="session_type" required>
                        <option value="">Select session type</option>
                        <option value="Personal Training">Personal Training</option>
                        <option value="Strength Training">Strength Training</option>
                        <option value="Cardio Training">Cardio Training</option>
                        <option value="Weight Loss">Weight Loss</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Session Date</label>
                    <input type="date" name="session_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Session Time</label>
                    <input type="time" name="session_time" required>
                </div>
                
                <div class="form-group">
                    <label>Rate per Hour</label>
                    <input type="text" id="modal_trainer_rate" readonly>
                </div>
                
                <button type="submit" name="book_trainer" class="btn">Confirm Booking</button>
            </form>
        </div>
    </div>
    
    <script>
        function openBookingModal(trainerId, trainerName, rate) {
            document.getElementById('modal_trainer_id').value = trainerId;
            document.getElementById('modal_trainer_name').value = trainerName;
            document.getElementById('modal_trainer_rate').value = 'Rs. ' + rate.toLocaleString() + '/hour';
            document.getElementById('bookingModal').classList.add('active');
        }
        
        function closeBookingModal() {
            document.getElementById('bookingModal').classList.remove('active');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('bookingModal');
            if (event.target === modal) {
                closeBookingModal();
            }
        }
    </script>
</body>
</html>