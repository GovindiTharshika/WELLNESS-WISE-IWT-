<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="styleadmin.css">
  </head>
  <body>

    
    <div class="grid-container">

      <!-- Header -->
      <header class="header">
        <div class="menu-icon" onclick="openSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left">
          <span class="material-icons-outlined">search</span>
        </div>
        <div class="header-right">
          <span class="material-icons-outlined">notifications</span>
          <span class="material-icons-outlined">email</span>
          <span class="material-icons-outlined">account_circle</span>
        </div>
      </header>
      <!-- End Header -->

      <!-- Sidebar -->
      <aside id="sidebar">
        <div class="sidebar-title">
          <div class="sidebar-brand">
            <span class="material-icons-outlined">admin</span>Admin
          </div>
          <span class="material-icons-outlined" onclick="closeSidebar()">close</span>
        </div>

        
        <ul class="sidebar-list">
          <li class="sidebar-list-item">
            <a href="admin.html" target="_self">
              <span class="material-icons-outlined">dashboard</span> Dashboard
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="Appointments.php" target="_self">
              <span class="material-icons-outlined">inventory</span>Appointments
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="Nutritionist.php" target="_self">
              <span class="material-icons-outlined">category</span> Nutritionists
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="Logins.php" target="_self">
              <span class="material-icons-outlined">groups</span> Users
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="Labtechnicians.php" target="_self">
              <span class="material-icons-outlined">groups</span> Lab Technicians
            </a>
          </li>
      
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">payment</span> Payment
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="feedbackk.php" target="_self">
              <span class="material-icons-outlined">feedback</span> Feedback
            </a>
          </li>
        </ul>
      </aside>
      <!-- End Sidebar -->

      <!-- Main -->
      <main class="main-container">
        <div class="main-title">
          <h4>DASHBOARD</h4>
        </div>
        <div class="leftbox">
          <div class="upperleft">
              <h5 style="color: rgb(0, 0, 0);padding-top: 10px;"><center>USER</center></h5>
          </div>
          <div class="upperright">
            <a href="home.html">
              
              <a href="home.html" style="color: rgb(0, 0, 0);" ><h5 style="padding-top: 10px;" ><center>LOG OUT</center></h5></a> </a>
          </div>
          <center><img src="images/user-3295.png" style="height:50px; padding-bottom: 50px;" ><hr></center>
          
          
      </div>

      
      <div class="admin-container">
      <div class="bigbox">
        <div class="topic">
          
            <h5 style="top: -15px; left: 80px; padding-left: 100px;padding-top: -20px;">Account Information</h5></div>
        
            <br>
        <div class="insideform">
                <label for="Username" class="username">Username &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <input type="text" required > </label>
                <br><br>
                <label for="Fname" class="fname">First Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <input type="text" required > </label>
                <br><br>
                <label for="Lname" class="lname">Last Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <input type="text" required > </label>
                <br><br>
                <label for="phone" class="lname">Phone Number <input type="tel"  name="phone" pattern="[0-9]{3}-[0-9]{2}-[0-9]{3}"></label>
                <br><br>
                
                
                
                


                <div class="bigbox2">
                  <br>
                  <label for="password" class="password">Change Password <input type="password" required > </label>
                  <br><br>

                  <label for="password" class="password">Current Password <input type="password" required > </label>
                  <br><br>

                  <label for="password" class="password">New Password &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <input type="password" required ></label>
                  <br><br>

                  <label for="password" class="password">Confirm Password <input type="password" required ></label>
                  <br><br>
                </div>
  
    </div>
   
      </main>
      <!-- End Main -->

    </div>



    
    <!-- Custom JS -->
    <script src="scriptadmin.js"></script>
  </body>
</html>