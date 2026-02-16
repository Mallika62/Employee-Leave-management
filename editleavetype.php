<?php
// Database connection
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
    $leave_type = $_POST['leave_type'];
    $description = $_POST['description'];
    $leaves = $_POST['leaves'] ;
    $gender = $_POST['Gender'];

    // Prepare and execute the update query
    $updateQuery = "UPDATE leave_type SET leave_type = :leave_type, leaves=:leaves,Gender=:Gender, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($updateQuery);
    $stmt->bindParam(':leave_type', $leave_type);
    $stmt->bindParam(':description', $description);
    $stmt->bindparam(':leaves',$leaves);
    $stmt->bindparam(':Gender',$gender);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: manageleavetype.php"); // Redirect after successful update
        exit;
    } else {
        echo "Error updating leave type.";
    }
}

// Fetch leave type details
$id = $_GET['id'] ?? '';
$leave_type = $_GET['leave_type'] ?? '';
$leaves = $_GET['leaves'] ?? '';
$gender = $_GET['Gender'] ?? '';
$description = $_GET['description'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Leave Type</title>
    <link rel="stylesheet" href="css/editleavetype.css">
</head>
<body>
    <?php include 'nav1.php' ?>
    <div class="container">
        <h3>Edit Leave Type</h3>
        <form method="POST" action="manageleavetype.php">
        <div class="form-group">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <input type="text" name="leave_type" id="leave_type" value="<?= htmlspecialchars($leave_type) ?>" required placeholder=" ">
                <label for="dept_name">Leave Type:</label>
            </div>
            <div class="form-group">
                <input type="text" name="leaves" id="leaves" value="<?= htmlspecialchars($leaves) ?>" required placeholder=" ">
                <label for="Number of levaes">Number of leaves per year:</label>
            </div>
            <div class="form-group">
                <input type="text" name="Gender" id="Gender" value="<?= htmlspecialchars($gender) ?>" required placeholder=" ">
                <label for="Gender">Gender(Female/Male/Both):</label>
            </div>
            <div class="form-group">
                <input type="text" name="description" id="description" value="<?= htmlspecialchars($description) ?>" required placeholder=" ">
                <label for="description">Description:</label>
            </div>

            <div class="form-group button-group">
                <button type="submit" name="update">Update</button>
                <button href="manageleavetype.php" class="cancel-button">Cancel<button>
            </div>
        </form>
    </div>
</body>
</html>