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
    $leaves=$_POST['leaves'];
    $gender = $_POST['Gender'];
    
    $description = $_POST['description'];


    // Prepare and execute the update query
    $updateQuery = "UPDATE leave_type SET leave_type = :leave_type,leaves=:leaves,Gender=:Gender, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($updateQuery);
    $stmt->bindParam(':leave_type', $leave_type);
    $stmt->bindParam(':leaves', $leaves);
    $stmt->bindParam(':Gender', $gender);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: manageleavetype.php"); // Redirect after successful update to prevent form resubmission
        exit;
    } else {
        echo "Error updating leave type.";
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Prepare and execute the delete query
    $deleteQuery = "DELETE FROM leave_type WHERE id = :id";
    $stmt = $pdo->prepare($deleteQuery);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header("Location: manageleavetype.php"); // Redirect after successful deletion
    exit;
}

// Fetch all leave types
$query = "SELECT * FROM leave_type";
$stmt = $pdo->query($query);
$leaveTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Leave Types</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manageleavetype.css">
</head>
<body>
    <?php include 'nav1.php' ?>

    <div class="container">
        <h2>MANAGE LEAVE TYPES</h2>
        <table>
            <thead>
                <tr>
                    <th>Sno</th>
                    <th>Leave Type</th>
                    <th>Number of leaves</th>
                    <th>Gender</th>
                    
                    <th>Description</th>
                    <th>Creation Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leaveTypes as $index => $leaveType): ?>
                    <tr data-id="<?= $leaveType['id'] ?>">
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($leaveType['leave_type']) ?></td>
                        <td><?= htmlspecialchars($leaveType['leaves']) ?></td>
                        <td><?= htmlspecialchars($leaveType['Gender']) ?></td>
                        
                        <td><?= htmlspecialchars($leaveType['description']) ?></td>
                        <td><?= htmlspecialchars($leaveType['creation_date']) ?></td>
                        <td>
                            <a href="editleavetype.php?id=<?= $leaveType['id'] ?>&leave_type=<?= urlencode($leaveType['leave_type']) ?>&leaves=<?= urlencode($leaveType['leaves']) ?>&Gender=<?= urlencode($leaveType['Gender']) ?>&description=<?= urlencode($leaveType['description']) ?>" class="edit-btn">✏️ Edit</a>
                            <a href="?delete=<?= $leaveType['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this leave type?');">🗑️ Delete</a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>