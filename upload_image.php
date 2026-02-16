<?php
// // Database configuration
// $dbHost = 'localhost';
// $dbUsername = 'root';
// $dbPassword = '';
// $dbName = 'project';

// // Create connection
// $conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// // Check connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// session_start();

// // Check if user is newly registered
// if (!isset($_SESSION['newly_registered_code'])) {
//     header("Location: empreg.php");
//     exit;
// }

// // Check if form is submitted
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $image = $_FILES['image'];
//     $employee_code = $_SESSION['newly_registered_code'];

//     // Validate image upload
//     if ($image['error'] != 0) {
//         echo "<script>alert('Error uploading image!');</script>";
//         exit;
//     }

//     // Check if employee code matches newly registered person
//     $sql = "SELECT * FROM employees WHERE employee_code = ?";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("s", $employee_code);
//     $stmt->execute();
//     $stmt->store_result();
//     $num_rows = $stmt->num_rows;

//     if ($num_rows == 1) {
//         // Insert image into database
//         $sql = "INSERT INTO employee_images (employee_code, image) VALUES (?, ?)";
//         $stmt = $conn->prepare($sql);
//         $image_data = file_get_contents($image['tmp_name']);
//         $stmt->bind_param("sb", $employee_code, $image_data);
//         if ($stmt->execute()) {
//             unset($_SESSION['newly_registered_code']);
//             header("Location: login.php");
//             exit;
//         } else {
//             echo "Error uploading image: " . $conn->error;
//         }
//     } else {
//         echo "<script>alert('Invalid employee code!');</script>";
//     }
// }

//$conn->close();
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'project';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Check if user is newly registered
if (!isset($_SESSION['newly_registered_code'])) {
    header("Location: empreg.php");
    exit;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $_FILES['image'];
    $employee_code = $_SESSION['newly_registered_code'];

    // Validate image upload
    if ($image['error'] != 0) {
        echo "<script>alert('Error uploading image!');</script>";
        exit;
    }

    // Check if employee code matches newly registered person
    $sql = "SELECT * FROM employees WHERE employee_code = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $employee_code);
    $stmt->execute();
    $stmt->store_result();
    $num_rows = $stmt->num_rows;

    if ($num_rows == 1) {
        // Insert image into database
        $sql = "INSERT INTO employee_images (employee_code, image) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $image_data = file_get_contents($image['tmp_name']);
        $stmt->bind_param("sb", $employee_code, $image_data);
        if ($stmt->execute()) {
            unset($_SESSION['newly_registered_code']);
            header("Location: login.php");
            exit;
        } else {
            echo "Error uploading image: " . $conn->error;
        }
    } else {
        echo "<script>alert('Invalid employee code!');</script>";
    }
}

$conn->close();
?>

