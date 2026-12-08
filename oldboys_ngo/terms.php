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
  <title>Terms and Conditions · Sciencesem Old boys</title>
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
      <h1>Terms and Conditions</h1>
      <p class="updated">Last updated: September 8, 2026</p>
      <p>These Terms and Conditions govern your use of the Sciencesem Old boys association website, alumni account, community features, and information about association projects. By creating an account or using the website, you agree to these terms.</p>

      <h2>1. Eligibility and accounts</h2>
      <p>Accounts are intended for members and former students of Science and computer seminary Ezihe . You must provide accurate information, keep your password confidential, and tell us promptly if you believe your account has been accessed without permission. You are responsible for activity carried out through your account.</p>

      <h2>2. Acceptable use</h2>
      <p>You agree not to impersonate another person, submit misleading information, harass other members, upload harmful or unlawful material, attempt to access another account, interfere with the website, or use member information for unsolicited commercial purposes.</p>

      <h2>3. Member content</h2>
      <p>You retain responsibility for content you submit, including profile information, messages, images, and project updates. You grant the association permission to store, display, and use that content to operate and promote the association and its community, subject to our <a href="privacy_policy.php">Privacy Policy</a>. Do not upload content you do not have permission to share.</p>

      <h2>4. Projects, donations, and information</h2>
      <p>Project descriptions, progress updates, and donation information are provided for general information and may change. A donation or other contribution does not guarantee a particular result, service, or personal benefit. Please verify payment details through an official association contact before sending funds.</p>

      <h2>5. Website availability and third-party services</h2>
      <p>We work to keep the website available and accurate, but access may occasionally be interrupted for maintenance or reasons outside our control. Links to third-party services are provided for convenience; the association does not control or endorse their content, security, or policies.</p>

      <h2>6. Suspension and termination</h2>
      <p>We may restrict or suspend access where reasonably necessary to protect members, the association, or the website, including where these terms are breached. You may stop using the website at any time. Account closure requests can be sent through the contact details on the website.</p>

      <h2>7. Changes to these terms</h2>
      <p>We may update these terms when the website or association practices change. The updated version will be posted on this page with a new date. Continued use after an update means you accept the revised terms.</p>

      <h2>8. Contact</h2>
      <p>For questions about these terms, account access, or community conduct, please use the contact information on the <a href="index.php#contact">home page</a>.</p>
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
