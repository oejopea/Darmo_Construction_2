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
    <link rel="stylesheet" href="css/Portfolio.css">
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
                                <small>DARMO Construction. &gt; Portfolio</small>
                                <h1>Portfolio</h1>
                                <p>DARMO Construction presents a collection of exceptional projects that highlight our expertise and dedication. Each project reflects our commitment to quality, innovation, and precision — delivering results that meet client expectations and set new standards in modern construction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="portfolio">
                        <div class="portfolio-hero">
                            <h1>Our <span class="color"> Portfolio</span></h1>
                            <p>Discover our completed and ongoing projects that showcase our expertise in construction and project management.</p>
                        </div>
                    </div>
                    <!-- Filters -->
                    <section class="portfolio-filters container">
                      <button class="filter-btn active" data-filter="all">All</button>
                      <button class="filter-btn" data-filter="residential">Residential</button>
                      <button class="filter-btn" data-filter="commercial">Commercial</button>
                      <button class="filter-btn" data-filter="renovation">Renovation</button>
                      <button class="filter-btn" data-filter="management">Project Management</button>
                      <button class="filter-btn" data-filter="ongoing">Ongoing</button>
                    </section>
                
                    <!-- Completed Projects -->
                    <section class="portfolio-gallery container">
                      <h2>Completed Projects</h2>
                      <div class="grid">
                        <div class="project-card residential">
                          <img src="img/798f8d43e176c6ec569977f8ca3ad2ac.jfif" alt="Residential Project">
                          <div class="overlay">
                            <h3>Residential Building</h3>
                            <p>Ramallah – 2024</p>
                            <button class="view-btn" data-image="images/project1.jpg" data-title="Residential Building" data-desc="A modern residential building with premium finishing.">View</button>
                          </div>
                        </div>
                        <div class="project-card commercial">
                          <img src="img/056-592x444.jpg" alt="Commercial Project">
                          <div class="overlay">
                            <h3>Commercial Complex</h3>
                            <p>Nablus – 2023</p>
                            <button class="view-btn" data-image="images/project2.jpg" data-title="Commercial Complex" data-desc="A commercial project designed for business efficiency.">View</button>
                          </div>
                        </div>
                        <div class="project-card renovation">
                          <img src="img/unnamed.jpg" alt="Renovation Project">
                          <div class="overlay">
                            <h3>Villa Renovation</h3>
                            <p>Hebron – 2022</p>
                            <button class="view-btn" data-image="images/project3.jpg" data-title="Villa Renovation" data-desc="Complete villa remodeling and modern redesign.">View</button>
                          </div>
                        </div>
                      </div>
                    </section>
                
                    <!-- Ongoing Projects -->
                    <section class="portfolio-ongoing container">
                      <h2>Ongoing Projects</h2>
                      <div class="grid">
                        <div class="project-card ongoing">
                          <img src="img/صورة مدينة شيكاغو.jpg" alt="Ongoing Project">
                          <div class="overlay">
                            <h3>Commercial Tower</h3>
                            <p>Ramallah – Under Construction (70%)</p>
                            <div class="progress-bar">
                              <div class="progress" style="width:70%"></div>
                            </div>
                            <button class="view-btn" data-image="images/project5.jpg" data-title="Commercial Tower" data-desc="Currently under construction, 70% completed.">View</button>
                          </div>
                        </div>
                      </div>
                    </section>
                
                    <!-- Before & After -->
                    <section class="portfolio-beforeafter container">
                      <h2>Before & After Renovations</h2>
                      <div class="grid">
                        <div class="before-after-card renovation">
                          <div class="ba-container">
                            <img class="before" src="img/beautiful-bright-empire-state-building-nighttime_23-2150806130.jpg" alt="Before Renovation">
                            <img class="after" src="img/beautiful-bright-empire-state-building-nighttime_23-2150806130.jpg" alt="After Renovation">
                          </div>
                          <h3>Villa Transformation</h3>
                          <p>Hebron – From old structure to modern design.</p>
                        </div>
                      </div>
                    </section>
                
                    <!-- Testimonials -->
                    <section class="portfolio-testimonials container">
                      <h2>Client Testimonials</h2>
                      <div class="testimonial-slider">
                        <div class="testimonial">
                          <p>"DARMO Construction delivered our dream home on time and beyond expectations. Highly recommended!"</p>
                          <h4>- Mr. Ahmad, Ramallah</h4>
                        </div>
                        <div class="testimonial">
                          <p>"Professional and efficient team. The commercial complex is stunning!"</p>
                          <h4>- Ms. Lina, Nablus</h4>
                        </div>
                      </div>
                    </section>
                
                    <!-- Lightbox -->
                    <div class="lightbox" id="lightbox">
                      <div class="lightbox-content">
                        <span class="close">&times;</span>
                        <img id="lightbox-img" src="" alt="">
                        <h2 id="lightbox-title"></h2>
                        <p id="lightbox-desc"></p>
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
    <script src="js/Portfolio.js"></script>
</body>