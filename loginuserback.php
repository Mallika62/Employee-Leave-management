<?php
// Database connection details
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

// Create connection
$conn = mysqli_connect($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Employeecode = $_POST['Employeecode'];
    $password = $_POST['password'];

    // Query to check if employee exists with provided credentials
    $sql="SELECT * FROM employee WHERE Employeecode = ? AND password = ?";
    $stmt=$conn->prepare($sql);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $Employeecode, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch employee details
        $prf = $result->fetch_assoc();
        
        // Store employee details in session
        $_SESSION['code'] = $prf['Employeecode'];
        $_SESSION['name'] = $prf['EmployeeName'];
        $_SESSION['email'] = $prf['Email'];
        $_SESSION['phone'] = $prf['MobileNumber'];
        $_SESSION['Gender'] = $prf['Gender'];
        $_SESSION['dept'] = $prf['dept'];
        $_SESSION['dob'] = $prf['DOB'];
        $_SESSION['city'] = $prf['City_Town'];
        $_SESSION['password'] = $prf['password'];
        //echo $_SESSION['code'];
        // Redirect to a different page
        echo "<script>alert('Login successful!'); window.location.href='edash.php';</script>";
    } else {
        // Invalid login details
        echo "<script>alert('Invalid details, are you new user? just REGISTER once,if not move with LOGIN'); window.location.href='empreg.php';</script>";
    }
    
    $stmt->close();
}

$conn->close();
?>