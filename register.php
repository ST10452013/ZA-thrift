<?php
include 'DBConn.php';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $password = md5($_POST['password']);
    
    $check = "SELECT * FROM tblUser WHERE username='$username' OR email='$email'";
    $checkRes = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($checkRes) > 0) {
        $error = "Username or email already exists.";
    } else {
        $insert = "INSERT INTO tblUser (username, email, password_hash, full_name, verified) 
                   VALUES ('$username', '$email', '$password', '$full_name', 0)";
        if (mysqli_query($conn, $insert)) {
            $message = "Registration successful! Please wait for admin verification before logging in.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ZA Thrift - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ZA Thrift <span>Register</span></h1>
            <p>Create your account to start thrifting</p>
        </div>
        
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Register</button>
            <a href="login.php" style="margin-left: 15px;">Already have an account? Login</a>
        </form>
    </div>
</body>
</html>