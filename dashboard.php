<?php
/*
	Name: ENRIQUE GLENN MICHAEL
	Matrix: 13DIT24F1172
	Date: 5 April 2026
	Title:	Practical Work 2
*/
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch current user's role
$uid = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT role FROM users WHERE id='$uid'");

// CHECK IF QUERY WORKED: This prevents the Fatal Error in your screenshot
if ($user_query) {
    $user_data = mysqli_fetch_assoc($user_query);
    $is_admin = ($user_data['role'] == 'admin');
} else {
    // If the query failed, we default to not being an admin and show a warning
    $is_admin = false;
    $db_error = mysqli_error($conn); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Scholar Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Scholar Hub</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="dashboard.php">Home</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <hr>

        <?php if (isset($db_error)): ?>
            <div class="alert alert-warning">
                <strong>Database Sync Required:</strong> It looks like the 'role' column is missing in your database. 
                <br>Error: <code><?php echo $db_error; ?></code>
            </div>
        <?php endif; ?>

        <?php if ($is_admin): ?>
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Admin Panel: Registered Users</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $users_list = mysqli_query($conn, "SELECT * FROM users");
                            while ($row = mysqli_fetch_assoc($users_list)): 
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><span class="badge <?php echo ($row['role'] == 'admin') ? 'bg-danger' : 'bg-secondary'; ?>"><?php echo $row['role']; ?></span></td>
                                <td>
                                    <a href="update_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Update</a>
                                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                You are logged in as a standard user. Only admins can see the user list.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>