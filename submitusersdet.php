<?php
	include 'db_login';
    $ifname =$_POST["fname"];
	$ilname=$_POST["lname"];
	$iemail=$_POST["em"];
	$inumber=$_POST["number"];
    $ipassword=$_POST["password"];
    $icpassword=$_POST["cpassword"];
   
    
	$sql="insert into users(First_Name,Last_Name,Email,Phone_Number,Password,Confirm_Password) values ('$ifname', '$ilname','$iemail','$inumber','$ipassword','$icpassword')";
	if(mysqli_query($conn, $sql)){

        if($_POST["password"]===$_POST["cpassword"]){
            //success
        }
        else{
            "<script>alert ('Invalid passsword')</script>";
        }
		echo "<script>alert ('Values inserted successfully')</script>";
	}
	else{
		echo "<script>alert ('Cannot insert the values')</script>";
	}
	
	mysqli_close($conn);
?>