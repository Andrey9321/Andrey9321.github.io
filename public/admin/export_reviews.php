<?php
/**
 * Экспорт отзывов в CSV (открывается в Excel)
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT pr.id, pr.rating, pr.content, pr.is_approved, pr.created_at,
           pr.author_name, pr.author_email,
           p.name as product_name, p.slug as product_slug
    FROM product_reviews pr
    LEFT JOIN products p ON p.id = pr.product_id
    ORDER BY pr.created_at DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = 'otchet_otzyvy_' . date('Y-m-d_H-i') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
fprintf($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'ID', 'Товар', 'Автор', 'Email', 'Рейтинг', 'Текст отзыва', 'Одобрен', 'Дата'
], ';');

foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['product_name'] ?? '',
        $r['author_name'] ?? '',
        $r['author_email'] ?? '',
        $r['rating'],
        $r['content'] ?? '',
        $r['is_approved'] ? 'Да' : 'Нет',
        date('d.m.Y H:i', strtotime($r['created_at'])),
    ], ';');
}

fclose($out);
exit;
