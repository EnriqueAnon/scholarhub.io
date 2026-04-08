<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
// Start a session to allow the server to "remember" the user across different pages
session_start();

// Include the database connection configuration
include 'db.php';
$error = ""; // Initialize a variable to hold any error messages for the user

// Check if the login form was submitted
if (isset($_POST['login'])) {
    // Sanitize the email input to prevent SQL injection attacks
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    // Get the raw password from the form (it will be compared later, not stored)
    $pass = $_POST['password'];

    // Search for a user in the database with the provided email
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    // If exactly one user was found with that email...
    if (mysqli_num_rows($result) == 1) {
        // Fetch the user's data (including the hashed password) into an associative array
        $user = mysqli_fetch_assoc($result);
        
        // Compare the raw password from the form with the hashed password from the database
        if (password_verify($pass, $user['password'])) {
            // If they match, save important user details into the global $_SESSION variable
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            // Send the user to the dashboard page
            header("Location: dashboard.php");
            exit(); // Stop any further code execution
        } else {
            // If the password doesn't match, set an error message
            $error = "Incorrect password!";
        }
    } else {
        // If no user exists with that email, set an error message
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Scholar Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Student Login</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($_GET['msg'])): ?>
                            <div class="alert alert-success text-center">Registration successful! Please login.</div>
                        <?php endif; ?>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-success w-100">Login</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small>Unfamiliar? <a href="register.php">Register Here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>