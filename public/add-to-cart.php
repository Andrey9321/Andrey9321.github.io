<?php
/**
 * Добавление товара в корзину
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cart.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 1);
$size = trim($_POST['size'] ?? '');

if ($productId < 1 || $quantity < 1) {
    $_SESSION['cart_message'] = 'Неверные данные';
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

// Проверяем, требуется ли размер для этого товара
$stmt = $pdo->prepare('
    SELECT p.id, p.name, p.price, p.sku, p.size_chart_id,
           sc.chart_data
    FROM products p
    LEFT JOIN size_charts sc ON sc.id = p.size_chart_id AND sc.is_active = 1
    WHERE p.id = ? AND p.is_active = 1
');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['cart_message'] = 'Товар не найден';
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

// Проверяем, есть ли размерная сетка у товара
$requiresSize = false;
$availableSizes = [];

// Проверяем размерную сетку товара
if ($product['size_chart_id'] && $product['chart_data']) {
    $chartData = json_decode($product['chart_data'], true);
    if ($chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
        $requiresSize = true;
        // Извлекаем доступные размеры
        foreach ($chartData['rows'] as $row) {
            if (!empty($row[0])) {
                $availableSizes[] = $row[0];
            }
        }
    }
}

// Если у товара нет своей размерной сетки, проверяем по категории
if (!$requiresSize && $productId) {
    $categoryStmt = $pdo->prepare('
        SELECT c.id, sc.chart_data
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        LEFT JOIN size_charts sc ON sc.category_id = c.id AND sc.is_active = 1
        WHERE p.id = ?
    ');
    $categoryStmt->execute([$productId]);
    $categoryData = $categoryStmt->fetch();
    
    if ($categoryData && $categoryData['chart_data']) {
        $chartData = json_decode($categoryData['chart_data'], true);
        if ($chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
            $requiresSize = true;
            foreach ($chartData['rows'] as $row) {
                if (!empty($row[0])) {
                    $availableSizes[] = $row[0];
                }
            }
        }
    }
}

// Если требуется размер, проверяем его наличие
if ($requiresSize) {
    if (empty($size) || !in_array($size, $availableSizes)) {
        // Если размер не передан, используем размер по умолчанию (S или первый доступный)
        if (empty($size)) {
            if (in_array('S', $availableSizes)) {
                $size = 'S';
            } elseif (!empty($availableSizes)) {
                $size = $availableSizes[0];
            }
        }
        
        // Если размер все еще не определен или невалидный, перенаправляем на страницу товара
        if (empty($size) || !in_array($size, $availableSizes)) {
            $_SESSION['cart_message'] = 'Пожалуйста, выберите размер';
            // Перенаправляем на страницу товара для выбора размера
            $productSlug = $pdo->prepare('SELECT slug FROM products WHERE id = ?');
            $productSlug->execute([$productId]);
            $slug = $productSlug->fetchColumn();
            if ($slug) {
                redirect('product.php?slug=' . urlencode($slug));
            } else {
                redirect('product.php?id=' . $productId);
            }
            exit;
        }
    }
}

// Если это "Купить сейчас", не добавляем в корзину, а передаем напрямую на оформление заказа
if (isset($_POST['buy_now']) && $_POST['buy_now'] == '1') {
    // Сохраняем товар в сессии для прямого заказа (не в корзину)
    $_SESSION['direct_order'] = [
        'items' => [
            [
                'product_id' => $product['id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'quantity' => $quantity,
                'price' => (float) $product['price'],
                'size' => $size
            ]
        ]
    ];
    
    redirect('checkout.php');
    exit;
}

// Обычное добавление в корзину
if (addToCart($pdo, $productId, $quantity, $size)) {
    $_SESSION['cart_message'] = 'Товар добавлен в корзину';
} else {
    $_SESSION['cart_message'] = 'Ошибка добавления';
}

redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
