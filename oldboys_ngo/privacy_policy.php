<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Policy · Sciencesem Old boys</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <style>
    :root { --navy: #0b2a3e; --gold: #f5b042; --ink: #243746; --muted: #607586; }
    body { background: linear-gradient(180deg, #eaf5ff 0%, #f7fbff 100%); color: var(--ink); min-height: 100vh; }
    .navbar { background: var(--navy); border-bottom: 3px solid var(--gold); }
    .brand { color: #fff; text-decoration: none; font-weight: 800; letter-spacing: .2px; }
    .brand i { color: var(--gold); }
    .back-link { color: #fff; text-decoration: none; font-size: .9rem; }
    .back-link:hover { color: var(--gold); }
    .legal-wrap { max-width: 900px; margin: 0 auto; padding: 4.5rem 1rem; }
    .legal-card { background: #fff; border-radius: 12px; padding: clamp(1.5rem, 4vw, 3.5rem); box-shadow: 0 18px 45px rgba(11,42,62,.12); }
    h1 { color: var(--navy); font-weight: 800; }
    h2 { color: var(--navy); font-size: 1.25rem; margin-top: 2rem; }
    p, li { line-height: 1.75; }
    .updated { color: var(--muted); font-size: .9rem; }
    a { color: #996600; }
    footer { background: var(--navy); color: #b6cdde; }
    footer a { color: var(--gold); text-decoration: none; }
  </style>
  <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>
  <nav class="navbar navbar-dark py-3">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="site-brand" href="index.php">
        <span class="logo-icon"><img src="logo/logoo.png?v=20260826" alt="Sciencesem Old boys logo"></span>
        <span class="logo-text"><span class="logo-main">Sciencesem Old boys</span><span class="logo-sub">Sciencesem Old boys association</span></span>
      </a>
      <a class="back-link" href="index.php"><i class="bi bi-arrow-left me-1"></i> Back to home</a>
    </div>
  </nav>

  <main class="legal-wrap">
    <article class="legal-card">
      <h1>Privacy Policy</h1>
      <p class="updated">Last updated: September 8, 2026</p>
      <p>This Privacy Policy explains how Sciencesem Old boys association collects, uses, stores, and protects information when you use this website and its alumni community features.</p>

      <h2>1. Information we collect</h2>
      <p>When you register, we may collect your name, phone number, email address, username, graduation year, post held, and password. When you use the community features, we may also process profile information, messages, uploaded images, project updates, and basic account activity such as registration and login dates.</p>

      <h2>2. How we use information</h2>
      <ul>
        <li>To create and secure your alumni account.</li>
        <li>To maintain member profiles and enable association communication.</li>
        <li>To send account, welcome, password-reset, and relevant association updates.</li>
        <li>To publish project and community content that you choose to submit.</li>
        <li>To protect the website, investigate misuse, and improve the service.</li>
      </ul>

      <h2>3. Sharing information</h2>
      <p>We do not sell your personal information. Information may be visible to other users where you choose to publish it through a member profile, message, or project contribution. We may share information with service providers that help operate email, hosting, storage, or website security, and where disclosure is required to comply with a lawful request.</p>

      <h2>4. Passwords and security</h2>
      <p>Passwords are stored in protected hashed form rather than as plain text. No online service can guarantee absolute security, so please use a unique password and never share it with anyone. Contact us promptly if you suspect unauthorized access.</p>

      <h2>5. Cookies and technical data</h2>
      <p>The website may use a session cookie to keep you signed in and basic technical information may be recorded by hosting or security systems. We do not use this policy to promise that third-party services linked from the website follow the same practices.</p>

      <h2>6. Retention and deletion</h2>
      <p>We retain account and community information for as long as needed to operate the association, meet legitimate administrative needs, resolve disputes, or comply with legal obligations. You may ask us to correct or delete information by contacting the association. Some records may need to be retained where required or reasonably necessary.</p>

      <h2>7. Your choices</h2>
      <p>You may review or update certain profile information through your account. You may also ask what personal information we hold about you, request correction, or ask us to stop sending non-essential communications. We may need to verify your identity before completing a request.</p>

      <h2>8. Children</h2>
      <p>This community is intended for alumni and adult association participants. Please do not create an account or submit another person’s information without the appropriate permission.</p>

      <h2>9. Changes and contact</h2>
      <p>We may update this policy as our website or practices change. We will post the revised policy and date on this page. For privacy questions or requests, please use the contact information on the <a href="index.php#contact">home page</a>.</p>
    </article>
  </main>

  <footer class="py-4">
    <div class="container d-flex justify-content-between flex-wrap gap-2 small">
      <span>&copy; <?php echo date('Y'); ?> Sciencesem Old boys association</span>
      <span><a href="privacy_policy.php">Privacy Policy</a> &middot; <a href="terms.php">Terms and Conditions</a></span>
    </div>
  </footer>
</body>
</html>
