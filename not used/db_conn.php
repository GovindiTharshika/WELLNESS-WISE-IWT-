<?php

$sname= "localhost";

$unmae= "root";

$ppassword = "";

$db_name = "Login_users";

$conn = mysqli_connect($sname, $unmae, $ppassword, $db_name);

if (!$conn) {

    echo "Connection failed!";

}