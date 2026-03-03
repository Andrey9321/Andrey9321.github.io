-- Тестовый пользователь для входа
-- Email: test@medforma.ua
-- Пароль: password

INSERT INTO `users` (`email`, `password_hash`, `first_name`, `last_name`, `phone`, `role`, `is_active`) VALUES
('test@medforma.ua', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Тест', 'Пользователь', '+38 (067) 123-45-67', 'customer', 1)
ON DUPLICATE KEY UPDATE email = email;
