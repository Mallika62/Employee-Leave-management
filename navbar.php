<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navigation</title>
    <!-- FontAwesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/nav.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <header class="topbar">
        <div class="menu-icon" id="menuIcon">
            <i class="fas fa-bars"></i>
        </div>
        <div class="logo">
            ELMS |EMPLOYEE
        </div>
    </header>

    <!-- Side Navigation Bar -->
    <nav class="navbar" id="navbar">
        <div class="navbar-header">
            <div class="profile">
                <img src="img/admin1.jpeg" alt="Admin Avatar" class="avatar">
                <span class="username"> <?php session_start();
                 echo $_SESSION['name'];?></span>
            </div>
        </div>
        <ul class="navbar-menu">
            <li><a href="edash.php " class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="dropdown">
                <a href="profile.php" class="nav-link" id="departmentLink"><i class="fas fa-user"></i>My Profile</a>
            </li>
            <li class="dropdown">
                <a href="#" class="nav-link" id="leaveTypeLink"><i class="fas fa-calendar-alt"></i> Leaves <i class="fas fa-caret-down dropdown-icon"></i></a>
                <ul class="dropdown-content" id="leaveTypeDropdown">
                    <li><a href="applyleave.php" class="dropdown-link">Apply Leave</a></li>
                    <li><a href="empleavehistory.php" class="dropdown-link">Leave History</a></li>
                </ul>
            </li>
            <li>
            </li>
            <li><a href="leavebalance.php" class="nav-link"><i class="fas fa-calendar-minus"></i>Leave Balance</a></li>
            <li><a href="leaverules.php" class="nav-link"><i class="fas fa-edit"></i>Leave Rules</a></li>
            <li><a href="changepassword1.php" class="nav-link"><i class="fas fa-key"></i> Change Password</a></li>
            <li><a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
        </ul>
    </nav>

    <div class="content">
    </div>

    <script src="script3.js"></script>
</body>
</html>