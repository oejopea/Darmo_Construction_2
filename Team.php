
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
    <link rel="stylesheet" href="css/Team.css">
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
                                <small>DARMO Construction.  &gt; Team</small>
                                <h1>Team</h1>
                                <p>DARMO Construction is powered by a skilled and passionate team of professionals dedicated to excellence. Our team combines expertise, creativity, and collaboration to ensure every project is executed with precision, innovation, and a strong commitment to client satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="crew-carousel">
                          <button class="crew-arrow crew-left">‹</button>
                          <div class="crew-track">
                            <div class="crew-card" data-index="0">
                              <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?w=900&auto=format&fit=crop&q=60" alt="Crew Member 1">
                            </div>
                            <div class="crew-card" data-index="1">
                              <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6?w=900&auto=format&fit=crop&q=60" alt="Crew Member 2">
                            </div>
                            <div class="crew-card" data-index="2">
                              <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=900&auto=format&fit=crop&q=60" alt="Crew Member 3">
                            </div>
                            <div class="crew-card" data-index="3">
                              <img src="https://images.unsplash.com/photo-1544723795-3fb6469f5b39?w=900&auto=format&fit=crop&q=60" alt="Crew Member 4">
                            </div>
                            <div class="crew-card" data-index="4">
                              <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?fm=jpg&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cHJvZmVzc2lvbmFsJTIwaGVhZHNob3R8ZW58MHx8MHx8fDA%3D&ixlib=rb-4.1.0&q=60&w=3000" alt="Crew Member 5">
                            </div>
                            <div class="crew-card" data-index="5">
                              <img src="https://images.unsplash.com/photo-1590086782792-42dd2350140d?ixlib=rb-4.0.3&q=80&w=900&fit=crop" alt="Crew Member 6">
                            </div>
                          </div>
                          <button class="crew-arrow crew-right">›</button>
                        </div>

                        <div class="crew-info">
                          <h2 class="crew-name">Alex Carter</h2>
                          <p class="crew-role">CEO</p>
                        </div>

                        <div class="crew-dots">
                          <div class="crew-dot active" data-index="0"></div>
                          <div class="crew-dot" data-index="1"></div>
                          <div class="crew-dot" data-index="2"></div>
                          <div class="crew-dot" data-index="3"></div>
                          <div class="crew-dot" data-index="4"></div>
                          <div class="crew-dot" data-index="5"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="sav">
                    <dotlottie-wc
                        src="https://lottie.host/de2a1d83-e4d1-4449-94ee-0b519ecb01bd/0HvV82BzPM.lottie"
                        style="width: 50%; height: 100%;"
                        autoplay
                        loop>
                    </dotlottie-wc>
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
    <script src="js/Team.js"></script>
</body>