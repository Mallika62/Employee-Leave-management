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
        header("Location: managedepartment.php"); 
        echo"<script>alert('update successfully');</script>";// Redirect after successful update to prevent form resubmission
        exit;
    } else {
        echo "Error updating department.";
        echo"<script>alert('update successfully');</script>";// Redirect after successful update to prevent form resubmission

    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Prepare and execute the delete query
    $deleteQuery = "DELETE FROM department WHERE id = :id";
    $stmt = $pdo->prepare($deleteQuery);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header("Location: dashboard.php"); // Redirect after successful deletion
    exit;
}

// Fetch all departments
$query = "SELECT * FROM department";
$stmt = $pdo->query($query);
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments Info</title>
    <link rel="stylesheet" href="(link unavailable)">
    <link rel="stylesheet" href="css/managedepartment.css">
</head>
<body>
    <?php include 'nav1.php' ?>
    <div class="container">
        <div id="container">
        <h2>DEPARTMENTS INFO</h2>
        <table>
            <thead>
                <tr>
                    <th>Sr no</th>
                    <th>Dept Name</th>
                    <th>Dept Short Name</th>
                    <th>Dept Code</th>
                    <th>Creation Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($departments as $index => $department): ?>
                <tr data-id="<?= $department['id'] ?>">
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($department['dept_name']) ?></td>
                    <td><?= htmlspecialchars($department['dept_short_name']) ?></td>
                    <td><?= htmlspecialchars($department['dept_code']) ?></td>
                    <td><?= htmlspecialchars($department['creation_date']) ?></td>
                    <td>
                    
                     <a href="editdepartment.php?id=<?= $department['id'] ?>&dept_name=<?= urlencode($department['dept_name']) ?>&dept_short_name=<?= urlencode($department['dept_short_name']) ?>&dept_code=<?= urlencode($department['dept_code']) ?>" class="edit-btn">✏️ Edit</a>
                     
                     <a href="?delete=<?= $department['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this department?');">🗑️ Delete</a>

                        
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
                </div>
        
    </div>
</body>
</html>