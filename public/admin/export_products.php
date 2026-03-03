<?php
/**
 * Экспорт товаров в CSV (открывается в Excel)
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT p.id, p.name, p.slug, p.sku, p.description, p.price, p.old_price, p.currency,
           p.stock_quantity, p.is_in_stock, p.is_featured, p.is_new, p.is_active, p.sales_count, p.created_at,
           c.name as category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.created_at DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = 'otchet_tovary_' . date('Y-m-d_H-i') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fprintf($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'ID', 'Наименование', 'URL (slug)', 'Артикул', 'Категория', 'Описание',
    'Цена', 'Старая цена', 'Валюта', 'Количество', 'В наличии', 'Топ продаж', 'Новинка', 'Активен', 'Продано', 'Дата создания'
], ';');

foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['name'],
        $r['slug'],
        $r['sku'] ?? '',
        $r['category_name'] ?? '',
        $r['description'] ?? '',
        number_format((float)$r['price'], 2, ',', ' '),
        $r['old_price'] ? number_format((float)$r['old_price'], 2, ',', ' ') : '',
        $r['currency'],
        $r['stock_quantity'],
        $r['is_in_stock'] ? 'Да' : 'Нет',
        $r['is_featured'] ? 'Да' : 'Нет',
        $r['is_new'] ? 'Да' : 'Нет',
        $r['is_active'] ? 'Да' : 'Нет',
        $r['sales_count'],
        date('d.m.Y H:i', strtotime($r['created_at'])),
    ], ';');
}

fclose($out);
exit;
