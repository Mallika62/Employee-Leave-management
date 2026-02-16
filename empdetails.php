<?php include 'nav1.php'; ?>
<?php
// Configuration
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve data from database
$sql = "SELECT * FROM employee";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    <link rel="stylesheet" href="css/empdetails.css">
    <style>
        
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    background-color: #f0f0f0;
    position: sticky;
    top:70px;
    color: #333;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

.content h2 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #333;
  }
  
          /* Container Styling */
          .container {
            width: 70%; /* Made the container smaller */
            margin: auto;
            padding: 30px;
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
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            text-align: center;
            padding-left:5px;
        }


        tr:hover {
            background-color: silver;
        }



/* General Styles for the Container */
.container {
    max-width: 1200px; /* Maximum width for larger screens */
    margin: 20px auto; /* Center container */
}

/* Base Table Styles */
table {
    width: 100%; /* Full width */
}

/* Media Queries */

/* For large screens, 1200px and below */
@media screen and (max-width: 1200px) {
    .container {
        width: 90%; /* Adjust container width */
    }

    th, td {
        padding: 12px; /* Adjust padding */
    }
}

/* For medium screens, 992px and below */
@media screen and (max-width: 992px) {
    .container {
        width: 95%; /* Increase container width */
    }

    h2 {
        font-size: 26px; /* Adjust heading size */
    }

    th, td {
        font-size: 14px; /* Adjust font size for readability */
    }
}

/* For tablets, 768px and below */
@media screen and (max-width: 768px) {
    .container {
        width: 100%; /* Full width */
        padding: 10px; /* Adjust padding */
    }

    h2 {
        font-size: 24px; /* Adjust heading size */
    }

    th, td {
        font-size: 12px; /* Adjust font size for table */
        padding: 8px; /* Reduce padding */
    }
}

/* For small devices, 576px and below */
@media screen and (max-width: 576px) {
    
    .container {
        padding: 5px; /* Reduce padding for mobile */
    }

    h2 {
        font-size: 22px; /* Further adjust heading size */
    }

    th, td {
        font-size: 10px; /* Further reduce font size */
        padding: 4px; /* Minimize padding */
    }
}

/* For very small devices, 400px and below */
@media screen and (max-width: 400px) {
    .container {
        padding: 3px; /* Reduce padding for mobile */
    }
    h2 {
        font-size: 20px; /* Adjust heading size */
    }

    th, td {
        font-size: 9px; /* Decrease font size further */
        padding: 2px; /* Minimize padding */
    }

    table {
        font-size: 9px; /* Ensure table font is also adjusted */
    }
}

        </style>
</head>
<body>
<?php include 'nav1.php'; ?>

    <div class="container">
        <h2>Employees Details</h2>

        <!-- Table Display -->
        <?php
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead><tr><th>Employee Id</th><th>Employee Name</th><th>Gender</th><th>DOB</th><th>Dept</th><th>Email</th><th>Mobile</th><th>City/Town</th><th>Registered date</th></tr></thead>";
            echo "<tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Employeecode'] . "</td>";
                echo "<td>" . $row['EmployeeName'] . "</td>";

                echo "<td>" . $row['Gender'] . "</td>";
                echo "<td>" . $row['DOB'] . "</td>";
            
                echo "<td>" . $row['dept'] . "</td>";
                echo "<td>" . $row['Email'] . "</td>";
                echo "<td>" . $row['MobileNumber'] . "</td>";
                echo "<td>" . $row['City_Town'] . "</td>";
                echo "<td>" . $row['Registered_date'] . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "No employee details found.";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>