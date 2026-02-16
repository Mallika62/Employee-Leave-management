<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Department</title>
    <link rel="stylesheet" href="css/adddepartment.css">
</head>
<body>
   
    <?php include 'nav1.php'?>
    <div class="form-container">
        <h2>Add Department</h2>
        <form id="departmentForm" action="php/adddepartmentback.php" method="post">
            <div class="form-group">
                <input type="text" id="departmentName" name="departmentName" placeholder=" " required>
                <label for="departmentName">Department Name</label>
            </div>
            <div class="form-group">
                <input type="text" id="departmentShortName" name="departmentShortName" placeholder=" " required>
                <label for="departmentShortName">Department Short Name</label>
            </div>
            <div class="form-group">
                <input type="text" id="departmentCode" name="departmentCode" placeholder=" " required>
                <label for="departmentCode">Department Code</label>
            </div>
            <div class="form-group">
                <button type="submit">Add</button>
            </div>
        </form>
    </div>
    <!--<script src="script.js"></script>-->
</body>
</html>