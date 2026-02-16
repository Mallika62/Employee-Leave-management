<?php include 'navbar.php' ?>
<html>
<head>
    <title>Employee Leave Form</title>
    <link rel="stylesheet" href="css/applyleave.css">
    <style>
        body {
	font-family: Arial, sans-serif;
	background-color: #f0f0f0;
}

.form-container {
	width: 50%;
	margin: 40px auto;
	background-color: #fff;
	padding: 20px;
	border: 1px solid #ddd;
	box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
	border-radius: 10px;
}

h2 {
	text-align: center;
	margin-bottom: 20px;
}

.form-group {
	margin-bottom: 20px;
}

label {
	display: block;
	margin-bottom: 10px;
	font-weight: bold;
}

input[type="text"], select, textarea {
	width: 100%;
	padding: 10px;
	margin-bottom: 20px;
	border: 1px solid #ccc;
	border-radius: 5px;
}

input[type="date"] {
	width: 100%;
	padding: 10px;
	margin-bottom: 20px;
	border: 1px solid #ccc;
	border-radius: 5px;
}

button[type="submit"] {
	background-color: #1a237e;
	color: #fff;
	padding: 10px 20px;
	border: none;
	border-radius: 5px;
	cursor: pointer;
}

button[type="submit"]:hover {
	background-color: #1a077e;
}

.form-container:hover {
	box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
}

/* Form Styling */
.form-container {
	max-width: 1000px; /* Increased the width to make the form larger */
	margin: auto;
	padding: 30px;
}
.form-group {
	position: relative;
	margin-bottom: 30px;
}
input[type="text"],
input[type="date"],
textarea,
select {
	width: 100%;
	padding: 8px 5px;
	border: none;
	border-bottom: 2px solid #ccc;
	font-size: 16px;
	outline: none;
	background: none;
	resize: none;
}
input[type="text"]:focus,
input[type="date"]:focus,
textarea:focus,
select:focus {
	border-bottom-color: #1a237e;
}
label {
	position: absolute;
	top: 8px;
	left: 5px;
	font-size: 16px;
	color: #666;
	pointer-events: none;
	transition: all 0.2s ease;
}
input:focus ~ label,
input:not(:placeholder-shown) ~ label,
select:focus ~ label,
select:not([value=""]) ~ label,
textarea:focus ~ label,
textarea:not(:placeholder-shown) ~ label {
	top: -15px;
	font-size: 12px;
	color: #1a237e;
}
button[type="submit"] {
	background-color: #1a237e;
	color: #fff;
	padding: 10px 20px;
	border: none;
	cursor: pointer;
	font-size: 16px;
	transition: background-color 0.2s ease;
}
button[type="submit"]:hover {
	background-color: #303f9f;
}
        </style>
</head>
<body>
      
<?php ?>
<div class="form-container">
        <h2>Employee Leave Form</h2>
        <form action="php/applyleaveback.php" method="POST">
            <div class="form-group">
                <input type="text" id="employee-id" name="employee-id" style="color:#123a7e" placeholder=" " required>
                <label for="employee-id">Employee Id</label>
            </div>
            <div class="form-group">
                <select id="department" name="department" required>
                <option value="" disabled selected> </option>
                    <?php
                $conn = mysqli_connect("localhost","root","","project");
                $sql = "SELECT dept_name FROM department";
                $result = $conn->query($sql);
              while ($row = $result->fetch_assoc()) {
               echo "<option value='" . $row["dept_name"] . "'>" . $row["dept_name"] . "</option>";
             }
    $conn->close();
    ?></select>
                    
                <label for="department">Department:</label>
            </div>
            <div class="form-group">
                <select id="leave-type" name="leave-type" required>
                    <option value="" disabled selected> </option>
                    <?php
                 $conn = mysqli_connect("localhost","root","","project");
                  $sql = "SELECT leave_type FROM leave_type";
                 $result = $conn->query($sql);
                 while ($row = $result->fetch_assoc()) {
                 echo "<option value='" . $row["leave_type"] . "'>" . $row["leave_type"] . "</option>";
                 }
                  $conn->close();
                 ?></select>
                <label for="leave-type">Leave Type:</label>
            </div>
            <div class="form-group">
                <input type="date" id="start-date" name="start-date" placeholder=" " required>
                <label for="start-date">Starting Date:</label>
            </div>
            <div class="form-group">
                <input type="date" id="end-date" name="end-date" placeholder=" " required>
                <label for="end-date">Ending Date:</label>
            </div>
            <div class="form-group">
                <textarea id="reason" name="reason" placeholder=" " ></textarea>
                <label for="reason">Reason:</label>
            </div>
            <button type="submit">Apply for Leave</button>
        </form>
    </div>
</body>
</html>