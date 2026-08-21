<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate Blood</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="nav">
    <h2 class="logo">DONATETHEBLOOD</h2>
    <div class="menu">
        <a href="#">Home</a>
        <a href="about.html">About</a>
        <a href="search.html">Search</a>
        <a href="contact.html">Contact Us</a>
        <a href="admin_login.html">Admin</a>
        <a href="login.html">Login</a>
    </div>
</div>

<div class="hero">
    <div class="overlay">
        <h1>Donate Blood, Save Life</h1>
        <p>Your donation can save lives</p>

        <h2>Search The Donors</h2>

        <div class="form">
            <select>
                <option>Select City</option>
                <option>Delhi</option>
                <option>Mumbai</option>
                <option>Kolkata</option>
            </select>

            <select>
                <option>Select Blood Group</option>
                <option>A+</option>
                <option>B+</option>
                <option>O+</option>
            </select>

            <button class="search-btn" onclick="checkLogin()">Search</button>
        </div>
    </div>
</div>

<div class="donate">
    <h1>Donate The Blood</h1>
    <p>
        We are a dedicated community committed to saving lives through blood donation. Our mission is to connect donors with those in need and raise awareness about the importance of donating blood. If you are willing to make a difference, join us and become a lifesaver. We provide a reliable platform to register donors, find blood groups quickly, and ensure timely support during emergencies.
    </p>
    <a href="signup.html"><button class="donate-btn">Become a Life Saver!</button></a>
</div>

<div class="cards">
    <div class="card">
        <h2><i class="fa fa-eye"></i>Our Vision</h2>
        <p>Our vision is to create a world where no life is lost due to the unavailability of blood.</p>
    </div>

    <div class="card">
        <h2><i class="fa fa-bullseye"></i>Our Goal</h2>
        <p>We aim to ensure quick access to safe blood and encourage voluntary donations.</p>
    </div>

    <div class="card">
        <h2><i class="fa fa-heart"></i>Our Mission</h2>
        <p>Our mission is to save lives by promoting blood donation and quick connection between donors and patients.</p>
    </div>
</div>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-box">
            <h3>DonateTheBlood</h3>
            <p>Saving lives by connecting blood donors with those in need.</p>
        </div>

        <div class="footer-box">
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="about.html">About</a>
            <a href="#">Search</a>
            <a href="contact.html">Contact Us</a>
        </div>

        <div class="footer-box">
            <h3>Contact</h3>
            <p>Email: support@blood.com</p>
            <p>Phone: +91 9876543210</p>
            <p>Location: India</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2026 DonateTheBlood | All Rights Reserved</p>
    </div>
</footer>

<script>
function checkLogin(){
<?php
if(isset($_SESSION['email'])){
    echo "window.location='search.html';";
} else {
    echo "alert('Please register/login first'); window.location='signup.html';";
}
?>
}
</script>

</body>
</html>