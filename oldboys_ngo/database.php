<?php
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'Sciencesem_old_boys';
const DB_USER = 'root';
const DB_PASSWORD = '';

function ensure_database_exists(): void {
    $root_dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
    $root_connection = new PDO($root_dsn, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $root_connection->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', DB_NAME) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
}

function ensure_users_table_exists(): void {
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `fullname` VARCHAR(150) NOT NULL,
        `phone` VARCHAR(50) NOT NULL,
        `email` VARCHAR(190) NOT NULL,
        `username` VARCHAR(100) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `graduation_year` VARCHAR(20) DEFAULT NULL,
        `post_held` VARCHAR(150) DEFAULT NULL,
        `address` VARCHAR(255) DEFAULT NULL,
        `bio` TEXT DEFAULT NULL,
        `profile_image` VARCHAR(255) DEFAULT NULL,
        `donations` DECIMAL(12,2) NOT NULL DEFAULT 0,
        `avatar_color` VARCHAR(20) DEFAULT '#f5b042',
        `login_count` INT UNSIGNED NOT NULL DEFAULT 0,
        `last_read_chat_sequence` INT UNSIGNED NOT NULL DEFAULT 0,
        `password_reset_token` VARCHAR(255) DEFAULT NULL,
        `password_reset_expires` INT UNSIGNED DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `users_email_unique` (`email`),
        UNIQUE KEY `users_username_unique` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    database()->exec($sql);
}

function migrate_json_users_if_needed(): void {
    $users_file = __DIR__ . '/users.json';
    if (!is_file($users_file) || !is_readable($users_file)) {
        return;
    }

    $existing_count = (int) database()->query('SELECT COUNT(*) AS total FROM users')->fetchColumn();
    if ($existing_count > 0) {
        return;
    }

    $contents = file_get_contents($users_file);
    if ($contents === false || trim($contents) === '') {
        return;
    }

    $users = json_decode($contents, true);
    if (!is_array($users) || $users === []) {
        return;
    }

    $insert = database()->prepare(
        'INSERT INTO users (
            fullname, phone, email, username, password, graduation_year, post_held,
            address, bio, profile_image, donations, avatar_color, login_count,
            last_read_chat_sequence, password_reset_token, password_reset_expires, created_at
        ) VALUES (
            :fullname, :phone, :email, :username, :password, :graduation_year, :post_held,
            :address, :bio, :profile_image, :donations, :avatar_color, :login_count,
            :last_read_chat_sequence, :password_reset_token, :password_reset_expires, :created_at
        )'
    );

    foreach ($users as $user) {
        $insert->execute([
            'fullname' => $user['fullname'] ?? '',
            'phone' => $user['phone'] ?? '',
            'email' => $user['email'] ?? '',
            'username' => $user['username'] ?? '',
            'password' => $user['password'] ?? '',
            'graduation_year' => $user['graduation_year'] ?? null,
            'post_held' => $user['post_held'] ?? null,
            'address' => $user['address'] ?? null,
            'bio' => $user['bio'] ?? null,
            'profile_image' => $user['profile_image'] ?? null,
            'donations' => $user['donations'] ?? 0,
            'avatar_color' => $user['avatar_color'] ?? '#f5b042',
            'login_count' => $user['login_count'] ?? 0,
            'last_read_chat_sequence' => $user['last_read_chat_sequence'] ?? 0,
            'password_reset_token' => $user['password_reset_token'] ?? null,
            'password_reset_expires' => $user['password_reset_expires'] ?? null,
            'created_at' => $user['created_at'] ?? date('Y-m-d H:i:s'),
        ]);
    }
}

function database(): PDO {
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    try {
        $connection = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASSWORD,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $exception) {
        if (str_contains($exception->getMessage(), 'Unknown database') || str_contains($exception->getMessage(), '1049')) {
            ensure_database_exists();
            $connection = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } else {
            throw $exception;
        }
    }

    ensure_users_table_exists();
    migrate_json_users_if_needed();

    return $connection;
}
