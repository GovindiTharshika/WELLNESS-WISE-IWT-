<?php
	include 'db.php';
    
	$ifname=$_POST["fname"];
	$iem=$_POST["em"];
	$igender=$_POST["gender"];
    $iage=$_POST["age"];
    $ipnumber=$_POST["pnumber"];
    $iaddress=$_POST["address"];
    $irad = $_POST["rad"];
    $ipck=$_POST["pck"];


	
	
	$sql="insert into appoint(Full_Name,Email,Gender,Age,Phone_number,Address,Yes_No,Package) values ('$ifname', '$iem','$igender','$iage','$ipnumber','$iaddress','$irad','$ipck')";
	if(mysqli_query($conn, $sql)){
		echo "<script>alert ('Values inserted successfully')</script>";
	}
	else{
		echo "<script>alert ('Cannot insert the values')</script>";
	}
	
	mysqli_close($conn);
?>