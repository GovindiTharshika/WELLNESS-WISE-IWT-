<?php
// Include the database connection file
require 'db_signup3.php';

// Check if the database connection is established
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize $stmt
$stmt = null;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Perform basic validation
    if ($password != $confirm_password) {
        echo "Passwords do not match.";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL statement to insert data into the database
        $sql = "INSERT INTO admins (First_Name, Last_Name, Email, Phone_Number, Password, isadmin)
                VALUES (?, ?, ?, ?, ?, 0)";

        // Prepare and bind parameters
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone_number, $hashed_password);

        // Execute SQL statement
        if ($stmt->execute()) {
            // Redirect to home.html after successful signup
            header("Location: home.html");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Close prepared statement if it's not null
if ($stmt !== null) {
    $stmt->close();
}

// Close database connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Wise</title>
    <link rel="stylesheet" href="singup.css">
    <script src="https://kit.fontawesome.com/d47caa0672.js" crossorigin="anonymous"></script>
</head>
<body>
    <header class="header">
        <div class="navbar">
            <img src="./images/logo.png" class="logoM">
            <ul>
                <li><a href="home.html">HOME</a></li>
                <li><a href="about.html">ABOUT</a></li>
                <li class="services"><a href="" class="services-btn">SERVICES</a>
                    <div class="services-content">
                        <a href="Nutritional Therapy.html">NUTRITIONAL THERAPY</a>
                        <a href="dietplan.html">DIET PLAN</a>
                        <a href="health-checkUp.html">HEALTH CHECK-UP</a>
                    </div>
                </li>
                <li><a href="contact.html">CONTACT</a></li>
                <li><a href="#">FEEDBACK</a></li>
                <img src="./images/icon.png" class="search">
                <img src="./images/login.png" class="login">
            </ul>
        </div>
    </header>

    <main>
        <div class="bigbox">
            <div class="inside-content">
            <div class="logo">
                <img src="./images/logo1.png" class="top-logo" >
                <h3 style="position: relative; top: 25px; left: 10px;">Wellness Wise</h3>
            </div>
            <div class="heading">
                <h2 style="position: relative; left: 100px; top: 0px;">SIGN UP</h2>
            </div>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                <div class="insideform">
                    <label for="fname" class="fname">First Name</label>
                    <input type="text" name="first_name" required class="fname-box active"><br>
                    <label for="lname" class="lname">Last Name</label>
                    <input type="text" name="last_name" required class="lname-box active"><br>
                    <label for="email" class="email">Email</label>
                    <input type="email" name="email" required class="email-box active"><br>
                    <label for="phone" class="phone-number">Phone Number</label>
                    <input type="tel" name="phone_number" required class="phone-box active"><br>
                    <label for="password" class="password">Password</label>
                    <input type="password" name="password" required class="pasword-box active"><br>
                    <label for="confirm_password" class="confirm-password">Confirm Password</label>
                    <input type="password" name="confirm_password" required class="conPasword-box active"><br>
                    <button type="submit" class="signUp-button">Sign Up</button>
                    <br>
                    <label for="all-mem" class="all-member">Already A member ? </label>
                    <a href="LOGIN.html" class="signIn">Sign In</a>
                </div>
            </form>
            </div>
            <img src="./images/signup.jpg" alt="" class="side-image">
        </div>
    </main>

    <div class="footer">
        <center>
            <table style="width: 100%; height: 20px;">
                <tr class="F-list" style="height: 20px;">
                    <td><p style="font-size: 15px;">LOCATION</p></td>
                    <td><p style="font-size: 15px;">CONTACT US</p></td>
                    <td><p style="font-size: 15px;">TERMS AND CONDITION</p></td>
                    <td><p style="font-size: 15px;">STAY CONNECTED</p></td>
                </tr>
                <tr class="F-list" style="height: 20px;">
                    <td class="data1"><a href="https://www.google.com/maps/dir//Malabe+sliit+location+google+map/@6.9119446,79.957354,13.75z/data=!4m9!4m8!1m1!4e2!1m5!1m1!1s0x3ae256db1a6771c5:0x2c63e344ab9a7536!2m2!1d79.9729445!2d6.9146775?entry=ttu"><p><i class="fa-solid fa-location-dot" style="color: white;"></i></p></a></td>
                    <td class="data"><p style="font-size: 12px;">0117544910</p></td>
                    <td class="data"><a href="terms.html" style="color: white;"><p style="color: white; font-size: 12px;">Term of use</p></td>
                    <td><a href="https://www.facebook.com/sliit.lk"><p><i class="fa-brands fa-facebook" style="color: white;"></i></p></a></td>
                </tr>
                <tr class="F-list" style="height: 20px;">
                    <td></td>
                    <td class="data"><a href="studentitservices@sliit.lk" style="color: white;"><p style="color: white; font-size: 12px;">wellnesswise@gmail.com</p></a></td>
                    <td class="data"><a href="privacy.html" style="color: white;"><p style="color: white; font-size: 12px;">Privacy Policy</p></a></td>
                    <td><a href="https://www.instagram.com/sliit.life/"><p><i class="fa-brands fa-instagram" style="color: white;"></i></p></a></td>
                </tr>
                <tr class="F-list" style="height: 20px;">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><a href="https://www.linkedin.com/school/sliit/"><p><i class="fa-brands fa-linkedin" style="color: white;"></i></p></a></td>
                </tr>
            </table>
            <a href="feedback.html"><p><input type="button" value="FEEDBACK" class="s-btn"></p></a>
            <hr>
            <p>@2024 ALL RIGHTS RESERVED</p>
        </center>
    </div>
</body>
</html>
