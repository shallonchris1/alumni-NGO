<?php
$mail_config = file_exists(__DIR__ . '/mail_config.php') ? require __DIR__ . '/mail_config.php' : [];
$smtp_host = getenv('SMTP_HOST') ?: ($mail_config['host'] ?? 'smtp.gmail.com');
$smtp_port = (int) (getenv('SMTP_PORT') ?: ($mail_config['port'] ?? 587));
$smtp_username = getenv('SMTP_USERNAME') ?: ($mail_config['username'] ?? '');
$smtp_password = getenv('SMTP_PASSWORD') ?: ($mail_config['password'] ?? '');
$from_email = getenv('SMTP_FROM_EMAIL') ?: ($mail_config['from_email'] ?? $smtp_username);
$from_name = getenv('SMTP_FROM_NAME') ?: ($mail_config['from_name'] ?? 'Sciencesem Old boys');

function mail_is_configured() {
    global $smtp_username, $smtp_password;
    return $smtp_username !== 'your_email@gmail.com'
        && $smtp_password !== 'your_app_password'
        && filter_var($smtp_username, FILTER_VALIDATE_EMAIL)
        && strlen($smtp_password) > 0;
}

function sendEmail($to, $subject, $message, $is_html = true) {
    global $smtp_host, $smtp_port, $smtp_username, $smtp_password, $from_email, $from_name;
    $to = trim((string) $to);
    if ($to === '' || !mail_is_configured() || !function_exists('fsockopen')) return false;

    $socket = @fsockopen($smtp_host, $smtp_port, $errno, $errstr, 20);
    if (!$socket) return false;

    stream_set_timeout($socket, 20);
    $read = function ($sock) {
        $response = '';
        while (!feof($sock)) {
            $line = fgets($sock, 515);
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $response;
    };

    $greeting = $read($socket);
    if (strpos($greeting, '220') !== 0) {
        fclose($socket);
        return false;
    }

    fputs($socket, "EHLO localhost\r\n");
    $read($socket);
    fputs($socket, "STARTTLS\r\n");
    $tls = $read($socket);
    if (strpos($tls, '220') !== 0 || !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($socket);
        return false;
    }

    fputs($socket, "EHLO localhost\r\n"); $read($socket);
    fputs($socket, "AUTH LOGIN\r\n"); $read($socket);
    fputs($socket, base64_encode($smtp_username) . "\r\n"); $read($socket);
    fputs($socket, base64_encode($smtp_password) . "\r\n");
    if (strpos($read($socket), '235') !== 0) {
        fclose($socket);
        return false;
    }

    fputs($socket, "MAIL FROM:<{$from_email}>\r\n"); $read($socket);
    fputs($socket, "RCPT TO:<{$to}>\r\n"); $read($socket);
    fputs($socket, "DATA\r\n"); $read($socket);
    $content_type = $is_html ? 'text/html' : 'text/plain';
    $data = "From: {$from_name} <{$from_email}>\r\nTo: {$to}\r\nSubject: {$subject}\r\nMIME-Version: 1.0\r\nContent-Type: {$content_type}; charset=UTF-8\r\n\r\n{$message}\r\n.";
    fputs($socket, $data . "\r\n");
    $sent = strpos($read($socket), '250') === 0;
    fputs($socket, "QUIT\r\n");
    fclose($socket);
    return $sent;
}

function sendWelcomeEmail($email, $fullname, $username) {
    $safe_name = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
    $safe_username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $message = "<h2>Welcome to Sciencesem Old boys, {$safe_name}!</h2><p>Your alumni account has been created successfully.</p><p>Username: <strong>{$safe_username}</strong></p><p>You can now sign in and complete your profile.</p>";
    return sendEmail($email, 'Welcome to Sciencesem Old boys!', $message);
}

function sendPasswordResetEmail($email, $fullname, $reset_url) {
    $safe_name = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
    $safe_url = htmlspecialchars($reset_url, ENT_QUOTES, 'UTF-8');
    $message = "<h2>Password reset request</h2><p>Hello {$safe_name},</p><p>Click the link below to choose a new password. This link expires in one hour and can only be used once.</p><p><a href=\"{$safe_url}\">Reset your password</a></p><p>If you did not request this, you can ignore this email.</p>";
    return sendEmail($email, 'Reset your Sciencesem Old boys password', $message);
}
