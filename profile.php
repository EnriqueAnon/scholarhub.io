<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
// Start the session to access logged-in user data
session_start();

// Include the database connection
include 'db.php';

// --- ACCESS CONTROL CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch current user details from the database
$user_id = $_SESSION['user_id'];
$query = "SELECT name, email FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Scholar Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Scholar Hub</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Home</a>
                <a class="nav-link active" href="profile.php">Profile</a>
                <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">User Profile</h4>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="mb-4">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&size=128&background=random" 
                                 class="rounded-circle border shadow-sm" alt="Profile Picture">
                        </div>
                        
                        <table class="table table-borderless text-start">
                            <tr>
                                <th class="text-muted w-25">Full Name:</th>
                                <td class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Email:</th>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Account ID:</th>
                                <td>#<?php echo $user_id; ?></td>
                            </tr>
                        </table>

                        <hr>

                        <div class="d-grid gap-2">
                            <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>