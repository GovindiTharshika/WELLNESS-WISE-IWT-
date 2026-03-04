<?php
require 'db_login.php';  
    $iemail=$_GET['lemail'];
    $ipassword=$_GET['lpassword'];
$sql = "UPDATE admins
SET Email='$email',
Passsword='$iemail',

WHERE Email= '$iemail' ";
   if(mysqli_query($conn, $sql)){
	   echo "<script>alert ('Values updated successfully')</script>";
	   header("Location:home.html");
   }
   else{
	   echo "<script>alert ('Cannot update the values')</script>";
	   header("Location:login.php");
   }
   
   mysqli_close($conn);
?>