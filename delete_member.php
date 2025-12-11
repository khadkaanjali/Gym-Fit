<?php
require_once 'config.php';
requireLogin();

if (isset($_GET['id'])) {
    $id = sanitize($_GET['id']);
    
    // Delete member
    $sql = "DELETE FROM members WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Member deleted successfully!";
    } else {
        $_SESSION['error'] = "Error deleting member: " . mysqli_error($conn);
    }
}

header("Location: members.php");
exit();
?>