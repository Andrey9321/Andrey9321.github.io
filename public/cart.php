<?php
/**
 * Страница корзины
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cart.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'remove' && isset($_POST['item_id'])) {
        removeFromCart($pdo, (int) $_POST['item_id']);
        redirect('cart.php');
    }
    if ($action === 'update' && isset($_POST['item_id'], $_POST['quantity'])) {
        updateCartItemQuantity($pdo, (int) $_POST['item_id'], (int) $_POST['quantity']);
        redirect('cart.php');
    }
}

$cartItems = getCartItems($pdo);

// Обновляем размеры для товаров, у которых размер не указан, но требуется
foreach ($cartItems as &$item) {
    if (empty($item['size']) || trim($item['size']) === '') {
        // Проверяем, требуется ли размер для этого товара
        $sizeCheckStmt = $pdo->prepare('
            SELECT p.size_chart_id, sc.chart_data
            FROM products p
            LEFT JOIN size_charts sc ON sc.id = p.size_chart_id AND sc.is_active = 1
            WHERE p.id = ?
        ');
        $sizeCheckStmt->execute([$item['product_id']]);
        $sizeCheck = $sizeCheckStmt->fetch();
        
        // Если у товара есть размерная сетка, но размер не сохранен, используем размер по умолчанию
        if ($sizeCheck && $sizeCheck['size_chart_id'] && $sizeCheck['chart_data']) {
            $chartData = json_decode($sizeCheck['chart_data'], true);
            if ($chartData && isset($chartData['rows']) && !empty($chartData['rows'])) {
                // Определяем размер по умолчанию
                $availableSizes = [];
                foreach ($chartData['rows'] as $row) {
                    if (!empty($row[0])) {
                        $availableSizes[] = $row[0];
                    }
                }
                if (!empty($availableSizes)) {
                    $defaultSize = in_array('S', $availableSizes) ? 'S' : $availableSizes[0];
                    
                    // Обновляем размер в корзине
                    $updateSizeStmt = $pdo->prepare('UPDATE cart_items SET size = ? WHERE id = ?');
                    $updateSizeStmt->execute([$defaultSize, $item['id']]);
                    $item['size'] = $defaultSize;
                }
            }
        }
    }
}
unset($item); // Разрываем ссылку

$pageTitle = 'Корзина — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="cart-page">
    <div class="cart-container">
        <h1 class="cart-title">Корзина</h1>

        <?php if (empty($cartItems)): ?>
            <p class="cart-empty">
                <i class="fas fa-shopping-cart"></i><br>
                Ваша корзина пуста
            </p>
            <a href="index.php" class="cart-continue-btn">Продолжить покупки</a>
        <?php else: ?>
            <div class="cart-items-list">
                <?php foreach ($cartItems as $item): ?>
                    <?php 
                    $itemTotal = $item['price'] * $item['quantity'];
                    // Используем размер из массива (уже обновлен в цикле выше)
                    $itemSize = isset($item['size']) ? trim($item['size']) : '';
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php
                            $productUrl = 'product.php?id=' . $item['product_id'];
                            if (!empty($itemSize)) {
                                $productUrl .= '&size=' . urlencode($itemSize);
                            }
                            ?>
                            <a href="<?= $productUrl ?>">
                                <img src="<?= e($item['image_path'] ?: 'images/logo.png') ?>" alt="<?= e($item['product_name']) ?>">
                            </a>
                        </div>
                        <div class="cart-item-info">
                            <h3 class="cart-item-name">
                                <a href="<?= $productUrl ?>" class="cart-item-link"><?= e($item['product_name']) ?></a>
                            </h3>
                            <?php if (!empty($itemSize)): ?>
                                <p class="cart-item-size">Размер: <strong><?= e($itemSize) ?></strong></p>
                            <?php endif; ?>
                            <p class="cart-item-price"><?= (int) $item['price'] ?> BYN × <?= (int) $item['quantity'] ?></p>
                            <form method="POST" class="cart-item-form">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <label>
                                    Кол-во:
                                    <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" class="cart-quantity-input">
                                </label>
                                <button type="submit" class="cart-update-btn">Обновить</button>
                            </form>
                        </div>
                        <div class="cart-item-total">
                            <?= (int) $itemTotal ?> BYN
                        </div>
                        <form method="POST" class="cart-item-remove">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="cart-remove-btn" title="Удалить"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <p class="cart-total">Итого: <strong><?= (int) array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems)) ?> BYN</strong></p>
                <a href="index.php" class="cart-continue-btn">Продолжить покупки</a>
                <a href="checkout.php" class="cart-checkout-btn">Оформить заказ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
