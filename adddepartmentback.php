<?php

// Check if the request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $departmentName = $_POST['departmentName'] ?? '';
    $departmentShortName = $_POST['departmentShortName'] ?? '';
    $departmentCode = $_POST['departmentCode'] ?? '';
    
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "project");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if the department already exists
    $sql = "SELECT * FROM department WHERE dept_name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $departmentName);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // If department already exists
        echo "<script type='text/javascript'>alert('Department already exists!');</script>";
        echo "<script>window.location.href='../dashboard.php';</script>";  // Fixed <script> typo
    } else {
        // Insert the new department
        $sql2 = "INSERT INTO department (dept_name, dept_short_name, dept_code) VALUES (?, ?, ?)";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("sss", $departmentName, $departmentShortName, $departmentCode);
        
        if ($stmt2->execute()) {
            echo "<script>alert('Department added successfully');</script>";
            echo "<script>window.location.href='../dashboard.php';</script>";  // Fixed <script> typo
        } else {
            echo "<script>alert('Error adding department');</script>";
        }

        $stmt2->close();
    }

    $stmt->close();
    $conn->close();
}
?>
