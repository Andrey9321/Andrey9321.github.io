<?php
/**
 * Функции корзины
 */

/**
 * Получить или создать сессию корзины для пользователя
 */
function getOrCreateCartSession(PDO $pdo): string {
    if (!isLoggedIn()) {
        return '';
    }
    $userId = (int) $_SESSION['user_id'];
    $cartId = 'user_' . $userId;

    $stmt = $pdo->prepare('SELECT id FROM cart_sessions WHERE id = ?');
    $stmt->execute([$cartId]);
    if ($stmt->fetch()) {
        return $cartId;
    }

    $stmt = $pdo->prepare('INSERT INTO cart_sessions (id, user_id) VALUES (?, ?)');
    $stmt->execute([$cartId, $userId]);
    return $cartId;
}

/**
 * Добавить товар в корзину
 */
function addToCart(PDO $pdo, int $productId, int $quantity = 1, string $size = ''): bool {
    $cartId = getOrCreateCartSession($pdo);
    if (!$cartId) return false;

    // Проверяем наличие колонки size и добавляем её, если нужно
    try {
        $checkColumn = $pdo->query("SHOW COLUMNS FROM cart_items LIKE 'size'");
        if ($checkColumn->rowCount() == 0) {
            $pdo->exec("ALTER TABLE cart_items ADD COLUMN size VARCHAR(50) DEFAULT NULL AFTER variant_id");
        }
    } catch (PDOException $e) {
        // Игнорируем ошибку, если колонка уже существует
    }

    // Получаем информацию о товаре и проверяем, требуется ли размер
    $stmt = $pdo->prepare('
        SELECT p.price, p.size_chart_id, p.category_id, sc.chart_data
        FROM products p
        LEFT JOIN size_charts sc ON sc.id = p.size_chart_id AND sc.is_active = 1
        WHERE p.id = ? AND p.is_active = 1
    ');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) return false;

    $price = (float) $product['price'];
    $size = trim($size);
    
    // Если размер не передан, но товар требует размер, используем размер по умолчанию
    $chartData = null;
    if ($product['size_chart_id'] && $product['chart_data']) {
        $chartData = json_decode($product['chart_data'], true);
    }
    
    // Если у товара нет своей размерной сетки, проверяем по категории
    if (!$chartData && $product['category_id']) {
        $categoryStmt = $pdo->prepare('
            SELECT sc.chart_data
            FROM size_charts sc
            WHERE sc.category_id = ? AND sc.is_active = 1
            LIMIT 1
        ');
        $categoryStmt->execute([$product['category_id']]);
        $categoryChart = $categoryStmt->fetch();
        if ($categoryChart && $categoryChart['chart_data']) {
            $chartData = json_decode($categoryChart['chart_data'], true);
        }
    }
    
    if (empty($size) && $chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
        $availableSizes = [];
        foreach ($chartData['rows'] as $row) {
            if (!empty($row[0])) {
                $availableSizes[] = $row[0];
            }
        }
        if (!empty($availableSizes)) {
            if (in_array('S', $availableSizes)) {
                $size = 'S';
            } else {
                $size = $availableSizes[0];
            }
            error_log("addToCart: установлен размер по умолчанию '$size' для товара $productId");
        }
    }

    // Ищем существующий товар с точно таким же размером
    // Важно: товары с разными размерами должны быть отдельными записями
    if (!empty($size)) {
        // Сначала ищем товар с таким же размером
        $stmt = $pdo->prepare('SELECT id, quantity, size FROM cart_items WHERE cart_session_id = ? AND product_id = ? AND size = ? AND variant_id IS NULL');
        $stmt->execute([$cartId, $productId, $size]);
        $existing = $stmt->fetch();
        
        // Если не нашли товар с таким размером, но размер был установлен по умолчанию,
        // проверяем, есть ли товар без размера - его нужно обновить
        if (!$existing) {
            $stmt = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_session_id = ? AND product_id = ? AND (size IS NULL OR size = "") AND variant_id IS NULL');
            $stmt->execute([$cartId, $productId]);
            $existing = $stmt->fetch();
        }
    } else {
        $stmt = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE cart_session_id = ? AND product_id = ? AND (size IS NULL OR size = "") AND variant_id IS NULL');
        $stmt->execute([$cartId, $productId]);
        $existing = $stmt->fetch();
    }

    if ($existing) {
        $newQty = $existing['quantity'] + $quantity;
        // Если размер был установлен, обновляем его даже для существующего товара
        if (!empty($size)) {
            error_log("addToCart: обновляем товар $productId с размером '$size'");
            $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ?, size = ? WHERE id = ?');
            $stmt->execute([$newQty, $price, $size, $existing['id']]);
        } else {
            // Если размер не был установлен, но товар требует размер, устанавливаем его
            if ($chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
                $availableSizes = [];
                foreach ($chartData['rows'] as $row) {
                    if (!empty($row[0])) {
                        $availableSizes[] = $row[0];
                    }
                }
                if (!empty($availableSizes)) {
                    $defaultSize = in_array('S', $availableSizes) ? 'S' : $availableSizes[0];
                    error_log("addToCart: обновляем товар $productId, устанавливаем размер '$defaultSize'");
                    $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ?, size = ? WHERE id = ?');
                    $stmt->execute([$newQty, $price, $defaultSize, $existing['id']]);
                } else {
                    $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ? WHERE id = ?');
                    $stmt->execute([$newQty, $price, $existing['id']]);
                }
            } else {
                $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ?, price = ? WHERE id = ?');
                $stmt->execute([$newQty, $price, $existing['id']]);
            }
        }
    } else {
        // Всегда сохраняем размер, если он был передан или определен по умолчанию
        if (!empty($size)) {
            error_log("addToCart: вставляем товар $productId с размером '$size'");
            $stmt = $pdo->prepare('INSERT INTO cart_items (cart_session_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$cartId, $productId, $quantity, $price, $size]);
        } else {
            error_log("addToCart: вставляем товар $productId без размера");
            $stmt = $pdo->prepare('INSERT INTO cart_items (cart_session_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $stmt->execute([$cartId, $productId, $quantity, $price]);
        }
    }
    return true;
}

/**
 * Получить товары корзины
 */
function getCartItems(PDO $pdo): array {
    $cartId = getOrCreateCartSession($pdo);
    if (!$cartId) return [];

    $stmt = $pdo->prepare('
        SELECT ci.id, ci.product_id, ci.quantity, ci.price, ci.size,
               p.name as product_name,
               (SELECT path FROM product_images WHERE product_id = ci.product_id ORDER BY is_main DESC LIMIT 1) as image_path
        FROM cart_items ci
        LEFT JOIN products p ON p.id = ci.product_id
        WHERE ci.cart_session_id = ?
    ');
    $stmt->execute([$cartId]);
    return $stmt->fetchAll();
}

/**
 * Количество товаров в корзине
 */
function getCartCount(PDO $pdo): int {
    $cartId = getOrCreateCartSession($pdo);
    if (!$cartId) return 0;

    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE cart_session_id = ?');
    $stmt->execute([$cartId]);
    return (int) $stmt->fetchColumn();
}

/**
 * Удалить товар из корзины
 */
function removeFromCart(PDO $pdo, int $cartItemId): bool {
    if (!isLoggedIn()) return false;
    $cartId = getOrCreateCartSession($pdo);
    if (!$cartId) return false;

    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND cart_session_id = ?');
    $stmt->execute([$cartItemId, $cartId]);
    return $stmt->rowCount() > 0;
}

/**
 * Обновить количество товара
 */
function updateCartItemQuantity(PDO $pdo, int $cartItemId, int $quantity): bool {
    if (!isLoggedIn()) return false;
    if ($quantity < 1) return removeFromCart($pdo, $cartItemId);

    $cartId = getOrCreateCartSession($pdo);
    if (!$cartId) return false;

    $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_session_id = ?');
    $stmt->execute([$quantity, $cartItemId, $cartId]);
    return $stmt->rowCount() > 0;
}
