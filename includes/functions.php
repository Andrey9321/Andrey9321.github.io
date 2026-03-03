<?php
/**
 * Вспомогательные функции MedForma
 */

/**
 * Экранирование HTML
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Проверка авторизации
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Получить текущего пользователя
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return $_SESSION['user'] ?? null;
}

/**
 * Редирект
 */
function redirect(string $url, int $code = 302): never {
    // Подавляем вывод перед редиректом
    if (!headers_sent()) {
        header('Location: ' . $url, true, $code);
    }
    exit;
}

/**
 * URL для публичной папки
 */
function asset(string $path): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Проверка, является ли пользователь админом
 */
function isAdmin(): bool {
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}

/**
 * Проверка, является ли пользователь менеджером или админом
 */
function isManager(): bool {
    $user = getCurrentUser();
    return $user && in_array($user['role'], ['manager', 'admin']);
}

/**
 * Требовать права админа (редирект если не админ)
 */
function requireAdmin(): void {
    if (!isAdmin()) {
        // Если мы в подпапке admin, редиректим на главную
        if (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) {
            redirect('../index.php');
        } else {
            // Если уже на главной или другой странице, просто выходим
            // (не редиректим, чтобы избежать циклов)
            if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
                redirect('/index.php');
            }
        }
    }
}

/**
 * Требовать права менеджера или админа
 */
function requireManager(): void {
    if (!isManager()) {
        // Если мы в подпапке admin, редиректим на главную
        if (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) {
            redirect('../index.php');
        } else {
            // Если уже на главной или другой странице, просто выходим
            // (не редиректим, чтобы избежать циклов)
            if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php') {
                redirect('/index.php');
            }
        }
    }
}
