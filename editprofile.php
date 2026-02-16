<?php
//session_start();

// Assuming you already have a database connection file
include 'navbar.php';  // Make sure you have this file set up properly

// Fetch the current user profile data from the session or database
$employeeCode = $_SESSION['code'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$gender = $_SESSION['Gender'];
$dob = $_SESSION['dob'];
$dept = $_SESSION['dept'];
$city = $_SESSION['city'];
$password = $_SESSION['password'];

// If form is submitted, update the profile information
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $dept = $_POST['dept'];
    $city = $_POST['city'];
    $password = $_POST['password'];

    // Update the database with new profile details
    $sql = "UPDATE employee SET name='$name', email='$email', phone='$phone', Gender='$gender', dob='$dob', dept='$dept', city='$city', password='$password' WHERE Employeecode='$employeeCode'";
    
    if (mysqli_query($conn, $sql)) {
        // Update session variables after successful update
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['Gender'] = $gender;
        $_SESSION['dob'] = $dob;
        $_SESSION['dept'] = $dept;
        $_SESSION['city'] = $city;
        $_SESSION['password'] = $password;

        echo "<script>alert('Profile updated successfully!');</script>";
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .profile-container {
            width: 50%;
            margin-left: 22%;
            background-color: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            background-color: #123a7e;
            color: #fff;
            border-radius: 10px 10px 0 0;
            text-align: center;
            padding:6px;
        }

        .profile-header h1 {
            margin: 0;
        }

        .profile-form {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-bottom: 2px solid #123a7e;
            outline: none;
            font-size: 16px;
            color: #333;
        }

        .form-group label {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            font-size: 14px;
            color: #777;
            transition: all 0.3s ease;
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -10px;
            font-size: 12px;
            color: #123a7e;
        }

        .form-group input:focus {
            border-bottom: 2px solid #333;
        }

        .submit-btn {
            background-color: #123a7e;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #0a265a;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h1>Edit Profile</h1>
        </div>
        <div class="profile-form">
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="name" value="<?php echo $name; ?>" required placeholder=" ">
                    <label>Employee Name</label>
                </div>
                <div class="form-group">
                    <input type="email" name="email" value="<?php echo $email; ?>" required placeholder=" ">
                    <label>Email</label>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" value="<?php echo $phone; ?>" required placeholder=" ">
                    <label>Phone Number</label>
                </div>
                <div class="form-group">
                    <input type="text" name="gender" value="<?php echo $gender; ?>" required placeholder=" ">
                    <label>Gender</label>
                </div>
                <div class="form-group">
                    <input type="date" name="dob" value="<?php echo $dob; ?>" required placeholder=" ">
                    <label>Date of Birth</label>
                </div>
                <div class="form-group">
                    <input type="text" name="dept" value="<?php echo $dept; ?>" required placeholder=" ">
                    <label>Department</label>
                </div>
                <div class="form-group">
                    <input type="text" name="city" value="<?php echo $city; ?>" required placeholder=" ">
                    <label>City</label>
                </div>
                <div class="form-group">
                    <input type="password" name="password" value="<?php echo $password; ?>" required placeholder=" ">
                    <label>Password</label>
                </div>
                <button type="submit" class="submit-btn">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>
