<?php
/**
 * Функции для отправки email
 */

/**
 * Отправить письмо через SMTP
 */
function sendEmailViaSMTP(string $toEmail, string $toName, string $subject, string $message, array $config): bool {
    $host = $config['host'];
    $port = $config['port'];
    $encryption = $config['encryption'] ?? false;
    $username = $config['username'];
    $password = $config['password'];
    $fromEmail = $config['from_email'];
    $fromName = $config['from_name'] ?? 'MedForma';
    
    // Подавляем вывод ошибок
    $oldErrorReporting = error_reporting(0);
    
    try {
        // Определяем адрес для подключения
        $connectHost = ($encryption === 'ssl' ? 'ssl://' : '') . $host;
        
        // Подключаемся к SMTP серверу
        $context = stream_context_create();
        $socket = @stream_socket_client(
            "{$connectHost}:{$port}",
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );
        
        if (!$socket) {
            throw new Exception("Не удалось подключиться к SMTP серверу: {$errstr} ({$errno})");
        }
        
        // Устанавливаем таймауты
        stream_set_timeout($socket, 30);
        
        // Читаем приветствие сервера
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '220') {
            throw new Exception("Ошибка подключения к SMTP: {$response}");
        }
        
        // Функция для чтения многострочного ответа
        $readResponse = function() use ($socket) {
            $response = '';
            while ($line = fgets($socket, 515)) {
                $response .= $line;
                if (substr($line, 3, 1) === ' ') {
                    break;
                }
            }
            return $response;
        };
        
        // Функция для отправки команды и получения ответа
        $sendCommand = function($cmd, $expectedCodes = []) use ($socket, $readResponse) {
            if (!empty($cmd)) {
                fputs($socket, $cmd);
            }
            $response = $readResponse();
            if (!empty($expectedCodes)) {
                $code = substr($response, 0, 3);
                if (!in_array($code, $expectedCodes)) {
                    throw new Exception("Ошибка SMTP команды '{$cmd}': {$response}");
                }
            }
            return $response;
        };
        
        // EHLO
        $sendCommand("EHLO {$host}\r\n", ['250']);
        
        // STARTTLS для TLS (если не SSL)
        if ($encryption === 'tls') {
            $sendCommand("STARTTLS\r\n", ['220']);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception("Не удалось установить TLS соединение");
            }
            // После TLS нужно снова отправить EHLO
            $sendCommand("EHLO {$host}\r\n", ['250']);
        }
        
        // Аутентификация
        $sendCommand("AUTH LOGIN\r\n", ['334']);
        $sendCommand(base64_encode($username) . "\r\n", ['334']);
        $sendCommand(base64_encode($password) . "\r\n", ['235']);
        
        // Отправка письма
        $sendCommand("MAIL FROM: <{$fromEmail}>\r\n", ['250']);
        $sendCommand("RCPT TO: <{$toEmail}>\r\n", ['250']);
        $sendCommand("DATA\r\n", ['354']);
        
        // Заголовки и тело письма
        $emailContent = "From: {$fromName} <{$fromEmail}>\r\n";
        $emailContent .= "To: {$toName} <{$toEmail}>\r\n";
        $emailContent .= "Subject: {$subject}\r\n";
        $emailContent .= "MIME-Version: 1.0\r\n";
        $emailContent .= "Content-Type: text/html; charset=UTF-8\r\n";
        $emailContent .= "\r\n";
        $emailContent .= $message . "\r\n";
        $emailContent .= ".\r\n";
        
        fputs($socket, $emailContent);
        $sendCommand("", ['250']);
        
        // Закрываем соединение
        $sendCommand("QUIT\r\n", ['221']);
        fclose($socket);
        
        error_reporting($oldErrorReporting);
        return true;
        
    } catch (Exception $e) {
        if (isset($socket) && is_resource($socket)) {
            @fclose($socket);
        }
        error_reporting($oldErrorReporting);
        $errorMsg = "SMTP Error: " . $e->getMessage();
        error_log($errorMsg);
        // Сохраняем ошибку в файл для отладки
        $logDir = dirname(__DIR__) . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $errorLogFile = $logDir . '/smtp_errors_' . date('Y-m-d') . '.log';
        @file_put_contents($errorLogFile, date('Y-m-d H:i:s') . " - {$errorMsg}\n", FILE_APPEND);
        return false;
    }
}

/**
 * Отправить письмо о успешном оформлении заказа
 */
