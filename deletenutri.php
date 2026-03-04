<?php
    require 'db.php';
    $id = $_GET['id']; // Corrected variable name
    $sql = "DELETE FROM nutritionist WHERE NutritionistID='$id'"; // Corrected SQL query
	
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Values deleted successfully')</script>";
        header("Location: Nutritionist.php");
    } 
	
	else {
        echo "<script>alert('Cannot delete the values')</script>";
        header("Location: Nutritionist.php");
    }
    mysqli_close($conn);
?>
