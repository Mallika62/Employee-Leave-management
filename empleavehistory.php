<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>history</title>
    <style>
        /* Reset some default styles */

  

body {
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    padding: 0;
}


.container {
    width: 90%;
    max-width: 1200px;
    margin: 60px;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
    margin-bottom: 20px;
    color: #333;
    text-align: center;
}

.leave-table {
    width: 100%;
    border-collapse: collapse;
}

.leave-table th, .leave-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.leave-table th {
    background-color: #1a237e;
    color: white;
}

.leave-table tr:nth-child(even) {
    background-color: #f2f2f2;
}

.leave-table tr:hover {
    background-color:silver;
}

.leave-table td {
    font-size: 14px;
}
@media screen and (max-width: 1200px) {
    .container {
        width: 80%; /* Reduce width for large screens */
        margin: 40px auto; /* Center the container */
    }

    .leave-table th, .leave-table td {
        padding: 10px; /* Slightly reduce padding */
    }
}

/* For medium screens, 992px and below */
@media screen and (max-width: 992px) {
    .container {
        width: 90%; /* Further reduce width */
        padding: 15px; /* Adjust padding */
    }

    .leave-table th, .leave-table td {
        padding: 8px; /* Further reduce padding */
        font-size: 12px; /* Decrease font size */
    }
}

/* For tablets, 768px and below */
@media screen and (max-width: 768px) {
    body {
        height: auto; /* Allow body height to adjust */
        padding: 10px; /* Add padding */
    }

    .container {
        padding: 10px; /* Reduce container padding */
    }

    .leave-table th, .leave-table td {
        padding: 6px; /* Further reduce padding */
        font-size: 11px; /* Decrease font size */
    }

    h1 {
        font-size: 20px; /* Reduce heading size */
    }
}

/* For small devices, 576px and below */
@media screen and (max-width: 576px) {
    .container {
        width: 100%; /* Full width for mobile */
        margin-top: 60px; /* Add margin */
        padding: 5px; /* Reduce padding */
    }

    .leave-table th, .leave-table td {
        padding: 5px; /* Further reduce padding */
        font-size: 10px; /* Decrease font size */
    }

    h1 {
        font-size: 18px; /* Reduce heading size */
    }
}

/* For very small devices, 400px and below */
@media screen and (max-width: 400px) {
    .container {
        width: 100%; /* Full width for mobile */
        margin-top: 60px; /* Add margin */
        padding: 5px; /* Reduce padding */
    }
    .leave-table th, .leave-table td {
        padding: 3px; /* Minimize padding */
        font-size: 9px; /* Decrease font size */
    }

    h1 {
        font-size: 16px; /* Further reduce heading size */
    }
}

    </style>
</head>
<body>
<?php// session_start(); ?>
<div class="container">
     <div>
       <!--<h1>My Profile</h1>-->
    </div>
   
        <!-- Leave History Table -->
     <div class="leave-table">  <center>
        <table>
           <div class="profile-header">
            <h2>Leave History</h2></div>
                <tr>
                    <th>Employee code</th>
                    <th>Department</th>
                    <th>Leave Type</th>
                    <th>Applying Date</th>
                    <th>Starting Date</th>
                    <th>Ending Date</th>
                    <th>Reason</th>
                </tr>
    
           
                <?php
                // Database connection details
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

                // Get the employee ID from the session
                $employeeId = $_SESSION['code'];

                // Prepare and execute the SQL statement to get leave history
                $sql = "SELECT * FROM leave_applications WHERE Employeecode = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('s', $employeeId);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if there are any records
                if ($result->num_rows > 0) {
                    // Fetch and display each record
                    while ($row = $result->fetch_assoc()) {
                     
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['Employeecode']) . '</td>';

                        echo '<td>' . htmlspecialchars($row['department']) . '</td>';
                       
                        echo '<td>' . htmlspecialchars($row['leave_type']) . '</td>';
                         echo '<td>' . htmlspecialchars($row['date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['start_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['end_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['reason']) . '</td>';
                        echo '</tr>';
                    
                    }
                } else {
                    echo '<tr><td colspan="5" >No leave history available.</td></tr>';
                }

                // Close the database connection
                $conn->close();
                ?>
            
        </table>

    </center>
            </div>
</div>
</body>
</html>
