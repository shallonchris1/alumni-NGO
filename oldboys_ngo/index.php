<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/languages/languages/language.php';
$alumni_count = count(get_users());
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sciencesem Old boys · Rebuild Campaign</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Font (Inter) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    body { background: linear-gradient(180deg, #eaf5ff 0%, #f3f9ff 100%); }

    /* --- Hero with image background --- */
    .hero-section {
      position: relative;
      min-height: 85vh;
      display: flex;
      align-items: center;
      color: white;
      overflow: hidden;
      background: #0b2a3e;
    }
    .hero-section .hero-bg {
      position: absolute;
      inset: 0;
      background: url('logo/school1.jpeg?v=20261208') center 32%/cover no-repeat;
      opacity: 0.68;
      filter: brightness(1.12);
      z-index: 0;
    }
    .hero-section .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(11,42,62,0.55) 0%, rgba(26,75,109,0.30) 100%);
      z-index: 1;
    }
    .hero-section .container { position: relative; z-index: 2; }

    .btn-primary-custom {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
      font-weight: 700;
      padding: 0.75rem 2rem;
      transition: all 0.2s ease;
      border-radius: 60px;
    }
    .btn-primary-custom:hover {
      background: #ffc107;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(245,176,66,0.35);
      color: #0b2a3e;
    }
    .btn-outline-gold {
      border: 2px solid #f5b042;
      color: #0b2a3e;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.5rem 1.8rem;
      transition: 0.2s;
      background: transparent;
    }
    .btn-outline-gold:hover {
      background: #f5b042;
      color: #0b2a3e;
      border-color: #f5b042;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(245,176,66,0.2);
    }
    .btn-logout {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.2);
      color: #f8f9fa;
      font-weight: 500;
      border-radius: 60px;
      padding: 0.35rem 1.2rem;
      transition: all 0.25s ease;
      backdrop-filter: blur(4px);
      font-size: 0.76rem;
      line-height: 1.2;
    }
    .btn-logout:hover {
      background: rgba(220, 53, 69, 0.25);
      border-color: #dc3545;
      color: #ffc1c1;
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(220,53,69,0.15);
    }
    .btn-logout i { margin-right: 6px; }

    .btn-nav-login {
      background: rgba(255,255,255,0.10);
      border: 1px solid rgba(255,255,255,0.24);
      color: #ffffff;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.35rem 1.1rem;
      transition: all 0.2s ease;
      font-size: 0.76rem;
      line-height: 1.2;
    }
    .btn-nav-login:hover {
      background: rgba(245,176,66,0.16);
      border-color: rgba(245,176,66,0.45);
      color: #f5b042;
      transform: translateY(-1px);
    }
    .btn-nav-create {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
      font-weight: 700;
      border-radius: 60px;
      padding: 0.35rem 1.1rem;
      transition: all 0.2s ease;
      font-size: 0.76rem;
      line-height: 1.2;
    }
    .btn-nav-create:hover {
      background: #ffc107;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(245,176,66,0.24);
      color: #0b2a3e;
    }

    .hero-stat {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 20px;
      padding: 0.8rem 1.8rem;
      text-align: center;
      transition: 0.2s;
    }
    .hero-stat:hover { background: rgba(255,255,255,0.15); }
    .hero-stat .number { font-size: 2rem; font-weight: 800; color: #f5b042; display: block; line-height: 1.2; }
    .hero-stat .label { font-size: 0.85rem; opacity: 0.8; font-weight: 400; }

    .section-title {
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #0b2a3e;
      position: relative;
      display: inline-block;
    }
    .section-title:after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 70px;
      height: 5px;
      background: #f5b042;
      border-radius: 10px;
    }

    .card-premium {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 28px rgba(11,42,62,0.12);
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      background: white;
      height: 100%;
    }
    .card-premium:hover {
      transform: translateY(-12px);
      box-shadow: 0 30px 60px rgba(0,20,40,0.14);
    }
    .card-premium .card-img-top { height: 220px; object-fit: cover; background: #dce3ec; }

    .badge-status {
      font-weight: 600;
      padding: 0.35rem 1.2rem;
      border-radius: 60px;
      font-size: 0.8rem;
      letter-spacing: 0.3px;
    }

    .donation-method {
      background: white;
      border-radius: 20px;
      padding: 1.2rem 1.5rem;
      border: 1px solid #e9edf2;
      transition: 0.2s;
      display: flex;
      align-items: center;
      gap: 1rem;
      cursor: default;
    }
    .donation-method:hover {
      border-color: #f5b042;
      background: #fefcf5;
      box-shadow: 0 4px 16px rgba(245,176,66,0.10);
    }
    .donation-method i { font-size: 2rem; width: 2.8rem; color: #1a4b6d; }
    .copy-account {
      border: 1px solid #dce3ec;
      background: #ffffff;
      color: #1a4b6d;
      border-radius: 8px;
      padding: 0.35rem 0.55rem;
      line-height: 1;
    }
    .copy-account:hover { background: #f5b042; border-color: #f5b042; color: #0b2a3e; }

    /* ============================================
       FOOTER - MATCHING PROJECTS PAGE STYLE
    ============================================ */
    .footer {
      background: #0b2a3e !important;
      color: #b6cdde !important;
      padding: 3rem 0 1.5rem !important;
      border-top: 1px solid rgba(255,255,255,0.06) !important;
      margin-top: 0 !important;
    }
    .footer .footer-heading {
      font-weight: 700 !important;
      color: #ffffff !important;
      margin-bottom: 1.25rem !important;
      font-size: 1.1rem !important;
    }
    .footer .footer-heading i {
      color: #f5b042 !important;
      margin-right: 0.5rem !important;
    }
    .footer ul {
      list-style: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    .footer ul li {
      margin-bottom: 0.5rem !important;
    }
    .footer ul li a {
      color: #f5b042 !important;
      font-weight: 500 !important;
      transition: 0.2s !important;
      text-decoration: none !important;
    }
    .footer ul li a:hover {
      color: #ffc107 !important;
      text-decoration: underline !important;
    }
    .footer .social-links a {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 40px !important;
      height: 40px !important;
      border-radius: 50% !important;
      background: rgba(255,255,255,0.06) !important;
      color: rgba(255,255,255,0.7) !important;
      transition: all 0.3s ease !important;
      font-size: 1.1rem !important;
      text-decoration: none !important;
    }
    .footer .social-links a:hover {
      background: #f5b042 !important;
      color: #0b2a3e !important;
      transform: translateY(-3px) !important;
      box-shadow: 0 8px 20px rgba(245,176,66,0.2) !important;
      text-decoration: none !important;
    }
    .footer .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.06) !important;
      padding-top: 1.5rem !important;
      margin-top: 2rem !important;
      font-size: 0.85rem !important;
      color: rgba(255,255,255,0.5) !important;
      text-align: center !important;
    }
    .footer .footer-bottom a {
      color: rgba(255,255,255,0.6) !important;
      font-weight: 400 !important;
    }
    .footer .footer-bottom a:hover {
      color: #f5b042 !important;
      text-decoration: none !important;
    }
    .footer a {
      color: #f5b042 !important;
      text-decoration: none !important;
      transition: 0.2s !important;
      font-weight: 500 !important;
    }
    .footer a:hover {
      color: #ffc107 !important;
      text-decoration: underline !important;
    }

    /* ============================================
       TOP NAVIGATION
    ============================================ */
    .navbar-custom {
      background: rgba(11,42,62,0.95);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid #f5b042;
      padding: 0.6rem 0;
    }
    .navbar-custom .navbar-brand {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      text-decoration: none;
    }
    .navbar-custom .navbar-brand .logo-wrapper {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 0;
    }
    .navbar-custom .navbar-brand .logo-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      overflow: hidden;
      flex-shrink: 0;
      background: #0b2a3e;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .navbar-custom .navbar-brand .logo-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    .navbar-custom .navbar-brand .logo-text {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }
    .navbar-custom .navbar-brand .logo-text .logo-main {
      font-size: 1.15rem;
      font-weight: 900;
      color: #ffffff;
      letter-spacing: 0.5px;
      margin-top: 0.3rem;
    }
    .navbar-custom .navbar-brand .logo-text .logo-sub {
      font-size: 0.5rem;
      font-weight: 800;
      letter-spacing: 1.5px;
      color: #f5b042;
      text-transform: uppercase;
      margin-top: 0.2rem;
    }
    .navbar-custom .navbar-toggler {
      border: none;
      padding: 0.4rem 0.6rem;
    }
    .navbar-custom .navbar-toggler:focus {
      box-shadow: none;
    }
    .navbar-custom .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.85)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    .navbar-custom .nav-link {
      color: rgba(255,255,255,0.85) !important;
      font-weight: 600;
      font-size: 1rem;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: all 0.2s ease;
    }
    .navbar-custom .nav-link:hover {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.08);
    }
    .navbar-custom .nav-link.active {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.12);
    }
    .btn-nav-create {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
      font-weight: 700;
      border-radius: 60px;
      padding: 0.4rem 1.2rem;
      transition: all 0.2s ease;
      font-size: 0.85rem;
    }
    .btn-nav-create:hover {
      background: #ffc107;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245,176,66,0.3);
      color: #0b2a3e;
    }
    .btn-nav-login {
      background: rgba(255,255,255,0.10);
      border: 1px solid rgba(255,255,255,0.24);
      color: #ffffff;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.35rem 1.1rem;
      transition: all 0.2s ease;
      font-size: 0.76rem;
      line-height: 1.2;
    }
    .btn-nav-login:hover {
      background: rgba(245,176,66,0.16);
      border-color: rgba(245,176,66,0.45);
      color: #f5b042;
      transform: translateY(-1px);
    }

    @media (max-width: 991px) {
      .navbar .container { align-items: center; }
      .navbar-nav { width: 100%; text-align: left; padding-top: 0.5rem; }
      .navbar-custom .navbar-nav {
        align-items: flex-start !important;
        margin-left: 0 !important;
      }
      .navbar-custom .nav-item {
        width: auto;
      }
      .navbar-custom .nav-item .btn,
      .navbar-custom .nav-item .nav-link {
        width: auto;
        display: inline-flex;
        justify-content: flex-start;
        align-items: center;
      }
      .navbar-custom .nav-item .nav-link {
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
      }
    }

    @media (max-width: 768px) {
      .navbar-custom .navbar-brand .logo-wrapper { padding: 4px 10px 4px 8px; }
      .navbar-custom .navbar-brand .logo-icon { width: 32px; height: 32px; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.95rem; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { font-size: 0.4rem; letter-spacing: 1px; }
    }

    @media (max-width: 576px) {
      .navbar .container { flex-wrap: wrap; }
      .navbar-brand { width: auto; justify-content: flex-start; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { display: inline; font-size: 0.4rem; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
      .navbar-custom .navbar-brand .logo-icon { width: 28px; height: 28px; }
      .navbar-custom .navbar-brand .logo-text { line-height: 1; }
      .navbar-custom .navbar-brand .logo-text .logo-main { margin-top: 0.3rem; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { margin-top: 0.2rem; }
      .navbar-custom .navbar-brand .logo-wrapper { padding: 4px 8px; }
      .navbar-custom .nav-link { font-size: 0.85rem; padding: 0.3rem 0.6rem; }
    }

    /* ----- LANGUAGE SELECTOR (directly below navbar) ----- */
    .language-selector-wrapper {
      background: #0b2a3e;
      padding: 8px 0;
      margin-top: 50px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
      position: relative;
      z-index: 10;
    }
    .language-selector-wrapper .container {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
    }
    .language-selector-wrapper .lang-label {
      color: #f5b042;
      font-weight: 700;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      margin-top: 23px;
    }
    .language-selector-wrapper .dropdown-toggle {
      background: rgba(245,176,66,0.12);
      border: 1.5px solid #f5b042;
      color: #ffffff;
      font-weight: 600;
      border-radius: 60px;
      padding: 0.35rem 1.4rem;
      transition: all 0.2s ease;
      font-size: 0.85rem;
      width: 160px;
      text-overflow: ellipsis;
      overflow: hidden;
      white-space: nowrap;
      margin-top: 23px;
    }
    .language-selector-wrapper .dropdown-toggle:hover {
      border-color: #ffc107;
      background: rgba(245,176,66,0.25);
      color: #ffffff;
      transform: translateY(-1px);
    }
    .language-selector-wrapper .dropdown-toggle::after {
      color: #f5b042;
    }
    .language-selector-wrapper .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      border: 1px solid #f5b042;
      padding: 0.4rem 0;
      min-width: 160px;
      background: #0b2a3e;
    }
    .language-selector-wrapper .dropdown-item {
      padding: 0.6rem 1.2rem;
      font-size: 0.85rem;
      transition: all 0.15s ease;
      color: #ffffff;
    }
    .language-selector-wrapper .dropdown-item:hover {
      background: rgba(245,176,66,0.15);
      color: #f5b042;
    }
    .language-selector-wrapper .dropdown-item.active {
      background: rgba(245,176,66,0.2);
      color: #f5b042;
      font-weight: 700;
    }

    /* ----- CONTACT SECTION ----- */
    .contact-card {
      background: white;
      border-radius: 12px;
      padding: 2.5rem 2rem;
      box-shadow: 0 8px 30px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      height: 100%;
      border: 1px solid rgba(0,0,0,0.02);
    }
    .contact-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0,20,40,0.10);
    }
    .contact-card .contact-icon {
      width: 60px;
      height: 60px;
      background: rgba(245,176,66,0.12);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: #f5b042;
      margin-bottom: 1rem;
    }
    .contact-card h5 { font-weight: 700; color: #0b2a3e; }
    .contact-card p { color: #4a5a6a; margin-bottom: 0.25rem; }

    #contact {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      scroll-margin-top: 100px;
      background: linear-gradient(180deg, #f7faff 0%, #edf3f8 100%) !important;
    }

    #contact::before {
      position: absolute;
      top: -18rem;
      left: 50%;
      width: min(52rem, 90vw);
      height: 34rem;
      transform: translateX(-50%);
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0) 72%);
      content: '';
      pointer-events: none;
      z-index: -1;
    }

    #contact .container {
      position: relative;
      z-index: 1;
    }

    #contact .contact-intro {
      margin-bottom: 2.75rem !important;
      text-align: center;
    }

    #contact .contact-emblem {
      display: inline-flex;
      width: 52px;
      height: 52px;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      border: 1px solid rgba(245, 176, 66, 0.25);
      border-radius: 17px;
      background: linear-gradient(145deg, #123b55, #0b2a3e);
      box-shadow: 0 10px 24px rgba(11, 42, 62, 0.16);
      color: #ffd17d;
      font-size: 1.35rem;
    }

    #contact .contact-intro .section-title::after {
      left: 50%;
      transform: translateX(-50%);
    }

    #contact .contact-intro p {
      max-width: 38rem;
      margin: 1.5rem auto 0 !important;
      color: #66798a !important;
      font-size: 1.05rem;
      line-height: 1.7;
    }

    #contact .contact-grid {
      max-width: 1050px;
      margin-right: auto;
      margin-left: auto;
    }

    #contact .contact-card {
      position: relative;
      height: 100%;
      padding: 2rem;
      overflow: hidden;
      border: 1px solid #e3eaf1;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 16px 38px rgba(11, 42, 62, 0.07);
      transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
    }

    #contact .contact-card::before {
      position: absolute;
      inset: 0 0 auto;
      height: 4px;
      background: linear-gradient(90deg, #f5b042, #ffd17d);
      content: '';
    }

    #contact .contact-card:hover {
      transform: translateY(-5px);
      border-color: rgba(245, 176, 66, 0.45);
      box-shadow: 0 22px 48px rgba(11, 42, 62, 0.12);
    }

    #contact .contact-icon {
      width: 54px;
      height: 54px;
      margin-bottom: 1.25rem;
      border-radius: 16px;
      background: #fff5e3;
      color: #9a6410;
      font-size: 1.45rem;
    }

    #contact .contact-card h5 {
      margin-bottom: 1rem;
      color: #0b2a3e;
      font-size: 1.15rem;
      font-weight: 800;
      letter-spacing: -0.02em;
    }

    #contact .contact-card p {
      margin-bottom: 0.45rem;
      color: #5d7081;
      font-size: 0.96rem;
      line-height: 1.6;
    }

    #contact .contact-detail {
      margin-bottom: 1rem !important;
    }

    #contact .contact-detail strong {
      display: block;
      margin-bottom: 0.2rem;
      color: #697d8d;
      font-size: 0.74rem;
      letter-spacing: 0.07em;
      text-transform: uppercase;
    }

    #contact .contact-email {
      color: #174e70;
      font-weight: 650;
      text-decoration: none;
      overflow-wrap: anywhere;
    }

    #contact .contact-email:hover {
      color: #9a6410;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    #contact .contact-response {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      margin-top: 0.25rem !important;
      padding: 0.45rem 0.7rem;
      border-radius: 999px;
      background: #f1f5f8;
      color: #617586 !important;
    }

    /* ----- SIGNUP PROMO CARD ----- */
    .signup-promo {
      background: linear-gradient(135deg, #0b2a3e, #1a4b6d);
      border-radius: 12px;
      padding: 2rem;
      color: white;
      text-align: center;
      border: none;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      min-height: 240px;
    }
    .signup-promo .btn-primary-custom {
      background: #f5b042;
      color: #0b2a3e;
    }
    .signup-promo .btn-primary-custom:hover {
      background: #ffc107;
    }

    @media (max-width: 991px) {
      .navbar .container {
        align-items: center;
      }
      .navbar-nav {
        width: 100%;
        text-align: left;
        padding-top: 0.5rem;
      }
      .navbar-custom .navbar-nav {
        align-items: flex-start !important;
        margin-left: 0 !important;
      }
      .navbar-custom .nav-item {
        width: auto;
      }
      .navbar-custom .nav-item .btn,
      .navbar-custom .nav-item .nav-link {
        width: auto;
        display: inline-flex;
        justify-content: flex-start;
        align-items: center;
      }
      .navbar-custom .nav-item .nav-link {
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
      }
    }

    @media (max-width: 768px) {
      body { padding-top: 30px; }
      .hero-section { min-height: 70vh; padding-top: 2rem; }
      .hero-section .display-2 {
        font-size: clamp(2.4rem, 10vw, 4rem);
        line-height: 1.08;
      }
      .hero-section .lead {
        max-width: 100%;
        font-size: 1rem;
      }
      .hero-stat {
        flex: 1 1 30%;
        min-width: 120px;
      }
      .hero-stat .number { font-size: 1.6rem; }
      .navbar-custom .navbar-brand .logo-icon { width: 32px; height: 32px; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.95rem; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { font-size: 0.4rem; }
      .contact-card { padding: 1.5rem; }
      .signup-promo {
        padding: 1.5rem !important;
        min-height: 200px;
      }
      .card-premium {
        padding: 1.25rem !important;
      }
      .language-selector-wrapper .container {
        justify-content: center;
        flex-wrap: wrap;
      }
      .language-selector-wrapper {
        margin-top: 0;
        padding: 8px 0;
      }
      .language-selector-wrapper .lang-label {
        font-size: 0.75rem;
      }
      .language-selector-wrapper .dropdown-toggle {
        font-size: 0.75rem;
        padding: 0.25rem 1rem;
        width: 140px;      }
      .language-selector-wrapper .dropdown-item:first-child {
        margin-top: 3px;      }
    }
    @media (max-width: 576px) {
      body { padding-top: 30px; }
      .navbar .container {
        flex-wrap: wrap;
      }
      .navbar-brand {
        width: auto;
        justify-content: flex-start;
      }
      .navbar-custom .navbar-brand .logo-text .logo-sub { display: inline; font-size: 0.4rem; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
      .navbar-custom .navbar-brand .logo-icon { width: 28px; height: 28px; }
      .navbar-custom .nav-link { font-size: 0.85rem; padding: 0.3rem 0.6rem; }
      .hero-section {
        padding-top: 4.5rem;
        min-height: 68vh;
      }
      .hero-section .d-flex.flex-wrap.gap-3 {
        flex-direction: column;
      }
      .hero-section .btn {
        width: 100%;
        justify-content: center;
      }
      .hero-stat {
        flex: 1 1 100%;
      }
      .hero-stat .label {
        font-size: 0.75rem;
      }
      .section-title {
        font-size: 2rem !important;
      }
      .donation-method {
        align-items: flex-start;
        gap: 0.8rem;
      }
      .donation-method > span.ms-auto {
        display: none;
      }
      .language-selector-wrapper {
        margin-top: 0;
        padding: 8px 0;
      }
      .language-selector-wrapper .lang-label {
        font-size: 0.7rem;
        margin-top: 34px;
      }
      .language-selector-wrapper .dropdown-toggle {
        font-size: 0.7rem;
        padding: 0.2rem 0.8rem;
        width: 130px;
        margin-top: 34px;
      }
      .language-selector-wrapper .dropdown-item:first-child {
        margin-top: 4px;      }
    }
    @media (max-width: 420px) {
      .navbar-brand .logo-main {
        font-size: 0.85rem !important;
      }
      .hero-section .display-2 {
        font-size: 2.15rem;
      }
      .hero-section .badge {
        display: inline-flex;
        width: 100%;
        justify-content: center;
      }
      .card-premium h5,
      .contact-card h5,
      .signup-promo h5 {
        font-size: 1.05rem;
      }
      .donation-method {
        padding: 0.9rem 0.85rem;
        font-size: 0.9rem;
      }
      .donation-method i {
        font-size: 1.5rem;
      }
      .btn-primary-custom,
      .btn-outline-light,
      .btn-outline-gold {
        width: 100%;
      }
    }

    .navbar-custom {
      padding: 0.7rem 0;
      background: rgba(8, 34, 52, 0.96);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 8px 28px rgba(3, 18, 30, 0.22);
    }

    .navbar-custom .navbar-brand .logo-icon {
      width: 46px;
      height: 46px;
      border: 1px solid rgba(245, 176, 66, 0.35);
      border-radius: 14px;
      background: #102f43;
    }

    .navbar-custom .navbar-brand .logo-text .logo-main {
      font-size: 1.05rem;
      letter-spacing: 0;
    }

    .navbar-custom .navbar-brand .logo-text .logo-sub {
      margin-top: 0.35rem;
      font-size: 0.55rem;
      letter-spacing: 1.35px;
    }

    .navbar-custom .nav-link {
      font-size: 0.9rem;
      padding: 0.55rem 0.85rem;
    }

    .language-nav-link {
      display: inline-flex !important;
      align-items: center;
      gap: 0.4rem;
      border: 1px solid rgba(255, 255, 255, 0.18) !important;
      border-radius: 999px !important;
      padding: 0.48rem 0.8rem !important;
      color: rgba(255, 255, 255, 0.9) !important;
      font-size: 0.82rem !important;
      white-space: nowrap;
      background: transparent !important;
    }

    .navbar-custom .language-nav-link:hover,
    .navbar-custom .language-nav-link:focus {
      border-color: rgba(245, 176, 66, 0.65) !important;
      color: #f5b042 !important;
      background: rgba(245, 176, 66, 0.08) !important;
    }

    .language-nav-item .dropdown-menu {
      min-width: 10rem;
      padding: 0.4rem;
      border: 1px solid #e8edf2;
      border-radius: 14px;
      box-shadow: 0 16px 38px rgba(3, 18, 30, 0.2);
    }

    .language-nav-item .dropdown-item {
      border-radius: 9px;
      padding: 0.55rem 0.75rem;
      font-size: 0.88rem;
    }

    .language-nav-item .dropdown-item.active {
      background: #0b2a3e;
      color: #fff;
    }

    .hero-section {
      min-height: 100vh;
      padding: 8.5rem 0 5rem;
      background: #09263a;
    }

    .hero-section .hero-bg {
      opacity: 1;
      background-position: center top;
      filter: brightness(0.68) saturate(0.9);
      transform: scale(1.02);
    }

    .hero-section .hero-overlay {
      background:
        linear-gradient(90deg, rgba(5, 25, 39, 0.86) 0%, rgba(5, 25, 39, 0.66) 50%, rgba(5, 25, 39, 0.32) 100%),
        linear-gradient(0deg, rgba(5, 25, 39, 0.42), transparent 60%);
    }

    .hero-section .container {
      width: 100%;
    }

    .hero-section .row {
      align-items: center;
    }

    .hero-section .display-2 {
      max-width: 720px;
      margin-top: 1.15rem !important;
      font-size: clamp(3.2rem, 5.3vw, 5.25rem);
      line-height: 1.02;
      letter-spacing: -0.055em !important;
      text-wrap: balance;
    }

    .hero-section .display-2 span {
      color: #ffc15a !important;
    }

    .hero-section .lead {
      max-width: 34rem !important;
      color: rgba(255, 255, 255, 0.82);
      font-size: clamp(1rem, 1.3vw, 1.15rem);
      line-height: 1.75;
    }

    .hero-section .lead strong {
      color: #fff;
      font-weight: 800;
    }

    .hero-section .btn {
      min-height: 50px;
      padding: 0.8rem 1.35rem;
      font-size: 0.96rem;
    }

    .hero-section .btn-outline-light {
      border-color: rgba(255, 255, 255, 0.68) !important;
      color: #fff;
      transition: background-color 180ms ease, border-color 180ms ease, transform 180ms ease;
    }

    .hero-section .btn-outline-light:hover {
      border-color: #fff !important;
      background: rgba(255, 255, 255, 0.12);
      transform: translateY(-2px);
    }

    .hero-section .hero-stat {
      min-width: 112px;
      padding: 0.85rem 1rem;
      border-color: rgba(255, 255, 255, 0.16);
      border-radius: 16px;
      background: rgba(5, 25, 39, 0.48);
    }

    .hero-section .hero-stat .number {
      font-size: 1.8rem;
    }

    .hero-section .hero-stat .label {
      color: rgba(255, 255, 255, 0.76);
    }

    .hero-stats {
      display: grid !important;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      width: max-content;
      max-width: 100%;
    }

    .hero-section .col-lg-6:last-child {
      display: flex;
      justify-content: flex-end;
    }

    .hero-section .col-lg-6:last-child > .card {
      width: 100%;
      max-width: 470px;
      margin: 0 0 0 auto;
      padding: clamp(1.5rem, 3vw, 2.5rem);
      border: 1px solid rgba(255, 255, 255, 0.2) !important;
      border-radius: 24px !important;
      background: rgba(7, 31, 47, 0.62) !important;
      box-shadow: 0 28px 80px rgba(0, 0, 0, 0.24);
      backdrop-filter: blur(16px);
    }

    .hero-section .card-body {
      padding: 0 !important;
      border: 0 !important;
      border-radius: 0 !important;
      background: transparent !important;
      text-align: left !important;
    }

    .hero-section .card-body > i {
      display: inline-flex;
      width: 62px;
      height: 62px;
      align-items: center;
      justify-content: center;
      border: 1px solid rgba(245, 176, 66, 0.32);
      border-radius: 18px;
      background: rgba(245, 176, 66, 0.14);
      font-size: 1.8rem !important;
    }

    .hero-section .card-body h4 {
      margin-top: 1.25rem !important;
      font-size: clamp(1.3rem, 2vw, 1.65rem);
      line-height: 1.3;
    }

    .hero-section .card-body p {
      margin: 0;
      color: rgba(255, 255, 255, 0.76) !important;
      font-size: 0.98rem;
      line-height: 1.75;
    }

    #donate,
    #contact {
      padding-top: 5.5rem !important;
      padding-bottom: 5.5rem !important;
    }

    #donate {
      background: #f3f6fa !important;
    }

    #contact {
      background: linear-gradient(180deg, #f8fbff 0%, #edf4fa 100%) !important;
    }

    .section-title {
      font-size: clamp(1.9rem, 3vw, 2.5rem);
      letter-spacing: -0.04em;
    }

    .card-premium {
      border: 1px solid #e8edf2;
      border-radius: 20px;
      box-shadow: 0 14px 40px rgba(11, 42, 62, 0.08);
    }

    .card-premium:hover {
      transform: translateY(-5px);
      box-shadow: 0 22px 48px rgba(11, 42, 62, 0.12);
    }

    .donation-method {
      margin-top: 0.75rem;
      border-color: #e6ebf0;
      border-radius: 14px;
      padding: 1rem 1.1rem;
    }

    .contact-card {
      border: 1px solid #e8edf2;
      border-radius: 20px;
      box-shadow: 0 12px 34px rgba(11, 42, 62, 0.07);
    }

    .signup-promo {
      border: 1px solid rgba(245, 176, 66, 0.25);
      border-radius: 22px;
      box-shadow: 0 20px 50px rgba(11, 42, 62, 0.15);
    }

    @media (max-width: 991px) {
      .navbar-custom .navbar-collapse {
        margin-top: 0.75rem;
        padding: 0.75rem 0 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
      }

      .navbar-custom .navbar-nav {
        align-items: stretch !important;
        gap: 0.25rem !important;
      }

      .navbar-custom .nav-item,
      .navbar-custom .nav-item .nav-link {
        width: 100%;
      }

      .navbar-custom .nav-item .btn {
        display: flex;
        justify-content: center;
        width: 100%;
        margin-top: 0.3rem;
        padding: 0.65rem 1rem;
      }

      .language-nav-link {
        width: fit-content !important;
      }

      .hero-section {
        padding-top: 8rem;
      }

      .hero-section .col-lg-6:last-child {
        justify-content: flex-start;
      }

      .hero-section .col-lg-6:last-child > .card {
        margin: 2rem 0 0;
      }
    }

    @media (max-width: 768px) {
      body {
        padding-top: 0 !important;
      }
    }

    @media (max-width: 575px) {
      body {
        padding-top: 0 !important;
      }

      .navbar-custom .navbar-brand .logo-icon {
        width: 36px;
        height: 36px;
      }

      .navbar-custom .navbar-brand .logo-text .logo-main {
        font-size: 0.92rem;
      }

      .navbar-custom .navbar-brand .logo-text .logo-sub {
        font-size: 0.43rem;
      }

      .hero-section {
        min-height: 0;
        padding: 7.5rem 0 3.5rem;
      }

      .hero-section .display-2 {
        font-size: clamp(2.6rem, 11vw, 3.5rem);
        line-height: 1.04;
      }

      .hero-section .d-flex.flex-wrap.gap-3:not(.hero-stats) {
        align-items: stretch;
        flex-direction: column;
      }

      .hero-section .hero-stat {
        min-width: 0;
        padding: 0.75rem 0.35rem;
      }

      .hero-section .hero-stat .number {
        font-size: 1.45rem;
      }

      .hero-section .hero-stat .label {
        font-size: 0.72rem;
      }

      .hero-section .col-lg-6:last-child > .card {
        padding: 1.4rem;
        border-radius: 19px !important;
      }

      #donate,
      #contact {
        padding-top: 4rem !important;
        padding-bottom: 4rem !important;
      }
    }

  </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#home">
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
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active" href="#home"><?php echo __('nav_home'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_projects'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="alumni_profiles.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_alumni'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#donate"><?php echo __('nav_donate'); ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#contact"><?php echo __('nav_contact'); ?></a></li>
        <li class="nav-item dropdown language-nav-item">
          <button class="nav-link dropdown-toggle language-nav-link" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Select language">
            <i class="bi bi-globe2"></i><?php echo $available_languages[$current_language]['name']; ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach ($available_languages as $code => $lang): ?>
              <li><a class="dropdown-item <?php echo ($code === $current_language) ? 'active' : ''; ?>" href="?lang=<?php echo $code; ?>"><?php echo $lang['name']; ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li class="nav-item">
          <a class="btn btn-nav-create" href="signup.php?lang=<?php echo $current_language; ?>">
            <i class="bi bi-person-plus me-1"></i> <?php echo __('nav_signup'); ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-nav-login" href="login.php?lang=<?php echo $current_language; ?>">
            <i class="bi bi-box-arrow-in-right me-1"></i> <?php echo __('nav_login'); ?>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ========== HERO ========== -->
