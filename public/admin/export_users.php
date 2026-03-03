<?php
/**
 * Экспорт пользователей в CSV (открывается в Excel)
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.role, u.is_active, u.created_at,
           (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as orders_count
    FROM users u
    ORDER BY u.created_at DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$roleLabels = ['customer' => 'Покупатель', 'admin' => 'Администратор', 'manager' => 'Менеджер'];

$filename = 'otchet_polzovateli_' . date('Y-m-d_H-i') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fprintf($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'ID', 'Email', 'Имя', 'Фамилия', 'Телефон', 'Роль', 'Активен', 'Заказов', 'Дата регистрации'
], ';');

foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['email'],
        $r['first_name'] ?? '',
        $r['last_name'] ?? '',
        $r['phone'] ?? '',
        $roleLabels[$r['role']] ?? $r['role'],
        $r['is_active'] ? 'Да' : 'Нет',
        $r['orders_count'],
        date('d.m.Y H:i', strtotime($r['created_at'])),
    ], ';');
}

fclose($out);
exit;
