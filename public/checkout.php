<?php
/**
 * Страница оформления заказа
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cart.php';
require_once __DIR__ . '/../includes/mail.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Проверяем, есть ли прямой заказ (buy now) или товары в корзине
$cartItems = [];
$isDirectOrder = false;

if (isset($_SESSION['direct_order']) && !empty($_SESSION['direct_order']['items'])) {
    // Прямой заказ (buy now) - товар не в корзине
    $cartItems = $_SESSION['direct_order']['items'];
    $isDirectOrder = true;
} else {
    // Обычный заказ из корзины
    $cartItems = getCartItems($pdo);
}

if (empty($cartItems)) {
    redirect('cart.php');
}

$user = getCurrentUser();

// Если телефон не в сессии, загружаем из БД
$userPhone = $user['phone'] ?? '';
if (empty($userPhone)) {
    $phoneStmt = $pdo->prepare('SELECT phone FROM users WHERE id = ?');
    $phoneStmt->execute([(int) $_SESSION['user_id']]);
    $userPhone = $phoneStmt->fetchColumn() ?: '';
}

$errors = [];
$data = [
    'customer_name' => trim($user['first_name'] . ' ' . $user['last_name']),
    'customer_email' => $user['email'],
    'customer_phone' => $userPhone,
    'shipping_address' => '',
    'comment' => '',
    'payment_method' => 'cash',
];

// Обработка формы заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['customer_name'] = trim($_POST['customer_name'] ?? '');
    $data['customer_email'] = trim($_POST['customer_email'] ?? '');
    $data['customer_phone'] = trim($_POST['customer_phone'] ?? '');
    $data['shipping_address'] = trim($_POST['shipping_address'] ?? '');
    $data['comment'] = trim($_POST['comment'] ?? '');
    $data['payment_method'] = $_POST['payment_method'] ?? 'cash';
    
    // Валидация
    if (empty($data['customer_name'])) {
        $errors[] = 'Введите ваше имя';
    }
    
    if (empty($data['customer_email'])) {
        $errors[] = 'Введите email';
    } elseif (!filter_var($data['customer_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }
    
    if (empty($data['customer_phone'])) {
        $errors[] = 'Введите телефон';
    }
    
    if (empty($data['shipping_address'])) {
        $errors[] = 'Введите адрес доставки';
    }
    
    if (empty($errors)) {
        // Вычисляем суммы
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems));
        $discount = 0;
        $shippingCost = 0;
        $total = $subtotal + $shippingCost - $discount;
        
        // Генерируем номер заказа
        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        // Проверяем уникальность номера заказа
        $stmt = $pdo->prepare('SELECT id FROM orders WHERE order_number = ?');
        $stmt->execute([$orderNumber]);
        if ($stmt->fetch()) {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }
        
        // Проверяем наличие колонки size в order_items ДО транзакции
        $hasSizeColumn = false;
        try {
            $checkColumn = $pdo->query("SHOW COLUMNS FROM order_items LIKE 'size'");
            $hasSizeColumn = $checkColumn->rowCount() > 0;
        } catch (PDOException $e) {
            $hasSizeColumn = false;
        }
        
        if (!$hasSizeColumn) {
            try {
                $pdo->exec("ALTER TABLE order_items ADD COLUMN size VARCHAR(50) DEFAULT NULL AFTER product_sku");
                $hasSizeColumn = true;
            } catch (PDOException $e) {
                // Колонка может уже существовать
                $hasSizeColumn = true;
            }
        }
        
        try {
            $pdo->beginTransaction();
            
            // Создаем заказ
            $stmt = $pdo->prepare('
                INSERT INTO orders (
                    user_id, order_number, status, payment_status, payment_method,
                    subtotal, discount, shipping_cost, total, currency,
                    customer_name, customer_email, customer_phone, shipping_address, comment
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            
            $stmt->execute([
                $user['id'],
                $orderNumber,
                'new',
                'pending',
                $data['payment_method'],
                $subtotal,
                $discount,
                $shippingCost,
                $total,
                'BYN',
                $data['customer_name'],
                $data['customer_email'],
                $data['customer_phone'],
                $data['shipping_address'],
                $data['comment'] ?: null,
            ]);
            
            $orderId = (int) $pdo->lastInsertId();
            
            // Добавляем товары заказа
            foreach ($cartItems as $item) {
                $itemTotal = $item['price'] * $item['quantity'];
                
                // Для прямого заказа используем данные из сессии, иначе получаем из БД
                if ($isDirectOrder) {
                    $productName = $item['product_name'] ?? 'Товар';
                    $productSku = $item['product_sku'] ?? null;
                } else {
                    $productStmt = $pdo->prepare('SELECT sku, name FROM products WHERE id = ?');
                    $productStmt->execute([$item['product_id']]);
                    $product = $productStmt->fetch();
                    $productName = $product['name'] ?? $item['product_name'] ?? 'Товар';
                    $productSku = $product['sku'] ?? null;
                }
                
                $itemSize = $item['size'] ?? null;
                
                $stmt = $pdo->prepare('
                    INSERT INTO order_items (
                        order_id, product_id, product_name, product_sku,
                        quantity, price, total, size
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ');
                
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $productName,
                    $productSku,
                    $item['quantity'],
                    $item['price'],
                    $itemTotal,
                    $itemSize
                ]);
            }
            
            // Очищаем корзину или сессию прямого заказа
            if ($isDirectOrder) {
                unset($_SESSION['direct_order']);
            } else {
                $cartId = getOrCreateCartSession($pdo);
                $stmt = $pdo->prepare('DELETE FROM cart_items WHERE cart_session_id = ?');
                $stmt->execute([$cartId]);
            }
            
            $pdo->commit();
            
            // Подготавливаем данные для email
            $orderData = [
                'order_number' => $orderNumber,
                'created_at' => date('Y-m-d H:i:s'),
                'total' => $total,
                'currency' => 'BYN',
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'items' => array_map(function($item) {
                    return [
                        'product_name' => $item['product_name'],
                        'quantity' => $item['quantity'],
                        'total' => $item['price'] * $item['quantity'],
                    ];
                }, $cartItems),
            ];
            
            // Сохраняем данные успешного заказа в сессию ДО отправки email
            $productIds = array_unique(array_column($cartItems, 'product_id'));
            
            $_SESSION['order_success'] = [
                'order_number' => $orderNumber,
                'total' => $total,
                'product_ids' => $productIds,
            ];
            
            // Отправляем email (не блокируем процесс при ошибке)
            try {
                sendOrderConfirmationEmail($data['customer_email'], $data['customer_name'], $orderData);
            } catch (\Throwable $emailErr) {
                error_log('Email send error: ' . $emailErr->getMessage());
            }
            
            redirect('order-success.php');
            
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Ошибка при оформлении заказа. Попробуйте позже.';
            error_log('Order creation error: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Оформление заказа — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="checkout-page">
    <div class="checkout-container">
        <h1 class="checkout-title">Оформление заказа</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="checkout-alert checkout-alert-error">
                <?= e(implode('<br>', $errors)) ?>
            </div>
        <?php endif; ?>
        
        <div class="checkout-content">
            <div class="checkout-form-section">
                <form method="POST" class="checkout-form">
                    <h2 class="checkout-section-title">Данные получателя</h2>
                    
                    <div class="checkout-field">
                        <label for="customer_name">ФИО *</label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="<?= e($data['customer_name']) ?>" required>
                    </div>
                    
                    <div class="checkout-field">
                        <label for="customer_email">Email *</label>
                        <input type="email" id="customer_email" name="customer_email" 
                               value="<?= e($data['customer_email']) ?>" required>
                    </div>
                    
                    <div class="checkout-field">
                        <label for="customer_phone">Телефон *</label>
                        <input type="tel" id="customer_phone" name="customer_phone" 
                               value="<?= e($data['customer_phone']) ?>" required 
                               placeholder="+375(XX)-XXX-XX-XX">
                    </div>
                    
                    <div class="checkout-field">
                        <label for="shipping_address">Адрес доставки *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" required
                                  placeholder="Город, улица, дом, квартира"><?= e($data['shipping_address']) ?></textarea>
                    </div>
                    
                    <h2 class="checkout-section-title">Способ оплаты</h2>
                    
                    <div class="checkout-field">
                        <label>
                            <input type="radio" name="payment_method" value="cash" 
                                   <?= $data['payment_method'] === 'cash' ? 'checked' : '' ?>>
                            Наличными при получении
                        </label>
                    </div>
                    
                    <div class="checkout-field">
                        <label>
                            <input type="radio" name="payment_method" value="card" 
                                   <?= $data['payment_method'] === 'card' ? 'checked' : '' ?>>
                            Банковской картой
                        </label>
                    </div>
                    
                    <div class="checkout-field">
                        <label for="comment">Комментарий к заказу</label>
                        <textarea id="comment" name="comment" rows="3"
                                  placeholder="Дополнительная информация для доставки"><?= e($data['comment']) ?></textarea>
                    </div>
                    
                    <button type="submit" class="checkout-submit-btn">Оформить заказ</button>
                </form>
            </div>
            
            <div class="checkout-summary-section">
                <h2 class="checkout-section-title">Ваш заказ</h2>
                <div class="checkout-items">
                    <?php foreach ($cartItems as $item): ?>
                        <?php $itemTotal = $item['price'] * $item['quantity']; ?>
                        <div class="checkout-item">
                            <div class="checkout-item-info">
                                <h3><?= e($item['product_name']) ?></h3>
                                <?php 
                                // Проверяем наличие размера
                                $itemSize = isset($item['size']) ? trim($item['size']) : '';
                                if (!empty($itemSize)): 
                                ?>
                                    <p class="checkout-item-size">Размер: <strong><?= e($itemSize) ?></strong></p>
                                <?php endif; ?>
                                <p><?= (int) $item['quantity'] ?> шт. × <?= (int) $item['price'] ?> BYN</p>
                            </div>
                            <div class="checkout-item-total">
                                <?= (int) $itemTotal ?> BYN
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="checkout-totals">
                    <div class="checkout-total-row">
                        <span>Товары:</span>
                        <span><?= (int) array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems)) ?> BYN</span>
                    </div>
                    <div class="checkout-total-row">
                        <span>Доставка:</span>
                        <span>0 BYN</span>
                    </div>
                    <div class="checkout-total-row checkout-total-final">
                        <span>Итого:</span>
                        <span><?= (int) array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cartItems)) ?> BYN</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
