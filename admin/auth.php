<?php
// Start session to manage user login state
session_start();

// Include the database configuration file
require_once "../includes/config.php";

// Redirect to login page if the request method is not POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: index.php");
    exit;
}

// Ensure username and password are set
if (!isset($_POST["username"]) || !isset($_POST["password"])) {
    $_SESSION["login_error"] = "Please enter both username and password.";
    header("location: index.php");
    exit;
}

// Sanitize and retrieve credentials from the form submission
$username = trim($_POST["username"]);
$password = trim($_POST["password"]);

// Basic validation
if (empty($username) || empty($password)) {
    $_SESSION["login_error"] = "Username and password cannot be empty.";
    header("location: index.php");
    exit;
}

try {
    // Prepare SQL statement to prevent SQL injection
    $sql = "SELECT id, username, password, role FROM users WHERE username = :username AND role = 'Administrator'";
    
    if ($stmt = $pdo->prepare($sql)) {
        // Bind parameters
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        
        // Execute the statement
        $stmt->execute();
        
        // Check if a user was found
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch();
            
            // Verify the password against the stored hash
            if (password_verify($password, $user["password"])) {
                // Password is correct, start a new session
                session_regenerate_id(); // Mitigate session fixation
                
                // Store data in session variables
                $_SESSION["admin_loggedin"] = true;
                $_SESSION["admin_id"] = $user["id"];
                $_SESSION["admin_username"] = $user["username"];
                
                // Redirect to the administrator dashboard
                header("location: dashboard.php");
                exit;
            } else {
                // Invalid password
                $_SESSION["login_error"] = "Invalid username or password.";
            }
        } else {
            // No administrator account found with that username
            $_SESSION["login_error"] = "Invalid username or password.";
        }
        
        // Close the statement
        unset($stmt);
    }
} catch (PDOException $e) {
    // Generic error message for database issues
    $_SESSION["login_error"] = "An error occurred. Please try again later.";
    // Optionally log the detailed error: error_log($e->getMessage());
}

// Close the database connection
unset($pdo);

// If login failed, redirect back to the login page
header("location: index.php");
exit;
?>
