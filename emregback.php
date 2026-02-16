<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "project";

// Create connection
$con = mysqli_connect($server, $user, $pass, $db);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
// session_start();
// Check if the required POST parameters are set
if (isset($_POST["employee_code"],$_POST["name"], $_POST["gender"], $_POST["password"] ,$_POST["dob"], $_POST["dept"], $_POST["mail"], $_POST["mobile"], $_POST["city"])) {
    // Retrieve and sanitize user inputs
    $code = mysqli_real_escape_string($con, $_POST["employee_code"]);
    $name = mysqli_real_escape_string($con, $_POST["name"]);
    $gender = mysqli_real_escape_string($con, $_POST["gender"]);
    $password = mysqli_real_escape_string($con, $_POST["password"]);
    $dob = mysqli_real_escape_string($con, $_POST["dob"]);
    $dept = mysqli_real_escape_string($con, $_POST["dept"]);
    $mail = mysqli_real_escape_string($con, $_POST["mail"]);
    $mobile = mysqli_real_escape_string($con, $_POST["mobile"]);
    $city = mysqli_real_escape_string($con, $_POST["city"]);
    
    // Check if the employee code or mobile number already exists
    $sql="SELECT * FROM employee WHERE Employeecode='$code'";
    $result=mysqli_query($con, $sql);
    $count=mysqli_fetch_row($result);
    if ($count > 0) {
        echo "<script>alert('HEY! MAY BE YOU HAVE ACCOUT HERE,IF YES JUST LOGIN,IF NOT YOU TRIED TO REGISTERED WITH OTHERS DATA'); </script>";
        echo"<script>window.location.href = 'empreg.php';</script>";
    } else {
        // Check if the email already exists
        $sqll = "SELECT COUNT(*) FROM employee WHERE Email='$mail'";
        $result2 = mysqli_query($con, $sqll);
        $count2 = mysqli_fetch_row($result2)[0];

        if ($count2 > 0) {
            echo "<script>alert('Email already exists, please use another email'); window.location.href ='empreg.php';</script>";
        } else {

            // Correct the SQL INSERT statement
           $sql2 = "INSERT INTO employee (Employeecode,EmployeeName, Gender, password,DOB, Dept, Email, MobileNumber, City_Town) 
                    VALUES  ('$code', '$name',  '$gender','$password', '$dob', '$dept', '$mail', '$mobile', '$city')";
        if (mysqli_query($con, $sql2)) {
            $_SESSION['newly_registered_code'] =$code;
           // header("Location: upload_image.php"); // Redirect to the image upload page
            // exit();
                

            echo "<script>alert('Registration successful!'); </script>";
            // session_start();
            
            
        //     $sql="SELECT * FROM employee WHERE Employeecode='$code' OR  password='$password'";
        //     $result=mysqli_query($con, $sql);
        //     $count=mysqli_fetch_row($result);
        //     if ($count > 0) {
        //     // Fetch employee details
        //     $prf = $count->fetch_assoc();
        //     // Store employee details in session
        //     $_SESSION['code'] = $prf['Employeecode'];
        //     $_SESSION['name'] = $prf['EmployeeName'];
        //     $_SESSION['email'] = $prf['Email'];
        //     $_SESSION['phone'] = $prf['MobileNumber'];
        //     $_SESSION['Gender'] = $prf['Gender'];
        //     $_SESSION['dept'] = $prf['dept'];
        //     $_SESSION['dob'] = $prf['DOB'];
        //     $_SESSION['city'] = $prf['City_Town'];
        //     $_SESSION['password'] = $prf['password'];
        // }
        
            $_SESSION['newly_registered_code'] = $employee_code;
             $_SESSION['newly_registered_id'] = $newly_registered_id;
             header('Location: loginuser.php');
        }
            else {
                echo "Error: " . mysqli_error($con);
            }
        }
    }
}

// Close connection
mysqli_close($con);
?>