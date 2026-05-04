<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'DBConn.php';

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM tblUser WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>ZA Thrift - User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            <p>User <?php echo htmlspecialchars($_SESSION['full_name']); ?> is logged in</p>
        </div>
        
        <div class="nav">
            <a href="user_dashboard.php">Dashboard</a>
            <a href="shop.php">Shop Now</a>
            <a href="logout.php">Logout</a>
        </div>
        
        <div class="card">
            <h2>Your Profile Information</h2>
            <table class="table">
                <tr><th>User ID</th><td><?php echo $user['user_id']; ?></td></tr>
                <tr><th>Username</th><td><?php echo htmlspecialchars($user['username']); ?></td></tr>
                <tr><th>Email</th><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
                <tr><th>Full Name</th><td><?php echo htmlspecialchars($user['full_name']); ?></td></tr>
                <tr><th>Account Status</th><td><?php echo $user['verified'] ? '<span style="color:green;">✓ Verified</span>' : '<span style="color:orange;">⏳ Pending Verification</span>'; ?></td></tr>
                <tr><th>Member Since</th><td><?php echo $user['created_at']; ?></td></tr>
            </table>
        </div>
        
        <div class="card">
            <h2>Quick Actions</h2>
            <a href="shop.php" class="btn btn-primary">Browse Products</a>
        </div>
    </div>
</body>
</html>