<section id="home" class="hero-section">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="mb-3" style="display: inline-block; background: rgba(245,176,66,0.2); border: 1px solid rgba(245,176,66,0.3); backdrop-filter: blur(4px); padding: 0.4rem 1.2rem; border-radius: 60px; font-size: 0.85rem; font-weight: 600; color: #f5b042;">
          <i class="bi bi-megaphone-fill me-1"></i> <?php echo __('hero_badge'); ?>
        </div>
        <h1 class="display-2 fw-bold mb-3" style="letter-spacing: -0.03em; margin-top: 2.5rem;">
          <?php echo __('hero_title'); ?>
        </h1>
        <p class="lead mb-4 opacity-75" style="max-width: 90%;">
          <?php echo __('hero_description'); ?>
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="#donate" class="btn btn-primary-custom"><i class="bi bi-heart-fill me-2"></i><?php echo __('hero_donate_btn'); ?></a>
          <a href="projects.php" class="btn btn-outline-light rounded-pill px-4 py-2" style="border: 2px solid rgba(255,255,255,0.5); font-weight: 600;"><?php echo __('hero_vision_btn'); ?> <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
        <div class="mt-5 d-flex gap-3 flex-wrap hero-stats">
          <div class="hero-stat"><span class="number">0%</span><span class="label"><?php echo __('hero_funded'); ?></span></div>
          <div class="hero-stat"><span class="number"><?php echo $alumni_count; ?></span><span class="label"><?php echo __('hero_alumni'); ?></span></div>
          <div class="hero-stat"><span class="number">0</span><span class="label"><?php echo __('hero_classrooms'); ?></span></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: transparent; backdrop-filter: blur(2px);">
          <div class="card-body p-4 text-center" style="background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); border-radius: 32px;">
            <i class="bi bi-people-fill display-1" style="color: #f5b042;"></i>
            <h4 class="mt-2 fw-bold text-white"><?php echo __('hero_card_title'); ?></h4>
            <p class="text-white-50"><?php echo __('hero_card_text'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== DONATE ========== -->
<section id="donate" class="py-5" style="background: #eef3f8;">
  <div class="container">
    <div class="row mb-5">
      <div class="col-12">
        <h2 class="section-title fs-1"><?php echo __('donate_title'); ?></h2>
        <p class="text-secondary mt-4"><?php echo __('donate_subtitle'); ?></p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card-premium p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-wallet2 me-2" style="color:#f5b042;"></i><?php echo __('donate_payment_title'); ?></h5>
          <div class="donation-method"><i class="bi bi-paypal"></i><div><strong><?php echo __('donate_paypal'); ?></strong><br /><small class="text-secondary"><span id="paypalEmail">alumni@sciencesemoldboys.org</span></small></div><button type="button" class="copy-account ms-auto" data-copy-target="paypalEmail" title="Copy PayPal email" aria-label="Copy PayPal email"><i class="bi bi-copy"></i></button></div>
          <div class="donation-method"><i class="bi bi-building-bank"></i><div><strong><?php echo __('donate_bank'); ?></strong><br /><small class="text-secondary">Ecobank — <span id="accountNumber">4120063728</span><br /><?php echo __('donate_bank_name'); ?></small></div><button type="button" class="copy-account ms-auto" data-copy-target="accountNumber" title="Copy account number" aria-label="Copy Ecobank account number"><i class="bi bi-copy"></i></button></div>
          <div class="mt-4 text-center">
            <a href="#" class="btn btn-primary-custom rounded-pill px-5 py-3"><i class="bi bi-send-fill me-2"></i><?php echo __('donate_btn'); ?></a>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-premium p-4 text-center" style="background: #0b2a3e; color:white; border: none;">
          <i class="bi bi-gift display-1" style="color:#f5b042;"></i>
          <h4 class="fw-bold mt-2"><?php echo __('donate_card_title'); ?></h4>
          <p class="opacity-75"><?php echo __('donate_card_text'); ?></p>
          <div class="d-flex justify-content-around mt-3">
            <div><span class="fw-bold fs-5">$50</span><br /><small><?php echo __('donate_desk'); ?></small></div>
            <div><span class="fw-bold fs-5">$200</span><br /><small><?php echo __('donate_tech'); ?></small></div>
            <div><span class="fw-bold fs-5">$5k</span><br /><small><?php echo __('donate_classroom'); ?></small></div>
          </div>
          <hr style="border-color:rgba(255,255,255,0.15);" />
          <p><i class="bi bi-check-circle-fill" style="color:#f5b042;"></i> <?php echo __('donate_guarantee'); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== CONTACT SECTION ========== -->
<section id="contact" class="py-5" style="background: #f8fafc;">
  <div class="container">
    <div class="row mb-5 contact-intro">
      <div class="col-12">
        <div class="contact-emblem" aria-hidden="true"><i class="bi bi-chat-square-text-fill"></i></div>
        <h2 class="section-title fs-1"><?php echo __('contact_title'); ?></h2>
        <p class="text-secondary mt-4"><?php echo __('contact_subtitle'); ?></p>
      </div>
    </div>
    <div class="row g-4 justify-content-center contact-grid">
      <div class="col-md-6 col-lg-5">
        <div class="contact-card">
          <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <h5><?php echo __('contact_address_title'); ?></h5>
          <p>Sciencesem Old boys</p>
          <p>P.O.BOX, 127 Anara</p>
          <p>Isiala Mbano L.G.A</p>
          <p>Imo state Nigeria</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-5">
        <div class="contact-card">
          <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
          <h5><?php echo __('contact_email_title'); ?></h5>
          <p class="contact-detail">
            <strong><?php echo __('contact_email_general'); ?></strong>
            <a class="contact-email" href="mailto:alumni@sciencesemoldboys.org">alumni@sciencesemoldboys.org</a>
          </p>
          <p class="contact-detail">
            <strong><?php echo __('contact_email_rebuild'); ?></strong>
            <a class="contact-email" href="mailto:alumni@sciencesemoldboys.org">alumni@sciencesemoldboys.org</a>
          </p>
          <p class="contact-response small"><i class="bi bi-clock"></i><?php echo __('contact_response'); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== JOIN COMMUNITY SECTION ========== -->
<section class="py-5" style="background: #eef3f8;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="signup-promo">
          <i class="bi bi-people-fill display-4" style="color: #f5b042;"></i>
          <h5 class="fw-bold mt-2"><?php echo __('join_title'); ?></h5>
          <p class="opacity-75"><?php echo __('join_text'); ?></p>
          <a href="signup.php" class="btn btn-primary-custom rounded-pill px-4"><i class="bi bi-person-plus me-1"></i> <?php echo __('join_btn'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FOOTER - UPDATED TO MATCH PROJECTS PAGE ========== -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <h5 class="footer-heading"><i class="bi bi-building"></i>Sciencesem Old boys</h5>
        <p class="opacity-75" style="font-size:0.95rem;"><?php echo __('footer_tagline'); ?></p>
        <p class="opacity-75 small"><i class="bi bi-geo-alt me-1"></i> Sciencesem Old boys<br>P.O.BOX, 127 Anara Isiala Mbano L.G.A Imo state Nigeria.</p>
      </div>
      <div class="col-md-4">
        <h6 class="footer-heading" style="font-size:1rem;"><?php echo __('footer_quick_links'); ?></h6>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="projects.php">Projects</a></li>
          <li><a href="alumni_profiles.php">Alumni Profiles</a></li>
          <li><a href="#donate">Donate</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="signup.php">Sign up</a></li>
          <li><a href="terms.php">Terms and Conditions</a></li>
          <li><a href="privacy_policy.php">Privacy Policy</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="footer-heading" style="font-size:1rem;"><?php echo __('footer_follow'); ?></h6>
        <div class="social-links d-flex gap-2">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
        <p class="mt-3 opacity-75 small"><?php echo __('footer_copyright'); ?></p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> Sciencesem Old boys association. <?php echo __('All rights reserved.'); ?></span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('[data-copy-target]').forEach((button) => {
    button.addEventListener('click', async function () {
      const copyValue = document.getElementById(this.dataset.copyTarget).textContent;
      const originalTitle = this.title;

      try {
        await navigator.clipboard.writeText(copyValue);
      } catch (error) {
        const textArea = document.createElement('textarea');
        textArea.value = copyValue;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        textArea.remove();
      }

      this.innerHTML = '<i class="bi bi-check2"></i>';
      this.title = 'Copied';
      setTimeout(() => {
        this.innerHTML = '<i class="bi bi-copy"></i>';
        this.title = originalTitle;
      }, 1800);
    });
  });
</script>
</body>
</html>