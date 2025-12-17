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
    <link rel="stylesheet" href="css/About Us.css">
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
                                <small>DARMO Construction. &gt; About Us</small>
                                <h1>About Us</h1>
                                <p>DARMO Construction works to simplify the construction process for clients from start
                                    to finish, offering professional guidance, innovative solutions, and reliable
                                    execution. We are committed to delivering high-quality projects that meet modern
                                    standards while ensuring efficiency and customer satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section fade-in">
                        <h2>Our Values</h2>
                        <div class="values">
                            <div class="value-box">
                                <h3>Quality</h3>
                                <p>We ensure top standards in every project we deliver.</p>
                            </div>
                            <div class="value-box">
                                <h3>Innovation</h3>
                                <p>We bring creative and modern solutions to construction challenges.</p>
                            </div>
                            <div class="value-box">
                                <h3>Trust</h3>
                                <p>We build long-lasting relationships with clients based on reliability.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section fade-in">
                        <h2>Our Achievements</h2>
                        <div class="stats">
                            <div class="stat">
                                <div class="Animation">
                                    <dotlottie-wc
                                        src="https://lottie.host/dbb15ec1-d27c-48b0-afa7-a61f3ebe06f9/0Tn6jE0Wqu.lottie"
                                        style="width: 100%; height: 200px;" autoplay loop>
                                    </dotlottie-wc>
                                </div>
                                <h3>10+</h3>
                                <p>Years of Experience</p>
                            </div>
                            <div class="stat">
                                <div class="Animation">
                                    <dotlottie-wc
                                        src="https://lottie.host/a264eb97-ca35-4d6d-a1e8-b5ceb40447ef/yrkn0zK14T.lottie"
                                        style="width: 100%; height: 200px;" autoplay loop>
                                    </dotlottie-wc>
                                </div>
                                <h3>200+</h3>
                                <p>Projects Completed</p>
                            </div>
                            <div class="stat">
                                <div class="Animation">
                                    <dotlottie-wc
                                        src="https://lottie.host/b926142f-be39-4dd3-ad86-8a8d9ad765f2/utY4b8MIcW.lottie"
                                        style="width: 100%; height: 200px;" autoplay loop>
                                    </dotlottie-wc>
                                </div>
                                <h3>150+</h3>
                                <p>Satisfied Clients</p>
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
        <script src="js/About Us.js"></script>
</body>