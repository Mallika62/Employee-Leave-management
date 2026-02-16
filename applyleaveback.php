<?php
session_start();

// Database configuration
$dbConfig = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'project',
];

// Connect to database
$conn = new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password'], $dbConfig['database']);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection successful!";
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form data
    $employeeId = $_POST['employee-id'];
    $department = $_POST['department'];
    $leaveType = $_POST['leave-type'];
    $startDate = $_POST['start-date'];
    $endDate = $_POST['end-date'];
    $reason = $_POST['reason'];

    // Validate employee code
    if ($employeeId != $_SESSION['code']) {
        echo "<script>alert('You can only apply leave for your own employee code!');</script>";
        echo "<script>window.location.href ='../applyleave.php';</script>";
        exit;
    }

    // Calculate number of days
    $startDateObj = new DateTime($startDate);
    $endDateObj = new DateTime($endDate);

    if ($endDateObj < $startDateObj) {
        echo "<script>alert('End date cannot be before start date!');</script>";
        echo "<script>window.location.href ='../applyleave.php';</script>";
        exit;
    } else {
        $interval = $startDateObj->diff($endDateObj);
        $numberOfDays = $interval->days + 1;
    }

    // Check employee existence
    $checkEmployeeSql = "SELECT * FROM employee WHERE Employeecode = ? AND dept=?";
    $stmt = $conn->prepare($checkEmployeeSql);
    $stmt->bind_param("ss", $employeeId, $department);
    $stmt->execute();
    $employeeResult = $stmt->get_result();

    if ($employeeResult->num_rows == 0) {
        echo "<script>alert('Please check your code and department!');</script>";
        echo "<script>window.location.href ='../applyleave.php';</script>";
        exit;
    } else {
        $employeeData = $employeeResult->fetch_assoc();
        $gender = $employeeData['Gender'];

        // Fetch gender-specific leave types
        $leaveTypesSql = "SELECT leave_type FROM leave_type WHERE Gender = ? OR Gender = 'Both'";
        $stmt = $conn->prepare($leaveTypesSql);
        $stmt->bind_param("s", $gender);
        $stmt->execute();
        $leaveTypesResult = $stmt->get_result();

        $validLeaveTypes = [];
        while ($row = $leaveTypesResult->fetch_assoc()) {
            $validLeaveTypes[] = $row['leave_type'];
        }

        // Validate leave type
        if (!in_array($leaveType, $validLeaveTypes)) {
            echo "<script>alert('You cannot apply for this type of leave!');</script>";
            echo "<script>window.location.href ='../applyleave.php';</script>";
            exit;
        }

        // Handle Optional Leave
        $optionalLeaves = ['Optional Holiday'];
        $optionalLeaveDates = ['2024-01-01', '2024-01-25', '2024-07-01', '2024-04-01', '2024-04-23', '2024-05-10', '2024-05-23'];

        if ($leaveType == 'Optional Holiday' && !in_array($startDate, $optionalLeaveDates)) {
            echo "<script>alert('Optional leave can only be applied on specific dates!');</script>";
            echo "<script>window.location.href ='../applyleave.php';</script>";
            exit;
        }

        // Calculate leave balance
        $sql = "SELECT SUM(DATEDIFF(end_date, start_date) + 1) AS totalDaysTaken FROM leave_applications WHERE Employeecode = ? AND leave_type = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $employeeId, $leaveType);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $daysTaken = $row['totalDaysTaken'] ?? 0;

        // Define maximum allowed leaves
        $leaveLimits = [];
        $sql = "SELECT leave_type, leaves FROM leave_type";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            $leaveLimits[$row["leave_type"]] = $row["leaves"];
        }

        // Adjust casual leave for females
        $additionalLeave=0;
        if ($gender == 'Female' && $leaveType == 'Casual Leave') {
            // Check if casual leave already added for this employee
            $sql = "SELECT * FROM leave_applications WHERE Employeecode = ? AND leave_type = 'Casual Leave'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $employeeId);
            $stmt->execute();
            $result = $stmt->get_result();
        
            if ($result->num_rows == 0) {
                $leaveLimits['Casual Leave'] += 5;
                $additionalLeave = 1;
                // echo"<script>alert(' add  days');
            } else {
                $row = $result->fetch_assoc();
                if ($row['additional_leave'] == 0) {
                    $leaveLimits['Casual Leave'] += 5;
                    $additionalLeave = 1; // Grant additional leave
                }
            }
        }
        
        

        // Check if leave type exists in leaveLimits array
        if (array_key_exists($leaveType, $leaveLimits)) {
            // Calculate total days taken including current request
            $totalDaysTaken = $daysTaken + $numberOfDays;

            // Check if total days taken exceeds allowed limit
            if ($totalDaysTaken > $leaveLimits[$leaveType]) {
                echo "<script>alert('$leaveType limit exceeded!');</script>";
                $sql23 = "INSERT INTO rejected (Employeecode, dept, Leave_Type, starting_date, ending_date, Reason) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql23);
                $stmt->bind_param("ssssss", $employeeId, $department, $leaveType, $startDate, $endDate, $reason);
                $stmt->execute();
                echo "<script>window.location.href ='../applyleave.php';</script>";
                exit;
            }

            // Insert leave application into database
            $insertSql = "INSERT INTO leave_applications (Employeecode, department, leave_type, start_date, end_date, Reason, additional_leave) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insertSql);
            $stmt->bind_param("sssssss", $employeeId, $department, $leaveType, $startDate, $endDate, $reason, $additionalLeave);
            if ($stmt->execute()) {
                echo "<script>alert('Leave application submitted successfully!');</script>";
                echo "<script>window.location.href ='../applyleave.php';</script>";
                exit;
            } else {
                echo "<script>alert('casual leaves already used ');</script>";
                echo "<script>window.location.href ='../applyleave.php';</script>";

            }
        } else {
            echo "<script>alert('Invalid leave type!');</script>";
            echo "<script>window.location.href ='../applyleave.php';</script>";
            exit;
        }
    }
}

$conn->close();
?>
