<?php
// Start the session
session_start();

// Database connection details
$servername = "localhost";
$dbUsername = "root";
$dbPassword = ""; // Empty password
$dbname = "project";

// Create connection
$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve POST data
$currentPassword = $_POST['current-password'];
$newPassword = $_POST['new-password'];
$confirmPassword = $_POST['confirm-password'];

// Check if session username is set
if (!isset($_SESSION['code'])) {
    echo "<script>alert('User is not logged in.'); window.location.href='../loginuser.php';</script>";
    $conn->close();
    exit();
}

$Employeecode = $_SESSION['code'];

// Check if new password and confirm password match
if ($newPassword !== $confirmPassword) {
    echo "<script>alert('New password and confirm password do not match.'); window.location.href='../changepassword1.php';</script>";
    $conn->close();
    exit();
}

// Fetch current password from database
$sql = "SELECT password FROM employee WHERE Employeecode = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $Employeecode);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "<script>alert('Username not found.'); window.location.href='../changepassword1.php';</script>";
    $stmt->close();
    $conn->close();
    exit();
}

$stmt->bind_result($storedPassword);
$stmt->fetch();
$stmt->close();

// Debugging: Output current stored password and provided current password
echo "<pre>Stored Password: $storedPassword</pre>"; // Remove in production
echo "<pre>Provided Current Password: $currentPassword</pre>"; // Remove in production

// Verify current password
if ($currentPassword !== $storedPassword) {
    echo "<script>alert('Current password is incorrect!'); </script>";
    echo "<script>window.location.href='../changepassword1.php';";
    $conn->close();
    exit();
}

// Update password in database
$sql = "UPDATE employee SET password = ? WHERE Employeecode = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("ss", $newPassword, $Employeecode);

if ($stmt->execute()) {
    echo "<script>alert('Password changed successfully.'); window.location.href='../changepassword1.php';</script>";
} else {
    echo "<script>alert('Error changing password: " . $stmt->error . "'); window.location.href='../changepassword1.php';</script>";
}

$stmt->close();
$conn->close();
?>