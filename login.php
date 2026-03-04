<?php
session_start();

// Include database connection
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Retrieve user data
    $stmt = $conn->prepare("SELECT id, pw, isAdmin FROM admins WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify the password
        if (password_verify($password, $user['pw'])) {
            // Successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = $user['isAdmin'];

            // Redirect based on user level
            if ($user['isAdmin'] == 1) {
                header("Location: admin.php");
            } else {
                header("Location: home.html");
            }
            exit;
        } else {
            echo "Invalid email or password!";
        }
    } else {
        echo "No user found with this email!";
    }
    $stmt->close();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Wise</title>
    <link rel="stylesheet" href="login.css">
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
                <li><a href="feedback.html">FEEDBACK</a></li>
                <img src="./images/icon.png" class="search">
                <img src="./images/login.png" class="login">
       
            </ul>
    </div>
    </header>

    <main>
        <div class="bigbox">
            <div class="logo">
                <img src="./images/logo1.png" class="top-logo" >
                <h3 style="position: relative; top: 25px; left: 10px;">Wellness Wise</h3>
            </div>
            <div class="heading">
                <h2 style="position: relative; left: 100px; top: 20px;">LOGIN</h2>
            </div>

            <div class="insideform"> <form action="welcome.php" method="POST">
                <label for="emial" class="email">Email</label>
                <input type="email" required class="email-box active" name="email">
<br>
                <label for="password" class="password">Password</label>
                <input type="password" required class="pasword-box active" name="password">
<br>
                <a href="#" class="forgot-password">Forgot Password?</a>

                <input type="submit" value="Login Now" class="signIn-button" name="">
<br>
                
                <input type="checkbox"required class="rememberMe-box">
                <label for="remember" class="remember-me">Remember Me</label>
<br>
                <label for="not-mem" class="not-member">Not A member Yet?</label>
                <a href="SIGN UP.html" class="signUp">Sign Up</a>
<br>
                <img src="./images/signimg.jpg" alt="" class="side-image"></form>
            </div>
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
                    <td><a href="https://www.facebook.com/sliit.lk"><p><i class="fa-brands fa-facebook" style="color: white;"></i></p></a>
                    </td>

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
        <P>@2024 ALL RIGHTS RESERVED</P>
        </center>
       
        
    </div>
    
</body>
</html>