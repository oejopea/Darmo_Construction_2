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
    <link rel="stylesheet" href="css/FAQ.css">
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
                                <small>DARMO Construction. &gt; FAQ</small>
                                <h1>FAQ</h1>
                                <p>DARMO Construction provides clear and helpful answers to the most common questions about our services and processes. We aim to ensure transparency, guide our clients effectively, and make the construction experience smooth and stress-free.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
          <div class="sav">
            <dotlottie-wc
              src="https://lottie.host/4f6251c1-1871-4ff7-900e-aab4c24e75fb/rckS8v0lgi.lottie"
              style="width: 50%; height: 100%;"
              autoplay
              loop>
            </dotlottie-wc>
          </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="faq">
                    <section class="faq-section">
                        <h1>Frequently Asked Questions</h1>
                        <div class="faq-container">

                          <div class="faq">
                            <div class="question">
                              <h3>What is DARMO Construction?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>DARMO Construction is a modern construction company that simplifies the entire building process for clients—from design to completion—ensuring efficiency, quality, and satisfaction.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>What services does DARMO provide?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>We provide design, construction, renovation, project management, and consultation services for residential and commercial projects.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>How can I request a project quote?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>You can request a quote by contacting us through the contact form on our website or by visiting our office. We will provide a detailed cost estimate after reviewing your project details.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>Does DARMO handle both residential and commercial projects?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>Yes, DARMO Construction manages both residential and commercial projects, offering customized solutions for each type.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>How long does a construction project usually take?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>The duration depends on the project’s size and complexity. On average, residential projects take 4–8 months, while commercial projects may take longer.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>Can I see DARMO’s previous projects?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>Yes! You can visit the “Completed Projects” section on our website to view our portfolio of finished works with photos and details.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>Do you provide design and planning services?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>Yes, our professional team offers full design and planning services to ensure your project meets your vision and budget before construction begins.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>What makes DARMO Construction different from others?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>We combine innovation, transparency, and client satisfaction. DARMO focuses on simplifying the entire construction journey with advanced tools, communication, and quality control.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>How do I contact DARMO Construction?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>You can reach us via our website’s contact page, email, or phone number provided in the footer. Our team will respond as soon as possible.</p>
                            </div>
                          </div>
                        
                          <div class="faq">
                            <div class="question">
                              <h3>Does DARMO offer maintenance services after construction?</h3>
                              <i class="icon">+</i>
                            </div>
                            <div class="answer">
                              <p>Yes, we offer post-construction support and maintenance services to ensure your building remains in top condition.</p>
                            </div>
                          </div>
                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/FAQ.js"></script>
</body>