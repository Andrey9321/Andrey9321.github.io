<?php
/**
 * Инициализация приложения MedForma
 */

declare(strict_types=1);

// Предотвращение прямого доступа
if (!defined('MEDFORMA_INIT')) {
    define('MEDFORMA_INIT', true);
}

// Базовые пути
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('PUBLIC_PATH', ROOT_PATH . 'public' . DIRECTORY_SEPARATOR);
define('INCLUDES_PATH', ROOT_PATH . 'includes' . DIRECTORY_SEPARATOR);
define('BASE_URL', '/');

// Сессия
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Подключение БД
$dbConfig = require ROOT_PATH . 'config' . DIRECTORY_SEPARATOR . 'database.php';
$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
    $dbConfig['host'],
    $dbConfig['port'],
    $dbConfig['dbname'],
    $dbConfig['charset']
);

try {
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

require_once INCLUDES_PATH . 'functions.php';
