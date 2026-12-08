<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/languages/languages/language.php';

$registered_alumni = array_map(function ($user) {
  return [
    'id' => (int) $user['id'],
    'name' => $user['fullname'] ?? 'New Member',
    'role' => $user['post_held'] ?? 'Alumni',
    'graduationYear' => $user['graduation_year'] ?? 'N/A',
    'email' => $user['email'] ?? '',
    'phone' => $user['phone'] ?? '',
    'address' => $user['address'] ?? '',
    'username' => $user['username'] ?? '',
    'profileImage' => $user['profile_image'] ?? '',
    'active' => true,
    'registrationDate' => $user['created_at'] ?? ''
  ];
}, get_users());
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Alumni Profiles · Sciencesem Old boys association</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Font (Inter) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    body { 
      background: linear-gradient(180deg, #eaf5ff 0%, #f3f9ff 100%);
      min-height: 100vh;
    }

    /* ========== NAVBAR ========== */
    .navbar {
      background: #0b2a3e !important;
      backdrop-filter: blur(12px);
      border-bottom: 3px solid #f5b042;
      box-shadow: none;
      padding: 0.6rem 0;
    }

    .navbar-brand .logo-wrapper {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 0;
    }
    .navbar-brand .logo-text {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }
    .navbar-brand .logo-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #0b2a3e;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      overflow: hidden;
    }
    .navbar-brand .logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .navbar-brand .logo-text .logo-main {
      font-size: 1.15rem;
      font-weight: 900;
      color: #ffffff;
      letter-spacing: 0.5px;
      margin-top: 0.3rem;
    }
    .navbar-brand .logo-text .logo-sub {
      display: inline;
      font-size: 0.5rem;
      font-weight: 800;
      letter-spacing: 1.5px;
      color: #f5b042;
      text-transform: uppercase;
      margin-top: 0.2rem;
    }

    .btn-back-home {
      background: rgba(255,255,255,0.07);
      border: 1px solid rgba(255,255,255,0.12);
      color: #ffffff;
      border-radius: 60px;
      padding: 0.45rem 1.4rem;
      font-weight: 500;
      transition: all 0.3s ease;
      font-size: 0.8rem;
      text-decoration: none;
    }
    .btn-back-home:hover {
      background: rgba(255,255,255,0.14);
      color: #f5b042;
      transform: translateX(-3px);
      border-color: rgba(245,176,66,0.3);
    }

    .navbar-toggler {
      border: 1px solid rgba(255,255,255,0.75);
      padding: 0.4rem 0.6rem;
    }
    .navbar-toggler:focus {
      box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.2);
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Navbar links for mobile */
    .navbar-nav .nav-link {
      color: rgba(255,255,255,0.8) !important;
      font-weight: 500;
      font-size: 1rem;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: all 0.2s ease;
    }
    .navbar-nav .nav-link:hover {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.08);
    }
    .navbar-nav .nav-link.active {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.12);
    }
    .navbar-nav .nav-link {
      white-space: nowrap;
    }

    @media (max-width: 1199px) {
      .navbar-expand-lg .navbar-toggler {
        display: block;
      }
      .navbar-expand-lg .navbar-collapse.collapse:not(.show) {
        display: none !important;
      }
      .navbar-expand-lg .navbar-collapse.show {
        display: block !important;
      }
      .navbar-custom .navbar-nav {
        align-items: flex-start !important;
        margin-left: 0 !important;
        padding-top: 0.5rem;
      }
      .navbar-custom .nav-item {
        width: auto;
      }
      .navbar-custom .nav-item .btn,
      .navbar-custom .nav-item .nav-link {
        width: auto;
        display: inline-flex;
        align-items: center;
      }
    }

    .navbar-nav .btn-nav {
      border-radius: 60px;
      padding: 0.35rem 1.1rem;
      font-weight: 600;
      font-size: 0.76rem;
      line-height: 1.2;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }
    .btn-nav-login {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      color: #ffffff;
    }
    .btn-nav-login:hover {
      background: rgba(245,176,66,0.15);
      border-color: rgba(245,176,66,0.3);
      color: #f5b042;
    }
    .btn-nav-create {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
    }
    .btn-nav-create:hover {
      background: #ffc107;
      color: #0b2a3e;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245,176,66,0.25);
    }

    /* ========== HERO BANNER ========== */
    .hero-banner {
      background: linear-gradient(135deg, #0b2a3e 0%, #1a4b6d 100%);
      padding: 7rem 0 1rem 0;
      position: relative;
      overflow: hidden;
    }
    .hero-banner::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      background: rgba(245, 176, 66, 0.06);
      pointer-events: none;
    }
    .hero-banner::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -10%;
      width: 400px;
      height: 400px;
      border-radius: 50%;
      background: rgba(245, 176, 66, 0.04);
      pointer-events: none;
    }
    .hero-banner .container {
      position: relative;
      z-index: 1;
    }
    .hero-banner .col-lg-10 {
      display: block;
    }
    .hero-copy {
      text-align: center;
      display: block;
      visibility: visible;
      opacity: 1;
      min-width: 0;
    }
    .hero-heading-group {
      width: fit-content;
      max-width: 100%;
      margin: 0 auto;
      text-align: center;
    }
    .hero-banner h1 {
      font-weight: 900;
      color: #ffffff;
      letter-spacing: -1px;
      font-size: 1.6rem;
      margin: 0;
      visibility: visible;
      opacity: 1;
    }
    .hero-banner h1 span {
      color: #f5b042;
    }
    .hero-banner .divider {
      display: block;
      width: 70px;
      height: 4px;
      background: linear-gradient(90deg, #f5b042, #ffc107);
      border-radius: 10px;
      margin: 0.75rem auto 0.5rem;
      visibility: visible;
      opacity: 1;
    }
    .hero-banner p {
      color: rgba(255,255,255,0.7);
      font-size: 0.8rem;
      max-width: 500px;
      margin: 0;
      margin-left: auto;
      margin-right: auto;
      visibility: visible;
      opacity: 1;
    }
    .hero-banner .badge-count {
      display: flex !important;
      width: fit-content;
      position: relative;
      z-index: 2;
      visibility: visible;
      opacity: 1;
      margin: 0 auto 0.75rem;
      visibility: visible;
      opacity: 1;
      align-items: center;
      gap: 0.5rem;
      background: #173f59;
      border: 1px solid #f5b042;
      border-radius: 60px;
      padding: 0.25rem 0.8rem;
      color: #f5b042;
      font-weight: 600;
      font-size: 0.75rem;
    }

    /* ========== STATS BAR ========== */
    .stats-bar {
      background: white;
      border-radius: 20px;
      padding: 1.5rem 2rem;
      box-shadow: 0 8px 30px rgba(0,0,0,0.06);
      margin-top: -2rem;
      position: relative;
      z-index: 2;
      border: 1px solid rgba(0,0,0,0.02);
    }
    .stats-bar .stat-item {
      text-align: center;
      padding: 0.25rem 0;
    }
    .stats-bar .stat-item .number {
      font-size: 2.2rem;
      font-weight: 900;
      display: block;
      line-height: 1.2;
    }
    .stats-bar .stat-item .label {
      font-weight: 500;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #7a8a9a;
    }
    .stats-bar .stat-divider {
      width: 1px;
      background: #e9edf2;
      height: 50px;
    }
    /* Stat colors */
    .stat-total .number {
      color: #0b2a3e;
    }
    .stat-active .number {
      color: #2e7d32;
    }
    .stat-years .number {
      color: #d4a017;
    }

    /* ========== SEARCH & FILTER ========== */
    .filter-section {
      background: rgba(219, 236, 255, 0.75);
      border-radius: 20px;
      padding: 1.5rem 2rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
      border: 1px solid rgba(122, 166, 214, 0.25);
      margin-bottom: 2rem;
    }
    .filter-section .form-control,
    .filter-section .form-select {
      border-radius: 12px;
      padding: 0.7rem 1.2rem;
      border: 2px solid #eef2f7;
      transition: all 0.25s ease;
      font-size: 0.9rem;
      background: #fafcff;
    }
    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
      border-color: #f5b042;
      box-shadow: 0 0 0 4px rgba(245,176,66,0.10);
      background: #ffffff;
    }
    .filter-section .form-control::placeholder {
      color: #b0bcc8;
    }
    .filter-section .input-group-text {
      background: transparent;
      border: none;
      color: #b0bcc8;
      padding-right: 0;
    }
    .btn-filter-reset {
      background: transparent;
      border: 2px solid #e9edf2;
      color: #4a5a6a;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.6rem 1.8rem;
      transition: all 0.3s ease;
      font-size: 0.85rem;
    }
    .btn-filter-reset:hover {
      background: #f5b042;
      border-color: #f5b042;
      color: #0b2a3e;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245,176,66,0.2);
    }

    /* ========== ALUMNI CARDS ========== */
    .alumni-card {
      background: white;
      border-radius: 12px;
      padding: 1.8rem 1.5rem;
      box-shadow: 0 4px 16px rgba(0,0,0,0.04);
      border: 1px solid rgba(0,0,0,0.02);
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      height: 100%;
      text-align: center;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .alumni-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #f5b042, #ffc107);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .alumni-card:hover::before {
      opacity: 1;
    }
    .alumni-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(11,42,62,0.10);
      border-color: rgba(245,176,66,0.15);
    }
    .alumni-card .avatar {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f5b042, #e8a035);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.2rem;
      color: #0b2a3e;
      font-weight: 700;
      margin: 0 auto 1rem auto;
      box-shadow: 0 6px 20px rgba(245,176,66,0.25);
      transition: transform 0.3s ease;
    }
    .alumni-card:hover .avatar {
      transform: scale(1.05);
    }
    .alumni-card .avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }
    .alumni-card h5 {
      font-weight: 700;
      color: #0b2a3e;
      margin-bottom: 0.2rem;
      font-size: 1.1rem;
    }
    .alumni-card .role-badge {
      background: rgba(245,176,66,0.10);
      color: #b8860b;
      font-weight: 600;
      font-size: 0.7rem;
      padding: 0.25rem 1rem;
      border-radius: 60px;
      display: inline-block;
      margin-bottom: 0.75rem;
      letter-spacing: 0.3px;
      text-transform: uppercase;
    }
    .alumni-card .info-item {
      font-size: 0.82rem;
      color: #6c7a8a;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      margin-bottom: 0.2rem;
    }
    .alumni-card .info-item i {
      color: #f5b042;
      width: 1.1rem;
      font-size: 0.85rem;
    }
    .alumni-card .status-badge {
      font-size: 0.7rem;
      padding: 0.2rem 0.8rem;
      border-radius: 60px;
      font-weight: 600;
      letter-spacing: 0.3px;
    }
    .alumni-card .status-badge.active {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .alumni-card .status-badge.inactive {
      background: #fbe9e7;
      color: #c62828;
    }
    .alumni-card .view-btn {
      background: transparent;
      border: 2px solid #f5b042;
      color: #0b2a3e;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.35rem 1.4rem;
      transition: all 0.3s ease;
      margin-top: 0.5rem;
      font-size: 0.8rem;
    }
    .alumni-card .view-btn:hover {
      background: #f5b042;
      color: #0b2a3e;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245,176,66,0.25);
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      background: white;
      border-radius: 20px;
      border: 2px dashed #e9edf2;
    }
    .empty-state i {
      font-size: 4rem;
      color: #dce1e8;
    }
    .empty-state h4 {
      color: #4a5a6a;
      font-weight: 700;
      margin-top: 1rem;
    }
    .empty-state p {
      color: #8a9aaa;
      max-width: 400px;
      margin: 0 auto;
    }
    .empty-state .btn-signup {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
      font-weight: 600;
      padding: 0.6rem 2rem;
      border-radius: 60px;
      transition: all 0.3s ease;
      margin-top: 1rem;
      text-decoration: none;
      display: inline-block;
    }
    .empty-state .btn-signup:hover {
      background: #ffc107;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(245,176,66,0.3);
    }

    /* ========== MODAL ========== */
    .alumni-detail .modal-content {
      border-radius: 28px;
      border: none;
      box-shadow: 0 30px 80px rgba(0,0,0,0.15);
      overflow: hidden;
    }
    .alumni-detail .modal-header {
      border-bottom: none;
      padding: 1.5rem 2rem 0 2rem;
    }
    .alumni-detail .modal-body {
      padding: 0 2rem 2rem 2rem;
    }
    .alumni-detail .modal-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f5b042, #e8a035);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      color: #0b2a3e;
      font-weight: 700;
      margin: 0 auto;
      box-shadow: 0 8px 30px rgba(245,176,66,0.3);
      cursor: pointer;
    }
    .alumni-detail .modal-profile-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
    }
    .full-profile-image {
      max-width: 90vw;
      max-height: 85vh;
      object-fit: contain;
    }
    .alumni-detail .modal-name {
      font-weight: 800;
      color: #0b2a3e;
      font-size: 1.6rem;
      margin-top: 0.5rem;
      margin-bottom: 0.1rem;
    }
    .alumni-detail .modal-role {
      background: rgba(245,176,66,0.10);
      color: #b8860b;
      font-weight: 600;
      padding: 0.25rem 1.5rem;
      border-radius: 60px;
      display: inline-block;
      font-size: 0.85rem;
      letter-spacing: 0.3px;
    }
    .alumni-detail .detail-info {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.6rem 0;
      border-bottom: 1px solid #f0f2f5;
      color: #4a5a6a;
      font-size: 0.95rem;
    }
    .alumni-detail .detail-info:last-child {
      border-bottom: none;
    }
    .alumni-detail .detail-info i {
      color: #f5b042;
      width: 1.5rem;
      font-size: 1.1rem;
    }
    .alumni-detail .detail-info strong {
      color: #0b2a3e;
      min-width: 110px;
      font-weight: 600;
    }
    .alumni-detail .detail-info .value {
      color: #2a3a4a;
    }

    /* ========== NO RESULTS ========== */
    .no-results {
      text-align: center;
      padding: 4rem 0;
    }
    .no-results i {
      font-size: 4rem;
      color: #dce1e8;
    }
    .no-results h4 {
      color: #4a5a6a;
      font-weight: 700;
      margin-top: 1rem;
    }
    .no-results p {
      color: #8a9aaa;
    }

    /* ========== FOOTER ========== */
    .footer {
      background: #0b2a3e;
      color: #b6cdde;
      padding: 2.5rem 0 1.5rem;
      margin-top: 3rem;
    }
    .footer a { color: #f5b042; text-decoration: none; transition: 0.2s; }
    .footer a:hover { color: #ffc107; text-decoration: underline; }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 992px) {
      .hero-banner h1 {
        font-size: 1.6rem;
      }
      .stats-bar .stat-divider {
        display: none;
      }
      .stats-bar .stat-item {
        padding: 0.5rem 0;
      }
      .navbar-collapse {
        background: transparent;
        border: 0;
        padding: 0;
        margin-top: 0;
      }
      .navbar-nav .nav-link {
        text-align: left;
        padding: 0.6rem 1rem;
      }
      .navbar-nav .btn-nav {
        width: auto;
        justify-content: flex-start;
        padding: 0.35rem 1.1rem;
      }
      .navbar-nav .nav-item {
        width: auto;
      }
    }
    @media (max-width: 768px) {
      .hero-banner {
        padding: 6rem 0 2.5rem 0;
      }
      .hero-banner h1 {
        font-size: 1.8rem;
      }
      .hero-banner p {
        font-size: 0.95rem;
      }
      .stats-bar {
        padding: 1rem 1.5rem;
        margin-top: -1.5rem;
      }
      .stats-bar .stat-item .number {
        font-size: 1.6rem;
      }
      .filter-section {
        padding: 1rem 1.25rem;
      }
      .filter-section .row > div {
        margin-bottom: 0.75rem;
      }
      .filter-section .row > div:last-child {
        margin-bottom: 0;
      }
      .alumni-card {
        padding: 1.25rem 1rem;
      }
      .navbar-brand .logo-wrapper {
        padding: 4px 10px 4px 8px;
      }
      .navbar-brand .logo-icon {
        width: 32px;
        height: 32px;
      }
      .navbar-brand .logo-text .logo-main {
        font-size: 0.95rem;
      }
      .navbar-brand .logo-text .logo-sub {
        display: inline;
        font-size: 0.4rem;
        letter-spacing: 1px;
      }
      .alumni-detail .modal-body {
        padding: 0 1.25rem 1.25rem 1.25rem;
      }
      .alumni-detail .detail-info {
        font-size: 0.85rem;
        flex-wrap: wrap;
      }
      .alumni-detail .detail-info strong {
        min-width: 80px;
      }
      /* Mobile navbar adjustments */
      .navbar .container {
        flex-wrap: wrap;
      }
      .btn-back-home {
        font-size: 0.7rem;
        padding: 0.35rem 1rem;
        margin-left: auto;
      }
    }
    @media (max-width: 576px) {
      .hero-banner .col-lg-10 {
        display: block;
      }
      .hero-copy {
        text-align: center;
      }
      .hero-banner .divider {
        margin: 0.6rem auto 0.5rem;
      }
      .hero-banner .badge-count {
        margin: 0 auto 0.75rem;
        justify-self: center;
        align-self: auto;
      }
      .hero-banner h1 {
        margin-top: 0.5rem !important;
        font-size: 1.35rem;
      }
      .hero-banner .badge-count {
        font-size: 0.75rem;
        padding: 0.3rem 0.8rem;
      }
      .stats-bar .stat-item .number {
        font-size: 1.3rem;
      }
      .stats-bar .stat-item .label {
        font-size: 0.7rem;
      }
      .navbar-brand .logo-text .logo-sub {
        display: inline;
        font-size: 0.4rem;
      }
      .btn-back-home {
        font-size: 0.65rem;
        padding: 0.3rem 0.8rem;
      }
      .btn-filter-reset {
        width: 100%;
        justify-content: center;
      }
      .navbar-brand .logo-wrapper {
        padding: 4px 8px;
      }
      .navbar-brand .logo-main {
        font-size: 0.85rem !important;
      }
      .navbar-brand .logo-icon {
        width: 28px;
        height: 28px;
      }
      .navbar-collapse {
        padding: 0.75rem;
        margin-top: 0.5rem;
      }
      .empty-state {
        padding: 2rem 1rem;
      }
      .empty-state i {
        font-size: 3rem;
      }
    }
    @media (max-width: 400px) {
      .hero-banner h1 {
        font-size: 1.3rem;
      }
      .hero-banner p {
        font-size: 0.8rem;
      }
      .stats-bar .stat-item .number {
        font-size: 1.1rem;
      }
      .stats-bar .stat-item .label {
        font-size: 0.6rem;
      }
      .stats-bar {
        padding: 0.75rem 1rem;
      }
      .filter-section {
        padding: 0.75rem;
      }
      .alumni-card {
        padding: 0.9rem 0.7rem;
      }
      .alumni-card h5 {
        font-size: 0.95rem;
      }
      .alumni-card .avatar {
        width: 56px;
        height: 56px;
        font-size: 1.6rem;
      }
    }

    /* Animation for stat updates */
    @keyframes countUp {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    .stat-item .number.updated {
      animation: countUp 0.5s ease forwards;
    }

    /* Toast notification for new registrations */
    .toast-container {
      position: fixed;
      top: 90px;
      right: 20px;
      z-index: 9999;
    }
    .toast-notification {
      background: white;
      border-radius: 16px;
      padding: 1rem 1.5rem;
      box-shadow: 0 12px 40px rgba(0,0,0,0.15);
      border-left: 5px solid #28a745;
      transform: translateX(120%);
      transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      min-width: 300px;
      margin-bottom: 0.5rem;
    }
    .toast-notification.show {
      transform: translateX(0);
    }
    .toast-notification .toast-icon {
      color: #28a745;
      font-size: 1.5rem;
      margin-right: 10px;
    }
    .toast-notification .toast-title {
      font-weight: 700;
      color: #0b2a3e;
    }
    .toast-notification .toast-message {
      color: #6c7a8a;
      font-size: 0.9rem;
      margin-bottom: 0;
    }
    @media (max-width: 576px) {
      .toast-notification {
        min-width: 280px;
        padding: 0.8rem 1rem;
      }
      .toast-container {
        right: 10px;
        top: 80px;
      }
    }
  </style>
  <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>

<!-- ========== TOAST CONTAINER ========== -->
<div class="toast-container" id="toastContainer"></div>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php?lang=<?php echo $current_language; ?>">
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
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
        <li class="nav-item">
          <a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_home'); ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="projects.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_projects'); ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="alumni_profiles.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_alumni'); ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>#donate"><?php echo __('nav_donate'); ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>#contact"><?php echo __('nav_contact'); ?></a>
        </li>
        <li class="nav-item">
          <a class="btn btn-nav btn-nav-create" href="signup.php?lang=<?php echo $current_language; ?>">
            <i class="bi bi-person-plus me-1"></i> <?php echo __('nav_signup'); ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-nav btn-nav-login" href="login.php?lang=<?php echo $current_language; ?>">
            <i class="bi bi-box-arrow-in-right me-1"></i> <?php echo __('nav_login'); ?>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ========== HERO BANNER ========== -->
<section class="hero-banner">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-10 mx-auto">
        <span class="badge-count">
          <i class="bi bi-people-fill"></i> <?php echo __('alumni_network'); ?>
        </span>
        <div class="hero-copy">
          <div class="hero-heading-group">
            <h1><?php echo __('alumni_community'); ?></h1>
            <div class="divider"></div>
          </div>
          <p>Connecting the brilliant minds of Sciencesem Old boys across generations.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== STATS BAR ========== -->
<section class="container" style="position: relative; z-index: 2;">
  <div class="stats-bar">
    <div class="row align-items-center">
      <div class="col-6 col-md-4">
        <div class="stat-item stat-total">
          <span class="number" id="totalAlumni">0</span>
          <span class="label"><?php echo __('alumni_total'); ?></span>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="stat-item stat-active">
          <span class="number" id="activeAlumni">0</span>
          <span class="label"><?php echo __('alumni_active'); ?></span>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="stat-item stat-years">
          <span class="number" id="graduationYears">0</span>
          <span class="label"><?php echo __('alumni_graduation_years'); ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FILTER SECTION ========== -->
<section class="py-4">
  <div class="container">
    <div class="filter-section">
      <div class="row g-3 align-items-center">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text">
              <i class="bi bi-search"></i>
            </span>
            <input type="text" id="searchInput" class="form-control" placeholder="<?php echo __('alumni_search_placeholder'); ?>" style="padding-left:0.5rem;">
          </div>
        </div>
        <div class="col-md-4">
          <select id="yearFilter" class="form-select">
            <option value="">All Graduation Years</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
            <option value="2013">2013</option>
            <option value="2012">2012</option>
            <option value="2011">2011</option>
            <option value="2010">2010</option>
            <option value="2009">2009</option>
          </select>
        </div>
        <div class="col-md-3 text-md-end">
          <button class="btn-filter-reset" onclick="resetFilters()">
            <i class="bi bi-arrow-counterclockwise me-1"></i> <?php echo __('alumni_reset'); ?>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== ALUMNI GRID ========== -->
<section class="pb-5">
  <div class="container">
    <div class="row g-4" id="alumniGrid">
      <!-- Alumni cards will be dynamically inserted here -->
    </div>
    
    <!-- No Results -->
    <div id="noResults" class="no-results" style="display:none;">
      <i class="bi bi-people"></i>
      <h4><?php echo __('alumni_no_results'); ?></h4>
      <p>Try adjusting your search or filter criteria</p>
    </div>
    
    <!-- Empty State (No alumni registered yet) -->
    <div id="emptyState" class="empty-state">
      <i class="bi bi-person-plus"></i>
      <h4>No Alumni Registered Yet</h4>
      <p>Be the first to join our alumni community! Sign up today and connect with fellow graduates.</p>
      <a href="signup.php?lang=<?php echo $current_language; ?>" class="btn-signup">
        <i class="bi bi-person-plus me-2"></i> <?php echo __('alumni_join'); ?>
      </a>
    </div>
  </div>
</section>

<!-- ========== ALUMNI DETAIL MODAL ========== -->
<div class="modal fade alumni-detail" id="alumniModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <div class="modal-avatar" id="modalAvatar" onclick="openFullProfileImage()" title="View full picture">
          <i class="bi bi-person-fill"></i>
        </div>
        <h3 class="modal-name" id="modalName">Name</h3>
        <span class="modal-role" id="modalRole">Role</span>
        <div class="mt-4 text-start">
          <div class="detail-info">
            <i class="bi bi-calendar3"></i>
            <strong>Graduation Year</strong>
            <span class="value" id="modalYear">—</span>
          </div>
          <div class="detail-info">
            <i class="bi bi-envelope"></i>
            <strong>Email Address</strong>
            <span class="value" id="modalEmail">—</span>
          </div>
          <div class="detail-info">
            <i class="bi bi-telephone"></i>
            <strong>Phone Number</strong>
            <span class="value" id="modalPhone">—</span>
          </div>
          <div class="detail-info">
            <i class="bi bi-geo-alt"></i>
            <strong>Address</strong>
            <span class="value" id="modalAddress">—</span>
          </div>
          <div class="detail-info">
            <i class="bi bi-person-badge"></i>
            <strong>Username</strong>
            <span class="value" id="modalUsername">—</span>
          </div>
          <div class="detail-info">
            <i class="bi bi-check-circle"></i>
            <strong>Status</strong>
            <span class="value" id="modalStatus">—</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="fullImageModal" tabindex="-1" aria-label="Full profile picture">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0 text-center">
      <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal" aria-label="Close"></button>
      <img id="fullProfileImage" class="full-profile-image mx-auto" alt="Full profile picture">
    </div>
  </div>
</div>

<!-- ========== FOOTER ========== -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <h5 class="fw-bold text-white"><i class="bi bi-building me-2" style="color:#f5b042;"></i>Sciencesem Old boys</h5>
        <p class="opacity-75">Rebuilding for the next generation. Established 1958.</p>
        <p class="opacity-75 small"><i class="bi bi-geo-alt me-1"></i> Sciencesem Old boys<br>P.O.BOX, 127 Anara Isiala Mbano L.G.A Imo state Nigeria.</p>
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

<script>
// ============================================================
// ALUMNI DATA - Loaded from registered accounts
// ============================================================
let alumniData = <?php echo json_encode($registered_alumni, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

// ============================================================
// SHOW TOAST NOTIFICATION
// ============================================================
function showToast(title, message) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = 'toast-notification';
  toast.innerHTML = `
    <div class="d-flex align-items-center">
      <span class="toast-icon"><i class="bi bi-check-circle-fill"></i></span>
      <div>
        <div class="toast-title">${title}</div>
        <p class="toast-message">${message}</p>
      </div>
    </div>
  `;
  container.appendChild(toast);
  
  // Show with animation
  setTimeout(() => {
    toast.classList.add('show');
  }, 100);
  
  // Auto remove after 4 seconds
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => {
      toast.remove();
    }, 500);
  }, 4000);
}

