<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave Dashboard</title>
    <link rel="stylesheet" href="css/edash.css">
</head>
<body>
<?php  
$server = "localhost";
$user = "root";
$pass = "";
$db = "project";

// Create connection
$con = mysqli_connect($server, $user, $pass, $db);
?>
<?php include 'navbar.php'?>
  <div class="container">
    <h1>Employee Leave Dashboard</h1>

    <div class="dashboard">
        <div class="dashboard-card">
            <h3>Applied Leaves</h3>
            <p id="appliedCount"><?php
            // Assuming session is already started and the database connection is established
             //session_start();
            // Get the employee code from the session
            // session_start();
            $employee_id = $_SESSION['code'];
        
            // Prepare the SQL query to prevent SQL injection
            $sql = "SELECT COUNT(Employeecode) AS count FROM leave_applications WHERE Employeecode = ?";
            
            // Prepare the statement
            if ($stmt = mysqli_prepare($con, $sql)) {
                // Bind the employee ID as a parameter to the statement
                mysqli_stmt_bind_param($stmt, "s", $employee_id);
                
                // Execute the query
                mysqli_stmt_execute($stmt);
                
                // Fetch the result
                mysqli_stmt_bind_result($stmt, $count);
                mysqli_stmt_fetch($stmt);
        
                // Output the count
                echo $count;
                
                // Close the statement
                mysqli_stmt_close($stmt);
            } else {
                // Handle error in statement preparation
                echo "Error preparing the statement.";
            }
        ?>
       
        </div>
        <div class="dashboard-card">
            <h3> Approved Leaves</h3>
            <p id="approvedCount"><?php
            // Assuming session is already started and the database connection is established
            
            // Get the employee code from the session
            $employee_id = $_SESSION['code'];
        
            // Prepare the SQL query to prevent SQL injection
            $sql = "SELECT COUNT(Employeecode) AS count FROM leave_applications WHERE Employeecode = ?";
            
            // Prepare the statement
            if ($stmt = mysqli_prepare($con, $sql)) {
                // Bind the employee ID as a parameter to the statement
                mysqli_stmt_bind_param($stmt, "s", $employee_id);
                
                // Execute the query
                mysqli_stmt_execute($stmt);
                
                // Fetch the result
                mysqli_stmt_bind_result($stmt, $count);
                mysqli_stmt_fetch($stmt);
        
                // Output the count
                echo $count;
                
                // Close the statement
                mysqli_stmt_close($stmt);
            } else {
                // Handle error in statement preparation
                echo "Error preparing the statement.";
            }
        ?></p>
        </div>
        <div class="dashboard-card">
            <h3><a href="emrejected.php">Rejected Leaves</h3>
            <p id="rejectedCount">
            <?php
            // Assuming session is already started and the database connection is established
             
            // Get the employee code from the session
            $employee_id = $_SESSION['code'];
        
            // Prepare the SQL query to prevent SQL injection
            $sql = "SELECT COUNT(Employeecode) AS count FROM rejected WHERE Employeecode = ?";
            
            // Prepare the statement
            if ($stmt = mysqli_prepare($con, $sql)) {
                // Bind the employee ID as a parameter to the statement
                mysqli_stmt_bind_param($stmt, "s", $employee_id);
                
                // Execute the query
                mysqli_stmt_execute($stmt);
                
                // Fetch the result
                mysqli_stmt_bind_result($stmt, $count);
                mysqli_stmt_fetch($stmt);
        
                // Output the count
                echo $count;
                
                // Close the statement
                mysqli_stmt_close($stmt);
            } else {
                // Handle error in statement preparation
                echo "Error preparing the statement.";
            }
        ?>
            </p>
        </div>
    </div>

    
</div>

<script src="edash.js"></script>
</body>
</html>