<?php
/**
 * API: получение товаров корзины (JSON)
 */

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__, 2) . '/includes/init.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/cart.php';

if (!isLoggedIn()) {
    echo json_encode(['items' => [], 'total' => 0]);
    exit;
}

$items = getCartItems($pdo);
$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

echo json_encode([
    'items' => array_map(function ($item) {
        return [
            'id' => (int) $item['id'],
            'product_id' => (int) $item['product_id'],
            'product_name' => $item['product_name'] ?? 'Товар',
            'price' => (float) $item['price'],
            'quantity' => (int) $item['quantity'],
            'size' => $item['size'] ?? null,
            'image_path' => $item['image_path'] ?: 'images/logo.png',
            'subtotal' => (float) $item['price'] * (int) $item['quantity'],
        ];
    }, $items),
    'total' => (int) $total,
]);