// ============================================================
// ADD NEW ALUMNI (Called when user registers)
// ============================================================
function addAlumni(alumni) {
  // Generate a unique ID
  const newId = alumniData.length > 0 ? Math.max(...alumniData.map(a => a.id)) + 1 : 1;
  
  const newAlumni = {
    id: newId,
    name: alumni.name || 'New Member',
    role: alumni.role || 'Alumni',
    graduationYear: alumni.graduationYear || new Date().getFullYear(),
    email: alumni.email || 'alumni@sciencesemoldboys.org',
    phone: alumni.phone || '+254 700 000 000',
    address: alumni.address || 'Nairobi, Kenya',
    username: alumni.username || 'new_member',
    active: true,
    registrationDate: new Date().toISOString()
  };
  
  alumniData.push(newAlumni);
  
  // Re-render the alumni list
  renderAlumni(alumniData);
  
  // Show toast notification
  showToast('🎉 New Alumni Joined!', `${newAlumni.name} has joined the alumni network.`);
  
  // Return the new alumni data
  return newAlumni;
}

// ============================================================
// RENDER ALUMNI CARDS
// ============================================================
function renderAlumni(data) {
  const grid = document.getElementById('alumniGrid');
  const noResults = document.getElementById('noResults');
  const emptyState = document.getElementById('emptyState');
  
  // Show empty state if no alumni at all
  if (alumniData.length === 0) {
    grid.innerHTML = '';
    noResults.style.display = 'none';
    emptyState.style.display = 'block';
    updateStats([]);
    return;
  }
  
  // Hide empty state
  emptyState.style.display = 'none';
  
  // Show no results if filtered data is empty
  if (data.length === 0) {
    grid.innerHTML = '';
    noResults.style.display = 'block';
    updateStats(alumniData); // Show total stats even when filtered
    return;
  }
  
  noResults.style.display = 'none';
  
  // Render alumni cards
  grid.innerHTML = data.map(alumni => `
    <div class="col-lg-4 col-md-6">
      <div class="alumni-card" onclick="viewAlumni(${alumni.id})">
        <div class="avatar">
          ${alumni.profileImage ? `<img src="${alumni.profileImage}" alt="${alumni.name}" />` : alumni.name.split(' ').map(n => n[0]).join('')}
        </div>
        <h5>${alumni.name}</h5>
        <span class="role-badge">${alumni.role} · ${alumni.graduationYear}</span>
        <div class="info-item">
          <i class="bi bi-envelope"></i> ${alumni.email}
        </div>
        <div class="info-item">
          <i class="bi bi-telephone"></i> ${alumni.phone}
        </div>
        <div class="mt-2">
          <span class="status-badge ${alumni.active ? 'active' : 'inactive'}">
            ${alumni.active ? '● Active' : '● Inactive'}
          </span>
        </div>
        <button class="view-btn" onclick="event.stopPropagation(); viewAlumni(${alumni.id})">
          <i class="bi bi-eye me-1"></i> View Profile
        </button>
      </div>
    </div>
  `).join('');
  
  updateStats(alumniData);
}

