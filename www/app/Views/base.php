<!DOCTYPE html>
<html>

<!--Head for the HTML file with charset, name and styles-->
<head>
    <meta charset="UTF-8">
    <title>LSxpress</title>
    <!--CSS documents that are needed through the pages in order to style properly them-->
    <link rel="stylesheet" href="/CSS/reset.css">
    <link rel="stylesheet" href="/CSS/base_styles.css">
    <?= $this->renderSection('css') ?>
</head>

<body>

<!--Navbar, it is generic for all the pages, allows quick access to homepage-->
<nav class="navbar">
    <div class="navbar-left">
            <img src="<?= base_url('assets/logo.png') ?>" alt="LSxpress Logo" class="logo" />
    </div>
    <div class="navbar-right">
        <button onclick="window.location.href='<?= site_url('/') ?>'" class="home-button" aria-label="Home">
            <img src="<?= base_url("Assets/house-solid2.png") ?>" alt="Home Icon" class="home-icon" />
        </button>
    </div>
</nav>

<!--Container with all the information that will be changing through the different views-->
<div class="content-wrapper">
    <?= $this->renderSection('content') ?>
</div>

<!--Footer, it is an example of how it should look on a real website, now links are only for display -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h4>Customer Service</h4>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">Shipping</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>About LSxpress</h4>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Press</a></li>
                <li><a href="#">Investor Relations</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Connect With Us</h4>
            <ul>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">YouTube</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Legal</h4>
            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms & Conditions</a></li>
                <li><a href="#">Cookie Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date("Y") ?> LSxpress. All Rights Reserved.
    </div>
</footer>

</body>
</html>