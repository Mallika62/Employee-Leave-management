<!DOCTYPE html>
<html>
<head>
	<title>Employee Leave Management System</title>
	<link rel="stylesheet" href="css/style.css">
    <style>
        body {
	background-color: #f7f7f7;
	font-family: Open Sans, sans-serif;
}

header {
	background-color: #1a237e;/* blue */
	color: #fff;
	padding: 90px;
	text-align: center;
	border-bottom: 2px solid #1a077e;
}

h1 {
	color: #fff;
	font-size: 36px;
	margin-bottom: 20px;
	text-shadow: 2px 2px #1a077e;
	font-style: italic;
}

.logo-container {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-top: 50px;
}

.logo-container #img1{
    margin-top: 20px;
    margin-left: 400px;
}

.logo-container #img2{
    margin-top: 20px;
    margin-right: 430px;
}

 #b1{
	margin-top: 40px;
	margin-left:390px ;
	background-color:#1a237e;
	color:white;
	width: 10%;
    height: 45px;
    border:none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,.1);
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;

}
#b1 a{
	text-decoration: none;
	color:white;
}
#b2{
	margin-top: 40px;
	margin-left:205px ;
	background-color:#1a237e;
	color: white;
	width: 10%;
    height: 45px;
    border:none;
    outline: none;
    border-radius: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,.1);
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
	width:"100px";
	 height:"100px";

}
#b2 a{
	text-decoration: none;
	color:white;
}

.admin-logo {
	width: 80px;
	height: 80px;
	margin-right: 20px;
	border: 2px solid black; /* orange */
	border-radius: 50%;
	padding: 5px;
	background-color: #fff;
}

.user-logo {
	width: 80px;
	height: 80px;
	margin-left: 20px;
	border: 2px solid black; /* green */
	border-radius: 50%;
	padding: 5px;
	background-color: #fff;
}


        </style>
</head>
<body>
	<header>
		<h1><i>Employee Leave Management System</i></h1>
	</header>
    <div class="logo-container">
        <img src="img/admin.png" alt="Admin Logo" class="admin-logo" id="img1">
        <img src="img/user.png" alt="User Logo" class="user-logo" id="img2">
    </div>
    <button type="button" id="b1" width="100px" height="100px"> <a href="loginadmin.php">Admin</a></button>
    <button type="button" id="b2"><a href="loginuser.php">User</a></button>
</body>
</html>
