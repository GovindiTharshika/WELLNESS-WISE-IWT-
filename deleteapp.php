<?php
    require 'connappointment.php';
    $name = $_GET['name']; // Corrected variable name
    $sql = "DELETE FROM appoint WHERE Full_Name = '$name'"; // Corrected SQL query
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Values deleted successfully')</script>";
        header("Location: Appointments.php");
    } else {
        echo "<script>alert('Cannot delete the values')</script>";
        header("Location: Appointments.php");
    }
    mysqli_close($conn);
?>
