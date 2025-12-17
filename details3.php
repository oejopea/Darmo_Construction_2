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
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/details.css">
    <link rel="stylesheet" href="css/all page.css">
    <link rel="stylesheet" href="css/footer.css">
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
                                <small>DARMO Construction. &gt; Details</small>
                                <h1>Details</h1>
                                <p>DARMO Construction provides in-depth insights into each of our featured projects, showcasing the process, innovation, and expertise behind every build. Through the Details section, we highlight our approach, design philosophy, and the unique challenges and achievements that define our work — offering a closer look at how we turn vision into reality.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <!-- ===== Hero Section ===== -->
                    <section class="project-hero">
                      <div class="overlay"></div>
                      <img src="img/crosslink-company-mobile.webp" alt="Lamborghini Project">
                      <div class="hero-text">
                        <h1>Lamborghini Experience Center</h1>
                        <p>Where speed, innovation, and design meet perfection</p>
                      </div>
                    </section>
                
                    <!-- ===== Overview Section ===== -->
                    <section class="overview section">
                      <h2>Project Overview</h2>
                      <p>
                        DARMO Construction collaborated with Lamborghini to build a state-of-the-art Experience Center 
                        designed to reflect the brand’s spirit of power and luxury. The project features bold architecture, 
                        advanced materials, and cutting-edge technologies to deliver an immersive brand experience for supercar enthusiasts.
                      </p>
                  
                      <div class="details-grid">
                        <div><strong>Client:</strong> Lamborghini</div>
                        <div><strong>Location:</strong> Sant’Agata Bolognese, Italy</div>
                        <div><strong>Duration:</strong> 9 months</div>
                        <div><strong>Completion Date:</strong> August 2025</div>
                        <div><strong>Category:</strong> Luxury / Automotive</div>
                      </div>
                    </section>
                
                    <!-- ===== Gallery Section ===== -->
                    <section class="gallery section">
                      <h2>Project Gallery</h2>
                      <div class="gallery-container">
                        <img src="img/lamborghini1.jpg" alt="">
                        <img src="img/lamborghini2.jpg" alt="">
                        <img src="img/lamborghini3.jpg" alt="">
                      </div>
                    </section>
                
                    <!-- ===== Technical Details ===== -->
                    <section class="technical section">
                      <h2>Technical Details</h2>
                      <ul>
                        <li>Futuristic façade design with aerodynamic inspiration.</li>
                        <li>Carbon-fiber reinforced panels for interior detailing.</li>
                        <li>Smart lighting system synced with car displays.</li>
                        <li>Advanced acoustic insulation for performance areas.</li>
                      </ul>
                    </section>
                
                    <!-- ===== Achievements ===== -->
                    <section class="achievements section">
                      <h2>Key Achievements</h2>
                      <div class="achievements-grid">
                        <div>🔥 100% brand-inspired architecture</div>
                        <div>⚙️ Innovative material use</div>
                        <div>🌿 Sustainable construction strategy</div>
                        <div>⭐ Client satisfaction: 10/10</div>
                      </div>
                    </section>
                
                    <!-- ===== Testimonial ===== -->
                    <section class="testimonial section">
                      <blockquote>
                        “DARMO transformed our vision into an architectural masterpiece that captures the essence of Lamborghini — power, design, and exclusivity.”
                      </blockquote>
                      <p class="client">— Lamborghini Design Director</p>
                    </section>
                
                    <!-- ===== Navigation ===== -->
                    <section class="back-btn">
                      <a href="file:///C:/Users/user/Desktop/DARMO%20Construction/public/index.html">← Back to Projects</a>
                    </section>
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
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="contact.html">Contact</a></li>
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
    <script src="js/details.js"></script>
</body>
</html>