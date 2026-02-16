<?php //include 'nav.php' ?>
<?php
// Check if the required query parameters are present
if (isset($_GET['id'], $_GET['dept_name'], $_GET['dept_short_name'], $_GET['dept_code'])) {
    $id = $_GET['id'];
    $dept_name = $_GET['dept_name'];
    $dept_short_name = $_GET['dept_short_name'];
    $dept_code = $_GET['dept_code'];
} else {
    // Redirect back if the required parameters are not present
    header("Location: managedepartment.php");
    exit;
}

// Database connection (same as in managedepartment.php)
$host = 'localhost';
$dbname = 'project';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database $dbname :" . $e->getMessage());
}

// Handle update request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $dept_name = $_POST['dept_name'];
    $dept_short_name = $_POST['dept_short_name'];
    $dept_code = $_POST['dept_code'];

    // Prepare and execute the update query
    $updateQuery = "UPDATE department SET dept_name = :dept_name, dept_short_name = :dept_short_name, dept_code = :dept_code WHERE id = :id";
    $stmt = $pdo->prepare($updateQuery);
    $stmt->bindParam(':dept_name', $dept_name);
    $stmt->bindParam(':dept_short_name', $dept_short_name);
    $stmt->bindParam(':dept_code', $dept_code);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: dashboard.php"); // Redirect after successful update
        exit;
    } else {
        echo "Error updating department.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department Type</title>
    <link rel="stylesheet" href="css/editdepartment.css">
</head>
<body>
    <?php include 'nav1.php' ?>
    <div class="container">
        <h3>Edit Department Type</h3>
        <form method="POST" action="managedepartment.php">
        <div class="form-group">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <input type="text" name="dept_name" id="dept_name" value="<?= htmlspecialchars($dept_name) ?>" required placeholder=" ">
                <label for="dept_name">Department Name:</label>
            </div>
            <div class="form-group">
                <input type="text" name="dept_short_name" id="dept_short_name" value="<?= htmlspecialchars($dept_short_name) ?>" required placeholder=" ">
                <label for="dept_short_name">Department Short Name:</label>
            </div>
            <div class="form-group">
                <input type="text" name="dept_code" id="dept_code" value="<?= htmlspecialchars($dept_code) ?>" required placeholder=" ">
                <label for="dept_code">Department Code:</label>
            </div>
            <div class="form-group button-group">
                <button type="submit" name="update">Update</button>
                <button href="managedepartment.php" class="cancel-button">Cancel<button>
            </div>
        </form>
    </div>
</body>
</html>