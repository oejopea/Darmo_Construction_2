
<?php
session_start();
include('config.php');

/* ========== REGISTER ========== */
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('تم إنشاء الحساب بنجاح ✅');</script>";
    } else {
        echo "<script>alert('الإيميل مستخدم مسبقاً ❌');</script>";
    }
}

/* ========== LOGIN ========== */
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: ../index.php");
        exit();
    } else {
        echo "<script>alert('بيانات الدخول غير صحيحة ❌');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DARMO</title>
    <link rel="icon" type="image/png" href="../img/logo_2.jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/hedaers.css">
    <link rel="stylesheet" href="../css/hedaer.css">
    <link rel="stylesheet" href="../css/grids.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/all page.css">
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc" type="module"></script>
</head>

<body>
    <div class="hedear">
        <div class="main-header  color-y">
            <div class="container">
                <div class="main-menu2">
                    <div class="img-header">
                        <img src="../img/logo_2.jpeg" alt="img">
                    </div>
                    <div class="menu">
                        <div class="hamburger" onclick="toggleMenu()">
                            <i class="fa-solid fa-bars"></i>
                        </div>
                        <ul class="nav-links" id="menu">
                            <li><a href="../index.php">Home</a>
                            </li>
                            <li><a href="../About Us.php">About
                                    Us</a></li>
                            <li><a
                                    href="../Services.php">Services</a>
                            </li>
                            <li><a
                                    href="../Portfolio.php">Portfolio</a>
                            </li>
                            <li><a href="../Team.php">Team</a>
                            </li>
                            <li><a href="../FAQ.php">FAQ</a>
                            </li>
                            <li><a href="../Contact%20Us.php">Contact
                                    Us</a></li>
                            <li><a href="../Blog.php">Blog</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="login">
<?php if(isset($_SESSION['user_id'])): ?>
    <span class="text-white me-2">
        👋 مرحباً، <?php echo $_SESSION['username']; ?>
    </span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
<?php else: ?>
    <a href="login.php" class="btn-login">Login</a>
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
                                <p>DARMO Construction offers design, construction, renovation, and project management
                                    services, delivering efficient, innovative, and high-quality solutions for client
                                    satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="container">
                    <div class="LoG-iN">
                        <a href="https://front.codes/" class="logo" target="_blank">
                            <img src="https://assets.codepen.io/1462889/fcy.png" alt="">
                        </a>
                        <div class="section">
                            <div class="container">
                                <div class="row full-height justify-content-center">
                                    <div class="col-12 text-center align-self-center py-5">
                                        <div class="section pb-5 pt-5 pt-sm-2 text-center">
                                            <div class="center">
                                                <h6 class="mb-0 pb-3"><span>Log In </span><span>Sign Up</span></h6>
                                            </div>
                                            <input class="checkbox" type="checkbox" id="reg-log" name="reg-log" />
                                            <label for="reg-log"></label>
                                            <div class="card-3d-wrap mx-auto">
                                                <div class="card-3d-wrapper">
                                                    <div class="card-front">
                                                        <div class="center-wrap">
                                                            <div class="section text-center">
                                                                <h4 class="mb-4 pb-3">Log In</h4>
                                                                <form method="post" action="">
                                                                    <div class="form-group">
                                                                        <input type="email" name="email"
                                                                            class="form-style" placeholder="Your Email"
                                                                            required>
                                                                        <i class="input-icon uil uil-at"></i>
                                                                    </div>
                                                                    <div class="form-group mt-2">
                                                                        <input type="password" name="password"
                                                                            class="form-style"
                                                                            placeholder="Your Password" required>
                                                                        <i class="input-icon uil uil-lock-alt"></i>
                                                                    </div>
                                                                    <button type="submit" name="login" class="btn mt-4">
                                                                        Login
                                                                    </button>
                                                                </form>
                                                                <p class="mb-0 mt-4 text-center"><a href="#0"
                                                                        class="link">Forgot your password?</a></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-back">
                                                        <div class="center-wrap">
                                                            <div class="section text-center">
                                                                <h4 class="mb-4 pb-3">Sign Up</h4>
                                                                <form method="post" action="">
                                                                    <div class="form-group">
                                                                        <input type="text" name="username"
                                                                            class="form-style"
                                                                            placeholder="Your Full Name" required>
                                                                        <i class="input-icon uil uil-user"></i>
                                                                    </div>
                                                                    <div class="form-group mt-2">
                                                                        <input type="email" name="email"
                                                                            class="form-style" placeholder="Your Email"
                                                                            required>
                                                                        <i class="input-icon uil uil-at"></i>
                                                                    </div>
                                                                    <div class="form-group mt-2">
                                                                        <input type="password" name="password"
                                                                            class="form-style"
                                                                            placeholder="Your Password" required>
                                                                        <i class="input-icon uil uil-lock-alt"></i>
                                                                    </div>
                                                                    <button type="submit" name="register"
                                                                        class="btn mt-4">
                                                                        Sign Up
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                    <li><a href="../index.html">Home</a></li>
                    <li><a href="../About Us.html">About Us</a></li>
                    <li><a href="../services.html">Services</a></li>
                    <li><a href="../Contact Us.html">Contact</a></li>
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
</body>