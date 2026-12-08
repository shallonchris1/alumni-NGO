<?php
// dashboard.php - User Dashboard
// This is the alumni dashboard where users can manage their profile and chat with other alumni

// Start session FIRST before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/languages/languages/language.php';

// ============================================================
// CONFIGURATION - Update these with your actual settings
// ============================================================

require_login();
$is_logged_in = true;

$user = find_user_by_id($_SESSION['user_id']);
if (!$user) {
  session_unset();
  session_destroy();
  header('Location: login.php');
  exit();
}

$user_data = array_merge([
  'fullname' => '', 'email' => '', 'username' => '', 'phone' => '',
  'address' => '', 'graduation_year' => '', 'post_held' => '', 'bio' => '',
  'profile_image' => '', 'join_date' => date('F Y', strtotime($user['created_at'])),
  'donations' => 0, 'avatar_color' => '#f5b042'
], $user);

// Get all users from database
$all_users = get_users();
$alumni_network_count = count($all_users);

// Build alumni list from actual users
$alumni_list = [];
$online_count = 0;
$displayed_alumni_names = [];
foreach ($all_users as $u) {
  $display_name = trim($u['fullname'] ?? $u['username'] ?? 'Alumni member');
  $name_key = strtolower((string) preg_replace('/\s+/', ' ', $display_name));
  if (isset($displayed_alumni_names[$name_key])) {
    continue;
  }
  $displayed_alumni_names[$name_key] = true;

    // Random status for demo - in production you'd track actual online status
    $status = rand(0, 1) ? 'online' : 'offline';
    if ($status === 'online') $online_count++;
    
  $avatar = !empty($u['profile_image']) ? $u['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($display_name) . '&background=F5B042&color=0b2a3e&size=40';
    
    $alumni_list[] = [
    'name' => $display_name,
        'avatar' => $avatar,
        'status' => $status,
        'graduation' => $u['graduation_year'] ?? 'N/A'
    ];
}

// Initialize chat messages in session if not exists
function normalizeChatEncoding($text) {
  $text = (string) $text;
  if ($text === '' || !preg_match('/Ã|Â|â€|â€™|ðŸ|�/', $text)) {
    return $text;
  }

  $legacy_bytes = @iconv('UTF-8', 'Windows-1252//IGNORE', $text);
  $normalized_text = $legacy_bytes !== false ? @iconv('Windows-1252', 'UTF-8//IGNORE', $legacy_bytes) : false;
  return ($normalized_text !== false && $normalized_text !== '') ? $normalized_text : $text;
}

// Only initialize with default messages if session is empty and there are no messages
function getSharedChatMessages() {
    $chat_file = __DIR__ . DIRECTORY_SEPARATOR . 'chat_messages.json';
    if (!file_exists($chat_file)) {
      return [];
    }

    $messages = json_decode(file_get_contents($chat_file), true);
    return is_array($messages) ? $messages : [];
  }

function getDeletedChatMessageIds() {
    $deleted_file = __DIR__ . DIRECTORY_SEPARATOR . 'chat_deleted.json';
    if (!file_exists($deleted_file)) return [];
    $deleted_ids = json_decode(file_get_contents($deleted_file), true);
    return is_array($deleted_ids) ? array_map('strval', $deleted_ids) : [];
  }

function saveSharedChatMessages($messages) {
    $chat_file = __DIR__ . DIRECTORY_SEPARATOR . 'chat_messages.json';
    return file_put_contents(
      $chat_file,
      json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
      LOCK_EX
    ) !== false;
}

// Migrate any old session chat data, excluding the original hard-coded demo messages.
$demo_chat_texts = [
    'Great to see everyone here! Let\'s make this rebuild a success 🏗️',
    'I just made my donation. Every little bit helps! 💙',
    'When is the next alumni meeting? I\'d love to contribute ideas.',
    'Thank you everyone for your support! Let\'s keep the momentum going 🔥',
    'The new classroom designs look amazing! Can\'t wait to see them built.'
];
$removed_chat_users = ['james kamau', 'sarah wanjiru', 'grace muthoni', 'grace mouthoni'];
  $is_demo_chat = function ($chat_message) use ($demo_chat_texts) {
    $message = normalizeChatEncoding($chat_message['message'] ?? '');
    return in_array($message, $demo_chat_texts, true);
  };
$is_removed_chat_user = function ($chat_message) use ($removed_chat_users) {
    return in_array(strtolower(trim((string) ($chat_message['user'] ?? ''))), $removed_chat_users, true);
};
$session_chat_messages = isset($_SESSION['chat_messages']) && is_array($_SESSION['chat_messages'])
    ? $_SESSION['chat_messages']
    : [];
  $session_chat_messages = array_values(array_filter($session_chat_messages, function ($chat_message) use ($is_demo_chat, $is_removed_chat_user) {
    return !$is_demo_chat($chat_message)
      && !$is_removed_chat_user($chat_message)
      && !preg_match('/\s+has joined the alumni chat\.$/', (string) ($chat_message['message'] ?? ''));
  }));
  $shared_chat_messages = getSharedChatMessages();
  $deleted_chat_ids = getDeletedChatMessageIds();
  $is_deleted_chat_message = function ($chat_message) use ($deleted_chat_ids) {
    return in_array((string) ($chat_message['id'] ?? ''), $deleted_chat_ids, true);
  };
  $session_chat_messages = array_values(array_filter($session_chat_messages, function ($chat_message) use ($is_deleted_chat_message) {
    return !$is_deleted_chat_message($chat_message);
  }));
  $shared_chat_messages = array_values(array_filter($shared_chat_messages, function ($chat_message) use ($is_deleted_chat_message) {
    return !$is_deleted_chat_message($chat_message);
  }));
  $shared_chat_messages = array_values(array_filter($shared_chat_messages, function ($chat_message) use ($is_demo_chat, $is_removed_chat_user) {
    return !$is_demo_chat($chat_message)
      && !$is_removed_chat_user($chat_message)
      && !preg_match('/\s+has joined the alumni chat\.$/', (string) ($chat_message['message'] ?? ''));
  }));

  // Merge valid messages from older user sessions into the shared chat store.
  $shared_message_ids = [];
  foreach ($shared_chat_messages as $shared_chat_message) {
    $shared_message_ids[(string) ($shared_chat_message['id'] ?? '')] = true;
  }
  foreach ($session_chat_messages as $session_chat_message) {
    $session_message_id = (string) ($session_chat_message['id'] ?? '');
    if ($session_message_id === '') {
      $session_message_id = hash('sha256', ($session_chat_message['user'] ?? '') . '|' . ($session_chat_message['time'] ?? '') . '|' . ($session_chat_message['message'] ?? ''));
      $session_chat_message['id'] = $session_message_id;
    }
    if (!isset($shared_message_ids[$session_message_id])) {
      $shared_chat_messages[] = $session_chat_message;
      $shared_message_ids[$session_message_id] = true;
    }
  }
  $_SESSION['chat_messages'] = $shared_chat_messages;

foreach ($_SESSION['chat_messages'] as &$chat_message) {
  if (empty($chat_message['id'])) {
    $chat_message['id'] = hash('sha256', ($chat_message['user'] ?? '') . '|' . ($chat_message['time'] ?? '') . '|' . ($chat_message['message'] ?? ''));
  }
  if (!isset($chat_message['likes']) || !is_array($chat_message['likes'])) {
    $chat_message['likes'] = [];
  }
    if (!empty($chat_message['message'])) {
        $chat_message['message'] = normalizeChatEncoding($chat_message['message']);
    }
  }
unset($chat_message);

  $next_chat_sequence = 0;
  foreach ($_SESSION['chat_messages'] as &$chat_message) {
    if (empty($chat_message['sequence'])) {
      $chat_message['sequence'] = ++$next_chat_sequence;
    } else {
      $next_chat_sequence = max($next_chat_sequence, (int) $chat_message['sequence']);
    }
  }
  unset($chat_message);
  usort($_SESSION['chat_messages'], static function ($first_message, $second_message) {
    return ((int) ($first_message['sequence'] ?? 0)) <=> ((int) ($second_message['sequence'] ?? 0));
  });
  saveSharedChatMessages($_SESSION['chat_messages']);

  $last_read_chat_sequence = isset($user['last_read_chat_sequence'])
    ? (int) $user['last_read_chat_sequence']
    : $next_chat_sequence;
  if (!isset($user['last_read_chat_sequence'])) {
    update_user($user['id'], ['last_read_chat_sequence' => $last_read_chat_sequence]);
  }
  $unread_message_count = count(array_filter($_SESSION['chat_messages'], function ($chat_message) use ($last_read_chat_sequence, $user) {
    return (int) ($chat_message['sequence'] ?? 0) > $last_read_chat_sequence
      && (string) ($chat_message['author_id'] ?? '') !== (string) $user['id'];
  }));

// Get chat messages from session
$chat_messages = $_SESSION['chat_messages'];

// Function to render a single chat message - MUST be defined BEFORE it's used
function renderChatMessage($msg, $currentUser) {
    $is_current = ($msg['user'] == $currentUser);
    $avatar_bg = $is_current ? '#f5b042' : '#1a4b6d';
    $avatar_color = $is_current ? '#0b2a3e' : '#ffffff';
    
    // Check if avatar is a URL or a local file path
    $avatar_url = htmlspecialchars($msg['avatar'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Parse the message for reply quotes
    $raw_message = (string) ($msg['message'] ?? '');
    $display_text = htmlspecialchars($raw_message, ENT_QUOTES, 'UTF-8');
    $reply_to_display = '';
    $reply_quote_display = '';
    $reply_quote_html = '';
    
    // Check if this is a reply message (format: REPLY_TO:name|QUOTE:text|MSG:message)
    if (strpos($display_text, 'REPLY_TO:') === 0) {
        $parts = explode('|', $raw_message);
        $reply_data = [];
        foreach ($parts as $part) {
            if (strpos($part, 'REPLY_TO:') === 0) {
                $reply_to_display = htmlspecialchars(substr($part, 9), ENT_QUOTES, 'UTF-8');
            } elseif (strpos($part, 'QUOTE:') === 0) {
                $reply_quote_display = htmlspecialchars(substr($part, 6), ENT_QUOTES, 'UTF-8');
            } elseif (strpos($part, 'MSG:') === 0) {
                $display_text = htmlspecialchars(substr($part, 4), ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Create the quote HTML
        if (!empty($reply_to_display) && !empty($reply_quote_display)) {
            $reply_quote_html = '
            <div class="reply-quote-block">
                <div class="reply-quote-author">' . htmlspecialchars($reply_to_display) . '</div>
                <div class="reply-quote-text">' . htmlspecialchars($reply_quote_display) . '</div>
            </div>
            <div class="reply-separator"></div>';
        }
    }
    
    // Handle mentions
    if (preg_match('/^@(\w+)\s/', $display_text, $matches)) {
        $mention = $matches[1];
        $display_text = preg_replace('/^@(\w+)\s/', '<span class="mention">@' . $mention . '</span> ', $display_text);
    }
    
    $bubble_class = $is_current ? 'message-current' : 'message-other';
    $message_id = htmlspecialchars((string) ($msg['id'] ?? ''), ENT_QUOTES, 'UTF-8');
    $likes = is_array($msg['likes'] ?? null) ? $msg['likes'] : [];
    $like_count = count($likes);
    $current_user_id = (string) ($_SESSION['user_id'] ?? '');
    $liked_by_current_user = in_array($current_user_id, array_map('strval', $likes), true);
    $like_class = $liked_by_current_user ? ' liked' : '';
    
    // Voice note display with audio element
    $voice_html = '';
    if (isset($msg['type']) && $msg['type'] == 'voice') {
        $voice_id = 'voice_' . md5($msg['message'] . $msg['time']);
        $duration = preg_replace('/[^0-9]/', '', $msg['message']);
        $duration = $duration ? $duration : '6';
        $audio_source = htmlspecialchars($msg['audio_url'] ?? $msg['audio_data'] ?? '', ENT_QUOTES, 'UTF-8');
        $audio_type = htmlspecialchars($msg['audio_mime'] ?? 'audio/webm', ENT_QUOTES, 'UTF-8');
        
        $voice_html = '
        <div class="voice-note" data-voice-id="' . $voice_id . '">
            <button class="voice-play-btn" onclick="toggleVoicePlay(\'' . $voice_id . '\')">
                <i class="bi bi-play-circle-fill play-icon"></i>
            </button>
            <div class="voice-waveform">
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
            </div>
            <span class="voice-duration">0:' . str_pad($duration, 2, '0', STR_PAD_LEFT) . '</span>
            <audio id="' . $voice_id . '" style="display:none;" preload="metadata">
              <source src="' . $audio_source . '" type="' . $audio_type . '">
            </audio>
        </div>';
    }

      $attachment_html = '';
      $attachment_url = htmlspecialchars((string) ($msg['attachment_url'] ?? ''), ENT_QUOTES, 'UTF-8');
      $attachment_name = htmlspecialchars((string) ($msg['attachment_name'] ?? 'Attachment'), ENT_QUOTES, 'UTF-8');
      $attachment_mime = (string) ($msg['attachment_mime'] ?? '');
      if ($attachment_url !== '') {
        if (strpos($attachment_mime, 'image/') === 0) {
          $attachment_html = '<a class="chat-attachment" href="' . $attachment_url . '" target="_blank" rel="noopener"><img src="' . $attachment_url . '" alt="' . $attachment_name . '" /></a>';
        } elseif (strpos($attachment_mime, 'video/') === 0) {
          $attachment_html = '<video class="chat-attachment-video" controls preload="metadata"><source src="' . $attachment_url . '" type="' . htmlspecialchars($attachment_mime, ENT_QUOTES, 'UTF-8') . '"></video>';
        } else {
          $attachment_html = '<a class="chat-document" href="' . $attachment_url . '" target="_blank" rel="noopener" download><i class="bi bi-file-earmark-arrow-down-fill"></i><span>' . $attachment_name . '</span></a>';
        }
      }
    
    // Store the raw message text for reply quoting (clean version without the reply metadata)
    // For the data attribute, we want the clean message
    $clean_message = $raw_message;
    if (strpos($clean_message, 'REPLY_TO:') === 0) {
        $parts = explode('|', $clean_message);
        foreach ($parts as $part) {
            if (strpos($part, 'MSG:') === 0) {
                $clean_message = substr($part, 4);
                break;
            }
        }
    }
    $clean_message = htmlspecialchars($clean_message, ENT_QUOTES, 'UTF-8');
    $message_user = htmlspecialchars($msg['user'], ENT_QUOTES, 'UTF-8');
    $reply_handler = htmlspecialchars(json_encode([
      $msg['user'],
      html_entity_decode($clean_message, ENT_QUOTES, 'UTF-8')
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
    
    return '<div class="chat-message ' . $bubble_class . '" data-message-id="' . $message_id . '" data-message-user="' . $message_user . '" data-message-text="' . $clean_message . '">
                <div class="msg-avatar" style="background: ' . $avatar_bg . '; color: ' . $avatar_color . '; border-color: ' . $avatar_bg . ';">
                    <img src="' . $avatar_url . '" alt="' . htmlspecialchars($msg['user']) . '" />
                </div>
                <div class="msg-content">
                    <span class="msg-user">' . htmlspecialchars($msg['user']) . '</span>
                    <span class="msg-time"> · ' . $msg['time'] . '</span>
                    <div class="msg-bubble">
                        ' . ($voice_html ? $voice_html : '') . '
                        ' . $attachment_html . '
                        ' . $reply_quote_html . '
                        ' . (!$voice_html ? '<p class="msg-text">' . $display_text . '</p>' : '') . '
                    </div>
                    <div class="chat-actions" onclick="event.stopPropagation()">
                  <button type="button" class="chat-action like-button' . $like_class . '" data-message-id="' . $message_id . '" onclick="toggleLike(event, this)" aria-label="Like message">
                    <i class="bi bi-heart' . ($liked_by_current_user ? '-fill' : '') . '"></i>
                    <span class="like-count">' . $like_count . '</span>
                  </button>
                  <button type="button" class="chat-action reply-button" onclick="replyTo(...' . $reply_handler . '); event.stopPropagation();" aria-label="Reply to message">
                    <i class="bi bi-reply-fill"></i> Reply
                  </button>
                </div>
                </div>
            </div>';
}

      if (isset($_GET['ajax']) && $_GET['ajax'] === '1' && isset($_GET['chat_updates'])) {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $after_id = (string) ($_GET['after'] ?? '');
        $shared_chat_messages = getSharedChatMessages();
        $start_index = $after_id === '' ? 0 : -1;

        foreach ($shared_chat_messages as $index => $shared_chat_message) {
          if ((string) ($shared_chat_message['id'] ?? '') === $after_id) {
            $start_index = $index + 1;
            break;
          }

          if ($after_id !== '' && $start_index === -1) {
            $start_index = 0;
          }
        }

        $updates = [];
        if ($start_index >= 0) {
          foreach (array_slice($shared_chat_messages, $start_index) as $shared_chat_message) {
            $updates[] = [
              'id' => (string) ($shared_chat_message['id'] ?? ''),
              'author_id' => (string) ($shared_chat_message['author_id'] ?? ''),
              'html' => renderChatMessage($shared_chat_message, $user_data['fullname'])
            ];
          }
        }

        $current_user = find_user_by_id($_SESSION['user_id']);
        $read_sequence = (int) ($current_user['last_read_chat_sequence'] ?? 0);
        $unread_count = count(array_filter($shared_chat_messages, function ($chat_message) use ($read_sequence, $current_user) {
          return (int) ($chat_message['sequence'] ?? 0) > $read_sequence
            && (string) ($chat_message['author_id'] ?? '') !== (string) ($current_user['id'] ?? '');
        }));

        echo json_encode(['success' => true, 'messages' => $updates, 'unread_count' => $unread_count], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit();
      }

if (isset($_POST['ajax']) && $_POST['ajax'] == '1' && isset($_POST['mark_chat_read'])) {
  header('Content-Type: application/json; charset=UTF-8');
  $shared_chat_messages = getSharedChatMessages();
  $latest_sequence = 0;
  foreach ($shared_chat_messages as $chat_message) {
    $latest_sequence = max($latest_sequence, (int) ($chat_message['sequence'] ?? 0));
  }
  update_user($_SESSION['user_id'], ['last_read_chat_sequence' => $latest_sequence]);
  echo json_encode(['success' => true, 'unread_count' => 0], JSON_UNESCAPED_UNICODE);
  exit();
}

// Handle AJAX request for sending messages - MUST be processed BEFORE any HTML output
if (isset($_POST['ajax']) && $_POST['ajax'] == '1' && isset($_POST['like_message'])) {
  header('Content-Type: application/json; charset=UTF-8');
  $message_id = trim((string) ($_POST['message_id'] ?? ''));
  $current_user_id = (string) ($_SESSION['user_id'] ?? '');
  $like_response = ['success' => false, 'message' => 'Unable to update like.'];
  $shared_chat_messages = getSharedChatMessages();

  if ($message_id !== '' && $current_user_id !== '') {
    foreach ($shared_chat_messages as &$chat_message) {
      if ((string) ($chat_message['id'] ?? '') === $message_id) {
        if (!isset($chat_message['likes']) || !is_array($chat_message['likes'])) {
          $chat_message['likes'] = [];
        }
        $like_index = array_search($current_user_id, array_map('strval', $chat_message['likes']), true);
        if ($like_index === false) {
          $chat_message['likes'][] = $current_user_id;
          $liked = true;
        } else {
          unset($chat_message['likes'][$like_index]);
          $chat_message['likes'] = array_values($chat_message['likes']);
          $liked = false;
        }
        $like_response = ['success' => true, 'liked' => $liked, 'count' => count($chat_message['likes'])];
        break;
      }
    }
    unset($chat_message);
    saveSharedChatMessages($shared_chat_messages);
    $_SESSION['chat_messages'] = $shared_chat_messages;
  }

  session_write_close();
  echo json_encode($like_response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
  exit();
}

if (isset($_POST['ajax']) && $_POST['ajax'] == '1' && isset($_POST['send_message'])) {
  header('Content-Type: application/json; charset=UTF-8');
    
    $message = normalizeChatEncoding(trim($_POST['message'] ?? ''));
    $reply_to = normalizeChatEncoding(trim($_POST['reply_to'] ?? ''));
    $reply_quote = normalizeChatEncoding(trim($_POST['reply_quote'] ?? ''));
    $message_type = trim($_POST['message_type'] ?? 'text');
    $audio_url = '';
    $audio_mime = '';
    $attachment_url = '';
    $attachment_name = '';
    $attachment_mime = '';
    $response = ['success' => false, 'message' => ''];
    
    // Handle voice message
    if ($message_type === 'voice' && isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
        $audio_mime = mime_content_type($_FILES['audio_file']['tmp_name']) ?: 'audio/webm';
        $allowed_audio_mimes = ['audio/webm', 'video/webm', 'audio/ogg', 'application/ogg', 'audio/mp4', 'audio/mpeg', 'audio/wav'];
        if (in_array($audio_mime, $allowed_audio_mimes, true)) {
            if ($audio_mime === 'video/webm') {
                $audio_mime = 'audio/webm';
            } elseif ($audio_mime === 'application/ogg') {
                $audio_mime = 'audio/ogg';
            }
            $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $extension = $audio_mime === 'audio/ogg' ? 'ogg' : ($audio_mime === 'audio/mp4' ? 'mp4' : ($audio_mime === 'audio/mpeg' ? 'mp3' : ($audio_mime === 'audio/wav' ? 'wav' : 'webm')));
            $audio_filename = 'voice_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
            if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $upload_dir . $audio_filename)) {
                $audio_url = 'uploads/' . $audio_filename;
            }
        }
    }

      // Handle image, video, and document attachments.
      if (isset($_FILES['chat_file']) && $_FILES['chat_file']['error'] === UPLOAD_ERR_OK) {
        $max_file_size = 25 * 1024 * 1024;
        $allowed_file_mimes = [
          'image/jpeg', 'image/png', 'image/gif', 'image/webp',
          'video/mp4', 'video/webm', 'video/quicktime',
          'application/pdf', 'application/msword',
          'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
          'application/vnd.ms-excel',
          'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
          'text/plain', 'application/zip'
        ];
        $detected_mime = mime_content_type($_FILES['chat_file']['tmp_name']) ?: '';
        if ($_FILES['chat_file']['size'] <= $max_file_size && in_array($detected_mime, $allowed_file_mimes, true)) {
          $extension = strtolower(pathinfo($_FILES['chat_file']['name'], PATHINFO_EXTENSION));
          $safe_extension = preg_replace('/[^a-z0-9]+/i', '', $extension) ?: 'bin';
          $attachment_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'chat' . DIRECTORY_SEPARATOR;
          if (!is_dir($attachment_dir)) {
            mkdir($attachment_dir, 0777, true);
          }
          $stored_name = 'chat_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $safe_extension;
          if (move_uploaded_file($_FILES['chat_file']['tmp_name'], $attachment_dir . $stored_name)) {
            $attachment_url = 'uploads/chat/' . $stored_name;
            $attachment_name = basename($_FILES['chat_file']['name']);
            $attachment_mime = $detected_mime;
          }
        }
      }
    
    // Check if we have a message to send (either text or voice)
    if (!empty($message) || ($message_type === 'voice' && !empty($audio_url)) || !empty($attachment_url)) {
        // Get the user's avatar
        $user_avatar = !empty($user_data['profile_image']) ? $user_data['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($user_data['fullname']) . '&background=f5b042&color=0b2a3e&size=40';
        
        // Format the message with reply quote if replying
        $formatted_message = $message;
        if (!empty($reply_to) && !empty($reply_quote)) {
            $formatted_message = 'REPLY_TO:' . $reply_to . '|QUOTE:' . $reply_quote . '|MSG:' . $message;
        }
        
        // Add new message to session
        $new_message = [
          'id' => hash('sha256', (string) ($_SESSION['user_id'] ?? '') . '|' . microtime(true) . '|' . $formatted_message),
          'author_id' => (string) ($_SESSION['user_id'] ?? ''),
          'user' => $user_data['fullname'],
            'avatar' => $user_avatar,
            'message' => $formatted_message,
            'time' => date('g:i A'),
            'type' => $message_type,
            'reply_to' => $reply_to,
            'reply_quote' => $reply_quote,
            'audio_url' => $audio_url,
            'audio_mime' => $audio_mime,
            'attachment_url' => $attachment_url,
            'attachment_name' => $attachment_name,
            'attachment_mime' => $attachment_mime,
            'likes' => []
        ];
        
        $shared_chat_messages = getSharedChatMessages();
        $latest_sequence = 0;
        foreach ($shared_chat_messages as $existing_chat_message) {
          $latest_sequence = max($latest_sequence, (int) ($existing_chat_message['sequence'] ?? 0));
        }
        $shared_chat_messages[] = $new_message;
        $shared_chat_messages[array_key_last($shared_chat_messages)]['sequence'] = $latest_sequence + 1;
        saveSharedChatMessages($shared_chat_messages);
        $_SESSION['chat_messages'] = $shared_chat_messages;
        update_user($_SESSION['user_id'], ['last_read_chat_sequence' => $latest_sequence + 1]);
        
        $response['success'] = true;
        $response['message_count'] = count($_SESSION['chat_messages']);
        $response['message'] = $new_message;
        $response['html'] = renderChatMessage($new_message, $user_data['fullname']);
    } else {
        $response['message'] = 'Write a description or choose a valid attachment.';
    }
    
    session_write_close();
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit();
}

// Handle profile update with picture upload
$update_success = false;
$update_error = '';
$profile_collapsed = false;
$reply_to = '';
$reply_quote = '';
$profile_updated = false;
$upload_success = false;
$upload_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['ajax'])) {
    if (isset($_POST['update_profile']) || isset($_FILES['profile_picture'])) {
        $old_name = $user_data['fullname'];
        $user_data['fullname'] = $_POST['fullname'] ?? $user_data['fullname'];
        $user_data['email'] = $_POST['email'] ?? $user_data['email'];
        $user_data['phone'] = $_POST['phone'] ?? $user_data['phone'];
        $user_data['address'] = $_POST['address'] ?? $user_data['address'];
        $user_data['graduation_year'] = $_POST['graduation_year'] ?? $user_data['graduation_year'];
        $user_data['post_held'] = $_POST['post_held'] ?? $user_data['post_held'];
        $user_data['bio'] = $_POST['bio'] ?? $user_data['bio'];
        $update_success = true;
        $profile_collapsed = true;
        $profile_updated = true;
        
        // Handle profile picture upload
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['profile_picture']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $target_dir = 'uploads/';
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $new_filename = 'profile_' . time() . '_' . uniqid() . '.' . $ext;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                    $user_data['profile_image'] = $target_file;
                    $upload_success = true;
                } else {
                    $upload_error = 'Failed to upload image. Please check folder permissions.';
                }
            } else {
                $upload_error = 'Only JPG, PNG, and GIF files are allowed.';
            }
        }

        update_user($user['id'], [
            'fullname' => $user_data['fullname'],
            'email' => $user_data['email'],
            'phone' => $user_data['phone'],
            'address' => $user_data['address'],
            'graduation_year' => $user_data['graduation_year'],
            'post_held' => $user_data['post_held'],
            'bio' => $user_data['bio'],
            'profile_image' => $user_data['profile_image']
        ]);
        
        // Keep every shared chat record for this account in sync with the profile.
        $updated_avatar = !empty($user_data['profile_image'])
          ? $user_data['profile_image']
          : 'https://ui-avatars.com/api/?name=' . urlencode($user_data['fullname']) . '&background=f5b042&color=0b2a3e&size=40';
        $shared_chat_messages = getSharedChatMessages();
        foreach ($shared_chat_messages as &$msg) {
          $belongs_to_user = (string) ($msg['author_id'] ?? '') === (string) $user['id']
            || ((string) ($msg['author_id'] ?? '') === '' && ($msg['user'] ?? '') === $old_name);
          if ($belongs_to_user) {
            $msg['author_id'] = (string) $user['id'];
            $msg['user'] = $user_data['fullname'];
            $msg['avatar'] = $updated_avatar;
          }
        }
        unset($msg);
        saveSharedChatMessages($shared_chat_messages);
        $_SESSION['chat_messages'] = $shared_chat_messages;
        $chat_messages = $shared_chat_messages;
        
        // Redirect to prevent form resubmission and show updated profile
        header("Location: dashboard.php?updated=1");
        exit();
    } elseif (isset($_POST['toggle_profile'])) {
        // Toggle profile visibility
        $profile_collapsed = !isset($_POST['profile_visible']) || $_POST['profile_visible'] == '0';
    }
}

// Check if profile was just updated
if (isset($_GET['updated']) && $_GET['updated'] == '1') {
    $update_success = true;
    $profile_collapsed = true;
    $profile_updated = true;
}

// Determine profile visibility
$profile_visible = !$profile_collapsed;

// Check if we have a reply target from GET
if (isset($_GET['reply']) && !empty($_GET['reply'])) {
    $reply_to = htmlspecialchars($_GET['reply']);
}

// Get updated avatar URL
$avatar_url = !empty($user_data['profile_image']) ? $user_data['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($user_data['fullname']) . '&background=f5b042&color=0b2a3e&size=100';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
  <link rel="stylesheet" href="site-animations.css?v=2" />
  <script src="site-animations.js?v=3" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard · Sciencesem Old boys association</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Font (Inter) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    body { background: linear-gradient(180deg, #f5f8fc 0%, #edf2f8 100%); }

    .navbar-custom {
      background: rgba(11,42,62,0.97);
      backdrop-filter: blur(12px);
      border-bottom: 3px solid #f5b042;
      padding: 0.6rem 0;
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    }
    .navbar-custom .navbar-brand {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      text-decoration: none;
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
      color: rgba(255,255,255,0.75) !important;
      font-weight: 500;
      font-size: 0.85rem;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: all 0.25s ease;
    }
    .navbar-custom .nav-link:hover {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.08);
    }
    .navbar-custom .nav-link.active {
      color: #f5b042 !important;
      background: rgba(245,176,66,0.12);
    }
    .badge-gold {
      background: #fff2d8;
      color: #73500f;
      border: 1px solid #f3d9a5;
      font-weight: 700;
      padding: 0.35rem 0.8rem;
      border-radius: 60px;
      font-size: 0.72rem;
    }

    .dashboard-wrapper {
      margin-top: 84px;
      padding-bottom: 2.5rem;
    }

    .welcome-card {
      background: linear-gradient(120deg, #0b2a3e 0%, #0d6efd 100%);
      border-radius: 24px;
      padding: 2rem 2.4rem;
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.12);
      margin-bottom: 2.5rem;
      box-shadow: 0 18px 42px rgba(13, 110, 253, 0.18);
      position: relative;
      overflow: hidden;
    }
    .welcome-card::after {
      position: absolute;
      top: -9rem;
      right: -5rem;
      width: 22rem;
      height: 22rem;
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 68%);
      content: '';
      pointer-events: none;
    }
    .welcome-card > .row {
      position: relative;
      z-index: 1;
    }
    .welcome-card .welcome-avatar {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      border: 3px solid rgba(245,176,66,0.4);
      overflow: hidden;
      flex-shrink: 0;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .welcome-card .welcome-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .welcome-card .welcome-text h2 {
      font-weight: 800;
      margin-bottom: 0.15rem;
      font-size: 1.6rem;
    }
    .welcome-card .welcome-text .sub {
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.95rem;
    }
    .welcome-card .badge-gold {
      background: rgba(245, 176, 66, 0.14);
      border-color: rgba(255, 209, 125, 0.28);
      color: #ffdda0;
    }

    .stat-dashboard {
      display: grid;
      grid-template-columns: 50px minmax(0, 1fr);
      grid-template-rows: auto auto;
      grid-template-areas: "icon number" "icon label";
      align-items: center;
      column-gap: 1rem;
      position: relative;
      background: white;
      border: 1px solid #e2eaf1;
      border-radius: 20px;
      padding: 1.2rem 1.35rem;
      box-shadow: 0 8px 24px rgba(11, 42, 62, 0.05);
      transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
      height: 100%;
      min-height: 104px;
    }
    .stat-dashboard:hover {
      transform: translateY(-4px);
      border-color: #cfdae4;
      box-shadow: 0 16px 32px rgba(11, 42, 62, 0.1);
    }
    .stat-dashboard .stat-icon {
      grid-area: icon;
      width: 50px;
      height: 50px;
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin: 0;
    }
    .stat-dashboard .gold-bg {
      background: rgba(245, 176, 66, 0.16);
      color: #9a6410;
    }
    .stat-dashboard .blue-bg {
      background: rgba(13, 110, 253, 0.12);
      color: #0d6efd;
    }
    .stat-dashboard .green-bg {
      background: rgba(25, 135, 84, 0.12);
      color: #198754;
    }
    .stat-dashboard .purple-bg {
      background: rgba(111, 66, 193, 0.12);
      color: #6f42c1;
    }
    .stat-dashboard .stat-number {
      grid-area: number;
      align-self: end;
      display: block;
      color: #0b2a3e;
      font-size: 1.65rem;
      font-weight: 800;
      line-height: 1.1;
    }
    .stat-dashboard .stat-label {
      grid-area: label;
      align-self: start;
      display: block;
      color: #718191;
      font-size: 0.8rem;
      font-weight: 600;
      line-height: 1.35;
    }

    .profile-card {
      --card-accent: #0d6efd;
      --card-tint: #edf4ff;
      background: white;
      border-radius: 22px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(11, 42, 62, 0.06);
      border: 1px solid #e2eaf1;
      margin-bottom: 2rem;
      transition: box-shadow 220ms ease, border-color 220ms ease;
    }
    .alumni-card {
      --card-accent: #198754;
      --card-tint: #eaf7ef;
    }
    .profile-card:hover {
      border-color: #d3dee8;
      box-shadow: 0 16px 36px rgba(11, 42, 62, 0.09);
    }
    .profile-card > .profile-card-heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin: -2rem -2rem 1.5rem !important;
      padding: 1.1rem 2rem;
      border-bottom: 1px solid rgba(11, 42, 62, 0.08);
      border-radius: 22px 22px 0 0;
      background: linear-gradient(100deg, var(--card-tint), #ffffff 90%);
    }
    .profile-card-heading h5 {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      color: #17324b;
      font-size: 1.05rem;
    }
    .profile-card-heading .dashboard-title-icon {
      display: inline-flex;
      width: 36px;
      height: 36px;
      flex: 0 0 36px;
      align-items: center;
      justify-content: center;
      margin: 0 !important;
      border: 1px solid rgba(13, 110, 253, 0.12);
      border-radius: 11px;
      background: rgba(13, 110, 253, 0.1);
      color: var(--card-accent);
      font-size: 1rem;
    }
    .alumni-card .dashboard-title-icon {
      border-color: rgba(25, 135, 84, 0.14);
      background: rgba(25, 135, 84, 0.11);
    }
    .alumni-card .profile-card-heading {
      border-bottom-color: rgba(25, 135, 84, 0.13);
    }
    .alumni-card .online-count-badge {
      background: #d1e7dd;
      border-color: #badbcc;
      color: #0f5132;
    }
    .alumni-card .alumni-item .alumni-avatar {
      border-color: rgba(25, 135, 84, 0.22);
    }
    .alumni-card .online-count-badge {
      padding: 0.35rem 0.65rem;
      font-size: 0.68rem;
    }
    .profile-card .profile-image {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      background: linear-gradient(135deg, #e9edf2, #d5dce6);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      font-weight: 700;
      color: #1a4b6d;
      margin: 0 auto 1rem;
      border: 4px solid rgba(13, 110, 253, 0.28);
      overflow: hidden;
      box-shadow: 0 8px 30px rgba(13, 110, 253, 0.12);
    }
    .profile-card .profile-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .profile-card .form-control {
      border-radius: 14px;
      padding: 0.7rem 1.1rem;
      border: 1.5px solid #e9edf2;
      transition: 0.25s;
      background: #fafbfc;
      font-size: 0.9rem;
    }
    .profile-card .form-control:focus {
      border-color: #86b7fe;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.18);
      background: white;
    }
    .profile-card .form-label {
      font-weight: 600;
      font-size: 0.85rem;
      color: #1a2a3a;
      margin-bottom: 0.4rem;
    }
    .profile-card .btn-save {
      background: #0d6efd;
      border: none;
      color: #ffffff;
      font-weight: 700;
      padding: 0.7rem 2.5rem;
      border-radius: 60px;
      transition: all 0.3s ease;
      font-size: 0.9rem;
    }
    .profile-card .btn-save:hover {
      background: #0b5ed7;
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(13, 110, 253, 0.25);
    }
    .profile-card .btn-toggle {
      background: #f7f9fc;
      border: 1px solid #dfe7ee;
      color: #4a5a6a;
      border-radius: 60px;
      padding: 0.4rem 1.2rem;
      font-size: 0.8rem;
      transition: all 0.3s ease;
      font-weight: 500;
    }
    .profile-card .btn-toggle:hover {
      border-color: var(--card-accent);
      color: var(--card-accent);
      background: var(--card-tint);
    }
    .profile-card .btn-outline-gold {
      border: 2px solid #f5b042;
      color: #0b2a3e;
      border-radius: 60px;
      padding: 0.25rem 1.2rem;
      font-size: 0.75rem;
      font-weight: 600;
      transition: all 0.3s ease;
      background: transparent;
    }

    .alumni-list {
      max-height: 220px;
      overflow-y: auto;
    }
    .alumni-members-collapse {
      max-height: 220px;
      opacity: 1;
      overflow: hidden;
      transition: max-height 0.35s ease, opacity 0.25s ease;
    }
    .alumni-members-collapse.collapsed {
      max-height: 0;
      opacity: 0;
    }
    .alumni-list::-webkit-scrollbar {
      width: 4px;
    }
    .alumni-list::-webkit-scrollbar-track {
      background: #e9edf2;
      border-radius: 10px;
    }
    .alumni-list::-webkit-scrollbar-thumb {
      background: #f5b042;
      border-radius: 10px;
    }
    .alumni-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 0.7rem 0.8rem;
      border: 1px solid transparent;
      border-radius: 14px;
      transition: all 0.2s ease;
    }
    .alumni-item:hover {
      border-color: #e6edf3;
      background: #f7f9fc;
    }
    .alumni-item .alumni-avatar {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      border: 2px solid #e9edf2;
    }
    .alumni-item .alumni-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .alumni-item .alumni-info .name {
      font-weight: 600;
      font-size: 0.9rem;
      color: #0b2a3e;
    }
    .alumni-item .alumni-info .grad {
      font-size: 0.7rem;
      color: #6c7a8a;
    }
    .alumni-item .status-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-left: auto;
      border: 2px solid white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .alumni-item .status-dot.online {
      background: #28a745;
    }
    .alumni-item .status-dot.offline {
      background: #adb5bd;
    }

    .chat-card {
      background: #ffffff;
      border: 1px solid #e2eaf1;
      border-radius: 22px;
      padding: 0;
      height: 100%;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(11, 42, 62, 0.06);
      position: relative;
    }
    .chat-card .chat-header {
      background: #ffffff;
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid #edf1f5;
    }
    .chat-card .chat-messages {
      padding: 1.2rem 1.5rem;
      max-height: 380px;
      overflow-y: auto;
      background: #f6f8fb;
    }
    .chat-card .chat-messages::-webkit-scrollbar {
      width: 4px;
    }
    .chat-card .chat-messages::-webkit-scrollbar-track {
      background: #e9edf2;
      border-radius: 10px;
    }
    .chat-card .chat-messages::-webkit-scrollbar-thumb {
      background: #f5b042;
      border-radius: 10px;
    }
    .chat-card .chat-footer {
      background: #ffffff;
      padding: 0.9rem 1.2rem;
      border-top: 1px solid #edf1f5;
      position: relative;
    }

    .chat-message {
      display: flex;
      gap: 12px;
      margin-bottom: 0.8rem;
      align-items: flex-start;
      animation: fadeInMessage 0.3s ease;
      cursor: pointer;
      position: relative;
    }
    .chat-message:hover .reply-badge {
      opacity: 1;
    }
    .chat-message .msg-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      border: 2px solid #e9edf2;
    }
    .chat-message .msg-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .chat-message .msg-content {
      flex: 1;
      max-width: 80%;
    }
    .chat-message .msg-user {
      font-weight: 700;
      font-size: 0.85rem;
      color: #0b2a3e;
      display: inline-block;
      margin-right: 4px;
    }
    .chat-message .msg-time {
      font-size: 0.65rem;
      color: #a0aab8;
    }
    .chat-message .msg-bubble {
      background: #ffffff;
      padding: 0.7rem 1rem;
      border-radius: 16px 16px 16px 4px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.04);
      word-wrap: break-word;
      position: relative;
      margin-top: 2px;
      border: 1px solid rgba(0,0,0,0.04);
    }
    .chat-message .msg-bubble .msg-text {
      color: #1a2a3a;
      font-size: 0.9rem;
      margin-bottom: 0;
      line-height: 1.5;
    }
    .chat-attachment {
      display: block;
      margin-bottom: 0.55rem;
    }
    .chat-attachment img,
    .chat-attachment-video {
      display: block;
      width: min(100%, 320px);
      max-height: 260px;
      object-fit: cover;
      border-radius: 10px;
    }
    .chat-document {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      width: fit-content;
      max-width: 100%;
      margin-bottom: 0.55rem;
      padding: 0.6rem 0.75rem;
      border-radius: 8px;
      background: rgba(11,42,62,0.07);
      color: #0b2a3e;
      text-decoration: none;
      overflow-wrap: anywhere;
    }
    .chat-document:hover {
      background: rgba(245,176,66,0.22);
      color: #0b2a3e;
    }
    .chat-document i {
      color: #f5b042;
      font-size: 1.25rem;
    }
    .chat-message .msg-bubble .msg-text .mention {
      color: #f5b042;
      font-weight: 600;
    }
    .chat-actions {
      display: flex;
      align-items: center;
      gap: 0.35rem;
      margin-top: 0.35rem;
    }
    .chat-action {
      border: 0;
      background: transparent;
      color: #7b8794;
      font-size: 0.72rem;
      padding: 0.15rem 0.35rem;
      cursor: pointer;
      transition: color 0.2s ease, background 0.2s ease;
      border-radius: 6px;
    }
    .chat-action:hover,
    .chat-action:focus-visible {
      color: #0b2a3e;
      background: rgba(245,176,66,0.15);
      outline: none;
    }
    .like-button.liked {
      color: #d94b62;
    }
    .chat-message.message-current .chat-actions {
      justify-content: flex-end;
    }

    .chat-message.message-current {
      flex-direction: row-reverse;
    }
    .chat-message.message-current .msg-content {
      text-align: right;
    }
    .chat-message.message-current .msg-bubble {
      background: #fce8b2;
      border-color: #f5b042;
      border-radius: 16px 16px 4px 16px;
      color: #0b2a3e;
    }
    .chat-message.message-current .msg-bubble .msg-text {
      color: #0b2a3e;
    }
    .chat-message.message-current .msg-avatar {
      border-color: #f5b042;
    }

    .chat-message.message-other .msg-bubble {
      background: #ffffff;
      border-color: rgba(0,0,0,0.04);
      border-radius: 16px 16px 16px 4px;
    }
    .chat-message.reply-target {
      padding: 0.35rem;
      margin-left: -0.35rem;
      margin-right: -0.35rem;
      border-radius: 10px;
      background: rgba(245,176,66,0.16);
      box-shadow: 0 0 0 1px rgba(245,176,66,0.35);
    }

    .chat-message .reply-badge {
      position: absolute;
      top: 4px;
      right: 4px;
      font-size: 0.55rem;
      color: #f5b042;
      opacity: 0;
      transition: opacity 0.3s ease;
      background: rgba(255,255,255,0.9);
      padding: 2px 8px;
      border-radius: 12px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .chat-message.message-current .reply-badge {
      right: auto;
      left: 4px;
    }

    @keyframes fadeInMessage {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .voice-note {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 2px 0;
    }
    .voice-play-btn {
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      font-size: 1.5rem;
      color: #f5b042;
      transition: transform 0.2s ease;
    }
    .voice-play-btn:hover {
      transform: scale(1.1);
    }
    .voice-play-btn.playing {
      color: #28a745;
    }
    .voice-waveform {
      display: flex;
      align-items: center;
      gap: 3px;
      height: 28px;
    }
    .voice-waveform span {
      display: block;
      width: 3px;
      background: #1a4b6d;
      border-radius: 2px;
      animation: waveform 1.2s ease-in-out infinite;
    }
    .voice-waveform span:nth-child(1) { height: 10px; animation-delay: 0s; }
    .voice-waveform span:nth-child(2) { height: 18px; animation-delay: 0.1s; }
    .voice-waveform span:nth-child(3) { height: 22px; animation-delay: 0.2s; }
    .voice-waveform span:nth-child(4) { height: 16px; animation-delay: 0.3s; }
    .voice-waveform span:nth-child(5) { height: 24px; animation-delay: 0.4s; }
    .voice-waveform span:nth-child(6) { height: 20px; animation-delay: 0.5s; }
    .voice-waveform span:nth-child(7) { height: 14px; animation-delay: 0.6s; }
    .voice-waveform span:nth-child(8) { height: 26px; animation-delay: 0.7s; }
    .voice-waveform span:nth-child(9) { height: 18px; animation-delay: 0.8s; }
    .voice-waveform span:nth-child(10) { height: 12px; animation-delay: 0.9s; }
    .voice-waveform span:nth-child(11) { height: 22px; animation-delay: 1.0s; }
    .voice-waveform span:nth-child(12) { height: 16px; animation-delay: 1.1s; }
    .voice-waveform span:nth-child(13) { height: 20px; animation-delay: 0.15s; }
    .voice-waveform span:nth-child(14) { height: 10px; animation-delay: 0.25s; }
    .voice-waveform span:nth-child(15) { height: 24px; animation-delay: 0.35s; }
    .voice-waveform span:nth-child(16) { height: 14px; animation-delay: 0.45s; }
    .voice-duration {
      font-size: 0.75rem;
      color: #6c7a8a;
      margin-left: auto;
      font-weight: 500;
    }

    @keyframes waveform {
      0%, 100% { transform: scaleY(0.4); }
      50% { transform: scaleY(1); }
    }

    .btn-voice {
      background: transparent;
      border: none;
      padding: 0 0.5rem;
      font-size: 1.3rem;
      cursor: pointer;
      transition: all 0.2s ease;
      color: #6c7a8a;
      position: relative;
      border-radius: 50%;
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .btn-voice:hover {
      background: rgba(220, 53, 69, 0.08);
      color: #dc3545;
    }
    .btn-voice.recording {
      color: #dc3545;
      background: rgba(220, 53, 69, 0.12);
      animation: pulse 1s infinite;
    }
    .btn-voice.recording::after {
      content: '';
      position: absolute;
      top: 4px;
      right: 4px;
      width: 8px;
      height: 8px;
      background: #dc3545;
      border-radius: 50%;
      animation: pulse-dot 1s infinite;
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    @keyframes pulse-dot {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.3; }
    }

    .recording-timer {
      display: none;
      font-size: 0.75rem;
      color: #dc3545;
      font-weight: 600;
      margin-left: 0.3rem;
    }
    .recording-timer.active {
      display: inline-block;
    }
    .btn-cancel-voice {
      display: none;
      border: none;
      background: transparent;
      color: #dc3545;
      padding: 0.35rem;
      cursor: pointer;
      font-size: 1rem;
      border-radius: 50%;
    }
    .btn-cancel-voice.show { display: inline-flex; align-items: center; justify-content: center; }
    .btn-cancel-voice:hover { background: rgba(220, 53, 69, 0.1); }

    .reply-indicator {
      display: none;
      padding: 0.6rem 0.8rem;
      background: rgba(245,176,66,0.08);
      border-radius: 10px;
      margin-bottom: 0.5rem;
      font-size: 0.8rem;
      color: #0b2a3e;
      border: 1px solid rgba(245,176,66,0.12);
    }
    .reply-indicator.show {
      display: block;
    }
    .reply-indicator .cancel-reply {
      cursor: pointer;
      color: #dc3545;
      font-weight: 600;
      margin-left: 0.5rem;
    }
    .reply-quote {
      background: rgba(255,255,255,0.6);
      padding: 0.4rem 0.7rem;
      border-radius: 8px;
      margin-top: 0.3rem;
      font-style: italic;
      color: #4a5a6a;
      font-size: 0.8rem;
      border-left: 3px solid #f5b042;
      word-wrap: break-word;
    }
    .reply-quote .quote-author {
      font-weight: 600;
      color: #0b2a3e;
      font-style: normal;
    }

    /* Reply quote block in messages */
    .reply-quote-block {
      background: rgba(245,176,66,0.08);
      border-left: 3px solid #f5b042;
      padding: 0.4rem 0.7rem;
      border-radius: 4px;
      margin-bottom: 0.4rem;
    }
    .reply-quote-block .reply-quote-author {
      font-weight: 600;
      font-size: 0.75rem;
      color: #0b2a3e;
      margin-bottom: 0.1rem;
    }
    .reply-quote-block .reply-quote-text {
      font-size: 0.8rem;
      color: #4a5a6a;
      font-style: italic;
      word-wrap: break-word;
    }
    .reply-separator {
      height: 1px;
      background: rgba(0,0,0,0.06);
      margin: 0.3rem 0 0.5rem 0;
    }

    .chat-input-wrapper {
      display: flex;
      align-items: center;
      gap: 6px;
      background: white;
      border-radius: 16px;
      padding: 4px 6px;
      border: 1.5px solid #e9edf2;
      transition: 0.25s;
      position: relative;
    }
    .chat-input-wrapper:focus-within {
      border-color: #f5b042;
      box-shadow: 0 0 0 5px rgba(245,176,66,0.08);
    }
    .chat-input-wrapper input {
      border: none;
      padding: 0.6rem 0.5rem;
      background: transparent;
      font-size: 0.9rem;
      flex: 1;
      outline: none;
    }
    .chat-input-wrapper .btn-send {
      background: #f5b042;
      border: none;
      color: #0b2a3e;
      padding: 0.5rem 1.2rem;
      font-weight: 700;
      transition: all 0.3s ease;
      font-size: 0.85rem;
      border-radius: 12px;
    }
    .chat-input-wrapper .btn-send:hover {
      background: #ffc107;
      transform: translateY(-1px);
    }
    .chat-input-wrapper .btn-emoji,
    .chat-input-wrapper .btn-voice {
      background: transparent;
      border: none;
      padding: 0 0.3rem;
      font-size: 1.2rem;
      cursor: pointer;
      transition: all 0.2s ease;
      color: #6c7a8a;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .chat-input-wrapper .btn-emoji:hover,
    .chat-input-wrapper .btn-voice:hover {
      background: rgba(245,176,66,0.08);
      color: #f5b042;
    }

    .emoji-picker {
      display: none;
      position: absolute;
      bottom: 75px;
      left: 10px;
      background: white;
      border-radius: 20px;
      padding: 1rem;
      box-shadow: 0 12px 40px rgba(0,0,0,0.18);
      border: 1px solid #e9edf2;
      max-width: 320px;
      width: 100%;
      z-index: 100;
    }
    .emoji-picker.show {
      display: block;
    }
    .emoji-picker .emoji-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.8rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid #e9edf2;
    }
    .emoji-picker .emoji-header span {
      font-weight: 600;
      font-size: 0.85rem;
      color: #0b2a3e;
    }
    .emoji-picker .emoji-header .close-emoji {
      cursor: pointer;
      color: #6c7a8a;
      font-size: 1.2rem;
      transition: color 0.2s ease;
    }
    .emoji-picker .emoji-header .close-emoji:hover {
      color: #dc3545;
    }
    .emoji-grid {
      display: grid;
      grid-template-columns: repeat(8, 1fr);
      gap: 4px;
      max-height: 200px;
      overflow-y: auto;
    }
    .emoji-grid::-webkit-scrollbar {
      width: 4px;
    }
    .emoji-grid::-webkit-scrollbar-track {
      background: #e9edf2;
      border-radius: 10px;
    }
    .emoji-grid::-webkit-scrollbar-thumb {
      background: #f5b042;
      border-radius: 10px;
    }
    .emoji-item {
      font-size: 1.6rem;
      cursor: pointer;
      padding: 4px;
      border-radius: 8px;
      transition: all 0.2s ease;
      text-align: center;
    }
    .emoji-item:hover {
      background: rgba(245,176,66,0.12);
      transform: scale(1.2);
    }

    .emoji-tabs {
      display: flex;
      gap: 4px;
      margin-bottom: 0.8rem;
      flex-wrap: wrap;
    }
    .emoji-tabs .tab {
      padding: 4px 10px;
      border-radius: 12px;
      border: none;
      background: transparent;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .emoji-tabs .tab:hover {
      background: rgba(245,176,66,0.1);
    }
    .emoji-tabs .tab.active {
      background: rgba(245,176,66,0.15);
    }

    .profile-collapse {
      transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      overflow: hidden;
    }
    .profile-collapse.collapsed {
      max-height: 0 !important;
      padding: 0 !important;
      margin: 0 !important;
      opacity: 0;
    }
    .profile-collapse:not(.collapsed) {
      max-height: 2500px;
      opacity: 1;
    }

    .scroll-top-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: #f5b042;
      color: #0b2a3e;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(245,176,66,0.3);
      transition: all 0.3s ease;
      opacity: 0;
      visibility: hidden;
      z-index: 999;
    }
    .scroll-top-btn:hover {
      background: #ffc107;
      transform: translateY(-4px);
    }
    .scroll-top-btn.show {
      opacity: 1;
      visibility: visible;
    }

    .footer {
      background: #0b2a3e;
      color: #b6cdde;
      margin-top: 2.5rem;
      padding: 2.5rem 0 1.5rem;
    }
    .footer a { color: #f5b042; text-decoration: none; transition: 0.2s; }
    .footer a:hover { color: #ffc107; text-decoration: underline; }

    .profile-pic-upload {
      position: relative;
      display: inline-block;
    }
    .profile-pic-upload input[type="file"] {
      position: absolute;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
      top: 0;
      left: 0;
    }

    .toast-notification {
      position: fixed;
      top: 90px;
      right: 20px;
      z-index: 9999;
      min-width: 300px;
      background: white;
      border-radius: 16px;
      padding: 1rem 1.5rem;
      box-shadow: 0 12px 40px rgba(0,0,0,0.15);
      border-left: 5px solid #28a745;
      transform: translateX(120%);
      transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .toast-notification.show {
      transform: translateX(0);
    }
    .toast-notification .toast-icon {
      color: #28a745;
      font-size: 1.5rem;
      margin-right: 10px;
    }

    /* Mobile Responsive Adjustments */
    @media (max-width: 992px) {
      .welcome-card { padding: 1.8rem 2rem; }
      .chat-message .msg-content { max-width: 85%; }
    }

    @media (max-width: 768px) {
      .dashboard-wrapper { margin-top: 74px; }
      .welcome-card { padding: 1.5rem; border-radius: 22px; }
      .welcome-card .welcome-avatar { width: 56px; height: 56px; }
      .welcome-card .welcome-text h2 { font-size: 1.2rem; }
      .welcome-card .welcome-text { min-width: 0; }
      .welcome-card .welcome-text .sub { font-size: 0.8rem; }
      .profile-card { padding: 1.5rem; border-radius: 20px; }
      .profile-card > .profile-card-heading {
        margin: -1.5rem -1.5rem 1.25rem !important;
        padding: 1rem 1.5rem;
        border-radius: 20px 20px 0 0;
      }
      .chat-card { border-radius: 20px; }
      .chat-card .chat-messages { padding: 1rem; max-height: 300px; }
      .stat-dashboard { padding: 1rem; }
      .stat-dashboard .stat-number { font-size: 1.5rem; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.95rem; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { font-size: 0.4rem; }
      .navbar-custom .navbar-brand .logo-icon { width: 32px; height: 32px; }
      .chat-message .msg-avatar { width: 32px; height: 32px; }
      .chat-message .msg-content { max-width: 85%; }
      .emoji-picker { max-width: 280px; left: 5px; bottom: 70px; }
      .emoji-grid { grid-template-columns: repeat(7, 1fr); }
      .profile-card .profile-image { width: 80px; height: 80px; font-size: 2.2rem; }
      .reply-quote-block .reply-quote-text { font-size: 0.75rem; }
      .chat-message .msg-bubble { padding: 0.6rem 0.8rem; }
      .chat-message .msg-bubble .msg-text { font-size: 0.85rem; }
    }

    @media (max-width: 576px) {
      .dashboard-wrapper { margin-top: 66px; }
      .welcome-card { padding: 1.2rem; border-radius: 18px; }
      .welcome-card .welcome-avatar { width: 44px; height: 44px; }
      .welcome-card .welcome-text h2 { font-size: 1rem; }
      .welcome-card .row { gap: 1rem; }
      .welcome-card .col-md-8 {
        width: 100%;
        gap: 0.75rem !important;
        align-items: flex-start !important;
      }
      .welcome-card .col-md-4 {
        width: 100%;
        margin-top: 0 !important;
        text-align: left !important;
      }
      .welcome-card .badge-gold {
        display: inline-block;
        margin: 0.2rem 0.35rem 0.2rem 0;
      }
      .profile-card { padding: 1rem; border-radius: 18px; }
      .profile-card > .profile-card-heading {
        margin: -1rem -1rem 1rem !important;
        padding: 0.9rem 1rem;
        border-radius: 18px 18px 0 0;
      }
      .alumni-card .profile-card-heading { flex-wrap: wrap; }
      .alumni-card .profile-card-heading > .d-flex { margin-left: auto; }
      .chat-card { border-radius: 18px; }
      .chat-card .chat-messages { padding: 0.8rem; max-height: 250px; }
      .stat-dashboard {
        grid-template-columns: 42px minmax(0, 1fr);
        column-gap: 0.65rem;
        min-height: 84px;
        padding: 0.8rem;
      }
      .stat-dashboard .stat-icon { width: 42px; height: 42px; border-radius: 13px; font-size: 1.2rem; }
      .stat-dashboard .stat-number { font-size: 1.2rem; }
      .stat-dashboard .stat-label { font-size: 0.7rem; }
      .navbar-custom .navbar-brand .logo-text .logo-sub { display: inline; font-size: 0.4rem; }
      .navbar-custom .navbar-brand .logo-text .logo-main { font-size: 0.85rem; }
      .navbar-custom .navbar-brand .logo-icon { width: 28px; height: 28px; }
      .profile-card .profile-image { width: 70px; height: 70px; font-size: 1.8rem; }
      .chat-message .msg-avatar { width: 28px; height: 28px; }
      .chat-message .msg-content { max-width: 90%; }
      .chat-message .msg-bubble { padding: 0.5rem 0.7rem; }
      .chat-message .msg-bubble .msg-text { font-size: 0.8rem; }
      .scroll-top-btn { width: 40px; height: 40px; font-size: 1.2rem; bottom: 20px; right: 20px; }
      .emoji-picker { max-width: 250px; padding: 0.8rem; left: 5px; bottom: 65px; }
      .emoji-grid { grid-template-columns: repeat(6, 1fr); }
      .emoji-item { font-size: 1.3rem; }
      .chat-input-wrapper input { font-size: 0.8rem; padding: 0.5rem 0.3rem; }
      .chat-input-wrapper .btn-send { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
      .chat-input-wrapper .btn-emoji,
      .chat-input-wrapper .btn-voice { font-size: 1rem; width: 30px; height: 30px; }
      .toast-notification { min-width: 280px; top: 80px; right: 10px; padding: 0.8rem 1rem; }
      .reply-indicator { font-size: 0.75rem; padding: 0.4rem 0.6rem; }
      .reply-quote { font-size: 0.7rem; padding: 0.3rem 0.5rem; }
      .reply-quote-block .reply-quote-text { font-size: 0.7rem; }
      .reply-quote-block .reply-quote-author { font-size: 0.7rem; }
      .chat-message .msg-user { font-size: 0.8rem; }
      .chat-message .msg-time { font-size: 0.6rem; }
      .chat-message .reply-badge { font-size: 0.5rem; padding: 1px 6px; }
    }

    /* Extra small devices */
    @media (max-width: 400px) {
      .chat-message .msg-content { max-width: 95%; }
      .chat-input-wrapper .btn-send { padding: 0.3rem 0.6rem; font-size: 0.75rem; }
      .chat-input-wrapper .btn-emoji,
      .chat-input-wrapper .btn-voice { width: 26px; height: 26px; font-size: 0.9rem; }
      .chat-input-wrapper input { font-size: 0.75rem; padding: 0.4rem 0.2rem; }
    }
  </style>
  <link rel="stylesheet" href="site-navbar.css?v=2" />
</head>
<body>

<!-- ========== TOAST NOTIFICATION ========== -->
<div class="toast-notification" id="toastNotification">
  <div class="d-flex align-items-center">
    <span class="toast-icon"><i class="bi bi-check-circle-fill"></i></span>
    <div>
      <strong id="toastTitle">Success!</strong>
      <p class="mb-0 small text-secondary" id="toastMessage">Profile updated successfully.</p>
    </div>
    <button type="button" class="btn-close ms-auto" onclick="dismissProfileToast()" aria-label="Dismiss"></button>
  </div>
</div>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">
      <span class="logo-icon">
        <img src="logo/logoo.png?v=20260826" alt="Sciencesem Old boys logo" style="background-color:#0b2a3e;" />
      </span>
      <span class="logo-text">
        <span class="logo-main">Sciencesem Old boys</span>
        <span class="logo-sub">Sciencesem Old boys association</span>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-fill me-1"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-building me-1"></i>Projects</a></li>
        <li class="nav-item">
          <a class="btn btn-logout" href="logout.php" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-weight: 500; border-radius: 60px; padding: 0.35rem 1.2rem; transition: all 0.25s ease; font-size: 0.78rem; text-decoration: none;">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ========== DASHBOARD ========== -->
<div class="dashboard-wrapper">
  <div class="container">

    <!-- Welcome Section -->
    <div class="welcome-card">
      <div class="row align-items-center">
        <div class="col-md-8 d-flex align-items-center gap-4">
          <div class="welcome-avatar">
            <img src="<?php echo $avatar_url; ?>" alt="<?php echo htmlspecialchars($user_data['fullname']); ?>" />
          </div>
          <div class="welcome-text">
            <h2><?php echo !empty($_SESSION['welcome_back']) ? 'Welcome back' : 'Welcome'; ?>, <?php echo htmlspecialchars($user_data['fullname']); ?></h2>
            <p class="sub"><i class="bi bi-calendar3 me-1"></i> Member since <?php echo $user_data['join_date']; ?> · 
              <span class="badge-gold"><i class="bi bi-star-fill me-1"></i>Alumni</span></p>
          </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
          <span class="badge-gold me-2"><i class="bi bi-heart-fill me-1"></i> <?php echo $user_data['donations']; ?> Donations</span>
          <span class="badge-gold"><i class="bi bi-trophy me-1"></i> <?php echo htmlspecialchars($user_data['post_held']); ?></span>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="stat-dashboard">
          <div class="stat-icon gold-bg"><i class="bi bi-people-fill"></i></div>
          <span class="stat-number"><?php echo $alumni_network_count; ?></span>
          <span class="stat-label">Alumni Network</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-dashboard">
          <div class="stat-icon blue-bg"><i class="bi bi-chat-dots-fill"></i></div>
          <span class="stat-number" id="messageCount"><?php echo $unread_message_count; ?></span>
          <span class="stat-label">Messages</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-dashboard">
          <div class="stat-icon green-bg"><i class="bi bi-heart-fill"></i></div>
          <span class="stat-number">$0</span>
          <span class="stat-label">Total Donated</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-dashboard">
          <div class="stat-icon purple-bg"><i class="bi bi-calendar-check-fill"></i></div>
          <span class="stat-number">3</span>
          <span class="stat-label">Events Attended</span>
        </div>
      </div>
    </div>

    <!-- Profile & Chat -->
    <div class="row g-4">
      <!-- Profile Section -->
      <div class="col-lg-6">
        <div class="profile-card profile-editor-card">
          <div class="profile-card-heading">
            <h5 class="fw-bold mb-0"><i class="bi bi-person-fill dashboard-title-icon"></i>My Profile</h5>
            <button class="btn btn-toggle" onclick="toggleProfile()">
              <i class="bi bi-chevron-<?php echo $profile_visible ? 'up' : 'down'; ?> me-1"></i>
              <?php echo $profile_visible ? 'Collapse' : 'Expand'; ?>
            </button>
          </div>

          <?php if ($update_success && $profile_updated): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i> Profile updated successfully!
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
            </div>
          <?php endif; ?>

          <?php if (!empty($upload_error)): ?>
            <div class="alert alert-danger rounded-4">
              <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($upload_error); ?>
            </div>
          <?php endif; ?>

          <!-- Profile Content (Collapsible) -->
          <div id="profileContent" class="profile-collapse <?php echo $profile_visible ? '' : 'collapsed'; ?>">
            <div class="text-center">
              <div class="profile-image">
                <img id="profileImagePreview" src="<?php echo $avatar_url; ?>" alt="<?php echo htmlspecialchars($user_data['fullname']); ?>" />
              </div>
            </div>

            <form method="POST" action="" enctype="multipart/form-data" id="profileForm">
              <div class="profile-pic-upload mb-3 text-center">
                <button class="btn btn-outline-gold btn-sm" type="button">
                  <i class="bi bi-camera me-1"></i> Choose Photo
                </button>
                <input type="file" name="profile_picture" accept="image/*" id="profilePictureInput" />
              </div>

              <input type="hidden" name="profile_visible" value="1" />
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user_data['fullname']); ?>" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['phone']); ?>" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Graduation Year</label>
                  <input type="number" name="graduation_year" class="form-control" value="<?php echo htmlspecialchars($user_data['graduation_year']); ?>" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Post / Role</label>
                  <input type="text" name="post_held" class="form-control" value="<?php echo htmlspecialchars($user_data['post_held']); ?>" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Address</label>
                  <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user_data['address']); ?>" />
                </div>
                <div class="col-12">
                  <label class="form-label">Bio / About</label>
                  <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($user_data['bio']); ?></textarea>
                </div>
              </div>
              <div class="mt-3">
                <button type="submit" name="update_profile" class="btn btn-save"><i class="bi bi-save me-2"></i>Save Changes</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Alumni List -->
        <div class="profile-card alumni-card">
          <div class="profile-card-heading">
            <h5 class="fw-bold mb-0"><i class="bi bi-people-fill dashboard-title-icon"></i>Alumni Members</h5>
            <div class="d-flex align-items-center gap-2">
              <span class="badge-gold online-count-badge" id="onlineCount"><?php echo $online_count; ?> online</span>
              <button type="button" class="btn btn-toggle" id="alumniToggle" onclick="toggleAlumniMembers()" aria-expanded="true" aria-controls="alumniMembersContent">
                <i class="bi bi-chevron-up me-1"></i> Collapse
              </button>
            </div>
          </div>
          <div class="alumni-list alumni-members-collapse" id="alumniMembersContent">
            <?php foreach ($alumni_list as $alumni): ?>
              <div class="alumni-item">
                <div class="alumni-avatar">
                  <img src="<?php echo $alumni['avatar']; ?>" alt="<?php echo $alumni['name']; ?>" />
                </div>
                <div class="alumni-info">
                  <div class="name"><?php echo $alumni['name']; ?></div>
                  <div class="grad">Class of <?php echo $alumni['graduation']; ?></div>
                </div>
                <div class="status-dot <?php echo $alumni['status']; ?>"></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Chat Section -->
      <div class="col-lg-6" id="chat-section">
        <div class="chat-card">
          <div class="chat-header">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="fw-bold mb-0"><i class="bi bi-chat-dots-fill me-2" style="color:#f5b042;"></i>Alumni Chat</h5>
                <span class="small text-secondary">
                  <i class="bi bi-circle-fill me-1" style="color:#28a745; font-size:0.5rem;"></i>
                  <span id="onlineCountHeader"><?php echo $online_count; ?></span> online
                </span>
              </div>
              <span class="badge-gold" style="font-size:0.6rem;">
                <i class="bi bi-people-fill me-1"></i> <?php echo count($alumni_list); ?>
              </span>
            </div>
          </div>

          <div class="chat-messages" id="chatMessages">
            <?php if (count($chat_messages) > 0): ?>
              <?php foreach ($chat_messages as $msg): ?>
                <?php echo renderChatMessage($msg, $user_data['fullname']); ?>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center text-secondary py-4">
                <i class="bi bi-chat-dots display-4 d-block mb-2" style="color:#dce3ec;"></i>
                <p class="mb-0">No messages yet. Start the conversation!</p>
              </div>
            <?php endif; ?>
          </div>

          <div class="chat-footer">
            <!-- Reply Indicator -->
            <div class="reply-indicator" id="replyIndicator">
              <i class="bi bi-reply-fill me-1" style="color:#f5b042;"></i>
              Replying to <strong id="replyTarget"></strong>
              <div class="reply-quote" id="replyQuote"></div>
              <span class="cancel-reply" onclick="cancelReply()">Cancel</span>
            </div>

            <!-- Chat Input with Emoji Picker inside -->
            <div class="chat-input-wrapper">
              <button type="button" class="btn-emoji" onclick="toggleEmojiPicker()" title="Add emoji">
                <i class="bi bi-emoji-smile"></i>
              </button>
              <form method="POST" action="" id="chatForm" style="flex:1; display:flex; align-items:center; gap:4px;">
                <input type="hidden" name="reply_to" id="replyToInput" value="" />
                <input type="hidden" name="reply_quote" id="replyQuoteInput" value="" />
                <input type="file" id="chatFileInput" accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip" hidden />
                <button type="button" class="btn-emoji" onclick="document.getElementById('chatFileInput').click()" title="Attach image, video, or document" aria-label="Attach image, video, or document">
                  <i class="bi bi-paperclip"></i>
                </button>
                <input type="text" name="message" id="chatInput" class="form-control" style="border:none; background:transparent; padding:0.5rem 0.3rem; font-size:0.9rem; flex:1; outline:none;" placeholder="Type your message..." autocomplete="off" />
                <button type="button" class="btn-voice" id="voiceBtn" onclick="toggleRecording()" title="Record voice message" aria-label="Record voice message">
                  <i class="bi bi-mic-fill"></i>
                  <span class="recording-timer" id="recordingTimer">0:00</span>
                </button>
                <button type="button" class="btn-cancel-voice" id="cancelVoiceBtn" onclick="cancelRecording()" title="Discard voice recording" aria-label="Discard voice recording">
                  <i class="bi bi-x-lg"></i>
                </button>
                <button type="button" class="btn btn-send" id="sendBtn" onclick="sendMessage()">
                  <i class="bi bi-send-fill"></i>
                </button>
              </form>

              <!-- Emoji Picker -->
              <div class="emoji-picker" id="emojiPicker">
                <div class="emoji-header">
                  <span><i class="bi bi-emoji-smile me-1"></i> Emojis</span>
                  <span class="close-emoji" onclick="toggleEmojiPicker()">&times;</span>
                </div>
                <div class="emoji-tabs">
                  <button class="tab active" onclick="switchEmojiTab(this, 'smileys')">😊</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'gestures')">👋</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'food')">🍕</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'activities')">⚽</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'travel')">✈️</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'objects')">💡</button>
                  <button class="tab" onclick="switchEmojiTab(this, 'symbols')">❤️</button>
                </div>
                <div class="emoji-grid" id="emojiGrid"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ========== SCROLL TO TOP BUTTON ========== -->
<button class="scroll-top-btn" id="scrollTopBtn" onclick="scrollToTop()">
  <i class="bi bi-arrow-up"></i>
</button>

<!-- ========== FOOTER ========== -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <h5 class="fw-bold text-white"><i class="bi bi-building me-2" style="color:#f5b042;"></i>Sciencesem Old boys association</h5>
        <p class="opacity-75">Rebuilding for the next generation. Established 1958.</p>
        <p class="opacity-75 small"><i class="bi bi-geo-alt me-1"></i> Sciencesem Old boys association<br>P.O.BOX, 127 Anara Isiala Mbano L.G.A Imo state Nigeria.</p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-white">Quick links</h6>
        <ul class="list-unstyled opacity-75" style="font-size:0.85rem;">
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
  // ============================================
  // EMOJI DATA
  // ============================================
  const emojis = {
    smileys: ['😊', '😄', '😁', '😍', '🥰', '😘', '😗', '😙', '😚', '🙂', '🤗', '🤩', '🤔', '🤨', '😐', '😑', '😶', '🙄', '😏', '😣', '😥', '😃', '🤐', '😓', '😪', '😫', '😴', '😌', '😛', '😜', '😝', '🤤', '😒', '😓', '😔', '😕', '🙃', '🤑', '😲', '☺️', '🙁', '😖', '😞', '😟', '😧', '😢', '😭', '😦', '😨', '😩', '😬', '🤯', '😳', '😰', '😱', '🥵', '🥶', '😳', '🤪', '😵', '😡', '😠', '🤬'],
    gestures: ['👋', '👌', '✊', '✌️', '🤛', '🤜', '👏', '🙌', '👐', '🤲', '🤝', '🙏', '✍️', '🤟', '🤘', '👌', '🤏', '🤞', '🖐️', '🖖', '👋', '🤙', '💪', '🦾', '🖐️', '✋', '👀', '👂', '👃', '👣', '🦴', '🦵', '💀', '☠️', '🗣️', '👤', '👥', '🫂', '👶', '👧', '🧒', '👦', '👩', '🧑', '👨', '👩‍🦰', '🧑‍🦰', '👨‍🦰', '👩‍🦱', '🧑‍🦱', '👨‍🦱'],
    food: ['🍕', '🍔', '🌭', '🥙', '🌮', '🌯', '🥚', '🧆', '🥩', '🍣', '🥘', '🍲', '🥣', '🥗', '🍿', '🧇', '🧂', '🥫', '🍱', '🍘', '🍙', '🍚', '🍛', '🍜', '🍝', '🍠', '🍢', '🍣', '🍤', '🍥', '🥮', '🍡', '🍦', '🍧', '🍨', '🍩', '🍪', '🎂', '🍰', '🧁', '🥧', '🍫', '🍬', '🍭', '🍮', '🍯', '🥛', '🫖', '🍵', '☕', '🫘', '🍶', '🍾', '🍷', '🍸', '🍹', '🍺', '🍻', '🥂', '🥃', '🥤', '🧃'],
    activities: ['⚽', '🏀', '🏈', '⚾', '🥎', '🎾', '🏐', '🏉', '🥏', '🎱', '🪀', '🏓', '🏸', '🏒', '🏑', '🥍', '🏏', '⛳', '🏹', '🎣', '🤿', '🥊', '🥋', '🎽', '🛹', '🛼', '🛷', '⛸️', '🥌', '🎿', '⛷️', '🏂', '🪂', '🏋️', '🤼', '🤸', '⛹️', '🤾', '🏌️', '🏇', '🧘', '🏄', '🏊', '🚣', '🧗', '🚵', '🚴', '🏆', '💪', '🕺', '💪', '🪘', '🎵', '🎶', '🎼', '🎧', '🎷', '🎸', '🎹', '🎺', '🎻', '🎬'],
    travel: ['✈️', '🛩️', '🛫', '🛬', '🪂', '💺', '🚁', '🚂', '🚃', '🚄', '🚅', '🚆', '🚇', '🚈', '🚉', '🚊', '🚝', '🚞', '🚋', '🚌', '🚍', '🚎', '🚐', '🚑', '🚒', '🚓', '🚔', '🚕', '🚖', '🚗', '🚘', '🚙', '🛻', '🚚', '🚛', '🚜', '🏎️', '🏍️', '🛵', '🦽', '🦼', '🛴', '🚲', '🛹', '🛼', '🚏', '🛣️', '🛤️', '⛽', '🚨', '🚥', '🚦', '🛑', '🚧', '⛵', '🛶', '🚤', '⛴️', '🛳️', '⛵'],
    objects: ['💡', '🔦', '🏮', '🪔', '📔', '📕', '📖', '📗', '📘', '📙', '📚', '📓', '📒', '📃', '📜', '📄', '📰', '📑', '🔖', '🏷️', '💰', '💴', '💵', '💶', '💷', '🪙', '💸', '💳', '🧾', '💎', '⚖️', '🔧', '🔨', '⚒️', '🛠️', '⛏️', '🔩', '⚙️', '🧰', '🧲', '🔫', '💣', '🧨', '🔪', '🗡️', '⚔️', '🛡️', '🚬', '⚰️', '🪦', '⚱️', '🗿', '🪧', '🪚', '🛏️', '🛋️', '🪑', '🚽', '🪞', '🪟', '🛁'],
    symbols: ['❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '❤️‍🔥', '❤️‍🩹', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '💟', '☮️', '✝️', '☪️', '🕉️', '☸️', '✡️', '🔯', '🕎', '☯️', '☦️', '🛐', '⛎', '♈', '♉', '♊', '♋', '♌', '♍', '♎', '♏', '♐', '♑', '♒', '♓', '🆔', '⚛️', '🉑', '☢️', '☣️', '📴', '📳', '🈶', '🈚', '🈸', '🈺', '🈷️', '🉐', '🆘', '🅰️', '🆑', '🆘', '🆙']
  };

  let currentEmojiTab = 'smileys';
  let isRecording = false;
  let mediaRecorder = null;
  let audioChunks = [];
  let pendingVoiceBlob = null;
  let recordingTimer = null;
  let seconds = 0;
  let discardRecording = false;
  let sendAfterRecording = false;
  let currentAudio = null;
  const currentUserId = <?php echo json_encode((string) $_SESSION['user_id']); ?>;
  let unreadMessageCount = 0;
  let chatRefreshInProgress = false;

  function setUnreadMessageCount(count) {
    unreadMessageCount = Math.max(0, count);
    document.getElementById('messageCount').textContent = unreadMessageCount;
  }

  function refreshChatMessages() {
    const messagesContainer = document.getElementById('chatMessages');
    if (!messagesContainer || chatRefreshInProgress) return;
    chatRefreshInProgress = true;

    const existingMessages = messagesContainer.querySelectorAll('.chat-message');
    const knownMessageIds = Array.from(existingMessages).map(message => message.dataset.messageId).filter(Boolean);
    const lastMessageId = knownMessageIds.length ? knownMessageIds[knownMessageIds.length - 1] : '';

    fetch('dashboard.php?ajax=1&chat_updates=1&after=' + encodeURIComponent(lastMessageId) + '&t=' + Date.now(), {
      cache: 'no-store'
    })
      .then(response => response.json())
      .then(data => {
        if (!data.success) return;
        if (typeof data.unread_count === 'number') {
          setUnreadMessageCount(data.unread_count);
        }
        if (!Array.isArray(data.messages) || data.messages.length === 0) return;

        const emptyState = messagesContainer.querySelector('.text-center.text-secondary');
        if (emptyState) emptyState.remove();

        const existingIds = new Set(knownMessageIds);
        let newUnreadMessages = 0;
        data.messages.forEach(chatMessage => {
          if (!chatMessage.id || existingIds.has(chatMessage.id)) return;
          messagesContainer.insertAdjacentHTML('beforeend', chatMessage.html);
          existingIds.add(chatMessage.id);
          if (String(chatMessage.author_id) !== String(currentUserId)) {
            newUnreadMessages++;
          }
        });
        if (typeof data.unread_count !== 'number') {
          setUnreadMessageCount(unreadMessageCount + newUnreadMessages);
        }
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
      })
      .catch(error => console.error('Chat refresh failed:', error))
      .finally(() => {
        chatRefreshInProgress = false;
      });
  }

  function markChatAsRead() {
    fetch('dashboard.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: 'ajax=1&mark_chat_read=1'
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) setUnreadMessageCount(0);
      })
      .catch(error => console.error('Unable to mark chat as read:', error));
  }

  // ============================================
  // BEEP SOUND - Play when someone else sends a message
  // ============================================
  let audioCtx = null;
  let isMuted = false;

  function playBeep() {
      if (isMuted) return;
      
      try {
          // Try Web Audio API first
          if (!audioCtx) {
              audioCtx = new (window.AudioContext || window.webkitAudioContext)();
          }
          
          if (audioCtx.state === 'suspended') {
              audioCtx.resume();
          }
          
          const oscillator = audioCtx.createOscillator();
          const gainNode = audioCtx.createGain();
          
          oscillator.connect(gainNode);
          gainNode.connect(audioCtx.destination);
          
          oscillator.frequency.value = 880; // A5 note
          oscillator.type = 'sine';
          gainNode.gain.setValueAtTime(0.25, audioCtx.currentTime);
          gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.1);
          
          oscillator.start(audioCtx.currentTime);
          oscillator.stop(audioCtx.currentTime + 0.1);
          
      } catch (e) {
          // Fallback: silent fail
          console.log('Could not play beep sound');
      }
  }

  // Populate emoji grid
  function populateEmojis(category) {
    const grid = document.getElementById('emojiGrid');
    const emojiList = emojis[category] || emojis.smileys;
    grid.innerHTML = '';
    emojiList.forEach(emoji => {
      const span = document.createElement('span');
      span.className = 'emoji-item';
      span.textContent = emoji;
      span.onclick = function() { insertEmoji(emoji); };
      grid.appendChild(span);
    });
  }

  function switchEmojiTab(button, category) {
    document.querySelectorAll('.emoji-tabs .tab').forEach(t => t.classList.remove('active'));
    button.classList.add('active');
    currentEmojiTab = category;
    populateEmojis(category);
  }

  function toggleEmojiPicker() {
    const picker = document.getElementById('emojiPicker');
    picker.classList.toggle('show');
    if (picker.classList.contains('show')) {
      populateEmojis(currentEmojiTab);
    }
  }

  function insertEmoji(emoji) {
    const input = document.getElementById('chatInput');
    const cursorPos = input.selectionStart;
    const text = input.value;
    input.value = text.slice(0, cursorPos) + emoji + text.slice(cursorPos);
    input.focus();
    input.selectionStart = input.selectionEnd = cursorPos + emoji.length;
    document.getElementById('emojiPicker').classList.remove('show');
  }

  // Close emoji picker when clicking outside
  document.addEventListener('click', function(event) {
    const picker = document.getElementById('emojiPicker');
    const wrapper = document.querySelector('.chat-input-wrapper');
    if (picker && wrapper && !wrapper.contains(event.target)) {
      picker.classList.remove('show');
    }
  });

  // ============================================
  // VOICE RECORDING
  // ============================================
  async function toggleRecording() {
    if (isRecording) {
      stopRecording();
    } else {
      await startRecording();
    }
  }

  async function startRecording() {
    try {
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !window.MediaRecorder) {
        alert('Voice recording is not supported in this browser.');
        return;
      }

      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      const mimeTypes = ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus'];
      const mimeType = mimeTypes.find(type => MediaRecorder.isTypeSupported(type));
      mediaRecorder = new MediaRecorder(stream, mimeType ? { mimeType } : undefined);
      audioChunks = [];
      discardRecording = false;
      sendAfterRecording = false;
      
      mediaRecorder.ondataavailable = event => {
        if (event.data.size > 0) {
          audioChunks.push(event.data);
        }
      };
      
      mediaRecorder.onstop = function() {
        if (!discardRecording && audioChunks.length > 0) {
          pendingVoiceBlob = new Blob(audioChunks, { type: mediaRecorder.mimeType || 'audio/webm' });
          document.getElementById('chatInput').placeholder = 'Voice note ready. Press send.';
          document.getElementById('cancelVoiceBtn').classList.add('show');
          if (sendAfterRecording) {
            sendAfterRecording = false;
            sendVoiceNote(pendingVoiceBlob);
          }
        }
        stream.getTracks().forEach(track => track.stop());
      };
      
      mediaRecorder.start(100);
      isRecording = true;
      document.getElementById('voiceBtn').classList.add('recording');
      document.getElementById('voiceBtn').querySelector('i').className = 'bi bi-stop-fill';
      document.getElementById('voiceBtn').title = 'Stop recording';
      document.getElementById('voiceBtn').setAttribute('aria-label', 'Stop recording');
      document.getElementById('cancelVoiceBtn').classList.add('show');
      document.getElementById('recordingTimer').classList.add('active');
      seconds = 0;
      updateTimerDisplay();
      recordingTimer = setInterval(() => {
        seconds++;
        updateTimerDisplay();
        if (seconds >= 60) stopRecording();
      }, 1000);
      
    } catch (err) {
      console.error('Error accessing microphone:', err);
      alert('Unable to access the microphone. Please check your browser permission and try again.');
    }
  }

  function stopRecording() {
    if (mediaRecorder && mediaRecorder.state === 'recording') {
      mediaRecorder.stop();
      isRecording = false;
      document.getElementById('voiceBtn').classList.remove('recording');
      document.getElementById('voiceBtn').querySelector('i').className = 'bi bi-mic-fill';
      document.getElementById('voiceBtn').title = 'Record voice message';
      document.getElementById('voiceBtn').setAttribute('aria-label', 'Record voice message');
      document.getElementById('recordingTimer').classList.remove('active');
      clearInterval(recordingTimer);
    }
  }

  function cancelRecording() {
    discardRecording = true;
    sendAfterRecording = false;
    if (isRecording) stopRecording();
    pendingVoiceBlob = null;
    document.getElementById('cancelVoiceBtn').classList.remove('show');
    document.getElementById('recordingTimer').classList.remove('active');
    document.getElementById('recordingTimer').textContent = '0:00';
    document.getElementById('chatInput').placeholder = 'Type your message...';
  }

  function updateTimerDisplay() {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    document.getElementById('recordingTimer').textContent = mins + ':' + (secs < 10 ? '0' : '') + secs;
    if (seconds >= 60) {
      stopRecording();
    }
  }

  function sendVoiceNote(audioBlob) {
    const duration = seconds;
    const message = '🎤 Voice message (' + duration + 's)';
    const replyTo = document.getElementById('replyToInput').value;
    const replyQuote = document.getElementById('replyQuoteInput').value;
    
    const formData = new FormData();
    formData.append('ajax', '1');
    formData.append('send_message', '1');
    formData.append('message', message);
    formData.append('reply_to', replyTo);
    formData.append('reply_quote', replyQuote);
    formData.append('message_type', 'voice');
    formData.append('audio_file', audioBlob, 'voice-note.webm');
    
    const sendBtn = document.getElementById('sendBtn');
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>';
    
    fetch('dashboard.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const messagesContainer = document.getElementById('chatMessages');
        
        // Check if message is from current user
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = data.html;
        const newMessageElement = tempDiv.firstElementChild;
        const isCurrentUser = newMessageElement && newMessageElement.classList.contains('message-current');
        
        // Play beep only if message is from someone else
        if (!isCurrentUser) {
          playBeep();
        }
        
        messagesContainer.innerHTML += data.html;
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        setUnreadMessageCount(0);
        pendingVoiceBlob = null;
        document.getElementById('cancelVoiceBtn').classList.remove('show');
        document.getElementById('recordingTimer').textContent = '0:00';
        document.getElementById('chatInput').placeholder = 'Type your message...';
        cancelReply();
        updateOnlineCount();
      }
    })
    .catch(error => console.error('Error:', error))
    .finally(() => {
      sendBtn.disabled = false;
      sendBtn.innerHTML = '<i class="bi bi-send-fill"></i>';
    });
  }

  // ============================================
  // PLAY VOICE NOTE
  // ============================================
  function toggleVoicePlay(voiceId) {
    const audio = document.getElementById(voiceId);
    const btn = document.querySelector(`[data-voice-id="${voiceId}"] .voice-play-btn`);
    const icon = btn.querySelector('.play-icon');
    
    if (!audio) {
      btn.classList.toggle('playing');
      if (btn.classList.contains('playing')) {
        icon.className = 'bi bi-pause-circle-fill play-icon';
        setTimeout(() => {
          btn.classList.remove('playing');
          icon.className = 'bi bi-play-circle-fill play-icon';
        }, 3000);
      } else {
        icon.className = 'bi bi-play-circle-fill play-icon';
      }
      return;
    }
    
    if (!audio.paused) {
      audio.pause();
      btn.classList.remove('playing');
      icon.className = 'bi bi-play-circle-fill play-icon';
      return;
    }
    
    audio.play();
    btn.classList.add('playing');
    icon.className = 'bi bi-pause-circle-fill play-icon';
    
    audio.onended = function() {
      btn.classList.remove('playing');
      icon.className = 'bi bi-play-circle-fill play-icon';
    };
  }

  // ============================================
  // SEND MESSAGE - FIXED with beep
  // ============================================
  function sendMessage() {
    // Check if we're recording
    if (isRecording) {
      sendAfterRecording = true;
      stopRecording();
      return;
    }
    
    const input = document.getElementById('chatInput');
    const fileInput = document.getElementById('chatFileInput');
    const selectedFile = fileInput && fileInput.files ? fileInput.files[0] : null;
    const message = input.value.trim();
    const replyTo = document.getElementById('replyToInput').value;
    const replyQuote = document.getElementById('replyQuoteInput').value;

    // Check if there's a pending voice note
    if (message === '' && pendingVoiceBlob) {
      sendVoiceNote(pendingVoiceBlob);
      return;
    }
    
    if (message === '' && !selectedFile) {
      return;
    }
    
    const sendBtn = document.getElementById('sendBtn');
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>';
    
    const formData = new FormData();
    formData.append('ajax', '1');
    formData.append('send_message', '1');
    formData.append('message', message);
    formData.append('reply_to', replyTo);
    formData.append('reply_quote', replyQuote);
    formData.append('message_type', 'text');
    if (selectedFile) {
      formData.append('chat_file', selectedFile);
    }
    
    fetch('dashboard.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const messagesContainer = document.getElementById('chatMessages');
        
        // Check if message is from current user
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = data.html;
        const newMessageElement = tempDiv.firstElementChild;
        const isCurrentUser = newMessageElement && newMessageElement.classList.contains('message-current');
        
        // Play beep only if message is from someone else
        if (!isCurrentUser) {
          playBeep();
        }
        
        messagesContainer.innerHTML += data.html;
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        setUnreadMessageCount(0);
        input.value = '';
        fileInput.value = '';
        cancelReply();
        input.focus();
      } else {
        console.error('Server error:', data.message);
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
    })
    .finally(() => {
      sendBtn.disabled = false;
      sendBtn.innerHTML = '<i class="bi bi-send-fill"></i>';
    });
  }

  // ============================================
  // UPDATE ONLINE COUNT
  // ============================================
  function updateOnlineCount() {
    const currentCount = parseInt(document.getElementById('onlineCount').textContent);
    const newCount = currentCount + 1;
    document.getElementById('onlineCount').textContent = newCount + ' online';
    document.getElementById('onlineCountHeader').textContent = newCount;
  }

  // Simulate users coming online
  setInterval(() => {
    const currentCount = parseInt(document.getElementById('onlineCount').textContent);
    if (currentCount < 10) {
      const newCount = currentCount + 1;
      document.getElementById('onlineCount').textContent = newCount + ' online';
      document.getElementById('onlineCountHeader').textContent = newCount;
    }
  }, 30000 + Math.random() * 30000);

  // ============================================
  // OTHER FUNCTIONS
  // ============================================

  function toggleProfile() {
    const content = document.getElementById('profileContent');
    const btn = document.querySelector('.btn-toggle');
    content.classList.toggle('collapsed');
    if (content.classList.contains('collapsed')) {
      btn.innerHTML = '<i class="bi bi-chevron-down me-1"></i> Expand';
    } else {
      btn.innerHTML = '<i class="bi bi-chevron-up me-1"></i> Collapse';
    }
  }

  function toggleAlumniMembers() {
    const content = document.getElementById('alumniMembersContent');
    const button = document.getElementById('alumniToggle');
    const isCollapsed = content.classList.toggle('collapsed');

    button.setAttribute('aria-expanded', String(!isCollapsed));
    button.innerHTML = isCollapsed
      ? '<i class="bi bi-chevron-down me-1"></i> Expand'
      : '<i class="bi bi-chevron-up me-1"></i> Collapse';
  }

  function toggleLike(event, button) {
    event.stopPropagation();
    if (button.dataset.loading === '1') return;

    const formData = new FormData();
    formData.append('ajax', '1');
    formData.append('like_message', '1');
    formData.append('message_id', button.dataset.messageId || '');
    button.dataset.loading = '1';

    fetch('dashboard.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (!data.success) return;
        button.classList.toggle('liked', data.liked);
        button.querySelector('i').className = data.liked ? 'bi bi-heart-fill' : 'bi bi-heart';
        button.querySelector('.like-count').textContent = data.count;
      })
      .catch(error => console.error('Like update failed:', error))
      .finally(() => {
        delete button.dataset.loading;
      });
  }

  function replyTo(username, messageText) {
    // Allow replying to own messages too
    document.querySelectorAll('.chat-message.reply-target').forEach(message => {
      message.classList.remove('reply-target');
    });
    
    document.querySelectorAll('.chat-message').forEach(message => {
      if (message.dataset.messageUser === username && message.dataset.messageText === messageText) {
        message.classList.add('reply-target');
      }
    });
    
    document.getElementById('replyToInput').value = username;
    document.getElementById('replyQuoteInput').value = messageText;
    document.getElementById('replyTarget').textContent = username;
    
    // Show the quoted message
    const quoteDiv = document.getElementById('replyQuote');
    quoteDiv.replaceChildren();
    const quoteAuthor = document.createElement('span');
    quoteAuthor.className = 'quote-author';
    quoteAuthor.textContent = username + ':';
    quoteDiv.append(quoteAuthor, document.createTextNode(' ' + messageText));
    document.getElementById('replyIndicator').classList.add('show');
    document.getElementById('chatInput').placeholder = 'Reply to ' + username + '...';
    document.getElementById('chatInput').focus();
  }

  function cancelReply() {
    document.querySelectorAll('.chat-message.reply-target').forEach(message => {
      message.classList.remove('reply-target');
    });
    document.getElementById('replyToInput').value = '';
    document.getElementById('replyQuoteInput').value = '';
    document.getElementById('replyIndicator').classList.remove('show');
    document.getElementById('chatInput').placeholder = 'Type your message...';
    document.getElementById('chatInput').focus();
  }

  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  window.addEventListener('scroll', function() {
    const btn = document.getElementById('scrollTopBtn');
    if (window.scrollY > 300) {
      btn.classList.add('show');
    } else {
      btn.classList.remove('show');
    }
  });

  // Enter key support for chat
  document.addEventListener('DOMContentLoaded', function() {
    const chatInput = document.getElementById('chatInput');
    if (chatInput) {
      chatInput.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && !event.shiftKey) {
          event.preventDefault();
          sendMessage();
        }
      });
    }

    const messagesContainer = document.getElementById('chatMessages');
    if (messagesContainer) {
      requestAnimationFrame(() => {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
      });
    }

    const chatSection = document.getElementById('chat-section');
    if (chatSection) {
      chatSection.addEventListener('click', function() {
        markChatAsRead();
      });
    }
    refreshChatMessages();
    setInterval(refreshChatMessages, 3000);

    const chatFileInput = document.getElementById('chatFileInput');
    if (chatFileInput) {
      chatFileInput.addEventListener('change', function() {
        const selectedFile = this.files && this.files[0];
        if (!selectedFile) return;
        if (selectedFile.size > 25 * 1024 * 1024) {
          alert('Please choose a file smaller than 25 MB.');
          this.value = '';
          return;
        }
        document.getElementById('chatInput').placeholder = 'Add a description, then press send...';
      });
    }

    const profilePictureInput = document.getElementById('profilePictureInput');
    const profileImagePreview = document.getElementById('profileImagePreview');
    if (profilePictureInput && profileImagePreview) {
      profilePictureInput.addEventListener('change', function() {
        const selectedFile = this.files && this.files[0];
        if (!selectedFile) return;

        if (!selectedFile.type.startsWith('image/')) {
          this.value = '';
          return;
        }

        const fileReader = new FileReader();
        fileReader.onload = function(event) {
          profileImagePreview.src = event.target.result;
        };
        fileReader.readAsDataURL(selectedFile);
      });
    }
  });

  // Show toast if profile was updated
  <?php if ($update_success && $profile_updated): ?>
    document.addEventListener('DOMContentLoaded', function() {
      const toast = document.getElementById('toastNotification');
      document.getElementById('toastTitle').textContent = 'Profile Updated!';
      document.getElementById('toastMessage').textContent = 'Your profile has been updated successfully.';
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 5000);
    });
  <?php endif; ?>

  function dismissProfileToast() {
    const toast = document.getElementById('toastNotification');
    if (toast) toast.classList.remove('show');
  }
</script>

</body>
</html>