<?php
require_once __DIR__ . '/database.php';

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

function get_users() {
    return database()->query(
        'SELECT id, fullname, phone, email, username, password, graduation_year, post_held,
                address, bio, profile_image, donations, avatar_color, login_count,
                last_read_chat_sequence, password_reset_token, password_reset_expires, created_at
         FROM users ORDER BY id'
    )->fetchAll();
}

function find_user_by_login($login) {
    $login = strtolower(trim((string) $login));
    $statement = database()->prepare(
        'SELECT * FROM users WHERE LOWER(username) = :username OR LOWER(email) = :email LIMIT 1'
    );
    $statement->execute([
        'username' => $login,
        'email' => $login
    ]);
    return $statement->fetch() ?: null;
}

function find_user_by_id($user_id) {
    $statement = database()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $user_id]);
    return $statement->fetch() ?: null;
}

function create_user($user_data) {
    $raw_password = $user_data['password'] ?? '';
    $user_data['password'] = password_hash($raw_password, PASSWORD_DEFAULT);
    $statement = database()->prepare(
        'INSERT INTO users (fullname, phone, email, username, password, graduation_year, post_held, created_at)
         VALUES (:fullname, :phone, :email, :username, :password, :graduation_year, :post_held, NOW())'
    );
    $statement->execute([
        'fullname' => $user_data['fullname'],
        'phone' => $user_data['phone'],
        'email' => $user_data['email'],
        'username' => $user_data['username'],
        'password' => $user_data['password'],
        'graduation_year' => $user_data['graduation_year'] ?? null,
        'post_held' => $user_data['post_held'] ?? null
    ]);

    return find_user_by_id(database()->lastInsertId());
}

function update_user($user_id, $updates) {
    $allowed_columns = [
        'fullname', 'phone', 'email', 'username', 'password', 'graduation_year', 'post_held',
        'address', 'bio', 'profile_image', 'donations', 'avatar_color', 'login_count',
        'last_read_chat_sequence', 'password_reset_token', 'password_reset_expires'
    ];
    $set_parts = [];
    $parameters = ['id' => $user_id];

    foreach ($updates as $column => $value) {
        if (!in_array($column, $allowed_columns, true)) {
            continue;
        }

        if ($column === 'password' && is_string($value) && $value !== '' && password_get_info($value)['algo'] === 0) {
            $value = password_hash($value, PASSWORD_DEFAULT);
        }

        $set_parts[] = "`$column` = :$column";
        $parameters[$column] = $value;
    }

    if (!$set_parts) {
        return false;
    }

    $statement = database()->prepare('UPDATE users SET ' . implode(', ', $set_parts) . ' WHERE id = :id');
    return $statement->execute($parameters);
}

function create_password_reset_token($email) {
    $user = find_user_by_login($email);
    if (!$user) {
        return false;
    }

    $token = bin2hex(random_bytes(32));
    $updates = [
        'password_reset_token' => password_hash($token, PASSWORD_DEFAULT),
        'password_reset_expires' => time() + 3600
    ];

    return update_user($user['id'], $updates) ? ['user' => $user, 'token' => $token] : false;
}

function clear_password_reset_token($user_id) {
    return update_user($user_id, [
        'password_reset_token' => null,
        'password_reset_expires' => null
    ]);
}

function reset_password_with_token($token, $new_password) {
    foreach (get_users() as $user) {
        if (empty($user['password_reset_token']) || empty($user['password_reset_expires'])) {
            continue;
        }

        if ((int) $user['password_reset_expires'] < time() || !password_verify($token, $user['password_reset_token'])) {
            continue;
        }

        return update_user($user['id'], [
            'password' => $new_password,
            'password_reset_token' => null,
            'password_reset_expires' => null
        ]);
    }

    return false;
}

function require_login() {
    if (empty($_SESSION['user_id']) || empty($_SESSION['logged_in'])) {
        header('Location: login.php');
        exit();
    }
}

