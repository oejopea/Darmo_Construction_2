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
    <link rel="stylesheet" href="css/read more1.css">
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
                                <small>DARMO Construction &gt; Building Dreams, Constructing the Future</small>
                                <h1>Building Dreams, Constructing the Future</h1>
                                <p>DARMO Construction guides clients through every stage of the construction process, from planning to completion. We offer professional guidance, innovative solutions, and reliable execution. We are dedicated to delivering high-quality projects that meet modern standards while ensuring efficiency and client satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="container">
                        <div id="main-content">
                          <!-- HERO -->
                          <section class="hero fade-in" aria-labelledby="hero-title">
                            <div class="overlay" aria-hidden="true"></div>
                            <div class="content">
                              <h2 id="hero-title">Building Dreams, Constructing the Future</h2>
                              <p>
                                Daramo Construction guides clients from planning to completion, ensuring high-quality construction and outstanding service in every project.
                              </p>
                              <div class="hero-ctas">
                                <a href="contact.html" class="btn">Start Your Project</a>
                                <a href="vision.html" class="btn btn-outline">Read More</a>
                              </div>
                            </div>
                          </section>
                      
                          <!-- VALUES / FEATURES -->
                          <section class="details slide-up" aria-labelledby="values-title">
                            <h3 id="values-title">Innovation & Excellence</h3>
                            <p class="lead">We deliver modern, sustainable, and elegant buildings that inspire communities and stand the test of time.</p>
                        
                            <div class="values">
                              <article class="value-box" role="article">
                                <h4>Smart Design</h4>
                                <p>Intelligent space planning and modern architectural solutions tailored to each client.</p>
                              </article>
                          
                              <article class="value-box" role="article">
                                <h4>Eco-friendly Construction</h4>
                                <p>Sustainable materials and energy-efficient systems to reduce long-term costs and footprint.</p>
                              </article>
                          
                              <article class="value-box" role="article">
                                <h4>Quality & Safety</h4>
                                <p>Strict quality control and safety standards across all stages of construction.</p>
                              </article>
                            </div>
                          </section>
                      
                          <!-- PROJECTS GALLERY (mini) -->
                          <section class="projects slide-up" aria-labelledby="projects-title">
                            <h3 id="projects-title">Selected Projects (Before / After)</h3>
                        
                            <div class="projects-grid">
                              <!-- Project 1 -->
                              <div class="project-card">
                                <div class="project-img">
                                  <img src="img/Siri-house-before-and-after (1).jpg" alt="Project 1 before" class="before" />
                                  <img src="img/Siri-house-before-and-after.jpg" alt="Project 1 after" class="after" />
                                </div>
                                <div class="project-info">
                                  <h4>Residential Villa</h4>
                                  <p>Complete renovation and extension — delivered on time.</p>
                                  <a href="projects.html#project1" class="btn btn-sm">Read More</a>
                                </div>
                              </div>
                          
                              <!-- Project 2 -->
                              <div class="project-card">
                                <div class="project-img">
                                  <img src="img/b65bcfc21a19bd412973b2893f0aeb0d.jpg" alt="Project 2 before" class="before" />
                                  <img src="img/b65bcfc21a19bd412973b2893f0aeb0d (1).jpg" alt="Project 2 after" class="after" />
                                </div>
                                <div class="project-info">
                                  <h4>Commercial Complex</h4>
                                  <p>Modern facade and energy systems for reduced operating costs.</p>
                                  <a href="projects.html#project2" class="btn btn-sm">Read More</a>
                                </div>
                              </div>
                          
                              <!-- Project 3 -->
                              <div class="project-card">
                                <div class="project-img">
                                  <img src="img/contemporary-renovation_130616_01-800x420.jpg" alt="Project 3 before" class="before" />
                                  <img src="img/contemporary-renovation_130616_01-800x420 (1).jpg" alt="Project 3 after" class="after" />
                                </div>
                                <div class="project-info">
                                  <h4>Community Center</h4>
                                  <p>Sustainable materials and accessible design for local needs.</p>
                                  <a href="projects.html#project3" class="btn btn-sm">Read More</a>
                                </div>
                              </div>
                            </div>
                          </section>
                      
                          <!-- QUICK STATS / TRUST -->
                          <section class="stats fade-in bg" aria-hidden="false">
                            <div class="stats-grid">
                              <div class="stat">
                                <h4>120+</h4>
                                <p>Completed Projects</p>
                              </div>
                              <div class="stat">
                                <h4>15</h4>
                                <p>Years Experience</p>
                              </div>
                              <div class="stat">
                                <h4>98%</h4>
                                <p>Client Satisfaction</p>
                              </div>
                              <div class="stat">
                                <h4>24/7</h4>
                                <p>Support & Consultation</p>
                              </div>
                            </div>
                          </section>
                      
                          <!-- CTA FINAL -->
                          <section class="cta slide-up bg" aria-labelledby="cta-title">
                            <div class="cta-inner">
                              <h3 id="cta-title">Ready to build something great together?</h3>
                              <p>Reach out and let's start planning your dream project.</p>
                              <div class="hero-ctas">
                                <a href="contact.html" class="btn">Get a Free Quote</a>
                                <a href="projects.html" class="btn btn-outline">View All Projects</a>
                              </div>
                            </div>
                          </section>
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
    <script src="js/read more1.js"></script>
</body>