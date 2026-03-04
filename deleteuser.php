<?php
    require 'db_login.php.php';
    $name = $_GET['email']; // Corrected variable name
    $sql = "DELETE FROM admins WHERE Email = '$email'"; // Corrected SQL query
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Values deleted successfully')</script>";
        header("Location: Logins.php");
    } else {
        echo "<script>alert('Cannot delete the values')</script>";
        
    }
    mysqli_close($conn);
?>
