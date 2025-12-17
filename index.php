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
    <link rel="stylesheet" href="css/Partners slider.css">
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
              <div class="slider">
                  <div class="slide active">
                    <img src="img/Sl4r7lp91W7qdWakPkiY8qkjfgY9aTqDYV3dvLkw.jpg" alt="img1">
                    <div class="overlay"></div>
                    <div class="content">
                      <h2>Building Dreams,<br> Constructing the Future</h2>
                      <p>
                        Daramo Construction guides clients from planning to completion,<br>
                        ensuring high-quality construction and outstanding service in every project.
                      </p>
                      <a href="./read_more1.php">read more</a>
                    </div>
                  </div>
              
                  <div class="slide">
                    <img src="img/real-estate-modern-white-house-dcxpp5xsw4e7wqgc.jpg" alt="img2">
                    <div class="overlay"></div>
                    <div class="content">
                      <h2>Innovation & Excellence</h2>
                      <p>
                        We deliver modern, sustainable, and elegant buildings that inspire communities and stand the test of time.
                      </p>
                      <a href="./read_more2.php">read more</a>
                    </div>
                  </div>
              
                  <div class="slide">
                    <img src="img/pngtree-3d-modern-luxury-real-estate-house-for-sale-and-rent-image_16294733.jpg" alt="img">
                    <div class="overlay"></div>
                    <div class="content">
                      <h2>From Vision to Reality</h2>
                      <p>
                        Your dream project is our mission — we handle every detail with precision and care.
                      </p>
                      <a href="./read_more1.php">read more</a>
                    </div>
                  </div>
              
                  <!-- Controls -->
                  <div class="controls">
                    <span class="prev">&#10094;</span>
                    <span class="next">&#10095;</span>
                  </div>
              
                  <!-- Dots -->
                  <div class="dots"></div>
              </div>
          </div>
      </div>
      <div class="container">
        <div class="services">
          <div class="row">

            <!-- About Us -->
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="about-this">
                <img src="img/w1.jpeg" alt="About Darmo">
                <h3>About Us</h3>
                <p class="p">Who we are</p>
                <p class="b">Building trust through quality construction and innovation. Learn more about Darmo’s mission and values.</p>
                <button class="button"><a href="./About Us.php">Learn more</a></button>
              </div>
            </div>
          
            <!-- Our Projects -->
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="about-this">
                <img src="img/w2.jpeg" alt="Our Projects">
                <h3>Our Projects</h3>
                <p class="p">What we do</p>
                <p class="b">Explore our completed and ongoing projects in residential, commercial, and industrial construction.</p>
                <button class="button"><a href="./Portfolio.php">View Projects</a></button>
              </div>
            </div>
          
            <!-- Our Services -->
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="about-this">
                <img src="img/w3.jpeg" alt="Our Services">
                <h3>Our Services</h3>
                <p class="p">How we help</p>
                <p class="b">From design to execution, Darmo offers full construction services tailored to your needs.</p>
                <button class="button"><a href="./Services.php">Explore Services</a></button>
              </div>
            </div>
          
            <!-- Contact Us -->
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="about-this">
                <img src="img/w4.jpeg" alt="Contact Us">
                <h3>Contact Us</h3>
                <p class="p">Get in Touch</p>
                <p class="b">Have a project in mind? Contact Darmo Construction for a free consultation and expert advice.</p>
                <button class="button"><a href="./Contact Us.php">Contact Us</a></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="Big-projectS">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
              <!-- أكبر مشاريعنا -->
              <div class="big-project">
                <h2>Our Biggest<span class="color"> Project</span></h2>
                <p>Discover one of Darmo Construction’s most significant achievements</p>
                <div class="video-wrapper">
                  <video controls>
                    <source src="video/v12044gd0000ctqm1kfog65ll5d96fhg.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
                <div class="video-wrapper">
                  <video controls>
                    <source src="video/copy_F3F24537-690E-4898-B78C-6F41FFD92792.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-12">
             <section class="testimonials">
              <h2>Customer<span class="color"> Testimonials</span></h2>

              <div class="testimonial active">
                <p>"DARMO turned my dream into a real home with excellent quality!"</p>
                <div class="rating">
                  <span data-value="5">★</span>
                  <span data-value="4">★</span>
                  <span data-value="3">★</span>
                  <span data-value="2">★</span>
                  <span data-value="1">★</span>
                </div>
                <h4 class="username"></h4>
              </div>
            
              <div class="testimonial">
                <p>"Amazing team, always on time. Highly recommended!"</p>
                <div class="rating">
                  <span data-value="5">★</span>
                  <span data-value="4">★</span>
                  <span data-value="3">★</span>
                  <span data-value="2">★</span>
                  <span data-value="1">★</span>
                </div>
                <h4 class="username"></h4>
              </div>
            
              <div class="testimonial">
                <p>"Great service and fair prices compared to the quality of work."</p>
                <div class="rating">
                  <span data-value="5">★</span>
                  <span data-value="4">★</span>
                  <span data-value="3">★</span>
                  <span data-value="2">★</span>
                  <span data-value="1">★</span>
                </div>
                <h4 class="username"></h4>
              </div>
            
              <div class="controls">
                <button id="prev">Prev</button>
                <button id="next">Next</button>
              </div>
            </section>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="facts">
              <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="fact">
                  <div class="Animation">
                    <dotlottie-wc 
                      src="https://lottie.host/a264eb97-ca35-4d6d-a1e8-b5ceb40447ef/yrkn0zK14T.lottie"
                      style="width: 100%; height: 100%;"
                      autoplay
                      loop>
                    </dotlottie-wc>
                  </div>
                  <div class="text">
                    <h2>+100</h2>
                    <p>Completed Projects</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="fact">
                  <div class="Animation">
                    <dotlottie-wc 
                      src="https://lottie.host/ca8e3a59-c6dd-4d2a-be5d-9c56d733b737/hYcUqwh4Kb.lottie"
                      style="width: 100%; height: 100%;"
                      autoplay
                      loop>
                    </dotlottie-wc>
                  </div>
                  <div class="text">
                    <h2>+50</h2>
                    <p>Engineers & Experts</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="fact">
                  <div class="Animation">
                    <dotlottie-wc 
                      src="https://lottie.host/dbb15ec1-d27c-48b0-afa7-a61f3ebe06f9/0Tn6jE0Wqu.lottie"
                      style="width: 100%; height: 100%;"
                      autoplay
                      loop>
                    </dotlottie-wc>
                  </div>
                  <div class="text">
                    <h2>10</h2>
                    <p>Years of Experience</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="fact">
                  <div class="Animation">
                    <dotlottie-wc 
                      src="https://lottie.host/b926142f-be39-4dd3-ad86-8a8d9ad765f2/utY4b8MIcW.lottie"
                      style="width: 100%; height: 100%;"
                      autoplay
                      loop>
                    </dotlottie-wc>
                  </div>
                  <div class="text">
                    <h2>+200</h2>
                    <p>Happy Clients</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="partners">
              <h2>Our<span class="color"> Partners</span></h2>
              <p><span class="bl">We are proud to collaborate with leading companies</span></p>
              <div class="slider">
                <div class="track" id="track">
                  <article class="project-card" active>
                    <img class="project-card__bg" src="img/istockphoto-1444452165-612x612.jpg" alt="">
                    <div class="project-card__content">
                      <img class="project-card__thumb" src="img/istockphoto-1444452165-612x612.jpg" alt="">
                      <div>
                        <h3 class="project-card__title">BMW</h3>
                        <p class="project-card__desc">Delivering sleek designs and cutting-edge automotive solutions for ultimate driving pleasure.</p>
                        <a href="./details.php"><button class="project-card__btn">Details</button></a>
                      </div>
                    </div>
                  </article>
                  <article class="project-card">
                    <img class="project-card__bg" src="img/MBNL_2008.jpg" alt="">
                    <div class="project-card__content">
                      <img class="project-card__thumb" src="img/416caec0ff61a6ec829843f92d078c52.jpg" alt="">
                      <div>
                        <h3 class="project-card__title">MERCEDES</h3>
                        <p class="project-card__desc">Providing innovative engineering and luxury experiences for high-performance vehicles.</p>
                        <a href="./details1.php"><button class="project-card__btn">Details</button></a>
                      </div>
                    </div>
                  </article>
                  <article class="project-card">
                    <img class="project-card__bg" src="img/A1710301_web_1440.jpg" alt="">
                    <div class="project-card__content">
                      <img class="project-card__thumb" src="img/df9f151e7c0d331b1c538b67cd9e925c.jpg" alt="">
                      <div>
                        <h3 class="project-card__title">Audi</h3>
                        <p class="project-card__desc">Crafting modern vehicles with advanced technology and precise attention to detail.</p>
                        <a href="./details2.php"><button class="project-card__btn">Details</button></a>
                      </div>
                    </div>
                  </article>
                  <article class="project-card">
                    <img class="project-card__bg" src="img/crosslink-company-mobile.webp" alt="">
                    <div class="project-card__content">
                      <img class="project-card__thumb" src="img/124c20a214eb827dea11407a86d45f0f.jpg" alt="">
                      <div>
                        <h3 class="project-card__title">Lamborghini</h3>
                        <p class="project-card__desc">Designing extraordinary supercars that combine speed, elegance, and exclusivity.</p>
                        <a href="./details3.php"><button class="project-card__btn">Details</button></a>
                      </div>
                    </div>
                  </article>
                  <article class="project-card">
                    <img class="project-card__bg" src="img/82021291011382467848534.webp" alt="">
                    <div class="project-card__content">
                      <img class="project-card__thumb" src="img/images (2).jfif" alt="">
                      <div>
                        <h3 class="project-card__title">kia </h3>
                        <p class="project-card__desc">Creating powerful muscle cars with unmatched performance and iconic style.</p>
                        <a href="./details4.php"><button class="project-card__btn">Details</button></a>
                      </div>
                    </div>
                  </article>
                </div>
              </div>
              <div class="dots" id="dots"></div>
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
                <li><a href="./Contact.php">Contact</a></li>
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
    <script src="js/index.js"></script>
    <SCript src="js/slider.JS"></SCript>
    <script src="js/section.js"></script>
    <script src="js/Partners.js"></script>
</body>
</html>