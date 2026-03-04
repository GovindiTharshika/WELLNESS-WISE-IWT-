<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Wise</title>
    <link rel="stylesheet" href="appoinment.css">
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
                <a href="LOGIN.html"> <img src="./images/login.png" class="login"></a>
       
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
                <h2 style="position: relative; left: 220px; top: 30px;">ONLINE APPOINTMENT FORM</h2>
            </div>

            <div class="insideform"><form action="submitappointmentdet.php" method="POST">
                <label for="fulname" class="fullname">Full Name</label>
                <input type="text" required class="fullANme-box active" name="fname">            
<br>
                <label for="emial" class="email">Email</label>
                <input type="email" required class="email-box active" name="em">
<br>
                <label for="gender" class="gender">Gender</label>
<br>            
            <div class="radio-butt">
                <input type="radio" required name="gender" class="gender-box1 active"value="male">
                <label for="male" class="male">Male</label>

                <input type="radio" required name="gender" class="gender-box2 active" value="female">
                <label for="male" class="male">Female</label>
            </div>
<br>            <div class="age-group">
                    <label for="age" class="age">Age</label>
                    <input type="text" required class="age-box active" name="age">
                </div> 
<br>
                <label for="phnumber" class="phone-number">Phone Number</label>
                <input type="tel" required class="phnumber-box active" name="pnumber"> 
<br>
                <label for="address" class="address">Address</label>
                <input type="text" required class="address-box active" name="address"> 
<br>
                <label for="haveU" class="have-you">Have You Ever Applied to our Facility Before?</label>
            <div class="yes-no">
                <input type="radio" required name="rad" class="have-box1 active" value = "Yes">
                <label for="yes" class="yes">Yes</label>

                <input type="radio" required name="rad" class="have-box2 active" value = "No" >
                <label for="no" class="no">No</label>
            </div>
            <label for="appointment" class="appointment">Which Package Do You Want to Make an Appointment Form ?</label>
            <select class="package" name="pck">
                <option value="Select">Choose here</option>   
                <option value="Silver">Silver</option>
                <option value="Gold">Gold</option>
                <option value="Platinum">Platinum</option>
              </select>

              <input type="submit" value="Submit Now" class="sign-btn">
              <div class="signup">
                <img src="./images/app.png" alt="" class="side-image"> 
            </div></form>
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