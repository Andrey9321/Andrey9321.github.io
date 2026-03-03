-- Создание админ-аккаунта
-- Email: admin@medforma.ua
-- Пароль: admin123

-- ВАЖНО: Перед выполнением этого скрипта создайте правильный хеш пароля:
-- Выполните в PHP: echo password_hash('admin123', PASSWORD_DEFAULT);
-- И замените значение password_hash ниже

INSERT INTO `users` (`email`, `password_hash`, `first_name`, `last_name`, `phone`, `role`, `is_active`) VALUES
('admin@medforma.ua', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'Системы', '+38 (067) 000-00-00', 'admin', 1)
ON DUPLICATE KEY UPDATE 
    role = 'admin',
    is_active = 1;

-- Альтернативный способ создания админа через PHP:
-- 1. Откройте файл public/create_admin.php (создайте его)
-- 2. Выполните код:
--    <?php
--    require_once __DIR__ . '/../includes/init.php';
--    $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
--    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, first_name, last_name, role) VALUES (?, ?, ?, ?, ?)");
--    $stmt->execute(['admin@medforma.ua', $passwordHash, 'Администратор', 'Системы', 'admin']);
--    echo "Админ создан! Email: admin@medforma.ua, Пароль: admin123";
--    ?>
