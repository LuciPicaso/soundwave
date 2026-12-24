<?php
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function checkToken(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], field('csrf'))) {
        http_response_code(403);
        exit('Обновите страницу и повторите действие.');
    }
}

function currentUser(PDO $pdo): ?array
{
    if (!isset($_SESSION['uid'])) {
        return null;
    }
    $query = $pdo->prepare('SELECT u.id_users, u.login, r.name AS role
        FROM users u JOIN access_rights r USING (id_access_rights) WHERE u.id_users = ?');
    $query->execute([$_SESSION['uid']]);
    return $query->fetch(PDO::FETCH_ASSOC) ?: null;
}

function requireAdmin(PDO $pdo): void
{
    if ((currentUser($pdo)['role'] ?? '') !== 'ADMIN') {
        http_response_code(403);
        exit('Доступ разрешён только администратору.');
    }
}
