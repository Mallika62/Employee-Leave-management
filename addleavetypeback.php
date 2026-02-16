<?php

$server = "localhost";
$user = "root";
$pass = "";
$db = "project";

// Create connection
$con = mysqli_connect($server, $user, $pass, $db);


// Check if the request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $leave_type = $_POST['leave_type'] ?? '';
    $leaves= $_POST['leaves'] ?? '';
    $gender=$_POST['Gender'] ?? '';
    $description = $_POST['description'] ?? '';
        // You can insert the data into a database here. For now, let's just return the data.
    // Connect to a database (uncomment and configure this section if needed)
    
    $conn = new mysqli("localhost", "root", "", "project");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sqll = "SELECT * FROM leave_type WHERE leave_type='$leave_type'";
    $result2 = mysqli_query($conn, $sqll);
    $count2 = mysqli_fetch_row($result2)[0];

    if ($count2 > 0) {
        echo "<script>alert('this leave already exists');</script>";
        echo "<script>window.location.href='../addleavetype.php';</script>";

    } else {
    $sql="INSERT INTO leave_type (leave_type,leaves,Gender,description) VALUES ('$leave_type','$leaves','$gender','$description')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('leave added successful!');</script>";
        echo "<script>window.location.href='../dashboard.php';</script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }       
}
    
    $conn->close();
}
?>