<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "users";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_GET["txtUname"]) && isset($_GET["txtPass"])) {
    $email = $_GET["txtUname"];
    $password = $_GET["txtPass"];
    
    // Query the users table to check if the provided username and password match
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION["email"] = $email;

        // Set is_admin session variable based on the value of isadmin column
        $_SESSION["is_admin"] = $user["isadmin"];

        // Redirect admin users to admin page and regular users to home page
        if ($user["isadmin"]) {
            header("Location: admin.php");
        } else {
            header("Location: home.html");
        }
    } else {
        // Redirect back to login page if authentication fails
        header("Location:Logins.php?error=1");
    }

    $stmt->close(); // Close the prepared statement
}

$conn->close(); // Close the database connection
?>
