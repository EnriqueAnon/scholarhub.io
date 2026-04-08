<?php
// Include the database connection file to access the $conn variable
include 'db.php';
$error = ""; // Initialize an empty variable to store error messages

// Check if the 'Register' button has been clicked (Form submission check)
if (isset($_POST['register'])) {
    
    // --- STEP 1: SANITIZATION & SECURITY ---
    // Clean user input to prevent Cross-Site Scripting (XSS) and SQL Injection
    $name = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['name']));
    $email = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['email']));
    // We don't sanitize the password yet because we need the raw characters for hashing
    $pass = $_POST['password'];
    $conf_pass = $_POST['confirm_password'];

    // --- STEP 2: SERVER-SIDE VALIDATION ---
    // Check if any fields are left empty
    if (empty($name) || empty($email) || empty($pass)) {
        $error = "All fields are required.";
    } 
    // Ensure the password is long enough for security
    elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } 
    // Check if the password and the confirmation password match
    elseif ($pass !== $conf_pass) {
        $error = "Passwords do not match.";
    } 
    else {
        // --- STEP 3: PASSWORD HASHING ---
        // Securely scramble the password so it isn't stored as plain text in the database
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        // Prepare the SQL command to save the user data
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_pass')";
        
        // Execute the query
        if (mysqli_query($conn, $sql)) {
            // If successful, send the user to the login page with a success message
            header("Location: login.php?msg=success");
            exit(); // Stop further script execution after redirect
        } else {
            // If the query fails (usually due to a duplicate email), set an error message
            $error = "Registration failed. Email might already be taken.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Scholar Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Student Registration</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" minlength="6">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small>Familiar? <a href="login.php">Login here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>