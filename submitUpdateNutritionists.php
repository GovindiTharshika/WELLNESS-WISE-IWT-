<?php


require 'db.php';

    $iID=$_GET['ID'];
	$iFN=$_GET['fn'];
	$iLN=$_GET['ln'];
	$igender=$_GET['gender'];
	$idob=$_GET['dob'];
    $iemail=$_GET['email'];
    $ipwd=$_GET['pwd'];
    $inumber=$_GET['number'];
    $iexp=$_GET['exp'];
    $ispec=$_GET['spec'];
    $iqual=$_GET['qual'];



$sql = "UPDATE nutritionist
SET 
FN='$iFN',
LN='$iLN',
Gender='$igender',
DOB='$idob',
Email='$iemail',
Password='$ipwd', 
phoneno='$inumber',
Experience='$iexp',
Specialization ='$ispec',
Qualification='$iqual'

WHERE NutritionistID = '$iID' ";

   if(mysqli_query($conn, $sql)){
	   echo "<script>alert ('Values updated successfully')</script>";
	   header("Location:Nutritionist.php");
   }
   else{
	   echo "<script>alert ('Cannot update the values')</script>";
	   header("Location:Nutritionist.php");
   }
   
   mysqli_close($conn);
?>