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
    margin: 20px;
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

    </style>
</head>
<body>
<?php session_start(); ?>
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
                    <th>applying Date</th>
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

                        echo '<td>' . htmlspecialchars($row['dept']) . '</td>';
                       
                        echo '<td>' . htmlspecialchars($row['Leave_Type']) . '</td>';
                         echo '<td>' . htmlspecialchars($row['date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['starting_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['ending_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Reason']) . '</td>';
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
