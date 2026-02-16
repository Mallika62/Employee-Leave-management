<?php
include 'navbar.php';
 // Ensure session is started

// Default values if session variables are not set
$employeeCode = isset($_SESSION['code']) ? $_SESSION['code'] : 'N/A';
$employeeName = isset($_SESSION['name']) ? $_SESSION['name'] : 'N/A';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'N/A';
$phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : 'N/A';
$gender = isset($_SESSION['Gender']) ? $_SESSION['Gender'] : 'N/A';
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : 'N/A';
$department = isset($_SESSION['dept']) ? $_SESSION['dept'] : 'N/A';
$city = isset($_SESSION['city']) ? $_SESSION['city'] : 'N/A';
//$password = isset($_SESSION['password']) ? $_SESSION['password'] : 'N/A';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
        }

        .profile-container {
            max-width: 700px;
            margin:160px auto;
            margin-top:10px;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
            margin-right: 100px;
        }

        .profile-header {
            background-color: #1a237e;
            color: #fff;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        table td {
            padding: 12px;
            font-size: 1.1rem;
            color: #555;
        }

        table td:first-child {
            font-weight: bold;
            color: #333;
            width: 30%;
        }

        table tr:not(:last-child) {
            border-bottom: 1px solid #ddd;
        }

        /* Button Styling */
        .edit-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #123a7e;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .edit-btn:hover {
            background-color: #0d2d6c;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-container {
                width: 90%;
            }

            table td {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="profile-container">
        <div class="profile-header">
            My Profile
        </div>
        <table>
            <tr>
                <td>Employee Code:</td>
                <td><?php echo $employeeCode; ?></td>
            </tr>
            <tr>
                <td>Employee Name:</td>
                <td><?php echo $employeeName; ?></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><?php echo $email; ?></td>
            </tr>
            <tr>
                <td>Phone Number:</td>
                <td><?php echo $phone; ?></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td><?php echo $gender; ?></td>
            </tr>
            <tr>
                <td>Date of Birth:</td>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <td>Department:</td>
                <td><?php echo $department; ?></td>
            </tr>
            <tr>
                <td>City:</td>
                <td><?php echo $city; ?></td>
            </tr>
            
        </table>
        <a href="editprofile.php" class="edit-btn">Edit Profile</a>
    </div>

</body>
</html>