// ============================================================
// UPDATE STATISTICS
// ============================================================
function updateStats(data) {
  const totalEl = document.getElementById('totalAlumni');
  const activeEl = document.getElementById('activeAlumni');
  const yearsEl = document.getElementById('graduationYears');
  
  const total = data.length;
  const active = data.filter(a => a.active).length;
  const uniqueYears = [...new Set(data.map(a => a.graduationYear))].length;
  
  animateNumber(totalEl, total);
  animateNumber(activeEl, active);
  animateNumber(yearsEl, uniqueYears);
}

// ============================================================
// ANIMATE NUMBER CHANGE
// ============================================================
function animateNumber(element, newValue) {
  if (parseInt(element.textContent) !== newValue) {
    element.textContent = newValue;
    element.classList.remove('updated');
    // Trigger reflow
    void element.offsetWidth;
    element.classList.add('updated');
  }
}

// ============================================================
// VIEW ALUMNI DETAILS
// ============================================================
function viewAlumni(id) {
  const alumni = alumniData.find(a => a.id === id);
  if (!alumni) return;
  
  const modal = new bootstrap.Modal(document.getElementById('alumniModal'));
  
  document.getElementById('modalName').textContent = alumni.name;
  document.getElementById('modalRole').textContent = `${alumni.role} · ${alumni.graduationYear}`;
  document.getElementById('modalYear').textContent = alumni.graduationYear;
  document.getElementById('modalEmail').textContent = alumni.email;
  document.getElementById('modalPhone').textContent = alumni.phone;
  document.getElementById('modalAddress').textContent = alumni.address || '—';
  document.getElementById('modalUsername').textContent = alumni.username;
  document.getElementById('modalStatus').textContent = alumni.active ? 'Active Member' : 'Inactive';
  document.getElementById('modalStatus').style.color = alumni.active ? '#2e7d32' : '#c62828';
  
  const avatar = document.getElementById('modalAvatar');
  const initials = alumni.name.split(' ').map(n => n[0]).join('');
  avatar.innerHTML = alumni.profileImage
    ? `<img src="${alumni.profileImage}" alt="${alumni.name}" class="modal-profile-image">`
    : `<span style="font-size:3rem; color:#0b2a3e;">${initials}</span>`;
  avatar.dataset.image = alumni.profileImage || '';
  
  modal.show();
}

