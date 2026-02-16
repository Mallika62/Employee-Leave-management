<?php include 'navbar.php'; ?>

<?php

// Configuration
$dbHost = 'localhost';
$dbUsername= 'root';
$dbPassword= '';
$dbName='project';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//session_start();
// Retrieve data from database
//$sql = "SELECT * FROM rejected";
$employee_id = $_SESSION['code'];
        
// Prepare the SQL query to prevent SQL injection
$sql = "SELECT * From  rejected WHERE Employeecode = '$employee_id'";

// Prepare the statement
//if ($stmt = mysqli_prepare($con, $sql)) {
    // Bind the employee ID as a parameter to the statement
  //  mysqli_stmt_bind_param($stmt, "s", $employee_id);
    
    // Execute the query
    //mysqli_stmt_execute($stmt);
//}
    // Fetch the result
   // mysqli_stmt_bind_result($stmt, $count);
   // mysqli_stmt_fetch($stmt);

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave Form</title>
    <link rel="stylesheet" href="formcss.css">
    <style>
        /* Container Styling */
        .container {
            width: 70%; /* Made the container smaller */
            margin: auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            position: relative;
            left: 100px; /* Distance from left margin to the container */
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
        a{
            color:black;
            text-decoration:none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Employee Leave Applications</h2>

        <!-- Table Display -->
        <?php
        if ($result->num_rows > 0) {
            echo "<table id='leaveTable'>";
            echo "<thead><tr><th>Employee ID</th><th>Department</th><th>send appllication date</th><th>Leave Type</th><th>Start Date</th><th>End Date</th><th>Reason</th></tr></thead>";
            echo "<tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Employeecode'] . "</td>";
                echo "<td>" . $row['dept'] . "</td>";
                echo "<td>" . $row['date of rejected'] . "</td>";

                echo "<td>" . $row['Leave_Type'] . "</td>";
                echo "<td>" . $row['starting_date'] . "</td>";
                echo "<td>" . $row['ending_date'] . "</td>";
                echo "<td>" . $row['Reason'] . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "No leave applications found.";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>