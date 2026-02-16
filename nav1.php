<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navigation</title>
    <!-- FontAwesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <header class="topbar">
        <div class="menu-icon" id="menuIcon">
            <i class="fas fa-bars"></i>
        </div>
        
             <div class="profile-dropdown">
                <!-- <div onclick="toggle()" class="profile-dropdown-btn"> -->
                  <span class="username">ELMS|ADMIN</span>        
                
                  <span class="username" style="margin-left:1100px"onclick="toggle()" class="profile-dropdown-btn">PROFILE</span>
              </div>
    
            </div>
            <?php session_start(); ?>
            <ul class="profile-dropdown-list">
              <div class="profile-dropdown-list-item">
                <a href="#">
                  <i class="fa-regular fa-user"></i>
                  <p><strong>User Name:</strong>  <?php echo $_SESSION['aname']; ?></p>
       
                </a>
             </div>
    
              <div class="profile-dropdown-list-item">
                <a href="#">
                  <i class="fa-regular fa-envelope"></i>
                  <p><strong>Password:</strong> <?php echo $_SESSION['apass']; ?></p>
                </a>
              </div>
              <hr />
    
              <div class="profile-dropdown-list-item">
                <a href="logout.php">
                  <i class="fa-solid fa-arrow-right-from-bracket"></i>
                  Log out
                </a>
              </div>
            </div>
        </div>
      
    </header>

    <!-- Side Navigation Bar -->
    <nav class="navbar" id="navbar">
         <div class="navbar-header">
            <div class="profile">
                <img src="img/admin1.jpeg" alt="Admin Avatar" class="avatar">
                <span class="username">Admin</span>
            </div>
                  </div>
        </div>
        <ul class="navbar-menu">
            <li><a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="dropdown">
                <a href="#" class="nav-link" id="departmentLink"><i class="fas fa-building"></i> Department <i class="fas fa-caret-down dropdown-icon"></i></a>
                <ul class="dropdown-content" id="departmentDropdown">
                    <li><a href="adddepartment.php" class="dropdown-link">Add Department</a></li>
                    <li><a href="managedepartment.php" class="dropdown-link">Manage Department</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#" class="nav-link" id="leaveTypeLink"><i class="fas fa-calendar-alt"></i> Leave Type <i class="fas fa-caret-down dropdown-icon"></i></a>
                <ul class="dropdown-content" id="leaveTypeDropdown">
                    <li><a href="addleavetype.php" class="dropdown-link">Add Leave Type</a></li>
                    <li><a href="manageleavetype.php" class="dropdown-link">Manage Leave Type</a></li>
                </ul>
            </li>
            <li><a href="empdetails.php" class="nav-link"><i class="fas fa-user"></i> Employee Details</a></li>
            <li><a href="leavehistory.php" class="nav-link"><i class="fas fa-clock"></i>Leave History</a></li>
            <li><a href="changepassword.php" class="nav-link"><i class="fas fa-key"></i> Change Password</a></li>
            <li><a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
        </ul>
</div>
    </nav>

    <div class="content">
    </div>

    <script src="script3.js"></script>
    <script src="admin.js"></script>
</body>
</html>