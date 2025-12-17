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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="css/hedaers.css">
    <link rel="stylesheet" href="css/hedaer.css">
    <link rel="stylesheet" href="css/grids.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/Blog.css">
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
                                <small>DARMO Construction. &gt; Blog</small>
                                <h1>Blog</h1>
                                <p>DARMO Construction shares insights, updates, and stories from the world of construction through our blog. We aim to inform, inspire, and engage our clients by highlighting industry trends, project highlights, and practical tips for a successful building experience.</p>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="container">
                <div class="sav">
                    <dotlottie-wc
                        src="https://lottie.host/330a8735-4d85-4a7d-a48d-411f54550619/047vzACCEJ.lottie"
                        style="width: 50%; height: 100%;"
                        autoplay
                        loop>
                    </dotlottie-wc>
                </div>
            </div>
        </div>
          <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="container">
                        <div class="blogs">
                            <section class="slider-section">
                                <div class="overlay"></div>
                                <div class="swiper mySwiper">
                                  <div class="swiper-wrapper">
                                
                                    <!-- Slide 1 -->
                                    <div class="swiper-slide">
                                      <div class="card">
                                        <div class="date">
                                          <span class="day">17</span>
                                          <span class="month">Oct</span>
                                        </div>
                                        <h3 class="title">New Construction Project in Ramallah</h3>
                                        <p class="text">
                                          DARMO Construction has started a new modern residential project in Ramallah designed with high-quality materials and advanced engineering standards.
                                        </p>
                                        <img src="img/pngtree-a-modern-and-chic-house-showcased-in-3d-during-a-picturesque-picture-image_3749638.jpg">
                                      </div>
                                    </div>
                                
                                    <!-- Slide 2 -->
                                    <div class="swiper-slide">
                                      <div class="card">
                                        <div class="date">
                                          <span class="day">10</span>
                                          <span class="month">Sep</span>
                                        </div>
                                        <h3 class="title">Smart Renovation Ideas</h3>
                                        <p class="text">
                                          Discover innovative renovation ideas by DARMO experts that make your space more energy-efficient, comfortable, and beautiful.
                                        </p>
                                        <img src="img/pngtree-charming-row-of-houses-surrounded-by-lush-trees-and-vibrant-bushes-image_16861822.jpg">
                                      </div>
                                    </div>
                                
                                    <!-- Slide 3 -->
                                    <div class="swiper-slide">
                                      <div class="card">
                                        <div class="date">
                                          <span class="day">01</span>
                                          <span class="month">Aug</span>
                                        </div>
                                        <h3 class="title">Project Management Expansion</h3>
                                        <p class="text">
                                          DARMO expands its project management services to deliver faster construction timelines and higher quality for clients across Palestine.
                                        </p>
                                        <img src="img/b7dfb9db0f3260268e4695db3671225a.jpeg">
                                      </div>
                                    </div>
                                    <!-- Slide 4 -->
                                    <div class="swiper-slide">
                                      <div class="card">
                                        <div class="date">
                                          <span class="day">01</span>
                                          <span class="month">Aug</span>
                                        </div>
                                        <h3 class="title">Project Management Expansion</h3>
                                        <p class="text">
                                          DARMO expands its project management services to deliver faster construction timelines and higher quality for clients across Palestine.
                                        </p>
                                        <img src="img/b7dfb9db0f3260268e4695db3671225a.jpeg">
                                      </div>
                                    </div>
                                  </div>
                                  <div class="swiper-pagination"></div>
                                  <div class="swiper-button-next"></div>
                                  <div class="swiper-button-prev"></div>
                                </div>
                            </section>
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="js/Blog.js"></script>
      

</body>