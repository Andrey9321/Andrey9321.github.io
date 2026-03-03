<?php
/**
 * API: добавление товара в корзину (AJAX)
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Обработка preflight запросов
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once dirname(__DIR__, 2) . '/includes/init.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/cart.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Необходимо войти в систему']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не разрешен']);
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 1);
$size = trim($_POST['size'] ?? '');

if ($productId < 1 || $quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    exit;
}

// Получаем информацию о товаре и проверяем необходимость размера
$stmt = $pdo->prepare('
    SELECT p.id, p.name, p.price, p.size_chart_id,
           sc.chart_data,
           (SELECT path FROM product_images WHERE product_id = p.id ORDER BY is_main DESC LIMIT 1) as image_path
    FROM products p
    LEFT JOIN size_charts sc ON sc.id = p.size_chart_id AND sc.is_active = 1
    WHERE p.id = ? AND p.is_active = 1
');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Товар не найден']);
    exit;
}

// Проверяем, требуется ли размер для этого товара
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
        
        // Если размер все еще не определен или невалидный, возвращаем ошибку
        if (empty($size) || !in_array($size, $availableSizes)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Пожалуйста, выберите размер',
                'requires_size' => true,
                'redirect' => 'product.php?id=' . $productId
            ]);
            exit;
        }
    }
}

// Логируем для отладки
error_log("API add-to-cart: productId=$productId, size='$size', requiresSize=" . ($requiresSize ? 'true' : 'false'));

// Добавляем в корзину
if (addToCart($pdo, $productId, $quantity, $size)) {
    $cartCount = getCartCount($pdo);
    
    // Получаем сохраненный размер из корзины для проверки
    $cartStmt = $pdo->prepare('
        SELECT size FROM cart_items 
        WHERE cart_session_id = (SELECT id FROM cart_sessions WHERE user_id = ? LIMIT 1)
        AND product_id = ? 
        ORDER BY id DESC LIMIT 1
    ');
    $cartStmt->execute([$_SESSION['user_id'], $productId]);
    $savedItem = $cartStmt->fetch();
    $savedSize = $savedItem ? $savedItem['size'] : null;
    
    error_log("API add-to-cart: saved size='$savedSize'");
    
    echo json_encode([
        'success' => true,
        'message' => 'Товар добавлен в корзину',
        'cart_count' => $cartCount,
        'product' => [
            'id' => $product['id'],
            'name' => $product['name'],
            'image_path' => $product['image_path'] ?: 'images/logo.png',
            'price' => (float) $product['price'],
            'quantity' => $quantity,
            'size' => $savedSize ?: ($size ?: null)
        ],
        'debug' => [
            'size_sent' => $size,
            'size_saved' => $savedSize,
            'requires_size' => $requiresSize
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка добавления товара']);
}
