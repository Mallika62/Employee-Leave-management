<?php
session_start();

// Step 1: Connect to the database
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

// Create a connection to the database
$conn = mysqli_connect($dbHost, $dbUsername, $dbPassword, $dbName);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
  //  echo "Connection successful!";
}

// Step 2: Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form is submitted, proceed with processing

    // Step 3: Get form data and escape special characters to prevent SQL injection
    $employeeId = mysqli_real_escape_string($conn, $_POST['employee-id']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $leaveType = mysqli_real_escape_string($conn, $_POST['leave-type']);
    $startDate = mysqli_real_escape_string($conn, $_POST['start-date']);
    $endDate = mysqli_real_escape_string($conn, $_POST['end-date']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // Check if the employee code matches the logged-in employee code
    if ($employeeId != $_SESSION['code'] && $department != $_SESSION['dept']) {
        echo "<script>alert('You can only apply leave for your own employee code!');</script>";
        echo "<script>window.location.href ='navbar.php';</script>";
    } else {
        // Step 4: Calculate the number of days between start date and end date
        $startDateObj = new DateTime($startDate);
        $endDateObj = new DateTime($endDate);
        if ($endDateObj < $startDateObj) {
            echo "<script>alert('End date cannot be before start date!');</script>";
        echo "<script>window.location.href ='navbar.php';</script>";

        } else {
            $interval = $startDateObj->diff($endDateObj);
            $numberOfDays = $interval->days + 1;

            // Step 5: Check if the employee exists in the employee table
            $checkEmployeeSql = "SELECT * FROM employee WHERE Employeecode = '$employeeId'";
            $employeeResult = mysqli_query($conn, $checkEmployeeSql);
            if (mysqli_num_rows($employeeResult) == 0) {
                // Employee does not exist
                echo "<script>alert('please check your code and dept!');</script>";
                echo "<script>window.location.href ='navbar.php';</script>";
            } else {
                // Employee exists, check leave balance
                // SQL query to count the number of leave days taken by the employee for the specified leave type
                $sql = "SELECT SUM(DATEDIFF(end_date, start_date) + 1) as totalDaysTaken FROM leave_applications WHERE Employeecode = '$employeeId' AND leave_type = '$leaveType'";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $daysTaken = $row['totalDaysTaken'];

                // Define maximum allowed leaves for each type
                    $leaveLimits = array();
$sql = "SELECT leave_type, leaves FROM leave_type";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $leaveLimits[$row["leave_type"]] = $row["leaves"];
}

                // Check if the leave type exists in the leaveLimits array
                if (array_key_exists($leaveType, $leaveLimits)) {
                    // Calculate total days taken including the current request
                    $totalDaysTaken = $daysTaken + $numberOfDays;

                    // Check if the total days taken exceeds the allowed limit
                    if ($totalDaysTaken > $leaveLimits[$leaveType]) {
                        echo "<script>alert('$leaveType limit exceeded!');</script>";
                        echo "<script>window.location.href ='navbar.php';</script>";

                        
                    } else {
                        // Step 6: Insert leave application into the database
                        $insertSql = "INSERT INTO leave_applications (Employeecode, departmrnt, leave_type, start_date, end_date, Reason) VALUES ('$employeeId', '$department', '$leaveType', '$startDate', '$endDate', '$reason')";
                        if (mysqli_query($conn, $insertSql)) {
                            echo "<script>alert('Leave application submitted successfully!');</script>";
                            // Successfully inserted leave application
                            $sql2 = "SELECT * FROM leave_applications where Employeecode = '$employeeId'";
                        $run = mysqli_query($conn,$sql2);
                        session_start();
                        $prf = mysqli_fetch_assoc($run);
                        $_SESSION['ecode'] = $prf['employee_id'];
                        $_SESSION['dept'] = $prf['department'];
                        $_SESSION['leave'] = $prf['leave_type'];
                        $_SESSION['sdate'] = $prf['start_date'];
                        $_SESSION['edate'] = $prf['end_date'];
                        $_SESSION['reason'] = $prf['reason'];
                        echo $_SESSION['ecode'];
                        echo $_SESSION['dept'];
                        echo $_SESSION['leave'];
                        echo $_SESSION['sdate'];
                        echo $_SESSION['edate'];
                        echo $_SESSION['reason'];
                            echo "<script>window.location.href ='navbar.php';</script>";
                        } else {
                            // Error inserting
                            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
                        }
                    }
                } else {
                    // Leave type is not valid
                    echo "<script>alert('Invalid leave type!');</script>";
                }
            }
        }
    }
}

// Step 7: Close the database connection
$conn->close();
?>