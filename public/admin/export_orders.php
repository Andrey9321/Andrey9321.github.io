<?php
/**
 * Экспорт заказов в CSV (открывается в Excel)
 * Доступно только администратору.
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$statusLabels = [
    'new' => 'Новый',
    'confirmed' => 'Подтвержден',
    'processing' => 'В обработке',
    'shipped' => 'В пути',
    'delivered' => 'Получен',
    'cancelled' => 'Отменен',
    'refunded' => 'Возвращен',
];
$paymentLabels = [
    'pending' => 'Ожидает',
    'paid' => 'Оплачен',
    'failed' => 'Ошибка',
    'refunded' => 'Возврат',
];
$methodLabels = [
    'cash' => 'Наличные',
    'card' => 'Карта',
    'online' => 'Онлайн',
    'cod' => 'Наложенный платеж',
    'bank_transfer' => 'Банковский перевод',
];

$stmt = $pdo->query("
    SELECT 
        id, order_number, status, payment_status, payment_method,
        subtotal, discount, shipping_cost, total, currency,
        customer_name, customer_email, customer_phone, shipping_address,
        comment, admin_comment, created_at, updated_at
    FROM orders
    ORDER BY created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = 'otchet_zakazy_' . date('Y-m-d_H-i') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fprintf($out, "\xEF\xBB\xBF"); // UTF-8 BOM для Excel

fputcsv($out, [
    'Номер заказа',
    'Дата',
    'Клиент',
    'Email',
    'Телефон',
    'Адрес доставки',
    'Статус',
    'Оплата',
    'Способ оплаты',
    'Подитог',
    'Скидка',
    'Доставка',
    'Итого',
    'Валюта',
    'Комментарий',
    'Комментарий админа',
], ';');

foreach ($orders as $row) {
    fputcsv($out, [
        $row['order_number'],
        date('d.m.Y H:i', strtotime($row['created_at'])),
        $row['customer_name'],
        $row['customer_email'],
        $row['customer_phone'],
        $row['shipping_address'],
        $statusLabels[$row['status']] ?? $row['status'],
        $paymentLabels[$row['payment_status']] ?? $row['payment_status'],
        $row['payment_method'] ? ($methodLabels[$row['payment_method']] ?? $row['payment_method']) : '',
        number_format((float)$row['subtotal'], 2, ',', ' '),
        number_format((float)$row['discount'], 2, ',', ' '),
        number_format((float)$row['shipping_cost'], 2, ',', ' '),
        number_format((float)$row['total'], 2, ',', ' '),
        $row['currency'],
        $row['comment'] ?? '',
        $row['admin_comment'] ?? '',
    ], ';');
}

fclose($out);
exit;
