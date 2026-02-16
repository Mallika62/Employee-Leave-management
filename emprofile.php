<?php include 'navbar.php'?>
<!DOCTYPE html>
<html>
<head>
	<title>My Profile</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			padding: 0;
			background-color: #f4f4f4;
		}
		.profile-container {
			width:70%;
			margin-left:22%;
			background-color: #fff;
			padding: 20px;
			border: 1px solid #ddd;
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
		}
		.profile-header {
			background-color:#123a7e;
			color: #fff;
			
			border-radius: 10px 10px 0 0;
			text-align: center;
		}
		.profile-detail {
			margin-bottom: 20px;
		}
		
		.profile-container table{
             border-collapse:collapse;
             padding-left:40px;    
             
        }
        .profile-container tr,th{
            font-size:20px; 
        }
	</style>
</head>
<body><?php session_start(); ?>
	<div class="profile-container">
		<div class="profile-header">
			<h1>My Profile</h1>
		</div><center>
        <table border-collapse="collapse">
            <tr><td colspan="2">
			Employee code:</td><td colspan="2">
			<?php echo $_SESSION['code']; ?></td></tr>
			<tr><td colspan="2">Employee name:</td>
			<td colspan="2"><?php echo $_SESSION['name']; ?></td></tr>
			<tr><td colspan="2">Email:</td>
		     <td colspan="2"> <?php echo $_SESSION['email']; ?></td></tr>
			<tr><td colspan="2">Phone Number:</td>
			<td colspan="2"><?php echo $_SESSION['phone']; ?></td></tr>
            <tr><td colspan="2">Gender:</td>
			<td colspan="2"><?php echo $_SESSION['Gender']; ?></td></tr>
			<tr><td colspan="2">Date Of Birth:</td>
			<td colspan="2"><?php echo $_SESSION['dob']; ?></td></tr>
			<tr><td colspan="2">department:</td>
			<td colspan="2"><?php echo $_SESSION['dept']; ?></td></tr>
			<tr><td colspan="2">city:</td>
			<td colspan="2"><?php echo $_SESSION['city']; ?></td></tr>
			<tr><td colspan="2">password:</td>
			<td colspan="2"><?php echo $_SESSION['password']; ?></td></tr>
    </table></center>
	</div>
</body>
</html>