function sendOrderConfirmationEmail(string $toEmail, string $toName, array $orderData): bool {
    // Загружаем конфигурацию
    $mailConfig = require dirname(__DIR__) . '/config/mail.php';
    
    // Подавляем вывод ошибок, чтобы не было "headers already sent"
    $oldErrorReporting = error_reporting(0);
    $oldDisplayErrors = ini_get('display_errors');
    ini_set('display_errors', '0');
    
    $orderNumber = $orderData['order_number'];
    $orderDate = date('d.m.Y H:i', strtotime($orderData['created_at']));
    $total = number_format($orderData['total'], 0, ',', ' ') . ' ' . $orderData['currency'];
    
    $subject = "Заказ №{$orderNumber} успешно оформлен — MedForma";
    
    $itemsHtml = '';
    foreach ($orderData['items'] as $item) {
        $itemTotal = number_format($item['total'], 0, ',', ' ') . ' BYN';
        $itemsHtml .= "
        <tr>
            <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['product_name']}</td>
            <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
            <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>{$itemTotal}</td>
        </tr>";
    }
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #333152; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
            .order-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th { background: #333152; color: white; padding: 10px; text-align: left; }
            .total { font-size: 20px; font-weight: bold; color: #333152; margin-top: 20px; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Заказ успешно оформлен!</h1>
            </div>
            <div class='content'>
                <p>Здравствуйте, <strong>{$toName}</strong>!</p>
                <p>Благодарим вас за заказ в интернет-магазине MedForma.</p>
                
                <div class='order-info'>
                    <h2>Детали заказа</h2>
                    <p><strong>Номер заказа:</strong> {$orderNumber}</p>
                    <p><strong>Дата заказа:</strong> {$orderDate}</p>
                    <p><strong>Статус:</strong> Новый заказ</p>
                </div>
                
                <h3>Состав заказа:</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th style='text-align: center;'>Количество</th>
                            <th style='text-align: right;'>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$itemsHtml}
                    </tbody>
                </table>
                
                <div class='total' style='text-align: right;'>
                    Итого: {$total}
                </div>
                
                <div style='margin-top: 30px; padding: 15px; background: #e8f4f8; border-radius: 8px;'>
                    <p><strong>Данные для доставки:</strong></p>
                    <p>Имя: {$orderData['customer_name']}<br>
                    Email: {$orderData['customer_email']}<br>
                    Телефон: {$orderData['customer_phone']}<br>
                    Адрес доставки: {$orderData['shipping_address']}</p>
                </div>
                
                <p style='margin-top: 30px;'>Мы свяжемся с вами в ближайшее время для подтверждения заказа.</p>
                
                <div class='footer'>
                    <p>С уважением, команда MedForma</p>
                    <p>Это автоматическое письмо, пожалуйста, не отвечайте на него.</p>
                </div>
            </div>
        </div>
    </body>
    </html>";
    
    $result = false;
    
    // Используем SMTP если настроено
    if ($mailConfig['use_smtp'] && !empty($mailConfig['smtp']['username']) && !empty($mailConfig['smtp']['password'])) {
        $result = sendEmailViaSMTP($toEmail, $toName, $subject, $message, $mailConfig['smtp']);
    }
    
    // Если SMTP не настроен или не удалось отправить, пробуем стандартную функцию mail()
    if (!$result) {
        // Настройка для стандартной функции mail()
        ini_set('SMTP', 'localhost');
        ini_set('smtp_port', '25');
        ini_set('sendmail_from', $mailConfig['smtp']['from_email'] ?? 'noreply@medforma.ua');
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . ($mailConfig['smtp']['from_name'] ?? 'MedForma') . ' <' . ($mailConfig['smtp']['from_email'] ?? 'noreply@medforma.ua') . '>',
            'Reply-To: info@medforma.ua',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        $result = @mail($toEmail, $subject, $message, implode("\r\n", $headers));
    }
    
    // Восстанавливаем настройки
    error_reporting($oldErrorReporting);
    ini_set('display_errors', $oldDisplayErrors);
    
    // Если отправка не удалась, сохраняем письмо в файл для отладки
    if (!$result) {
        $logDir = dirname(__DIR__) . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/emails_' . date('Y-m-d') . '.log';
        $logContent = "\n" . str_repeat('=', 80) . "\n";
        $logContent .= "Date: " . date('Y-m-d H:i:s') . "\n";
        $logContent .= "To: {$toEmail}\n";
        $logContent .= "Subject: {$subject}\n";
        $logContent .= str_repeat('-', 80) . "\n";
        $logContent .= strip_tags($message) . "\n";
        $logContent .= str_repeat('=', 80) . "\n";
        
        @file_put_contents($logFile, $logContent, FILE_APPEND);
        error_log("Order confirmation email saved to log file: {$logFile}");
    }
    
    // Возвращаем true даже если отправка не удалась, чтобы не блокировать процесс заказа
    return true;
}
