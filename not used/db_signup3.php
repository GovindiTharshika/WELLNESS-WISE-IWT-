<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "users";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Check if the email is already registered
    $check_query = "SELECT * FROM users WHERE email = ?";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // Redirect back to sign-up page with error message if email is already registered
        header("Location: signup.php?error=Email already registered");
        exit();
    }
    
    // Assign values to variables
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $phone_number = $_POST["phone_number"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash the password

    // Insert new user into the database
    $insert_query = "INSERT INTO users (fname, lname, email, pno, pw, isadmin) VALUES (?, ?, ?, ?, ?, 0)";
    
    $stmt_insert = $conn->prepare($insert_query);
    $stmt_insert->bind_param("sssss", $first_name, $last_name, $email, $phone_number, $password);

    if ($stmt_insert->execute()) {
        // Redirect to login page after successful sign-up
        header("Location: login.php");
        exit();
    } else {
        // Redirect back to sign-up page with error message if sign-up fails
        header("Location: signup.php?error=Sign-up failed");
        exit();
    }
}

$conn->close(); // Close the database connection
?>
