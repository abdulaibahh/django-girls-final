<?php
declare(strict_types=1);

session_start();

const APP_NAME = 'Django Girls Sierra Leone';
const DB_HOST = '127.0.0.1';
const DB_NAME = 'phpdashboard';
const DB_USER = 'root';
const DB_PASS = '';
const COPYRIGHT_NAME = 'Abdulai Bah';
const COPYRIGHT_PROGRAM = 'BIT';
const COPYRIGHT_SEMESTER = 'Sem 5';
const COPYRIGHT_ID = '905005533';
const COPYRIGHT_YEAR = '2026';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function ensure_database_schema(): void
{
    db()->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            phone VARCHAR(40) NOT NULL,
            program VARCHAR(80) NOT NULL,
            semester VARCHAR(40) NOT NULL DEFAULT 'Sem 1',
            student_id VARCHAR(60) NOT NULL,
            location VARCHAR(100) NOT NULL,
            role VARCHAR(80) NOT NULL,
            bio TEXT NULL,
            profile_picture VARCHAR(255) NULL,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    db()->exec("CREATE TABLE IF NOT EXISTS events (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, description TEXT NOT NULL, event_date DATETIME NOT NULL, location VARCHAR(160) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    db()->exec("CREATE TABLE IF NOT EXISTS event_registrations (event_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(event_id,user_id), FOREIGN KEY(event_id) REFERENCES events(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    db()->exec("CREATE TABLE IF NOT EXISTS resources (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, description TEXT NOT NULL, url VARCHAR(500) NOT NULL, category VARCHAR(80) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    db()->exec("CREATE TABLE IF NOT EXISTS discussions (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, title VARCHAR(180) NOT NULL, body TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    db()->exec("CREATE TABLE IF NOT EXISTS course_progress (user_id INT UNSIGNED NOT NULL, course_key VARCHAR(80) NOT NULL, completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(user_id, course_key), FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    db()->exec("UPDATE users u LEFT JOIN course_progress cp ON cp.user_id = u.id SET u.semester = 'Sem 1' WHERE cp.user_id IS NULL");
    foreach ([
        'phone VARCHAR(40) NOT NULL DEFAULT ""', 'program VARCHAR(80) NOT NULL DEFAULT "BIT"', 'semester VARCHAR(40) NOT NULL DEFAULT "Sem 1"',
        'student_id VARCHAR(60) NOT NULL DEFAULT "Pending"', 'location VARCHAR(100) NOT NULL DEFAULT "Not provided"', 'role VARCHAR(80) NOT NULL DEFAULT "Student"',
        'bio TEXT NULL', 'profile_picture VARCHAR(255) NULL'
    ] as $column) { try { db()->exec('ALTER TABLE users ADD COLUMN ' . $column); } catch (PDOException $exception) { /* Column already exists. */ } }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect_to(string $path): never
{
    header('Location: ' . $path);
    exit;
}

