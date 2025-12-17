<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DARMO</title>
    <link rel="icon" type="image/png" href="img/logo (2).jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/hedaers.css">
    <link rel="stylesheet" href="css/hedaer.css">
    <link rel="stylesheet" href="css/grids.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/Contact Us.css">
    <link rel="stylesheet" href="css/all page.css">
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc" type="module"></script>
</head>

<body>
    <div class="hedear">
        <div class="main-header  color-y">
            <div class="container">
                <div class="main-menu2">
                    <div class="img-header">
                        <img src="img/logo (2).jpeg" alt="img">
                    </div>
                    <div class="menu">
                        <div class="hamburger" onclick="toggleMenu()">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                        <ul class="nav-links" id="menu">
                            <li><a href="./index.php">Home</a></li>
                            <li><a href="./About Us.php">About Us</a></li>
                            <li><a href="./Services.php">Services</a></li>
                            <li><a href="./Portfolio.php">Portfolio</a></li>
                            <li><a href="./Team.php">Team</a></li>
                            <li><a href="./FAQ.php">FAQ</a></li>
                            <li><a href="./Contact Us.php">Contact Us</a></li>
                            <li><a href="./Blog.php">Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="login">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-white me-2">
                        👋 مرحباً، <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="./user_log_in/logout.php" class="btn btn-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="./user_log_in/login.php" class="btn-login">Login</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="main-header">
            <div class="container">
                <div class="main-menu">
                    <div class="icon-phone">
                        <i class="fa fa-phone-square" aria-hidden="true">&nbsp;( 202 ) 338 - 1985</i>
                    </div>
                    <div class="social-media">
                        <ul>
                            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-whatsapp"></i></a></li>
                            <li><a href="#"><i class="fab fa-tiktok"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="img-darmo">
                    <div class="overlays">
                        <div class="container">
                            <div class="about-Live">
                                <small>DARMO Construction. &gt; Contact Us</small>
                                <h1>Contact Us</h1>
                                <p>DARMO Construction is here to assist you at every step. Whether you need a quote,
                                    consultation, or project planning,contact us and our team will respond quickly with
                                    professional guidance and a tailored solution.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contact" id="contact">
                <div class="heading">
                    <h2>Contact <span>Us</span></h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                        <br>incididunt ut labore et dolore magna aliqua.
                    </p>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="Contact-us">
                            <!-- العمود الأول (معلومات التواصل) -->
                            <div class="First-column">
                                <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                                    <div class="title">
                                        <h3>Contact detail</h3>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                            tempor </p>
                                    </div>
                                    <div class="content">
                                        <div class="info">
                                            <i class="fas fa-mobile-alt"></i>
                                            <h4>PHONE :
                                                <span>+12457836913 , +12457836913</span>
                                            </h4>
                                        </div>
                                        <div class="info">
                                            <i class="far fa-envelope"></i>
                                            <h4>EMAIL :
                                                <span>example@info.com</span>
                                            </h4>
                                        </div>
                                        <div class="info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <h4>ADDRESS :
                                                <span>6743 last street , Abcd, Xyz</span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                                    <div class="Animation">
                                        <dotlottie-wc
                                            src="https://lottie.host/52e7270b-3a8b-4b43-943a-c065fe601f28/DnQpFgz4uM.lottie"
                                            background="transparent" speed="1" style="width: 100%; height: 300px;" loop
                                            autoplay>
                                        </dotlottie-wc>
                                    </div>
                                </div>
                            </div>
                            <div class="Second-column">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <form id="contactForm" class="contact-form">
                                        <div class="form-row">
                                            <input type="text" id="name" name="name" placeholder="Name" required>
                                            <input type="email" id="email" name="email" placeholder="Email" required>
                                        </div>
                                        <input type="text" id="subject" name="subject" placeholder="Subject" required>
                                        <textarea id="message" name="message" placeholder="Message" rows="6"
                                            required></textarea>
                                        <button type="submit">Send Now!</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        <div class="container footer-container">
            <!-- روابط سريعة -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="./index.php">Home</a></li>
                    <li><a href="./About Us.php">About Us</a></li>
                    <li><a href="./services.php">Services</a></li>
                    <li><a href="./Contact Us.php">Contact</a></li>
                </ul>
            </div>

            <!-- معلومات التواصل -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>123 Main Street, Palestine</p>
                <p>Phone: (202) 338-1985</p>
                <p>Email: info@darmo.com</p>
            </div>

            <!-- حقوق الملكية -->
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 DARMO Construction. All Rights Reserved.</p>
        </div>
    </div>
    <script src="js/Contact Us.js"></script>
</body>