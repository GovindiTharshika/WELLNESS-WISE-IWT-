
<?php
	require 'db.php';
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
            <a href="admin.php" target="_self">
              <span class="material-icons-outlined">dashboard</span> Dashboard
            </a>
          </li>
          <li class="sidebar-list-item">
            <a href="#" target="_self">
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
          <h2>DASHBOARD</h2>
        </div>
        
		
		 <table width="100%" border="1">
        <tr>
      <th>Full_Name</th>
		  <th>Email</th>
		  <th>Gender</th>
		  <th>Age</th>
		  <th>Phone_Number</th>
		  
		  <th>Address</th>
		  <th>Yes_No</th>
		  <th>Package</th>
		  <th>Edit</th>
		  <th>Delete</th>
        </tr>
		
		
		<?php 
		$sql="select * from appoint";
		$result =$conn->query($sql);
		
		if($result->num_rows>0){
			
			while ($row=$result->fetch_assoc()){
				echo "<tr>
				
			<td>".$row["Appointment ID"]."</td>	
			<td>".$row["Full_Name"]."</td>
			<td>".$row["Email"]."</td>
			<td>".$row["Gender"]."</td>
			<td>".$row["Age"]."</td>
			<td>".($row["Phone_number"]?? '')."</td>
			<td>".$row["Address"]."</td>
			<td>".$row["Yes_No"]."</td>
			<td>".$row["Package"]."</td>";
			
			
			echo "<td> <a href='editRecord.php?id={$row["Appointment ID"]}&name={$row['Full_Name']}&email={$row['Email']}&gender={$row['Gender']}&age={$row['Age']}&number={$row['Phone_number']}&address={$row['Address']}&yesno={$row['Yes_No']}&package={$row['Package']}'>edit</a></td>";


			echo "<td> <a href='deleteapp.php?name=$row[Full_Name]'>delete</a></td></tr>";
			
			
			
			
		}}
		else{
			echo "Empty rows";
		}
		echo "</table>";
	?>
   
    </div>
   
      </main>
      <!-- End Main -->

    </div>



    
   
  </body>
</html>