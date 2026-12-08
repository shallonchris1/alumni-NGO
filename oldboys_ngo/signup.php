<?php
// signup.php - Alumni Registration Page with Email Notifications
// This page is for former students to create an account and manage their profile
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/languages/languages/language.php';

// ============================================================
// REGISTRATION HANDLER
// ============================================================
$show_success = false;
$error_message = '';
$duplicate_type = '';
$terms_accepted = isset($_POST['terms']) && $_POST['terms'] === '1';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $graduation_year = trim($_POST['graduation_year'] ?? '');
    $post_held = trim($_POST['post_held'] ?? '');
    
    if (empty($fullname) || empty($phone) || empty($email) || empty($username) || empty($password)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!$terms_accepted) {
      $error_message = 'You must agree to the Terms and Conditions and Privacy Policy to register.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error_message = 'Password must be at least 8 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
      if (find_user_by_login($email)) {
        $duplicate_type = 'email';
        $error_message = 'This email address is already associated with an account. Please log in or use Forgot password.';
      } elseif (find_user_by_login($username)) {
        $duplicate_type = 'username';
        $error_message = 'This username is already in use. Please choose another one.';
      } else {
        $new_user = create_user([
          'fullname' => $fullname,
          'phone' => $phone,
          'email' => $email,
          'username' => $username,
          'password' => $password,
          'graduation_year' => $graduation_year,
          'post_held' => $post_held
        ]);

        if ($new_user === false) {
          $error_message = 'Unable to create your account. Please try again.';
        } else {
          $email_sent = sendWelcomeEmail($email, $fullname, $username);
          $show_success = true;
          $fullname = $phone = $email = $username = $password = $confirm_password = '';
          $graduation_year = $post_held = '';
        }
      }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Alumni Registration · Sciencesem Old boys</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    
    body {
      background: #f4f6f8;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    .navbar {
      background: rgba(11, 42, 62, 0.97) !important;
      backdrop-filter: blur(10px);
      border-bottom: 2px solid rgba(245, 176, 66, 0.3);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand .logo-wrapper {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 0;
    }
    .navbar-brand .logo-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #0b2a3e;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .navbar-brand .logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .navbar-brand .logo-text {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }
    .navbar-brand .logo-text .logo-main {
      font-size: 1.15rem;
      font-weight: 900;
      color: #ffffff;
      letter-spacing: 0.5px;
      margin-top: 0.3rem;
    }
    .navbar-brand .logo-text .logo-sub {
      font-size: 0.5rem;
      font-weight: 800;
      letter-spacing: 1.5px;
      color: #f5b042;
      text-transform: uppercase;
      margin-top: 0.2rem;
    }

    /* Card */
    .signup-card {
      background: #fff;
      border: 1px solid #e0e6ec;
      border-radius: 16px;
      padding: 2.75rem 3rem;
      box-shadow: 0 16px 40px rgba(11, 42, 62, 0.1);
      max-width: 640px;
      width: 100%;
      margin: 0 auto;
    }

    .signup-card .logo-text h2 {
      font-weight: 800;
      color: #0b2a3e;
      letter-spacing: -0.5px;
      font-size: 1.85rem;
      margin-bottom: 0;
    }
    .signup-card .logo-text .sub {
      color: #365f7d;
      font-weight: 600;
      font-size: 0.9rem;
      letter-spacing: 0;
    }
    .signup-card .logo-text .school-name {
      color: #71808d;
      font-size: 0.9rem;
      font-weight: 400;
    }
    .signup-card .logo-text .divider {
      width: 44px;
      height: 2px;
      background: #d7e0e7;
      border-radius: 2px;
      margin: 0.65rem auto;
    }
    .signup-mark {
      display: grid;
      width: 44px;
      height: 44px;
      place-items: center;
      border-radius: 12px;
      background: #edf2f6;
      color: #0b2a3e;
      font-size: 1.2rem;
    }

    /* Form */
    .signup-card .form-control {
      min-height: 48px;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      border: 1px solid #d6dde4;
      background: #fff;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
      font-size: 0.95rem;
    }
    .signup-card .form-control:focus {
      border-color: #6b91ad;
      box-shadow: 0 0 0 3px rgba(36, 113, 200, 0.1);
      background: #ffffff;
    }
    .signup-card .form-control::placeholder {
      color: #96a4b2;
      font-weight: 400;
    }
    .signup-card .form-label {
      font-weight: 600;
      font-size: 0.9rem;
      color: #263b4a;
      margin-bottom: 0.45rem;
    }
    .signup-card .form-text {
      font-size: 0.76rem;
      color: #71808d;
      margin-top: 0.3rem;
    }
    .signup-card .input-icon {
      position: relative;
    }
    .signup-card .input-icon .form-control {
      padding-left: 2.8rem;
    }
    .signup-card .input-icon .icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #8797a5;
      font-size: 1rem;
      pointer-events: none;
      transition: color 0.2s ease;
    }
    .signup-card .input-icon:focus-within .icon {
      color: #365f7d;
    }

    .required-star {
      color: #e74c3c;
      margin-left: 2px;
    }

    /* Buttons */
    .btn-primary-custom {
      background: #0b2a3e;
      border: none;
      color: #fff;
      font-weight: 700;
      padding: 0.8rem 1.5rem;
      border-radius: 9px;
      transition: background-color 0.2s ease;
      box-shadow: none;
      font-size: 1rem;
      letter-spacing: 0;
    }
    .btn-primary-custom:hover {
      background: #174965;
      color: #fff;
    }
    .btn-primary-custom:active {
      background: #0b2a3e;
    }

    .btn-outline-custom {
      border: 2px solid #f5b042;
      color: #0b2a3e;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.5rem 1.8rem;
      transition: all 0.3s ease;
      background: transparent;
    }
    .btn-outline-custom:hover {
      background: #f5b042;
      color: #0b2a3e;
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(245, 176, 66, 0.2);
    }

    /* Checkbox */
    .form-check-input {
      width: 1.2rem;
      height: 1.2rem;
      border-radius: 6px;
      border: 2px solid #dce1e8;
      transition: all 0.2s ease;
      margin-top: 0.1rem;
    }
    .form-check-input:checked {
      background-color: #0b2a3e;
      border-color: #0b2a3e;
    }
    .form-check-input:focus {
      box-shadow: 0 0 0 3px rgba(36, 113, 200, 0.1);
      border-color: #6b91ad;
    }

    /* Alerts */
    .alert {
      border-radius: 20px;
      border: none;
      padding: 1.2rem 1.5rem;
      font-weight: 500;
    }
    .alert-success {
      background: linear-gradient(135deg, #d4edda, #b7e4c7);
      color: #155724;
    }
    .alert-danger {
      background: linear-gradient(135deg, #f8d7da, #f5c6cb);
      color: #721c24;
    }

    /* Footer */
    .footer {
      background: #0b2a3e;
      color: #b6cdde;
      padding: 2.5rem 0 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .footer a {
      color: #f5b042;
      text-decoration: none;
      transition: 0.2s;
      font-weight: 500;
    }
    .footer a:hover {
      color: #ffc107;
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .signup-card {
        padding: 2rem 1.5rem;
        border-radius: 12px;
        margin: 0 1rem;
      }
      .signup-card .logo-text h2 {
        font-size: 1.5rem;
      }
      .navbar-brand .logo-wrapper {
        padding: 4px 12px 4px 8px;
      }
      .navbar-brand .logo-icon {
        width: 32px;
        height: 32px;
      }
      .navbar-brand .logo-text .logo-main {
        font-size: 0.95rem;
      }
      .navbar-brand .logo-text .logo-sub {
        font-size: 0.4rem;
        letter-spacing: 1px;
      }
      .navbar .container {
        gap: 0.75rem;
      }
    }
    @media (max-width: 576px) {
      .navbar {
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
      }
      .navbar .container {
        flex-wrap: wrap;
        justify-content: flex-start;
        text-align: left;
      }
      .navbar-brand {
        margin-right: 0;
      }
      .navbar-brand .logo-text .logo-sub {
        display: block;
        font-size: 0.4rem;
      }
      .navbar-brand .logo-icon { width: 28px; height: 28px; }
      .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
      .btn-back-home {
        width: 100%;
        text-align: center;
        display: inline-flex;
        justify-content: center;
      }
      .signup-card {
        padding: 1.5rem 1rem;
        border-radius: 12px;
        margin: 0;
      }
      .signup-card .logo-text .school-name {
        font-size: 0.78rem;
        line-height: 1.5;
      }
      .signup-card .form-label {
        font-size: 0.85rem;
      }
      .signup-card .form-control {
        font-size: 0.9rem;
      }
      .form-check-label {
        font-size: 0.82rem;
      }
      .btn-primary-custom {
        font-size: 0.95rem;
        padding: 0.85rem 1.25rem;
      }
      .footer .row > div {
        text-align: center;
      }
      .footer .row > div + div {
        margin-top: 0.6rem;
      }
    }
    @media (max-width: 420px) {
      .signup-card {
        padding: 1.2rem 0.8rem;
      }
      .signup-card .logo-text h2 {
        font-size: 1.5rem;
      }
      .signup-card .logo-text .sub {
        letter-spacing: 0;
        font-size: 0.85rem;
      }
      .btn-primary-custom {
        width: 100%;
      }
      .alert {
        padding: 0.9rem 1rem;
        font-size: 0.8rem;
      }
    }

    /* Floating decoration */
    .bg-decoration {
      position: fixed;
      border-radius: 50%;
      opacity: 0.04;
      pointer-events: none;
      z-index: 0;
    }
    .bg-decoration-1 {
      width: 400px;
      height: 400px;
      background: #f5b042;
      top: -100px;
      right: -100px;
    }
    .bg-decoration-2 {
      width: 300px;
      height: 300px;
      background: #0b2a3e;
      bottom: -80px;
      left: -80px;
    }

    .row.justify-content-center {
      position: relative;
      z-index: 1;
    }

    .btn-back-home {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      color: #ffffff;
      border-radius: 60px;
      padding: 0.5rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
      font-size: 0.85rem;
    }
    .btn-back-home:hover {
      background: rgba(255,255,255,0.15);
      color: #f5b042;
      transform: translateX(-3px);
    }

    .password-strength {
      height: 4px;
      border-radius: 10px;
      background: #e9edf2;
      margin-top: 0.4rem;
      overflow: hidden;
    }
    .password-strength .bar {
      height: 100%;
      width: 0%;
      border-radius: 10px;
      transition: width 0.3s ease, background 0.3s ease;
    }
  </style>
  <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>

<!-- Background Decorations -->
<div class="bg-decoration bg-decoration-1"></div>
<div class="bg-decoration bg-decoration-2"></div>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-dark py-3">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <span class="logo-wrapper">
        <span class="logo-icon">
          <img src="logo/logoo.png?v=20260826" alt="Logo" style="width:100%; height:100%; object-fit:contain; display:block; background-color:#0b2a3e;">
        </span>
        <span class="logo-text">
          <span class="logo-main">Sciencesem Old boys</span>
          <span class="logo-sub">Sciencesem Old boys association</span>
        </span>
      </span>
    </a>
    <a href="index.php" class="btn-back-home">
      <i class="bi bi-arrow-left me-2"></i> Back to Home
    </a>
  </div>
</nav>

<!-- ========== SIGNUP FORM ========== -->
<section class="py-5 d-flex align-items-center" style="min-height: 85vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="signup-card">

          <!-- Header -->
          <div class="logo-text text-center">
            <div class="signup-mark mx-auto mb-2"><i class="bi bi-person-plus"></i></div>
            <h2>Create Your Account</h2>
            <div class="divider"></div>
            <p class="sub mt-2">Join Sciencesem Old boys</p>
            <p class="school-name">For members of Sciencesem Old boys</p>
          </div>

          <!-- Success Message -->
          <?php if ($show_success): ?>
            <div class="alert alert-success rounded-4 d-flex align-items-center">
              <i class="bi bi-check-circle-fill fs-4 me-3"></i>
              <div>
                <strong>Registration Successful!</strong><br />
                <?php echo !empty($email_sent) ? 'A welcome email has been sent to your inbox.' : 'Your account is ready. You can log in now.'; ?>
                <a href="index.php#login" class="fw-bold" style="color:#0b2a3e; text-decoration:underline;">Login now</a>
              </div>
            </div>
          <?php endif; ?>

          <!-- Error Message -->
          <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger rounded-4 d-flex align-items-center">
              <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
              <div>
                <?php echo htmlspecialchars($error_message); ?>
                <?php if ($duplicate_type === 'email'): ?>
                  <a class="d-inline-block mt-2 fw-bold" href="login.php">Go to login</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="mt-3">

            <!-- Full Name -->
            <div class="mb-3">
              <label class="form-label">Full Name <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-person icon"></i>
                <input type="text" name="fullname" class="form-control" placeholder="Enter your full name" 
                       value="<?php echo htmlspecialchars($fullname ?? ''); ?>" required />
              </div>
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
              <label class="form-label">Phone Number <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-telephone icon"></i>
                <input type="tel" name="phone" class="form-control" placeholder="+254 700 123 456" 
                       value="<?php echo htmlspecialchars($phone ?? ''); ?>" required />
              </div>
              <div class="form-text">Include country code for international numbers</div>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email Address <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-envelope icon"></i>
                <input type="email" name="email" class="form-control" placeholder="your@email.com" 
                       value="<?php echo htmlspecialchars($email ?? ''); ?>" required />
              </div>
              <div class="form-text">We'll send you updates about the rebuilding campaign</div>
            </div>

            <!-- Username -->
            <div class="mb-3">
              <label class="form-label">Username <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-person-badge icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Choose a unique username" 
                       value="<?php echo htmlspecialchars($username ?? ''); ?>" required />
              </div>
              <div class="form-text">This will be your login ID</div>
            </div>

            <div class="row">
              <!-- Graduation Year -->
              <div class="col-md-12 mb-3">
                <label class="form-label">Year of Graduation</label>
                <div class="input-icon">
                  <i class="bi bi-calendar3 icon"></i>
                  <input type="number" name="graduation_year" class="form-control" placeholder="e.g. 2012" 
                         value="<?php echo htmlspecialchars($graduation_year ?? ''); ?>" min="1950" max="2099" />
                </div>
                <div class="form-text">When did you complete your studies?</div>
              </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-lock icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Min 8 characters" minlength="8" required id="passwordInput" />
              </div>
              <div class="password-strength">
                <div class="bar" id="passwordStrengthBar"></div>
              </div>
              <div class="form-text d-flex justify-content-between">
                <span>Must be at least 8 characters</span>
                <span id="passwordStrengthText" style="font-weight:600; font-size:0.65rem;">Weak</span>
              </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
              <label class="form-label">Confirm Password <span class="required-star">*</span></label>
              <div class="input-icon">
                <i class="bi bi-shield-lock icon"></i>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required />
              </div>
            </div>

            <!-- Terms -->
            <div class="mb-4 mt-3">
              <div class="form-check d-flex align-items-start gap-2">
                <input class="form-check-input mt-1" type="checkbox" id="terms" name="terms" value="1" <?php echo $terms_accepted ? 'checked' : ''; ?> required />
                <label class="form-check-label small" for="terms" style="line-height:1.6; color:#4a5a6a;">
                  I confirm that I am a member of Sciencesem Old boys and agree to the
                  <a href="terms.php" target="_blank" rel="noopener" style="color:#365f7d; font-weight:600; text-decoration:none;">Terms and Conditions</a>
                  and <a href="privacy_policy.php" target="_blank" rel="noopener" style="color:#365f7d; font-weight:600; text-decoration:none;">Privacy Policy</a>
                  <span class="required-star">*</span>
                </label>
              </div>
            </div>

            <button type="submit" name="signup" class="btn btn-primary-custom w-100">
              <i class="bi bi-person-check me-2"></i> Register as Alumni
            </button>
          </form>

          <hr class="my-4" style="border-color:#e9edf2;" />
          <p class="text-center mb-0" style="color:#4a5a6a;">
            Already have an account? 
            <a href="login.php" class="fw-bold" style="color:#365f7d; text-decoration:none;">Login here</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer pt-5 pb-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <h5 class="fw-bold text-white"><i class="bi bi-building me-2" style="color:#f5b042;"></i>Sciencesem Old boys association</h5>
        <p class="opacity-75">Rebuilding for the next generation. Established 1958.</p>
        <p class="opacity-75 small"><i class="bi bi-geo-alt me-1"></i> Sciencesem Old boys association<br>P.O.BOX, 127 Anara Isiala Mbano L.G.A Imo state Nigeria.</p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-white">Quick links</h6>
        <ul class="list-unstyled opacity-75">
          <li><a href="index.php">Home</a></li>
          <li><a href="projects.php">Projects</a></li>
          <li><a href="alumni_profiles.php">Alumni Profiles</a></li>
          <li><a href="index.php#donate">Donate</a></li>
          <li><a href="index.php#contact">Contact</a></li>
          <li><a href="signup.php">Sign up</a></li>
          <li><a href="terms.php">Terms and Conditions</a></li>
          <li><a href="privacy_policy.php">Privacy Policy</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-white">Follow us</h6>
        <div class="d-flex gap-3 fs-4">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
        <p class="mt-3 opacity-75 small">© 2026 Sciencesem Old boys association</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Password Strength Script -->
<script>
document.getElementById('passwordInput').addEventListener('input', function() {
  const password = this.value;
  const bar = document.getElementById('passwordStrengthBar');
  const text = document.getElementById('passwordStrengthText');
  
  let strength = 0;
  if (password.length >= 8) strength += 25;
  if (password.match(/[a-z]/)) strength += 25;
  if (password.match(/[A-Z]/)) strength += 25;
  if (password.match(/[0-9!@#$%^&*(),.?":{}|<>]/)) strength += 25;
  
  bar.style.width = strength + '%';
  
  if (strength <= 25) {
    bar.style.background = '#e74c3c';
    text.textContent = 'Weak';
    text.style.color = '#e74c3c';
  } else if (strength <= 50) {
    bar.style.background = '#f39c12';
    text.textContent = 'Fair';
    text.style.color = '#f39c12';
  } else if (strength <= 75) {
    bar.style.background = '#3498db';
    text.textContent = 'Good';
    text.style.color = '#3498db';
  } else {
    bar.style.background = '#27ae60';
    text.textContent = 'Strong';
    text.style.color = '#27ae60';
  }
});
</script>

</body>
</html>

