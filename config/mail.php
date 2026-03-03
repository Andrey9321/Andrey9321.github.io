<?php
/**
 * Конфигурация для отправки email
 * 
 * Настройте параметры вашего SMTP сервера
 */

return [
    // Использовать SMTP (true) или стандартную функцию mail() (false)
    'use_smtp' => true,
    
    // SMTP настройки
    'smtp' => [
        'host' => 'smtp.gmail.com',        // SMTP сервер (smtp.gmail.com, smtp.mail.ru, smtp.yandex.ru)
        'port' => 587,                      // Порт (587 для TLS, 465 для SSL, 25 для обычного)
        'encryption' => 'tls',              // Шифрование: 'tls', 'ssl' или false
        'username' => 'yrkandrey@gmail.com', // Ваш email (должен совпадать с from_email для Gmail)
        'password' => 'cojrantdrgozrtzj',   // Пароль приложения (16 символов без пробелов)
        'from_email' => 'yrkandrey@gmail.com', // Email отправителя (должен совпадать с username)
        'from_name' => 'MedForma',
    ],
    
    // Альтернативные настройки для популярных почтовых сервисов:
    
    // Gmail:
    // 'host' => 'smtp.gmail.com',
    // 'port' => 587,
    // 'encryption' => 'tls',
    // Нужно создать пароль приложения в настройках Google аккаунта
    
    // Mail.ru:
    // 'host' => 'smtp.mail.ru',
    // 'port' => 465,
    // 'encryption' => 'ssl',
    
    // Яндекс:
    // 'host' => 'smtp.yandex.ru',
    // 'port' => 465,
    // 'encryption' => 'ssl',
];
