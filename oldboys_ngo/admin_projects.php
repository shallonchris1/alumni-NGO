<?php
require_once __DIR__ . '/admin_auth.php';
admin_require_login();

$content = site_content_load();
$content['projects'] = is_array($content['projects'] ?? null) ? $content['projects'] : [];
$content['projects']['cards'] = is_array($content['projects']['cards'] ?? null) ? $content['projects']['cards'] : [];
$card_keys = ['old_science_lab', 'new_science_lab', 'old_dining_hall', 'new_dining_hall', 'old_library', 'new_library', 'old_sports_field', 'new_sports_complex'];
$defaults = [
    'old_science_lab' => ['description' => 'Built 1965', 'features' => ['Cracked walls', 'No ventilation', 'Unsafe wiring'], 'status' => 'Urgent replacement', 'status_type' => 'danger'],
    'new_science_lab' => ['description' => 'Modern science facilities', 'features' => ['Four laboratories', 'Fume hoods', 'Smart boards'], 'status' => '', 'status_type' => 'success'],
    'old_dining_hall' => ['description' => 'Built 1970', 'features' => ['Insufficient seating', 'Poor kitchen facilities', 'Dilapidated roof'], 'status' => 'Critical renovation needed', 'status_type' => 'danger'],
    'new_dining_hall' => ['description' => '500+ seating capacity and professional kitchen', 'features' => ['500+ seats', 'Professional kitchen', 'Natural lighting'], 'status' => '', 'status_type' => 'success'],
    'old_library' => ['description' => 'Built 1968', 'features' => ['Limited books', 'No digital resources', 'Poor lighting'], 'status' => 'Needs renovation', 'status_type' => 'danger'],
    'new_library' => ['description' => 'Modern digital learning center', 'features' => ['Expanded book collection', 'Digital learning center', 'Comfortable reading areas'], 'status' => '', 'status_type' => 'success'],
    'old_sports_field' => ['description' => 'Built 1975', 'features' => ['Uneven field', 'No changing rooms', 'Limited equipment'], 'status' => 'Needs an upgrade', 'status_type' => 'danger'],
    'new_sports_complex' => ['description' => 'Multi-purpose facilities', 'features' => ['Football pitch', 'Sports courts', 'Rooms and equipment'], 'status' => '', 'status_type' => 'success'],
];
foreach ($card_keys as $key) {
    $content['projects']['cards'][$key] = array_merge($defaults[$key], $content['projects']['cards'][$key] ?? []);
    $content['projects']['cards'][$key]['features'] = array_values(array_pad((array) ($content['projects']['cards'][$key]['features'] ?? []), 3, ''));
}
$timeline_defaults = [
    ['title' => 'Phase 1: Emergency Repairs', 'description' => 'Roof replacement, electrical rewiring, structural reinforcement', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
    ['title' => 'Phase 2: New Classrooms', 'description' => '12 modern classrooms with smart technology and AC', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
    ['title' => 'Phase 3: Science Laboratory', 'description' => 'State-of-the-art science lab complex with modern equipment', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
    ['title' => 'Phase 4: Dining Hall & Kitchen', 'description' => 'Modern dining facility with professional kitchen and 500+ seating', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
    ['title' => 'Phase 5: Library & Sports Complex', 'description' => 'Modern library with digital resources and multi-purpose sports facilities', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
    ['title' => 'Phase 6: Grand Opening', 'description' => 'Official inauguration of the new campus facilities', 'status' => 'Not Started', 'status_type' => 'not-started', 'image' => ''],
];
$content['projects']['timeline'] = is_array($content['projects']['timeline'] ?? null) ? $content['projects']['timeline'] : [];
for ($index = 0; $index < 6; $index++) {
    $content['projects']['timeline'][$index] = array_merge($timeline_defaults[$index], $content['projects']['timeline'][$index] ?? []);
}
$gallery_keys = ['old_science_lab', 'old_dining_hall', 'old_library', 'old_sports_field', 'old_classroom_block', 'old_admin_block', 'old_assembly_hall', 'old_computer_lab'];
$gallery_defaults = [
    'old_science_lab' => ['title' => 'Old Science Lab', 'caption' => 'Built 1965 · Needs replacement', 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_dining_hall' => ['title' => 'Old Dining Hall', 'caption' => 'Built 1970', 'image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_library' => ['title' => 'Old Library', 'caption' => 'Built 1968', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_sports_field' => ['title' => 'Old Sports Field', 'caption' => 'Built 1975', 'image' => 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1534430480872-3498386e7856?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_classroom_block' => ['title' => 'Old Classroom Block', 'caption' => 'Built 1960 · Deteriorating', 'image' => 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1585421514280-2c9c1c04c7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_admin_block' => ['title' => 'Old Administration Block', 'caption' => 'Built 1963 · Needs renovation', 'image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_assembly_hall' => ['title' => 'Old Assembly Hall', 'caption' => 'Built 1965 · Insufficient seating', 'image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1558005136-4b6b9b9b9b9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
    'old_computer_lab' => ['title' => 'Old Computer Lab', 'caption' => 'Built 1985 · Outdated equipment', 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'full_image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
];
$content['projects']['gallery'] = is_array($content['projects']['gallery'] ?? null) ? $content['projects']['gallery'] : [];
foreach ($gallery_keys as $key) $content['projects']['gallery'][$key] = array_merge($gallery_defaults[$key], $content['projects']['gallery'][$key] ?? []);
$message = '';
$message_type = 'success';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!admin_csrf_verify()) {
        $message = 'Security token mismatch. Please try again.';
        $message_type = 'danger';
    } else {
        foreach ($card_keys as $key) {
            $card = &$content['projects']['cards'][$key];
            foreach (['title', 'subtitle', 'description', 'badge', 'icon', 'status', 'status_type'] as $field) {
                $card[$field] = trim((string) ($_POST['cards'][$key][$field] ?? ''));
            }
            $card['features'] = [];
            for ($index = 0; $index < 3; $index++) {
                $card['features'][] = trim((string) ($_POST['cards'][$key]['features'][$index] ?? ''));
            }
            unset($card);
        }
        $image_error = '';
        $image_directory = __DIR__ . '/uploads/project-images';
        $allowed_image_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        foreach ($card_keys as $key) {
            if (!isset($_FILES['card_images']['error'][$key]) || $_FILES['card_images']['error'][$key] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $image = [
                'error' => $_FILES['card_images']['error'][$key],
                'size' => $_FILES['card_images']['size'][$key],
                'tmp_name' => $_FILES['card_images']['tmp_name'][$key],
            ];
            $image_type = ($image['error'] === UPLOAD_ERR_OK && is_uploaded_file($image['tmp_name'])) ? (new finfo(FILEINFO_MIME_TYPE))->file($image['tmp_name']) : '';
            if ($image['error'] !== UPLOAD_ERR_OK) {
                $image_error = 'One of the selected images could not be uploaded.';
                break;
            }
            if ($image['size'] > 10 * 1024 * 1024 || !isset($allowed_image_types[$image_type])) {
                $image_error = 'Images must be JPG, PNG, WebP, or GIF files smaller than 10 MB.';
                break;
            }
            if (!is_dir($image_directory) && !mkdir($image_directory, 0755, true)) {
                $image_error = 'The project image folder could not be created.';
                break;
            }
            $image_path = $image_directory . '/card-' . $key . '-' . bin2hex(random_bytes(4)) . '.' . $allowed_image_types[$image_type];
            if (!move_uploaded_file($image['tmp_name'], $image_path)) {
                $image_error = 'A project image could not be saved. Check folder permissions.';
                break;
            }
            $relative_image_path = 'uploads/project-images/' . basename($image_path);
            $content['projects']['cards'][$key]['image'] = $relative_image_path;
            $content['projects']['cards'][$key]['full_image'] = $relative_image_path;
        }
        $content['projects']['video_title'] = trim((string) ($_POST['video_title'] ?? ''));
        for ($index = 0; $index < 6; $index++) {
            $timeline_item = &$content['projects']['timeline'][$index];
            $timeline_item['title'] = trim((string) ($_POST['timeline'][$index]['title'] ?? ''));
            $timeline_item['description'] = trim((string) ($_POST['timeline'][$index]['description'] ?? ''));
            $timeline_item['status'] = trim((string) ($_POST['timeline'][$index]['status'] ?? ''));
            $timeline_item['status_type'] = in_array($_POST['timeline'][$index]['status_type'] ?? '', ['done', 'pending', 'not-started'], true) ? $_POST['timeline'][$index]['status_type'] : 'not-started';
            unset($timeline_item);
        }
        $timeline_image_error = '';
        foreach ($content['projects']['timeline'] as $index => &$timeline_item) {
            if (!isset($_FILES['timeline_images']['error'][$index]) || $_FILES['timeline_images']['error'][$index] === UPLOAD_ERR_NO_FILE) continue;
            $timeline_image = ['error' => $_FILES['timeline_images']['error'][$index], 'size' => $_FILES['timeline_images']['size'][$index], 'tmp_name' => $_FILES['timeline_images']['tmp_name'][$index]];
            $timeline_type = ($timeline_image['error'] === UPLOAD_ERR_OK && is_uploaded_file($timeline_image['tmp_name'])) ? (new finfo(FILEINFO_MIME_TYPE))->file($timeline_image['tmp_name']) : '';
            if ($timeline_image['error'] !== UPLOAD_ERR_OK || $timeline_image['size'] > 10 * 1024 * 1024 || !isset($allowed_image_types[$timeline_type])) {
                $timeline_image_error = 'Timeline pictures must be JPG, PNG, WebP, or GIF files smaller than 10 MB.';
                break;
            }
            if (!is_dir($image_directory) && !mkdir($image_directory, 0755, true)) {
                $timeline_image_error = 'The timeline image folder could not be created.';
                break;
            }
            $timeline_path = $image_directory . '/timeline-' . ($index + 1) . '-' . bin2hex(random_bytes(4)) . '.' . $allowed_image_types[$timeline_type];
            if (!move_uploaded_file($timeline_image['tmp_name'], $timeline_path)) {
                $timeline_image_error = 'A timeline picture could not be saved. Check folder permissions.';
                break;
            }
            $timeline_item['image'] = 'uploads/project-images/' . basename($timeline_path);
        }
        unset($timeline_item);
        foreach ($gallery_keys as $key) {
            $gallery_item = &$content['projects']['gallery'][$key];
            $gallery_item['title'] = trim((string) ($_POST['gallery'][$key]['title'] ?? ''));
            $gallery_item['caption'] = trim((string) ($_POST['gallery'][$key]['caption'] ?? ''));
            unset($gallery_item);
        }
        $gallery_image_error = '';
        foreach ($gallery_keys as $key) {
            if (!isset($_FILES['gallery_images']['error'][$key]) || $_FILES['gallery_images']['error'][$key] === UPLOAD_ERR_NO_FILE) continue;
            $gallery_image = ['error' => $_FILES['gallery_images']['error'][$key], 'size' => $_FILES['gallery_images']['size'][$key], 'tmp_name' => $_FILES['gallery_images']['tmp_name'][$key]];
            $gallery_type = ($gallery_image['error'] === UPLOAD_ERR_OK && is_uploaded_file($gallery_image['tmp_name'])) ? (new finfo(FILEINFO_MIME_TYPE))->file($gallery_image['tmp_name']) : '';
            if ($gallery_image['error'] !== UPLOAD_ERR_OK || $gallery_image['size'] > 10 * 1024 * 1024 || !isset($allowed_image_types[$gallery_type])) {
                $gallery_image_error = 'Gallery pictures must be JPG, PNG, WebP, or GIF files smaller than 10 MB.';
                break;
            }
            if (!is_dir($image_directory) && !mkdir($image_directory, 0755, true)) {
                $gallery_image_error = 'The gallery image folder could not be created.';
                break;
            }
            $gallery_path = $image_directory . '/gallery-' . $key . '-' . bin2hex(random_bytes(4)) . '.' . $allowed_image_types[$gallery_type];
            if (!move_uploaded_file($gallery_image['tmp_name'], $gallery_path)) {
                $gallery_image_error = 'A gallery picture could not be saved. Check folder permissions.';
                break;
            }
            $relative_gallery_path = 'uploads/project-images/' . basename($gallery_path);
            $content['projects']['gallery'][$key]['image'] = $relative_gallery_path;
            $content['projects']['gallery'][$key]['full_image'] = $relative_gallery_path;
        }
        $video_error = '';
        if (isset($_FILES['project_video']) && $_FILES['project_video']['error'] !== UPLOAD_ERR_NO_FILE) {
            $video = $_FILES['project_video'];
            $allowed_video_types = ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov', 'video/x-msvideo' => 'avi', 'video/mpeg' => 'mpeg', 'video/ogg' => 'ogv'];
            $video_type = ($video['error'] === UPLOAD_ERR_OK && is_uploaded_file($video['tmp_name'])) ? (new finfo(FILEINFO_MIME_TYPE))->file($video['tmp_name']) : '';
            if ($video['error'] !== UPLOAD_ERR_OK) $video_error = 'Please choose a valid video file.';
            elseif ($video['size'] > 500 * 1024 * 1024) $video_error = 'The video must be smaller than 500 MB.';
            elseif (!isset($allowed_video_types[$video_type])) $video_error = 'Only MP4, WebM, MOV, AVI, MPEG, and OGV videos are supported.';
            else {
                $video_directory = __DIR__ . '/uploads/project-progress';
                if (!is_dir($video_directory) && !mkdir($video_directory, 0755, true)) $video_error = 'The video folder could not be created.';
                else {
                    $video_path = $video_directory . '/progress-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed_video_types[$video_type];
                    if (move_uploaded_file($video['tmp_name'], $video_path)) {
                        foreach (glob($video_directory . '/progress-*') ?: [] as $old_video) if ($old_video !== $video_path && is_file($old_video)) unlink($old_video);
                    } else $video_error = 'The video could not be uploaded. Check folder permissions.';
                }
            }
        }
        if ($image_error !== '') {
            $message = $image_error;
            $message_type = 'danger';
        } elseif ($timeline_image_error !== '') {
            $message = $timeline_image_error;
            $message_type = 'danger';
        } elseif ($gallery_image_error !== '') {
            $message = $gallery_image_error;
            $message_type = 'danger';
        } elseif ($video_error !== '') {
            $message = $video_error;
            $message_type = 'danger';
        } elseif (!site_content_save($content)) {
            $message = 'Could not save project content. Check folder permissions.';
            $message_type = 'danger';
        } else {
            $message = 'Project cards and video settings saved successfully.';
        }
    }
}

$cards = $content['projects']['cards'];
admin_page_open('Project Media', 'projects', '<i class="bi bi-images me-2" style="color:#f5b042;"></i>Project Media', $admin_username);
?>
<style>
.editor-card { background:#fff; border:1px solid #e7edf3; border-radius:14px; padding:1.25rem; height:100%; }
.editor-card h2 { color:#0b2a3e; font-size:1rem; font-weight:800; margin-bottom:1rem; }
.editor-card summary { cursor:pointer; list-style:none; display:flex; align-items:center; justify-content:space-between; gap:.5rem; color:#0b2a3e; font-size:1rem; font-weight:800; margin-bottom:1rem; }
.editor-card summary::-webkit-details-marker { display:none; }
.editor-card summary::after { content:'+'; color:#f5b042; font-size:1.35rem; line-height:1; }
.editor-card[open] summary::after { content:'−'; }
.editor-card summary h2 { margin:0; }
.section-collapse { background:#fff; border:1px solid #e7edf3; border-radius:14px; padding:1.25rem; }
.section-collapse > summary { cursor:pointer; list-style:none; display:flex; align-items:center; gap:.6rem; color:#0b2a3e; font-size:1.05rem; font-weight:800; }
.section-collapse > summary::-webkit-details-marker { display:none; }
.section-collapse > summary::after { content:'+'; margin-left:auto; color:#f5b042; font-size:1.35rem; line-height:1; }
.section-collapse[open] > summary::after { content:'−'; }
.section-collapse > .section-body { margin-top:1rem; }
.editor-card img { width:100%; height:120px; object-fit:cover; border-radius:10px; margin-bottom:1rem; background:#eef2f6; }
.project-type-badge { display:inline-block; border-radius:999px; padding:.25rem .65rem; margin-bottom:.55rem; font-size:.68rem; font-weight:800; letter-spacing:.7px; }
.project-type-existing { background:#fde8e8; color:#b42318; }
.project-type-planned { background:#e4f7ed; color:#137333; }
.form-label { font-size:.78rem; font-weight:700; color:#34495e; margin-bottom:.3rem; }
.form-control, .form-select { border-radius:9px; border:1px solid #dbe3eb; font-size:.85rem; }
.video-panel { background:#0b2a3e; color:#fff; border-radius:14px; padding:1.5rem; }
</style>
<?php if ($message): ?><div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3" role="alert"><i class="bi bi-<?php echo $message_type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?> me-2"></i><?php echo htmlspecialchars($message); ?><button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove();"></button></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <?php echo admin_csrf_field(); ?>
    <div class="video-panel mb-4">
        <h2 class="h5 mb-3"><i class="bi bi-camera-video-fill me-2" style="color:#f5b042;"></i>Progress Video</h2>
        <div class="row g-3 align-items-end">
            <div class="col-lg-5"><label class="form-label text-white">Video title</label><input class="form-control" name="video_title" value="<?php echo htmlspecialchars($content['projects']['video_title'] ?? 'Project Progress'); ?>" placeholder="Enter the video title"></div>
            <div class="col-lg-5"><label class="form-label text-white">Replace video</label><input class="form-control" type="file" name="project_video" accept="video/mp4,video/webm,video/quicktime,video/x-msvideo,video/mpeg,video/ogg"></div>
            <div class="col-lg-2"><button class="btn btn-warning w-100" type="submit"><i class="bi bi-save me-1"></i>Save all</button></div>
        </div>
        <div class="small mt-2" style="color:rgba(255,255,255,.7);">Maximum 500 MB. Uploading a new video replaces the current progress video.</div>
    </div>
    <details class="section-collapse mb-4" open>
        <summary><i class="bi bi-clock-history"></i>Project Timeline Cards</summary>
        <div class="section-body">
        <p class="small text-secondary">Edit each timeline card's picture, title, write-up, and status.</p>
        <div class="row g-3">
            <?php foreach ($content['projects']['timeline'] as $index => $timeline_item): ?>
                <div class="col-lg-4"><details class="editor-card" open>
                    <summary><h2>Timeline Card <?php echo $index + 1; ?></h2></summary>
                    <?php if ($timeline_item['image'] !== ''): ?><img src="<?php echo htmlspecialchars($timeline_item['image']); ?>" alt="" class="mb-2"><?php endif; ?>
                    <label class="form-label">Picture from gallery</label><input class="form-control mb-2" type="file" name="timeline_images[<?php echo $index; ?>]" accept="image/jpeg,image/png,image/webp,image/gif">
                    <label class="form-label">Title</label><input class="form-control mb-2" name="timeline[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($timeline_item['title']); ?>">
                    <label class="form-label">Write-up</label><textarea class="form-control mb-2" rows="3" name="timeline[<?php echo $index; ?>][description]"><?php echo htmlspecialchars($timeline_item['description']); ?></textarea>
                    <label class="form-label">Status</label><input class="form-control mb-2" name="timeline[<?php echo $index; ?>][status]" value="<?php echo htmlspecialchars($timeline_item['status']); ?>">
                    <label class="form-label">Status color</label><select class="form-select" name="timeline[<?php echo $index; ?>][status_type]"><option value="not-started"<?php echo $timeline_item['status_type'] === 'not-started' ? ' selected' : ''; ?>>Gray</option><option value="pending"<?php echo $timeline_item['status_type'] === 'pending' ? ' selected' : ''; ?>>Gold</option><option value="done"<?php echo $timeline_item['status_type'] === 'done' ? ' selected' : ''; ?>>Green</option></select>
                </details></div>
            <?php endforeach; ?>
        </div>
        </div>
    </details>
    <details class="section-collapse mb-4" open>
        <summary><i class="bi bi-stars"></i>Future Projects</summary>
        <div class="section-body">
        <p class="small text-secondary mb-3">Edit the featured future project cards below.</p>
        <div class="row g-3">
        <?php foreach ($card_keys as $key): $card = $cards[$key]; ?>
            <div class="col-xl-3 col-md-6"><details class="editor-card" open>
                <?php $is_planned = ($card['badge'] ?? '') === 'new'; ?>
                <summary><span class="project-type-badge <?php echo $is_planned ? 'project-type-planned' : 'project-type-existing'; ?>"><i class="bi bi-<?php echo $is_planned ? 'rocket' : 'building'; ?> me-1"></i><?php echo $is_planned ? 'PLANNED PROJECT' : 'EXISTING PROJECT'; ?></span><h2><?php echo htmlspecialchars($card['title'] ?: ucwords(str_replace('_', ' ', $key))); ?></h2></summary>
                <img src="<?php echo htmlspecialchars($card['image'] ?? ''); ?>" alt="">
                <?php foreach (['title' => 'Title', 'subtitle' => 'Subtitle', 'description' => 'Write-up'] as $field => $label): ?>
                    <label class="form-label"><?php echo $label; ?></label><input class="form-control mb-2" name="cards[<?php echo $key; ?>][<?php echo $field; ?>]" value="<?php echo htmlspecialchars($card[$field] ?? ''); ?>">
                <?php endforeach; ?>
                <?php for ($index = 0; $index < 3; $index++): ?><label class="form-label">Bullet <?php echo $index + 1; ?></label><input class="form-control mb-2" name="cards[<?php echo $key; ?>][features][<?php echo $index; ?>]" value="<?php echo htmlspecialchars($card['features'][$index] ?? ''); ?>"><?php endfor; ?>
                <label class="form-label">Replace picture from gallery</label><input class="form-control mb-2" type="file" name="card_images[<?php echo $key; ?>]" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="row g-2"><div class="col-6"><label class="form-label">Badge</label><select class="form-select" name="cards[<?php echo $key; ?>][badge]"><option value="old"<?php echo ($card['badge'] ?? '') === 'old' ? ' selected' : ''; ?>>Existing</option><option value="new"<?php echo ($card['badge'] ?? '') === 'new' ? ' selected' : ''; ?>>Planned</option></select></div><div class="col-6"><label class="form-label">Icon</label><input class="form-control" name="cards[<?php echo $key; ?>][icon]" value="<?php echo htmlspecialchars($card['icon'] ?? 'bi-building'); ?>"></div></div>
                <label class="form-label mt-2">Status text</label><input class="form-control mb-2" name="cards[<?php echo $key; ?>][status]" value="<?php echo htmlspecialchars($card['status'] ?? ''); ?>">
                <label class="form-label">Status color</label><select class="form-select" name="cards[<?php echo $key; ?>][status_type]"><option value="danger"<?php echo ($card['status_type'] ?? '') === 'danger' ? ' selected' : ''; ?>>Red</option><option value="success"<?php echo ($card['status_type'] ?? '') === 'success' ? ' selected' : ''; ?>>Green</option><option value="warning"<?php echo ($card['status_type'] ?? '') === 'warning' ? ' selected' : ''; ?>>Gold</option></select>
            </details></div>
        <?php endforeach; ?>
        </div>
        </div>
    </details>
    <details class="section-collapse mb-4" open>
        <summary><i class="bi bi-images"></i>Project Gallery</summary>
        <div class="section-body">
        <p class="small text-secondary">Edit the gallery title, caption, and picture for each gallery card.</p>
        <div class="row g-3">
            <?php foreach ($gallery_keys as $key): $gallery_item = $content['projects']['gallery'][$key]; ?>
                <div class="col-xl-3 col-md-6"><details class="editor-card" open>
                    <summary><h2><?php echo htmlspecialchars($gallery_item['title']); ?></h2></summary>
                    <img src="<?php echo htmlspecialchars($gallery_item['image']); ?>" alt="<?php echo htmlspecialchars($gallery_item['title']); ?>">
                    <label class="form-label">Picture from gallery</label><input class="form-control mb-2" type="file" name="gallery_images[<?php echo $key; ?>]" accept="image/jpeg,image/png,image/webp,image/gif">
                    <label class="form-label">Gallery title</label><input class="form-control mb-2" name="gallery[<?php echo $key; ?>][title]" value="<?php echo htmlspecialchars($gallery_item['title']); ?>">
                    <label class="form-label">Caption / write-up</label><textarea class="form-control" rows="3" name="gallery[<?php echo $key; ?>][caption]"><?php echo htmlspecialchars($gallery_item['caption']); ?></textarea>
                </details></div>
            <?php endforeach; ?>
        </div>
            </div>
        </details>
    <button class="btn btn-warning mt-4" type="submit"><i class="bi bi-save me-1"></i>Save project cards</button>
</form>
<?php admin_page_close(); ?>
