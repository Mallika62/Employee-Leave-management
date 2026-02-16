<?php
$server="localhost";
$user="root";
$password="";
$db="project";
$con=mysqli_connect($server,$user,$password,$db);
$name=$_POST["user"];
$pass=$_POST["pass"];
$email=$_POST["email"];
$phone=$_POST["phone"];
$sql="INSERT INTO adminreg(username,pass,email,phonenum) VALUES('$name','$pass','$email','$phone')";
$res=mysqli_query($con,$sql);
if($res)
{
    echo"<script>alert('register successfull');</script>";
    echo"<script>window.location.href='loginadmin.php';</script>";
}
?>