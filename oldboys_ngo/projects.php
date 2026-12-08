<?php
// projects.php - Our Building Journey Page
// This page showcases the school's building transformation
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/languages/languages/language.php';

$alumni_count = count(get_users());
$project_content = is_file(__DIR__ . '/site_content.json') ? json_decode(file_get_contents(__DIR__ . '/site_content.json'), true) : [];
$project_cards = is_array($project_content['projects']['cards'] ?? null) ? $project_content['projects']['cards'] : [];
$project_card_defaults = [
    'old_science_lab' => ['title' => __('projects_old_science_lab'), 'subtitle' => __('projects_built_1965'), 'description' => __('projects_built_1965'), 'features' => [__('projects_cracked_walls'), __('projects_no_ventilation'), __('projects_unsafe_wiring')], 'status' => __('projects_urgent_replacement'), 'status_type' => 'danger'],
    'new_science_lab' => ['title' => __('projects_new_science_lab'), 'subtitle' => __('projects_modern_labs'), 'description' => __('projects_modern_labs'), 'features' => [__('projects_four_labs'), __('projects_fume_hoods'), __('projects_smart_boards')], 'status' => '', 'status_type' => 'success'],
    'old_dining_hall' => ['title' => __('projects_old_dining_hall'), 'subtitle' => __('projects_built_1970'), 'description' => __('projects_built_1970'), 'features' => [__('projects_insufficient_seating'), __('projects_poor_kitchen'), __('projects_dilapidated_roof')], 'status' => __('projects_critical_needed'), 'status_type' => 'danger'],
    'new_dining_hall' => ['title' => __('projects_new_dining_hall'), 'subtitle' => __('projects_seating_capacity'), 'description' => __('projects_seating_capacity') . ' · ' . __('projects_professional_kitchen'), 'features' => [__('projects_seating_capacity'), __('projects_professional_kitchen'), __('projects_natural_lighting')], 'status' => '', 'status_type' => 'success'],
    'old_library' => ['title' => __('projects_old_library'), 'subtitle' => __('projects_built_1968'), 'description' => __('projects_built_1968'), 'features' => [__('projects_limited_books'), __('projects_no_digital'), __('projects_poor_lighting')], 'status' => __('projects_needs_renovation'), 'status_type' => 'danger'],
    'new_library' => ['title' => __('projects_new_library'), 'subtitle' => __('projects_digital_library'), 'description' => __('projects_digital_library'), 'features' => [__('projects_book_collection'), __('projects_learning_center'), __('projects_reading_areas')], 'status' => '', 'status_type' => 'success'],
    'old_sports_field' => ['title' => __('projects_old_sports_field'), 'subtitle' => __('projects_built_1975'), 'description' => __('projects_built_1975'), 'features' => [__('projects_uneven_field'), __('projects_no_changing_rooms'), __('projects_limited_equipment')], 'status' => __('projects_needs_upgrade'), 'status_type' => 'danger'],
    'new_sports_complex' => ['title' => __('projects_new_sports_complex'), 'subtitle' => __('projects_multi_purpose'), 'description' => __('projects_multi_purpose'), 'features' => [__('projects_football_pitch'), __('projects_courts'), __('projects_rooms_equipment')], 'status' => '', 'status_type' => 'success'],
];
foreach ($project_card_defaults as $card_key => $card_defaults) {
    $project_cards[$card_key] = array_replace_recursive($card_defaults, $project_cards[$card_key] ?? []);
}
$project_timeline = is_array($project_content['projects']['timeline'] ?? null) ? $project_content['projects']['timeline'] : [];
$project_timeline_defaults = [
    ['title' => __('projects_phase1'), 'description' => __('projects_phase1_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
    ['title' => __('projects_phase2'), 'description' => __('projects_phase2_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
    ['title' => __('projects_phase3'), 'description' => __('projects_phase3_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
    ['title' => __('projects_phase4'), 'description' => __('projects_phase4_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
    ['title' => __('projects_phase5'), 'description' => __('projects_phase5_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
    ['title' => __('projects_phase6'), 'description' => __('projects_phase6_desc'), 'status' => __('projects_not_started'), 'status_type' => 'not-started', 'image' => ''],
];
for ($index = 0; $index < 6; $index++) {
    $project_timeline[$index] = array_merge($project_timeline_defaults[$index], $project_timeline[$index] ?? []);
}
$gallery_keys = ['old_science_lab', 'old_dining_hall', 'old_library', 'old_sports_field', 'old_classroom_block', 'old_admin_block', 'old_assembly_hall', 'old_computer_lab'];
$gallery_defaults = [
    'old_science_lab' => ['title' => __('projects_old_science_lab'), 'caption' => __('projects_built_1965') . ' · ' . __('projects_needs_replacement'), 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_dining_hall' => ['title' => __('projects_old_dining_hall'), 'caption' => __('projects_built_1970'), 'image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_library' => ['title' => __('projects_old_library'), 'caption' => __('projects_built_1968'), 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_sports_field' => ['title' => __('projects_old_sports_field'), 'caption' => __('projects_built_1975'), 'image' => 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_classroom_block' => ['title' => __('projects_old_classroom_block'), 'caption' => 'Built 1960 · ' . __('projects_deteriorating'), 'image' => 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_admin_block' => ['title' => __('projects_old_admin_block'), 'caption' => 'Built 1963 · ' . __('projects_needs_renovation_short'), 'image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_assembly_hall' => ['title' => __('projects_old_assembly_hall'), 'caption' => __('projects_built_1965') . ' · ' . __('projects_insufficient_seating'), 'image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_computer_lab' => ['title' => __('projects_old_computer_lab'), 'caption' => 'Built 1985 · ' . __('projects_outdated_equipment'), 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
];
$project_gallery = is_array($project_content['projects']['gallery'] ?? null) ? $project_content['projects']['gallery'] : [];
foreach ($gallery_keys as $gallery_key) $project_gallery[$gallery_key] = array_merge($gallery_defaults[$gallery_key], $project_gallery[$gallery_key] ?? []);
$project_video_title = trim((string) ($project_content['projects']['video_title'] ?? ''));
$video_directory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'project-progress';

$project_videos = glob($video_directory . DIRECTORY_SEPARATOR . 'progress-*') ?: [];
usort($project_videos, static function ($first, $second) {
    return filemtime($second) <=> filemtime($first);
});
$latest_project_video = $project_videos[0] ?? null;
$latest_project_video_url = $latest_project_video ? 'uploads/project-progress/' . rawurlencode(basename($latest_project_video)) : null;
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
    <link rel="stylesheet" href="site-animations.css?v=2" />
    <script src="site-animations.js?v=3" defer></script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our Projects · Sciencesem Old boys association</title>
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
            box-shadow: 0 6px 18px rgba(245,176,66,0.12);
        }
        .btn-logout {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            font-weight: 500;
            border-radius: 60px;
            padding: 0.4rem 1.2rem;
            transition: all 0.25s ease;
            font-size: 0.85rem;
        }
        .btn-logout:hover {
            background: rgba(220, 53, 69, 0.2);
            border-color: rgba(220, 53, 69, 0.3);
            color: #ffc1c1;
        }

        /* ============================================
           PAGE HEADER
        ============================================ */
        .page-header {
            width: calc(100% - 24px);
            max-width: 1320px;
            padding: 1.5rem 1rem;
            margin-top: 84px;
            margin-bottom: 1.5rem;
            border: 1px solid #dfeaf2;
            border-radius: 22px;
            background: linear-gradient(120deg, #ffffff 0%, #f6faff 62%, #eaf4fb 100%);
            box-shadow: 0 16px 38px rgba(11, 42, 62, 0.07);
            color: #0b2a3e;
            position: relative;
        }
        .page-header .container {
            position: relative;
            z-index: 2;
        }
        .page-header h1 {
            position: relative;
            font-weight: 800;
            letter-spacing: -0.035em;
            font-size: clamp(2rem, 3vw, 2.7rem);
            margin-bottom: 0.55rem;
        }
        .page-header h1::after {
            content: '';
            display: block;
            width: 3rem;
            height: 4px;
            margin-top: 0.65rem;
            border-radius: 999px;
            background: #f5b042;
        }
        .page-header .subtitle {
            font-size: 1rem;
            color: #5d7081;
            max-width: 550px;
            margin-bottom: 0;
            line-height: 1.65;
        }
        .page-header .header-buttons {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 0.65rem;
        }
        .page-header .header-buttons .btn-outline-white {
            border: 1px solid #cbd9e4;
            background: rgba(255, 255, 255, 0.55);
            color: #174e70;
            box-shadow: 0 6px 18px rgba(11, 42, 62, 0.06);
        }
        .page-header .header-buttons .btn-outline-white:hover {
            border-color: #0b2a3e;
            background: #0b2a3e;
            color: #fff;
        }
        .page-header .header-buttons .btn {
            font-size: 0.85rem;
            padding: 0.5rem 1.5rem;
        }

        @media (min-width: 993px) {
            .page-header .header-copy { margin-top: 0; }
        }

        /* ============================================
           BUTTONS
        ============================================ */
        .btn-primary-custom {
            background: #f5b042;
            border: none;
            color: #0b2a3e;
            font-weight: 700;
            padding: 0.5rem 1.6rem;
            transition: all 0.3s ease;
            border-radius: 60px;
            font-size: 0.85rem;
        }
        .btn-primary-custom:hover {
            background: #ffc107;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245,176,66,0.35);
            color: #0b2a3e;
        }
        .btn-outline-white {
            border: 2px solid rgba(255,255,255,0.4);
            color: white;
            font-weight: 600;
            border-radius: 60px;
            padding: 0.5rem 1.6rem;
            transition: all 0.3s ease;
            background: transparent;
            text-decoration: none;
            display: inline-block;
            font-size: 0.85rem;
        }
        .btn-outline-white:hover {
            background: white;
            color: #0b2a3e;
            border-color: white;
            transform: translateY(-2px);
        }

        /* ============================================
           PROJECT CARDS
        ============================================ */
        .project-card {
            border: none;
            border-radius: 6px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%;
        }
        .project-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0,20,40,0.12);
        }
        .project-card .card-image {
            height: 160px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        .project-card .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .project-card:hover .card-image img {
            transform: scale(1.05);
        }
        .project-card .card-image .card-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.25rem 0.9rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            pointer-events: none;
            z-index: 2;
        }
        .project-card .card-image .card-badge.badge-old {
            background: rgba(220, 53, 69, 0.9);
            color: white;
        }
        .project-card .card-image .card-badge.badge-new {
            background: rgba(40, 167, 69, 0.9);
            color: white;
        }
        .project-card .card-image .zoom-icon {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0,0,0,0.6);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: 2;
        }
        .project-card .card-image:hover .zoom-icon {
            opacity: 1;
        }
        .project-card .card-body {
            padding: 1rem 1.2rem 1rem;
        }
        .project-card .card-body .card-title {
            font-weight: 800;
            font-size: 1.1rem;
            color: #0b2a3e;
            margin-bottom: 0.25rem;
        }
        .project-card .card-body .card-text {
            color: #4a5a6a;
            line-height: 1.5;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        .project-card .card-body .feature-list {
            list-style: none;
            padding: 0;
            margin: 0.4rem 0 0;
        }
        .project-card .card-body .feature-list li {
            font-size: 0.82rem;
            color: #4a5a6a;
            padding: 0.15rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .project-card .card-body .progress-custom {
            height: 5px;
            border-radius: 10px;
            background: #e9edf2;
            overflow: hidden;
            margin: 0.4rem 0 0.25rem;
        }
        .project-card .card-body .progress-custom .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1.5s ease;
        }
        .project-card .card-body .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #6c7a8a;
        }
        .project-card .card-body .progress-label .amount {
            font-weight: 700;
            color: #0b2a3e;
        }
        .project-card .card-body .status-text {
            font-size: 0.75rem;
            font-weight: 600;
        }
        .project-card .card-body .status-text.danger { color: #dc3545; }
        .project-card .card-body .status-text.success { color: #28a745; }
        .project-card .card-body .status-text.warning { color: #f5b042; }

        /* ============================================
           LIGHTBOX / MODAL
        ============================================ */
        .lightbox-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.92);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            animation: fadeIn 0.3s ease;
        }
        .lightbox-overlay.active {
            display: flex;
        }
        .lightbox-overlay .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
            animation: scaleIn 0.3s ease;
        }
        .lightbox-overlay .lightbox-content img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }
        .lightbox-overlay .lightbox-close {
            position: fixed;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 2.5rem;
            cursor: pointer;
            transition: transform 0.2s ease;
            background: none;
            border: none;
            z-index: 10000;
        }
        .lightbox-overlay .lightbox-close:hover {
            transform: rotate(90deg);
        }
        .lightbox-overlay .lightbox-caption {
            position: absolute;
            bottom: -40px;
            left: 0;
            right: 0;
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            font-weight: 500;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* ============================================
           SECTION TITLE
        ============================================ */
        .section-title {
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0b2a3e;
            position: relative;
            display: inline-block;
            font-size: 1.6rem !important;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 4px;
            background: #f5b042;
            border-radius: 10px;
        }
        .section-title.text-center:after {
            left: 50%;
            transform: translateX(-50%);
        }

        /* ============================================
           GALLERY
        ============================================ */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }
        .gallery-item {
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.4s ease;
        }
        .gallery-item:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        .gallery-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }
        .gallery-item .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem 0.8rem 0.8rem;
            background: linear-gradient(transparent, rgba(11,42,62,0.85));
            color: white;
        }
        .gallery-item .gallery-overlay h6 {
            font-weight: 700;
            margin: 0;
            font-size: 0.85rem;
        }
        .gallery-item .gallery-overlay small {
            opacity: 0.8;
            font-size: 0.7rem;
        }
        .gallery-item .gallery-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.2rem 0.7rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 0.55rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            z-index: 2;
        }
        .gallery-item .gallery-badge.badge-old {
            background: rgba(220, 53, 69, 0.85);
            color: white;
        }

        /* ============================================
           TIMELINE & VIDEO SECTION
        ============================================ */
        .timeline-video-wrapper {
            background: #eef3f8;
            border-radius: 12px;
            padding: 2rem;
        }
        .timeline-section {
            padding-right: 1.5rem;
        }
        .timeline-item {
            display: flex;
            gap: 1.2rem;
            margin-bottom: 1.2rem;
            position: relative;
        }
        .timeline-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 15px;
            top: 38px;
            bottom: -16px;
            width: 2px;
            background: #d5dce6;
        }
        .timeline-item .timeline-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.9rem;
            font-weight: 700;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .timeline-item .timeline-content {
            padding-top: 0.1rem;
        }
        .timeline-item .timeline-content h5 {
            font-weight: 700;
            color: #0b2a3e;
            margin-bottom: 0.1rem;
            font-size: 0.95rem;
        }
        .timeline-item .timeline-content p {
            font-size: 0.85rem;
            color: #4a5a6a;
            margin-bottom: 0.1rem;
        }
        .timeline-item .timeline-content .status {
            font-size: 0.7rem;
            font-weight: 600;
        }
        .timeline-item .timeline-content .status.done { color: #28a745; }
        .timeline-item .timeline-content .status.pending { color: #f5b042; }
        .timeline-item .timeline-content .status.not-started { color: #6c7a8a; }

        /* Video Section */
        .video-section {
            padding-left: 1.5rem;
            border-left: 2px solid rgba(0,0,0,0.06);
        }
        .video-section .video-wrapper {
            background: transparent;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            aspect-ratio: 16/9;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .video-section .video-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        .video-section .video-wrapper video.active {
            display: block;
        }
        .video-section .video-wrapper .video-placeholder {
            text-align: center;
            color: rgba(255,255,255,0.6);
            padding: 2rem;
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: transparent;
            transition: opacity 0.3s ease;
            z-index: 2;
        }
        .video-section .video-wrapper .video-placeholder.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .video-section .video-wrapper .video-placeholder i {
            font-size: 4rem;
            color: #f5b042;
            display: block;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }
        .video-section .video-wrapper .video-placeholder:hover i {
            transform: scale(1.15);
        }
        .video-section .video-wrapper .video-placeholder h5 {
            color: white;
            font-weight: 700;
        }
        .video-section .video-wrapper .video-placeholder p {
            font-size: 0.85rem;
            opacity: 0.7;
            margin-bottom: 0;
        }
        .video-section .video-wrapper .loading-spinner {
            display: none;
            position: absolute;
            z-index: 3;
            color: white;
        }
        .video-section .video-wrapper .loading-spinner .spinner-border {
            width: 3rem;
            height: 3rem;
            border-width: 3px;
        }

        .video-section .upload-form {
            margin-top: 1rem;
            padding: 1.2rem;
            background: white;
            border-radius: 10px;
            border: 1px solid #e9edf2;
        }
        .video-section .upload-form .btn-upload {
            background: #f5b042;
            border: none;
            color: #0b2a3e;
            font-weight: 700;
            padding: 0.5rem 1.5rem;
            border-radius: 60px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }
        .video-section .upload-form .btn-upload:hover {
            background: #ffc107;
            transform: translateY(-2px);
        }
        .video-section .upload-form .form-control {
            border-radius: 10px;
            border: 1.5px solid #e9edf2;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }
        .video-section .upload-form .form-control:focus {
            border-color: #f5b042;
            box-shadow: 0 0 0 4px rgba(245,176,66,0.08);
        }
        .video-section .alert-upload {
            margin-top: 0.8rem;
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 0.7rem 1rem;
        }
        .video-section .upload-info {
            font-size: 0.75rem;
            color: #6c7a8a;
            margin-top: 0.3rem;
        }
        .video-section .video-info {
            font-size: 0.75rem;
            color: #6c7a8a;
            margin-top: 0.5rem;
            padding: 0.5rem;
            background: rgba(0,0,0,0.04);
            border-radius: 6px;
        }

        /* ============================================
           STATS
        ============================================ */
        .stat-box {
            text-align: center;
            padding: 1.2rem 0.8rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
        }
        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }
        .stat-box .stat-number {
            font-size: 2rem;
            font-weight: 900;
            color: #f5b042;
            display: block;
            line-height: 1.2;
        }
        .stat-box .stat-label {
            color: #4a5a6a;
            font-weight: 500;
            font-size: 0.85rem;
        }

        /* ============================================
           CTA
        ============================================ */
        .cta-section {
            background: linear-gradient(135deg, #0b2a3e, #1a4b6d);
            border-radius: 35px;
            padding: 2.5rem 2rem;
            color: white;
            text-align: center;
        }
        .cta-section h2 {
            font-weight: 800;
            font-size: 1.8rem;
        }
        .cta-section p {
            font-size: 0.95rem;
        }

        .footer {
            background: #0b2a3e;
            color: #b6cdde;
            margin-top: 2.5rem;
            padding: 2.5rem 0 1.5rem;
        }
        .footer a { color: #f5b042; text-decoration: none; transition: 0.2s; }
        .footer a:hover { color: #ffc107; text-decoration: underline; }

        /* ============================================
           RESPONSIVE
        ============================================ */
        @media (max-width: 992px) {
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
            .page-header h1 { font-size: 2rem; }
            .page-header .subtitle { font-size: 0.9rem; }
            .project-card .card-image { height: 140px; }
            .gallery-item img { height: 150px; }
            .timeline-video-wrapper { padding: 1.5rem; }
            .timeline-section { padding-right: 0; }
            .video-section { padding-left: 0; border-left: none; border-top: 2px solid rgba(0,0,0,0.06); padding-top: 1.5rem; margin-top: 1.5rem; }
        }

        @media (max-width: 768px) {
            .page-header {
                width: calc(100% - 20px);
                padding: 1.2rem 0.75rem;
                margin-top: 82px;
                margin-bottom: 1.5rem;
                border-radius: 18px;
            }
            .page-header .header-copy { margin-top: 0; }
            .page-header h1 { font-size: 1.6rem; }
            .page-header .subtitle { font-size: 0.85rem; }
            .page-header .header-buttons { justify-content: flex-start; }
            .page-header .header-buttons .btn { font-size: 0.82rem; padding: 0.5rem 1rem; }
            .project-card .card-image { height: 120px; }
            .project-card .card-body { padding: 0.8rem 1rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; gap: 0.7rem; }
            .gallery-item img { height: 120px; }
            .timeline-video-wrapper { padding: 1rem; border-radius: 6px; }
            .cta-section { padding: 1.8rem 1.2rem; border-radius: 6px; }
            .cta-section h2 { font-size: 1.3rem; }
            .stat-box .stat-number { font-size: 1.5rem; }
            .stat-box { padding: 0.8rem 0.5rem; }
            .navbar-custom .navbar-brand .logo-wrapper { padding: 4px 10px 4px 8px; }
            .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.95rem; }
            .navbar-custom .navbar-brand .logo-text .logo-sub { font-size: 0.4rem; letter-spacing: 1px; }
            .navbar-custom .navbar-brand .logo-icon { width: 32px; height: 32px; }
            .navbar-custom .nav-link { font-size: 0.9rem; padding: 0.4rem 0.8rem; }
            .lightbox-overlay .lightbox-close { top: 10px; right: 15px; font-size: 2rem; }
            .video-section .video-wrapper .video-placeholder i { font-size: 3rem; }
        }

        @media (max-width: 576px) {
            .page-header { margin-top: 78px; padding-top: 1rem; margin-bottom: 1.35rem; }
            .page-header .header-copy { text-align: center; }
            .page-header h1 { font-size: 1.8rem; margin-top: 0; }
            .page-header h1::after { margin-right: auto; margin-left: auto; }
            .page-header .subtitle { margin-right: auto; margin-left: auto; }
            .page-header .header-buttons { justify-content: center; margin-top: 0.9rem; }
            .page-header .header-buttons .btn { font-size: 0.78rem; padding: 0.5rem 0.85rem; }
            .gallery-grid { grid-template-columns: 1fr; }
            .project-card .card-body { padding: 0.6rem 0.8rem; }
            .project-card .card-image { height: 100px; }
            .gallery-item img { height: 100px; }
            .timeline-item { gap: 0.8rem; }
            .navbar-custom .navbar-brand .logo-text .logo-sub { display: inline; font-size: 0.4rem; }
            .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
            .navbar-custom .navbar-brand .logo-icon { width: 28px; height: 28px; }
            .navbar-custom .navbar-brand .logo-wrapper { padding: 4px 8px; }
            .navbar-custom .nav-link { font-size: 0.85rem; padding: 0.3rem 0.6rem; }
            .page-header .header-buttons { text-align: center !important; margin-top: 0.5rem; }
            .section-title { font-size: 1.3rem !important; }
            .btn-primary-custom { font-size: 0.75rem; padding: 0.4rem 1.2rem; }
            .btn-outline-white { font-size: 0.75rem; padding: 0.4rem 1.2rem; }
            .cta-section h2 { font-size: 1.1rem; }
            .video-section .upload-form { padding: 0.8rem; }
            .video-section .upload-form .btn-upload { font-size: 0.75rem; padding: 0.4rem 1rem; }
        }
    </style>
    <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>

<!-- ========== LIGHTBOX OVERLAY ========== -->
<div class="lightbox-overlay" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <div class="lightbox-content">
        <img id="lightboxImage" src="" alt="Project Image" />
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
</div>

<!-- ========== TOP NAVIGATION ========== -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php?lang=<?php echo $current_language; ?>">
            <span class="logo-wrapper">
                <span class="logo-icon">
                    <img src="logo/logoo.png?v=20260826" alt="Sciencesem Old boys logo" style="background-color:#0b2a3e;" />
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
                <li class="nav-item"><a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_home'); ?></a></li>
                <li class="nav-item"><a class="nav-link active" href="projects.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_projects'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>#donate"><?php echo __('nav_donate'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="alumni_profiles.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_alumni'); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?lang=<?php echo $current_language; ?>#contact"><?php echo __('nav_contact'); ?></a></li>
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

<!-- ========== PAGE HEADER ========== -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 header-copy">
                <h1><?php echo __('nav_projects'); ?></h1>
                <p class="subtitle">From crumbling walls to a bright future see our vision and transformation in progress.</p>
            </div>
            <div class="col-lg-5 text-lg-end header-buttons mt-2 mt-lg-0">
                <a href="index.php?lang=<?php echo $current_language; ?>#donate" class="btn btn-primary-custom me-1 me-md-2"><i class="bi bi-heart-fill me-1"></i><?php echo __('nav_donate'); ?></a>
                <a href="#gallery" class="btn btn-outline-white"><i class="bi bi-images me-1"></i><?php echo __('nav_projects'); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ========== STATS ========== -->
<section class="py-2">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <span class="stat-number">0%</span>
                    <span class="stat-label"><?php echo __('projects_total_funded'); ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <span class="stat-number">$350K</span>
                    <span class="stat-label"><?php echo __('projects_target_amount'); ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <span class="stat-number"><?php echo $alumni_count; ?></span>
                    <span class="stat-label"><?php echo __('projects_alumni_members'); ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <span class="stat-number">0</span>
                    <span class="stat-label"><?php echo __('projects_new_projects'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== FEATURED PROJECTS ========== -->
<section class="py-3">
    <div class="container">
        <div class="row mb-3">
            <div class="col-12 text-center">
                <h2 class="section-title text-center"><?php echo __('projects_featured'); ?></h2>
                <p class="text-secondary mt-2" style="font-size:0.95rem;"><?php echo __('projects_compare'); ?></p>
                <p class="text-secondary" style="font-size:0.85rem;"><i class="bi bi-hand-index-thumb me-1"></i> <?php echo __('projects_tap_image'); ?></p>
            </div>
        </div>

        <!-- Row 1: 4 Cards -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['old_science_lab']['full_image'] ?? 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['old_science_lab']['title'] ?? 'Old Science Laboratory') . ' - ' . ($project_cards['old_science_lab']['subtitle'] ?? 'Built 1965'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['old_science_lab']['image'] ?? 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['old_science_lab']['title'] ?? 'Old Laboratory'); ?>" />
                        <span class="card-badge badge-old"><i class="bi bi-building me-1"></i><?php echo __('projects_existing'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-flask text-danger me-1"></i><?php echo htmlspecialchars($project_cards['old_science_lab']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['old_science_lab']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_science_lab']['features'][0]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_science_lab']['features'][1]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_science_lab']['features'][2]); ?></li>
                        </ul>
                        <span class="status-text <?php echo htmlspecialchars($project_cards['old_science_lab']['status_type']); ?>">⚠️ <?php echo htmlspecialchars($project_cards['old_science_lab']['status']); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['new_science_lab']['full_image'] ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['new_science_lab']['title'] ?? 'New Science Laboratory') . ' - ' . ($project_cards['new_science_lab']['subtitle'] ?? 'Modern Design'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['new_science_lab']['image'] ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['new_science_lab']['title'] ?? 'New Laboratory'); ?>" />
                        <span class="card-badge badge-new"><i class="bi bi-rocket me-1"></i><?php echo __('projects_planned'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-flask text-success me-1"></i><?php echo htmlspecialchars($project_cards['new_science_lab']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['new_science_lab']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_science_lab']['features'][0]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_science_lab']['features'][1]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_science_lab']['features'][2]); ?></li>
                        </ul>
                        <div class="progress-custom">
                            <div class="progress-fill gold" style="width: 0%;"></div>
                        </div>
                        <div class="progress-label">
                            <span><?php echo __('projects_0_funded'); ?></span>
                            <span class="amount"><?php echo __('projects_0_raised'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['old_dining_hall']['full_image'] ?? 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['old_dining_hall']['title'] ?? 'Old Dining Hall') . ' - ' . ($project_cards['old_dining_hall']['subtitle'] ?? 'Built 1970'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['old_dining_hall']['image'] ?? 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['old_dining_hall']['title'] ?? 'Old Dining Hall'); ?>" />
                        <span class="card-badge badge-old"><i class="bi bi-building me-1"></i><?php echo __('projects_existing'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-egg-fried text-danger me-1"></i><?php echo htmlspecialchars($project_cards['old_dining_hall']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['old_dining_hall']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_dining_hall']['features'][0]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_dining_hall']['features'][1]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_dining_hall']['features'][2]); ?></li>
                        </ul>
                        <span class="status-text <?php echo htmlspecialchars($project_cards['old_dining_hall']['status_type']); ?>">⚠️ <?php echo htmlspecialchars($project_cards['old_dining_hall']['status']); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['new_dining_hall']['full_image'] ?? 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['new_dining_hall']['title'] ?? 'New Dining Hall') . ' - ' . ($project_cards['new_dining_hall']['subtitle'] ?? '500+ Seating Capacity'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['new_dining_hall']['image'] ?? 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['new_dining_hall']['title'] ?? 'New Dining Hall'); ?>" />
                        <span class="card-badge badge-new"><i class="bi bi-rocket me-1"></i><?php echo __('projects_planned'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-egg-fried text-success me-1"></i><?php echo htmlspecialchars($project_cards['new_dining_hall']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['new_dining_hall']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_dining_hall']['features'][0]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_dining_hall']['features'][1]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_dining_hall']['features'][2]); ?></li>
                        </ul>
                        <div class="progress-custom">
                            <div class="progress-fill gold" style="width: 0%;"></div>
                        </div>
                        <div class="progress-label">
                            <span><?php echo __('projects_0_funded'); ?></span>
                            <span class="amount"><?php echo __('projects_0_raised'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: 4 Cards -->
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['old_library']['full_image'] ?? 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['old_library']['title'] ?? 'Old Library') . ' - ' . ($project_cards['old_library']['subtitle'] ?? 'Built 1968'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['old_library']['image'] ?? 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['old_library']['title'] ?? 'Old Library'); ?>" />
                        <span class="card-badge badge-old"><i class="bi bi-building me-1"></i><?php echo __('projects_existing'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-book text-danger me-1"></i><?php echo htmlspecialchars($project_cards['old_library']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['old_library']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_library']['features'][0]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_library']['features'][1]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_library']['features'][2]); ?></li>
                        </ul>
                        <span class="status-text <?php echo htmlspecialchars($project_cards['old_library']['status_type']); ?>">⚠️ <?php echo htmlspecialchars($project_cards['old_library']['status']); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['new_library']['full_image'] ?? 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['new_library']['title'] ?? 'New Library') . ' - ' . ($project_cards['new_library']['subtitle'] ?? 'Modern Digital Learning Center'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['new_library']['image'] ?? 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['new_library']['title'] ?? 'New Library'); ?>" />
                        <span class="card-badge badge-new"><i class="bi bi-rocket me-1"></i><?php echo __('projects_planned'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-book text-success me-1"></i><?php echo htmlspecialchars($project_cards['new_library']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['new_library']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_library']['features'][0]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_library']['features'][1]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_library']['features'][2]); ?></li>
                        </ul>
                        <div class="progress-custom">
                            <div class="progress-fill gold" style="width: 0%;"></div>
                        </div>
                        <div class="progress-label">
                            <span><?php echo __('projects_0_funded'); ?></span>
                            <span class="amount"><?php echo __('projects_0_raised'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['old_sports_field']['full_image'] ?? 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['old_sports_field']['title'] ?? 'Old Sports Field') . ' - ' . ($project_cards['old_sports_field']['subtitle'] ?? 'Built 1975'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['old_sports_field']['image'] ?? 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['old_sports_field']['title'] ?? 'Old Sports Facilities'); ?>" />
                        <span class="card-badge badge-old"><i class="bi bi-building me-1"></i><?php echo __('projects_existing'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-trophy text-danger me-1"></i><?php echo htmlspecialchars($project_cards['old_sports_field']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['old_sports_field']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_sports_field']['features'][0]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_sports_field']['features'][1]); ?></li>
                            <li><i class="bi bi-x-circle-fill text-danger"></i> <?php echo htmlspecialchars($project_cards['old_sports_field']['features'][2]); ?></li>
                        </ul>
                        <span class="status-text <?php echo htmlspecialchars($project_cards['old_sports_field']['status_type']); ?>">⚠️ <?php echo htmlspecialchars($project_cards['old_sports_field']['status']); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="project-card">
                    <div class="card-image" onclick="openLightbox('<?php echo htmlspecialchars($project_cards['new_sports_complex']['full_image'] ?? 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', ENT_QUOTES); ?>', '<?php echo htmlspecialchars(($project_cards['new_sports_complex']['title'] ?? 'New Sports Complex') . ' - ' . ($project_cards['new_sports_complex']['subtitle'] ?? 'Multi-purpose Facilities'), ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($project_cards['new_sports_complex']['image'] ?? 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'); ?>" alt="<?php echo htmlspecialchars($project_cards['new_sports_complex']['title'] ?? 'New Sports Complex'); ?>" />
                        <span class="card-badge badge-new"><i class="bi bi-rocket me-1"></i><?php echo __('projects_planned'); ?></span>
                        <span class="zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-trophy text-success me-1"></i><?php echo htmlspecialchars($project_cards['new_sports_complex']['title']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars($project_cards['new_sports_complex']['description']); ?></p>
                        <ul class="feature-list">
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_sports_complex']['features'][0]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_sports_complex']['features'][1]); ?></li>
                            <li><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($project_cards['new_sports_complex']['features'][2]); ?></li>
                        </ul>
                        <div class="progress-custom">
                            <div class="progress-fill gold" style="width: 0%;"></div>
                        </div>
                        <div class="progress-label">
                            <span><?php echo __('projects_0_funded'); ?></span>
                            <span class="amount"><?php echo __('projects_0_raised'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== TIMELINE & VIDEO SECTION ========== -->
<section class="py-2">
    <div class="container">
        <div class="timeline-video-wrapper">
            <div class="row">
                <!-- Timeline on the left -->
                <div class="col-lg-6">
                    <div class="timeline-section">
                        <div class="row mb-3">
                            <div class="col-12">
                                <h2 class="section-title"><?php echo __('projects_timeline'); ?></h2>
                                <p class="text-secondary mt-2" style="font-size:0.9rem;"><?php echo __('projects_timeline_desc'); ?></p>
                            </div>
                        </div>

                        <div>
                            <?php $timeline_colors = [['#dc3545', 'white'], ['#0d6efd', 'white'], ['#198754', 'white'], ['#6f42c1', 'white'], ['#fd7e14', 'white'], ['#f5b042', '#0b2a3e']]; ?>
                            <?php foreach ($project_timeline as $index => $timeline_item): ?>
                                <div class="timeline-item">
                                    <div class="timeline-icon" style="background: <?php echo $timeline_colors[$index][0]; ?>; color: <?php echo $timeline_colors[$index][1]; ?>;"><i class="bi bi-clock"></i></div>
                                    <div class="timeline-content">
                                        <?php if ($timeline_item['image'] !== ''): ?><img src="<?php echo htmlspecialchars($timeline_item['image']); ?>" alt="<?php echo htmlspecialchars($timeline_item['title']); ?>" style="width:100%;max-height:140px;object-fit:cover;border-radius:10px;margin-bottom:.6rem;"><?php endif; ?>
                                        <h5><?php echo htmlspecialchars($timeline_item['title']); ?></h5>
                                        <p><?php echo htmlspecialchars($timeline_item['description']); ?></p>
                                        <span class="status <?php echo htmlspecialchars($timeline_item['status_type']); ?>">⏳ <?php echo htmlspecialchars($timeline_item['status']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Video section on the right -->
                <div class="col-lg-6">
                    <div class="video-section">
                        <h5 class="fw-bold mb-3"><i class="bi bi-play-circle-fill me-2" style="color:#f5b042;"></i><?php echo htmlspecialchars($project_video_title !== '' ? $project_video_title : __('projects_progress_video')); ?></h5>
                        
                        <!-- Video Player -->
                        <div class="video-wrapper" id="videoWrapper" onclick="loadVideo()">
                            <div class="loading-spinner" id="loadingSpinner">
                                <div class="spinner-border text-light" role="status">
                                    <span class="visually-hidden"><?php echo __('projects_loading'); ?></span>
                                </div>
                            </div>
                            
                            <div class="video-placeholder<?php echo $latest_project_video_url ? ' hidden' : ''; ?>" id="videoPlaceholder">
                                <?php if ($latest_project_video_url): ?>
                                    <i class="bi bi-play-circle-fill"></i>
                                    <h5><?php echo __('projects_click_play'); ?></h5>
                                    <p><i class="bi bi-info-circle me-1"></i> <?php echo __('projects_video_click_info'); ?></p>
                                <?php else: ?>
                                    <i class="bi bi-film"></i>
                                    <h5><?php echo __('projects_no_video'); ?></h5>
                                    <p><?php echo __('projects_upload_below'); ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($latest_project_video_url): ?>
                                <video id="projectVideo" class="active" controls preload="metadata" data-src="<?php echo htmlspecialchars($latest_project_video_url); ?>">
                                    <source src="<?php echo htmlspecialchars($latest_project_video_url); ?>" type="video/mp4">
                                    <?php echo __('projects_browser_video'); ?>
                                </video>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== GALLERY ========== -->
<section id="gallery" class="py-2">
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <h2 class="section-title"><?php echo __('projects_gallery'); ?></h2>
                    <p class="text-secondary mt-2" style="font-size:0.9rem;"><?php echo __('projects_gallery_desc'); ?></p>
            </div>
        </div>

        <div class="gallery-grid">
            <?php foreach ($gallery_keys as $gallery_key): $gallery_item = $project_gallery[$gallery_key]; ?>
            <div class="gallery-item" onclick="openLightbox('<?php echo htmlspecialchars($gallery_item['full_image'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($gallery_item['title'] . ' - ' . $gallery_item['caption'], ENT_QUOTES); ?>')">
                <img src="<?php echo htmlspecialchars($gallery_item['image']); ?>" alt="<?php echo htmlspecialchars($gallery_item['title']); ?>" />
                <span class="gallery-badge badge-old"><?php echo __('projects_existing'); ?></span>
                <div class="gallery-overlay">
                    <h6><i class="bi bi-images text-danger me-1"></i> <?php echo htmlspecialchars($gallery_item['title']); ?></h6>
                    <small><?php echo htmlspecialchars($gallery_item['caption']); ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="py-2">
    <div class="container">
        <div class="cta-section">
            <h2 class="fw-bold"><?php echo __('projects_help_rebuild'); ?></h2>
            <p class="lead opacity-75 mx-auto" style="max-width: 600px; font-size:0.95rem;"><?php echo __('projects_cta_desc'); ?></p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                <a href="index.php?lang=<?php echo $current_language; ?>#donate" class="btn btn-primary-custom btn-lg px-4"><i class="bi bi-heart-fill me-2"></i><?php echo __('projects_donate_now'); ?></a>
                <a href="signup.php?lang=<?php echo $current_language; ?>" class="btn btn-outline-white btn-lg px-4"><i class="bi bi-person-plus me-2"></i><?php echo __('projects_join_alumni'); ?></a>
            </div>
        </div>
    </div>
</section>

<footer class="footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold text-white"><i class="bi bi-building me-2" style="color:#f5b042;"></i>Sciencesem Old boys association</h5>
                <p class="opacity-75"><?php echo __('footer_tagline'); ?></p>
                <p class="opacity-75 small"><i class="bi bi-geo-alt me-1"></i> Sciencesem Old boys association<br>P.O.BOX, 127 Anara Isiala Mbano L.G.A Imo state Nigeria.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white"><?php echo __('footer_quick_links'); ?></h6>
                <ul class="list-unstyled opacity-75">
                    <li><a href="index.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_home'); ?></a></li>
                    <li><a href="projects.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_projects'); ?></a></li>
                    <li><a href="index.php?lang=<?php echo $current_language; ?>#donate"><?php echo __('nav_donate'); ?></a></li>
                    <li><a href="index.php?lang=<?php echo $current_language; ?>#profile"><?php echo __('nav_alumni'); ?></a></li>
                    <li><a href="index.php?lang=<?php echo $current_language; ?>#contact"><?php echo __('nav_contact'); ?></a></li>
                    <li><a href="signup.php?lang=<?php echo $current_language; ?>"><?php echo __('nav_signup'); ?></a></li>
                    <li><a href="terms.php">Terms and Conditions</a></li>
                    <li><a href="privacy_policy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white"><?php echo __('footer_follow'); ?></h6>
                <div class="d-flex gap-3 fs-4">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
                <p class="mt-3 opacity-75 small"><?php echo __('footer_copyright'); ?></p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ============================================
// LIGHTBOX FUNCTIONALITY
// ============================================
function openLightbox(imageSrc, caption) {
    const overlay = document.getElementById('lightbox');
    const img = document.getElementById('lightboxImage');
    const captionEl = document.getElementById('lightboxCaption');
    
    img.src = imageSrc;
    captionEl.textContent = caption || '';
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    event.stopPropagation();
}

function closeLightbox() {
    const overlay = document.getElementById('lightbox');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// ============================================
// OPTIMIZED VIDEO LOADING - Click to Load
// ============================================
let videoLoaded = false;

function loadVideo() {
    const video = document.getElementById('projectVideo');
    const placeholder = document.getElementById('videoPlaceholder');
    const spinner = document.getElementById('loadingSpinner');
    const wrapper = document.getElementById('videoWrapper');
    
    if (!video) return;
    
    if (videoLoaded) {
        if (video.paused) {
            video.play();
        } else {
            video.pause();
        }
        return;
    }
    
    spinner.style.display = 'flex';
    
    const src = video.getAttribute('data-src');
    if (!src) {
        spinner.style.display = 'none';
        return;
    }
    
    const source = video.querySelector('source');
    source.src = src;
    video.load();
    
    video.addEventListener('canplay', function() {
        video.classList.add('active');
        placeholder.classList.add('hidden');
        spinner.style.display = 'none';
        videoLoaded = true;
        video.play();
        
        wrapper.onclick = function() {
            if (video.paused) {
                video.play();
            } else {
                video.pause();
            }
        };
    });
    
    video.addEventListener('error', function() {
        spinner.style.display = 'none';
        placeholder.innerHTML = '<i class="bi bi-exclamation-triangle-fill" style="color:#dc3545; font-size:3rem;"></i><h5 class="mt-2">Error Loading Video</h5><p>Please try again or re-upload the video.</p>';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('projectVideo');
    if (video) {
        video.addEventListener('click', function(e) {
            e.stopPropagation();
            if (this.paused) {
                this.play();
            } else {
                this.pause();
            }
        });
    }
});
</script>

</body>
</html>

