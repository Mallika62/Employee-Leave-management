<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Leave Type</title>
    <link rel="stylesheet" href="css/addleavetype.css">
</head>
<body>
<?php include 'nav1.php'?>
    <div class="form-container">
        <h2>Add Leave Type</h2>
        <form id="departmentForm" action="php/addleavetypeback.php" method="post">
            <div class="form-group">
                <input type="text" id="leave_type" name="leave_type" placeholder=" " required>
                <label for="leave_type">Leave Type</label>
            </div>
            <div class="form-group">
                <input type="text" id="leaves" name="leaves" placeholder=" " maxlength=100 required>
                <label for="leaves">Number of leaves per year</label>
            </div>
            <div class="form-group">
                <input type="text" id="Gender" name="Gender" placeholder=" " maxlength=100 required>
                <label for="Gender">Gender   (Female/Male/Both)</label>
            </div>
            <div class="form-group">
                <input type="text" id="description" name="description" placeholder=" " maxlength=100 required>
                <label for="description">Description</label>
            </div>
            <div class="form-group">
                <button type="submit">Add</button>
            </div>
        </form>
    </div>
  <!--  <script src="script.js"></script>-->
</body>
</html>