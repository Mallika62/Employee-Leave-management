<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
    <link rel="stylesheet" href="css/style5.css">
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2><u>Employee Details</u></h2>
        </div>
        <form action="emregback.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <input type="text" id="employeeCode" name="employee_code" placeholder="Employee Id" required>
                </div>
                <div class="form-group">
                    <input type="text" id="employeeName" name="name" placeholder="Employee Name" required>
                </div>
                <div class="form-group">
                    <select id="gender" name="gender" style="color:#999"; required>
                        <option selected >-----Gender----</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="date" id="dob" name="dob" placeholder="Date of birth  (dd/mm/yyyy)"required>
                </div>
                <div class="form-group">
                
                    <select id="department" name="dept" style="color:#999"; required>
                        <option selected>----DEPT----</option>
                        <?php
                        $dbHost = 'localhost';
                        $dbUsername = 'root';
                        $dbPassword = '';
                        $dbName = 'project';
                        $conn = mysqli_connect("localhost","root","","project");
                        $sql = "SELECT dept_name FROM department";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row["dept_name"] . "'>" . $row["dept_name"] . "</option>";
                        }
                        $conn->close();
                        ?>
                    </select>
                
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <input type="email" id="email" name="mail" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="tel" maxlength='10' id="mobile" name="mobile" placeholder="Mobile number" required maxlength="10">
                </div>
                <div class="form-group">
                    <input type="text" id="city" name="city" placeholder="City" required>
                </div>
            </div>
            <div class="form-row">
                <button type="submit" class="update-btn">REGISTER</button>
                <h3 style="padding-left: 200px;">You have an account? Please <a href="loginuser.php">LOGIN</a></h3>
            </div>
        </form>
    </div>
</body>
</html>