function openFullProfileImage() {
  const imageUrl = document.getElementById('modalAvatar').dataset.image;
  if (!imageUrl) return;

  document.getElementById('fullProfileImage').src = imageUrl;
  new bootstrap.Modal(document.getElementById('fullImageModal')).show();
}

// ============================================================
// SEARCH AND FILTER
// ============================================================
function filterAlumni() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase();
  const yearFilter = document.getElementById('yearFilter').value;
  
  let filtered = alumniData.filter(alumni => {
    const matchesSearch = alumni.name.toLowerCase().includes(searchTerm) ||
                          alumni.role.toLowerCase().includes(searchTerm) ||
                          alumni.email.toLowerCase().includes(searchTerm) ||
                          alumni.graduationYear.toString().includes(searchTerm);
    
    const matchesYear = yearFilter === '' || alumni.graduationYear.toString() === yearFilter;
    
    return matchesSearch && matchesYear;
  });
  
  renderAlumni(filtered);
}

// ============================================================
// RESET FILTERS
// ============================================================
function resetFilters() {
  document.getElementById('searchInput').value = '';
  document.getElementById('yearFilter').value = '';
  renderAlumni(alumniData);
}

// ============================================================
// EVENT LISTENERS
// ============================================================
document.getElementById('searchInput').addEventListener('input', filterAlumni);
document.getElementById('yearFilter').addEventListener('change', filterAlumni);

// ============================================================
// INITIAL RENDER - Shows empty state with 0 stats
// ============================================================
renderAlumni(alumniData);

// ============================================================
// !!! IMPORTANT: No demo profiles - all removed !!!
// ============================================================
// The page starts with 0 alumni and 0 stats.
// Profiles will only appear when users register using addAlumni()
// ============================================================

// ============================================================
// HOW TO USE IN PRODUCTION:
// When a user completes registration, call:
// addAlumni({
//   name: 'User Full Name',
//   role: 'User Role',
//   graduationYear: 2024,
//   email: 'user@email.com',
//   phone: '+254 700 000 000',
//   address: 'User Address',
//   username: 'username'
// });
// ============================================================
</script>

</body>
</html>

