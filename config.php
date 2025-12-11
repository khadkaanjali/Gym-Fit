<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gym_nepal";

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Simple function to prevent SQL injection
function clean_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Check if user is regular user
function is_user() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'user';
}

// Redirect if not logged in
function check_login() {
    if (!is_logged_in()) {
        header("Location: index.php");
        exit();
    }
}

// Redirect admin to admin page
function redirect_admin() {
    if (is_admin()) {
        header("Location: admin.php");
        exit();
    }
}

// Redirect user to user page
function redirect_user() {
    if (is_user()) {
        header("Location: user.php");
        exit();
    }
}
?>