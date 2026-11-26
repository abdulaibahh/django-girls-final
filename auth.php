<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

ensure_database_schema();

function find_user_by_email(string $email): ?array
{
    $email = strtolower(trim($email));
    $statement = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();

    return $user ?: null;
}

function register_user(array $input): array
{
    $name = trim($input['name'] ?? '');
    $email = strtolower(trim($input['email'] ?? ''));
    $phone = trim($input['phone'] ?? '');
    $program = trim($input['program'] ?? '');
    $semester = trim($input['semester'] ?? '');
    $studentId = trim($input['student_id'] ?? '');
    $location = trim($input['location'] ?? '');
    $bio = trim($input['bio'] ?? '');
    $password = $input['password'] ?? '';

    $program = $program !== '' ? $program : 'BIT';
    $semester = $semester !== '' ? $semester : 'Sem 1';
    $studentId = $studentId !== '' ? $studentId : 'Pending';
    $location = $location !== '' ? $location : 'Not provided';
    // Public registration can only create learner accounts. Never trust a
    // client-submitted role because changing it could grant administrator access.
    $role = 'Student';

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        return ['ok' => false, 'message' => 'All fields are required.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Please enter a valid email address.'];
    }

    if (strlen($password) < 6) {
        return ['ok' => false, 'message' => 'Password must be at least 6 characters.'];
    }

    if (find_user_by_email($email) !== null) {
        return ['ok' => false, 'message' => 'An account already exists with that email.'];
    }

    $statement = db()->prepare(
        'INSERT INTO users (full_name, email, phone, program, semester, student_id, location, role, bio, password_hash)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $statement->execute([
        $name,
        $email,
        $phone,
        $program,
        $semester,
        $studentId,
        $location,
        $role,
        $bio,
        password_hash($password, PASSWORD_DEFAULT),
    ]);

    return ['ok' => true, 'message' => 'Account created successfully. You can now sign in.'];
}

function login_user(string $email, string $password): array
{
    $user = find_user_by_email($email);

    if ($user === null || !password_verify($password, $user['password_hash'] ?? '')) {
        return ['ok' => false, 'message' => 'Invalid email or password.'];
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'profile_picture' => $user['profile_picture'] ?? '',
    ];

    return ['ok' => true, 'message' => 'Login successful.'];
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): array
{
    $user = current_user();

    if ($user === null) {
        redirect_to('login.php');
    }

    $statement = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $statement->execute([$user['id']]);
    $freshUser = $statement->fetch();

    if (!$freshUser) {
        logout_user();
        redirect_to('login.php');
    }

    return $freshUser;
}

function require_admin(): array
{
    $user = require_login();
    if (strtolower($user['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
    return $user;
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

