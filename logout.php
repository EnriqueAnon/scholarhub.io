<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
// Start the session to gain access to existing session data
session_start();

// --- LOGOUT PROCESS ---

// Remove all session variables (like user_id and user_name) from memory
session_unset();

// Completely destroy the session on the server side
session_destroy();

// Note: We removed the immediate header() redirect to allow the HTML message to show.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Scholar Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow border-0 p-5">
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        
                        <h2 class="text-success">Logged Out Successfully!</h2>
                        <p class="lead mt-3">Thank you for using **Scholar Hub**.</p>
                        <p class="text-muted">You are being redirected to the login page in 3 seconds...</p>
                        
                        <hr class="my-4">
                        
                        <p class="small">If you are not redirected automatically, 
                            <a href="login.php" class="text-decoration-none fw-bold">click here to login</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>