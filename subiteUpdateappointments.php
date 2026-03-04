<?php


require 'db.php';
	
	$id=$_GET['ID'];
    $iname=$_GET['name'];
    $iemail=$_GET['email'];
    $igender=$_GET['gender'];
    $iage=$_GET['age'];
    $inumber=$_GET['number'];
    $iadd=$_GET['address'];
    $iyesno=$_GET['yesno'];
    $ipck=$_GET['package'];



$sql = "UPDATE appoint
SET Full_Name='$iname',
Email='$iemail',
Gender='$igender',
Age='$iage',
Phone_number='$inumber',
Address ='$iadd',
Yes_No='$iyesno',
Package='$ipck'
WHERE aNo = '$id' ";


   if(mysqli_query($conn, $sql)){
	   echo "<script>alert ('Values updated successfully')</script>";
	   header("Location:Appointments.php");
   }
   else{
	   echo "<script>alert ('Cannot update the values')</script>";
	   header("Location:Appointments.php");
   }
   
   mysqli_close($conn);
?>