<html>
    <head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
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
            table {
    border-collapse: collapse;
    width: 100%;
    height:30%;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align:left;
}

th {
    background-color: #1a237e;
    color:white;
    position:sticky;
    top:70px;
}

tr:nth-child(odd) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: silver;
}

@media screen and (max-width: 1200px) {
    .container {
        width: 80%; /* Reduce width for large screens */
        left: 50%; /* Center the container */
        transform: translateX(-50%); /* Center the container */
    }
}

/* For medium screens, 992px and below */
@media screen and (max-width: 992px) {
    .container {
        width: 90%; /* Further reduce width */
        padding: 15px; /* Adjust padding */
    }

    th, td {
        padding: 6px; /* Adjust padding */
        font-size: 14px; /* Decrease font size */
    }
}

/* For tablets, 768px and below */
@media screen and (max-width: 768px) {
    .container {
        padding: 10px; /* Reduce container padding */
    }

    th, td {
        padding: 5px; /* Further reduce padding */
        font-size: 12px; /* Decrease font size */
    }

    .container h2 {
        font-size: 20px; /* Adjust heading size */
    }
}

/* For small devices, 576px and below */
@media screen and (max-width: 576px) {
    .container {
        width: 100%; /* Full width for mobile */
        margin: 10px 0; /* Add margin */
        padding: 5px; /* Reduce padding */
    }

    th, td {
        padding: 4px; /* Reduce padding */
        font-size: 10px; /* Decrease font size */
    }

    .container h2 {
        font-size: 18px; /* Adjust heading size */
    }
}

/* For very small devices, 400px and below */
@media screen and (max-width: 400px) {
    th, td {
        padding: 2px; /* Minimize padding */
        font-size: 7px; /* Decrease font size */
    }

    .container h2 {
        font-size: 12px; /* Further reduce heading size */
        padding:2px;
    }
}

</style>
</head>
</html>
<?php
include 'navbar.php';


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
}

// Set employee ID programmatically using session variable
$employeeId = $_SESSION['code'];

// Define maximum allowed leaves for each type
$leaveLimits = array();
$sql = "SELECT leave_type, leaves FROM leave_type";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $leaveLimits[$row["leave_type"]] = $row["leaves"];
}

// Display the table
echo "<div class='container'>";
echo "<h2>Leave Balance</h2>";
echo "<table border='1'>";
echo "<tr><th>Leave Type</th><th>Balance Leave</th></tr>";
foreach ($leaveLimits as $leaveType => $maxLeave) {
    $sql = "SELECT SUM(DATEDIFF(end_date,start_date) + 1) as totalDaysTaken FROM leave_applications WHERE Employeecode = '$employeeId' AND leave_type = '$leaveType'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $daysTaken = $row['totalDaysTaken'];
    if ($daysTaken !== null) {
        $balanceLeave = $maxLeave - $daysTaken;
        } else {
        $balanceLeave = $maxLeave;
        }
        
    $balanceLeave = $maxLeave - $daysTaken;
    echo "<tr><td>$leaveType</td><td>$balanceLeave</td></tr>";
}
echo "</table>";
echo "</div>";

// Step 7: Close the database connection
$conn->close();
?>