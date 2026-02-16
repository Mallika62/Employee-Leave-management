
<?php
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

$conn = mysqli_connect($dbHost, $dbUsername, $dbPassword, $dbName);

if ($conn) {
    echo "Connection successful";
} else {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Employeecode = $_POST['Employeecode'];
    $password = $_POST['password'];

   
     $sql="SELECT * FROM employee WHERE Employeecode='$Employeecode' AND  password='$password'";
    $result=mysqli_query($conn, $sql);
    $count=mysqli_fetch_row($result);
    if ($count > 0) {
        echo "<script>alert('login successfully!'); </script>";
        $sql2 = "SELECT * FROM employee where Employeecode = '$Employeecode'";
        $run = mysqli_query($conn,$sql2);
        session_start();
        $prf = mysqli_fetch_assoc($run);
        $_SESSION['code'] = $prf['Employeecode'];
        $_SESSION['name'] = $prf['EmployeeName'];
        $_SESSION['email'] = $prf['Email'];
        $_SESSION['phone'] = $prf['MobileNumber'];
        $_SESSION['Gender'] = $prf['Gender'];
        $_SESSION['dept'] = $prf['dept'];
        $_SESSION['dob'] = $prf['DOB'];
        $_SESSION['city'] = $prf['City_Town'];
        $_SESSION['password'] = $prf['password'];
        
        echo $_SESSION['code'];
        echo $_SESSION['name'];
        echo $_SESSION['email'];
        echo $_SESSION['phone'];
        echo $_SESSION['Gender'];
        echo $_SESSION['dept'];
        echo $_SESSION['dob'];
        echo $_SESSION['city'];
        echo $_SESSION['password'];
         
        echo"<script>window.location.href='navbar.php';</script>"; 
    } else {
        echo "<script>alert('Invalid details,please register');window.location.href='emreg.php'</script>";
    }

   
    
}

$conn->close();
?>