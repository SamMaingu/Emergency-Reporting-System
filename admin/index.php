<?php
// Start session to manage user login state
session_start();

// If the administrator is already logged in, redirect them to the dashboard
if(isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true){
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ERS</title>
    <link rel="stylesheet" href="templates/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="../assets/images/logo.jpg" alt="Logo">
        </div>
        <h2>Administrator Login</h2>
        <?php 
        // Display login errors if they are set in the session
        if(!empty($_SESSION["login_error"])){
            echo '<div class="alert">' . htmlspecialchars($_SESSION["login_error"]) . '</div>';
            unset($_SESSION["login_error"]); // Clear the error message after displaying
        }
        ?>
        <form action="auth.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn">Login</button>
            </div>
        </form>
    </div>
</body>
</html>
