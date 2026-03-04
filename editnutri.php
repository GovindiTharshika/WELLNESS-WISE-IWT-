

<?php
	require 'db.php';

    $iID=$_GET['id'];
	$iFN=$_GET['FN'];
	$iLN=$_GET['LN'];
	$igender=$_GET['gender'];
	$idob=$_GET['DOB'];
    $iemail=$_GET['email'];
    $ipwd=$_GET['Password'];
    $inumber=$_GET['phoneno'];
    $iexp=$_GET['Experience'];
    $ispec=$_GET['Specialization'];
    $iqual=$_GET['Qualification'];


?>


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


     <!-- Custom JS -->
     <script src="scriptadmin.js"></script>
    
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
            <span class="material-icons-outlined">admin</span> Admin
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <span class="material-icons-outlined" onclick="closeSidebar()">close</span>
          </div>
        </div>
		
		<script>
			let sidebarOpen = false;
			const sidebar = document.getElementById('sidebar');

			function openSidebar() {
			document.getElementById("sidebar").style.left = "0";
			document.querySelector(".main-content").style.marginLeft = "260px";
			}

			function closeSidebar() {
			document.getElementById("sidebar").style.left = "-250px";
			document.querySelector(".main-content").style.marginLeft = "10px";
			}

		</script>

        <ul class="sidebar-list">
          <li class="sidebar-list-item">
            <a href="admin.html" target="_self">
              <span class="material-icons-outlined">dashboard</span> Dashboard
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">inventory</span>Appointments
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">category</span> Nutritionists
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">groups</span> Users
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">groups</span> Lab Technicians
            </a>
          </li>
          
         
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">payment</span> Payment
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
              <span class="material-icons-outlined">feedback</span> Feedback
            </a>
          </li>
          
        </ul>
      </aside>
      <!-- End Sidebar -->

      <!-- Main -->
      <main class="main-container">
        <div class="main-title">
          <h2>DASHBOARD</h2>
        </div>




    <form action="submitUpdateNutritionists.php" method="GET">
	Nutritionist ID:
	<input type="text" value ="<?php echo "$iID"?>" name="ID"  ><br><br>
	First Name:
	<input type="text" value ="<?php echo "$iFN"?>" name="fn"  ><br><br>
	Last Name:
	<input type="text" value ="<?php echo "$iLN"?>" name="ln"  ><br><br>
	Gender:
	<input type="text" value ="<?php echo "$igender"?>" name="gender"><br><br>
	DOB:
	<input type="text" value ="<?php echo "$idob"?>" name="dob"><br><br>
	Email:
	<input type="text" value ="<?php echo "$iemail"?>" name="email"><br><br>
	Password:
	<input type="text" value ="<?php echo "$ipwd"?>" name="pwd"><br><br>
	Phone Number:
	<input type="text" value ="<?php echo "$inumber"?>" name="number"><br><br>
    Experience:
	<input type="text" value ="<?php echo "$iexp"?>" name="exp"><br><br>
    Specialization:
	<input type="text" value ="<?php echo "$ispec"?>" name="spec"><br><br>
    Qualification:
	<input type="text" value ="<?php echo "$iqual"?>" name="qual"><br><br>
	<input type="submit" value="Update appointment">
        
		
		 
   
    </div>
   
      </main>
      <!-- End Main -->

    </div>



    
   
  </body>
</html>