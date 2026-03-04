<?php
	include 'dbfeedback.php';
   

    $ifeedback_type=$_POST["feedback_type"];
    $imessage= $_POST["message"];
    $iemail=$_POST["email"];
    $ifullname=$_POST["fullname"];
    

	
	
	$sql="insert into feed(FeedbackType,Message,Email,Fullname) values ('$ifeedback_type','$imessage','$iemail','$ifullname')";
	if(mysqli_query($conn, $sql)){
		echo "<script>alert ('Values inserted successfully')</script>";
	}
	else{
		echo "<script>alert ('Cannot insert the values')</script>";
	}
	
	mysqli_close($conn);
?>