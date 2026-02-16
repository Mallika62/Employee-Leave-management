<?php  
$server = "localhost";
$user = "root";
$pass = "";
$db = "project";

// Create connection
$con = mysqli_connect($server, $user, $pass, $db);
?><?php
include 'nav1.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css\dash.css">
        <!--iconlink-->
        <script src="https://kit.fontawesome.com/1721715737.js" crossorigin="anonymous"></script>

</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1>Dashboard</h1>
        </div>
        <div class="stats">
            <div class="stat-box">
                
            <div class="stat-title">Registered Employees</div>
            <div class="stat-value" id="employeesCount">
                    <?php 
                    $query = "SELECT COUNT(Employeecode) AS count FROM employee";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>

            </div>
            <div class="stat-box">
                <div class="stat-title">Listed Departments</div>
                <div class="stat-value" id="departmentsCount">
                <?php 
                    $query = "SELECT COUNT(dept_name) AS count FROM department";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-title">Listed Leave Type</div>
                <div class="stat-value" id="leaveTypesCount">
                <?php 
                    $query = "SELECT COUNT(leave_type) AS count FROM leave_type";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>
            </div>
        </div>
        <div class="details">
            <div class="detail-box">
                <div class="detail-title">Leaves Applied</div>
                <div class="detail-value" id="leavesAppliedCount">
                <?php 
                    $query = "SELECT COUNT(Employeecode) AS count FROM leave_applications";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>
            </div>
           
            <div class="detail-box">
                <div class="detail-title"><a href="rejected.php">Rejected Leave Requests</a></div>
                <div class="detail-value" id="rejectedLeaveRequestsCount">
                <?php 
                    $query = "SELECT COUNT(Employeecode) AS count FROM rejected";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>
            </div>
            <div class="detail-box">
                <div class="detail-title">Approved Leave Requests</div>
                <div class="detail-value" id="approvedLeaveRequestsCount">
                <?php 
                    $query = "SELECT COUNT(Employeecode) AS count FROM leave_applications";
                    $result = mysqli_query($con, $query);
                    $count = mysqli_fetch_assoc($result);
                    echo $count['count'];
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>