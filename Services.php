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
    <link rel="stylesheet" href="css/Services.css">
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
                                <small>DARMO Construction. &gt; Services</small>
                                <h1>Services</h1>
                                <p>DARMO Construction offers design, construction, renovation, and project management services, delivering efficient, innovative, and high-quality solutions for client satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <nav class="navbar navbar-light bg-header text-center">
                <div class="col-md-12 col-sm-12">
                    <a class="welcome-board-name" href="#"></a>
                </div>
            </nav>
            <div class="container mt-5">
                <div class="row mt-5 flex">
                    <div class="col-md-4 mt-5 bor">
                    <a href="#" target="_blank">
                        <div class="content-inner fl-wrap bor">
                            <div class="content-front bor">
                                <div class="cf-inner bor">
                                    <div class="bg bor" style="background-image: url(../public/img/58a091ff-8301-4840-a26a-9a688b8b687d.webp);"></div>
                                    <div class="overlay bor"></div>
                                    <div class="inner bor">
                                    <h2>Project Design & Planning</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="content-back bor">
                                <div class="cf-inner bor">
                                    <div class="inner bor">
                                        <p>Providing professional consultations and detailed construction plans to ensure your project is well-organized and meets your requirements efficiently.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mt-5 bor">
                  <div class="content-inner fl-wrap bor">
                    <div class="content-front bor">
                      <div class="cf-inner bor">
                        <div class="bg bor" style="background-image: url(../public/img/istockphoto-488120139-612x612.jpg);"></div>
                        <div class="overlay bor"></div>
                        <div class="inner bor">
                          <h2>Residential & Commercial Construction</h2>
                        </div>
                      </div>
                    </div>
                    <div class="content-back bor">
                      <div class="cf-inner bor">
                        <div class="inner bor">
                          <p>Executing high-quality residential and commercial building projects, delivering durable structures tailored to client needs.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mt-5 bor">
                  <div class="content-inner fl-wrap bor">
                    <div class="content-front bor">
                      <div class="cf-inner bor">
                        <div class="bg bor" style="background-image: url(../public/img/openplan-cover-800x500_c.jpg);"></div>
                        <div class="overlay bor"></div>
                        <div class="inner bor">
                          <h2>Renovation & Remodeling</h2>
                        </div>
                      </div>
                    </div>
                    <div class="content-back bor">
                      <div class="cf-inner bor">
                        <div class="inner bor">
                          <p>Enhancing and upgrading existing buildings through renovations and remodeling, improving functionality and aesthetics.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 mt-5 bor">
                  <div class="content-inner fl-wrap bor">
                    <div class="content-front bor">
                      <div class="cf-inner bor">
                        <div class="bg bor" style="background-image: url(../public/img/course-v1_IBMSkillsNetwork+PRM100EN+v1.jpg);"></div>
                        <div class="overlay bor"></div>
                        <div class="inner bor">
                          <h2>Complete Project Management</h2>
                        </div>
                      </div>
                    </div>
                    <div class="content-back bor">
                      <div class="cf-inner bor">
                        <div class="inner bor">
                          <p>Overseeing the entire construction process from start to finish, ensuring timely delivery, quality standards, and efficient resource management.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
        <div class="container">
          <div class="sav">
            <dotlottie-wc
              src="https://lottie.host/cb2e4bec-d3a9-4955-91a4-ffcb14e8296f/ssg1hc3jTE.lottie"
              style="width: 50%; height: 100%;"
              autoplay
              loop>
            </dotlottie-wc>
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
    <script src="js/Services.js"></script>
</body>