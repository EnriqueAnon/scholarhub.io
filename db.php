<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
// Database connection details
$host = "localhost";    // The server where your database is running
$user = "root";         // The username used to access the database
$pass = "";             // The password for the database (empty by default on many local servers)
$db   = "scholar_hub";  // The specific name of the database you want to use

// Create a connection to the MySQL database using the details above
$conn = mysqli_connect($host, $user, $pass, $db);

// Check if the connection was successful
if (!$conn) {
    // If the connection failed, stop the script and show the error message
    die("Connection failed: " . mysqli_connect_error());
}
?>