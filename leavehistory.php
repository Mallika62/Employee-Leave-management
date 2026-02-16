<?php include 'nav1.php'; ?>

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

// Retrieve data from database
$sql = "SELECT * FROM leave_applications";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave Form</title>
    <style>
        /* Container Styling */
        .container {
            width: 70%; /* Made the container smaller */
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            position: relative;
            left: 150px; /* Distance from left margin to the container */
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
        /* Media Queries */

/* For large screens, 1200px and below */
@media screen and (max-width: 1200px) {
    .container {
        width: 85%;
        left: 100px; /* Adjusts container left margin */
    }

    th, td {
        padding: 10px; /* Slightly reduce padding */
    }
}

/* For medium screens, 992px and below */
@media screen and (max-width: 992px) {
    .container {
        width: 90%;
        left: 50px; /* Reduces left margin */
    }

    th, td {
        padding: 8px; /* Further reduce padding */
        font-size: 14px;
    }
}

/* For tablets, 768px and below */
@media screen and (max-width: 768px) {
    .container {
        width: 95%;
        left: 0; /* Centers the container */
        padding: 15px;
    }

    th, td {
        padding: 6px;
        font-size: 13px;
    }
}

/* For small devices, 576px and below */
@media screen and (max-width: 576px) {
    .container {
        width: 100%;
        margin: 20px 0;
        padding: 10px;
    }

    h2 {
        font-size: 24px;
    }

    th, td {
        padding: 5px;
        font-size: 12px;
    }
}

/* For very small devices, 400px and below */
@media screen and (max-width: 400px) {
    h2 {
        font-size: 20px;
    }

    th, td {
        padding: 4px;
        font-size: 11px;
    }

    table {
        font-size: 10px;
    }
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
            echo "<thead><tr><th>Employee ID</th><th>Department</th><th>Leave Type</th><th>Start Date</th><th>End Date</th><th>Reason</th></tr></thead>";
            echo "<tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Employeecode'] . "</td>";
                echo "<td>" . $row['department'] . "</td>";
                echo "<td>" . $row['leave_type'] . "</td>";
                echo "<td>" . $row['start_date'] . "</td>";
                echo "<td>" . $row['end_date'] . "</td>";
                echo "<td>" . $row['reason'] . "</td>";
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