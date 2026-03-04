<?php
    session_start();

    // Define an array with admin usernames and passwords
    $admins = array(
        "admin1@gmail.com" => "1210",
        "admin2@gmail.com" => "0323",
        "admin3@gmail.com" => "0717",
        "admin4@gmail.com" => "0819",
        "admin5@gmail.com" => "0711"
    );

    if(isset($_GET["txtUname"]) && isset($_GET["txtPass"])) {
        $email = $_GET["txtUname"];
        $password = $_GET["txtPass"];
        
        // Check if the provided username exists in the admins array and if the password matches
        if(array_key_exists($email, $admins) && $admins[$email] == $password) {
            $_SESSION["email"] = $email;
        }
    }

    // Redirect to index.php
    header("Location: admin.php");
?>
