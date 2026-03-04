<?php
    require 'db.php';
    $name = $_GET['name']; // Corrected variable name
    $sql = "DELETE FROM tech WHERE TechnicianID=''"; // Corrected SQL query
	
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Values deleted successfully')</script>";
        header("Location: Appointments.php");
    } 
	
	else {
        echo "<script>alert('Cannot delete the values')</script>";
        header("Location: Appointments.php");
    }
    mysqli_close($conn);
?>
