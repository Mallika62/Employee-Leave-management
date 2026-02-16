<?php
// Start the session
session_start();

// Database connection details
$server = "localhost";
$user = "root";
$password = "";
$db = "project";

// Create connection
$con = new mysqli($server, $user, $password, $db);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
} else {
    echo "db connect";
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $con->real_escape_string($_POST['username']);
    $pass = $con->real_escape_string($_POST['pass']);
    
    // Hash password for secure comparison
    //$hashed_pass = md5($pass);

    // Query to check if username and password match
    $query = "SELECT * FROM adminreg WHERE username=? AND pass=?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ss", $username, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if query returns any rows
    if ($result->num_rows > 0) {
        // Set session variable
        $prf = $result->fetch_assoc();

        // Store employee details in session
        $_SESSION['aname'] = $prf['username'];
        $_SESSION['apass'] = $prf['pass'];

        // Redirect to dashboard
        echo "<script> alert('Login successful!'); window.location.href='dashboard.php'; </script>";
    } else {
        // Invalid credentials
        echo "<script> alert('Invalid username or password'); window.location.href='loginadmin.php'; </script>";
    }
}

// Close connection
$con->close();
?>


