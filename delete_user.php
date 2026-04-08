<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
session_start();
include 'db.php';

// Check if user is logged in AND is an admin
$uid = $_SESSION['user_id'];
$check = mysqli_query($conn, "SELECT role FROM users WHERE id='$uid'");
$user = mysqli_fetch_assoc($check);

if ($user['role'] !== 'admin') {
    die("Unauthorized access.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Prevent admin from deleting themselves
    if ($id == $_SESSION['user_id']) {
        header("Location: dashboard.php?msg=cannot_delete_self");
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
        header("Location: dashboard.php?msg=deleted");
    }
}
?>