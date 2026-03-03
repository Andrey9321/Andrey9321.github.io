<?php
/**
 * Профиль пользователя
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$userId = (int) $_SESSION['user_id'];

// Определяем активную вкладку
$activeTab = $_GET['tab'] ?? 'profile';

// Обработка обновления телефона
$phoneUpdateMessage = null;
$phoneUpdateError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_phone'])) {
    $newPhone = trim($_POST['phone'] ?? '');
    
    if (!empty($newPhone)) {
        // Базовая валидация телефона
        $phoneDigits = preg_replace('/\D/', '', $newPhone);
        if (strlen($phoneDigits) >= 9) {
            try {
                $stmt = $pdo->prepare('UPDATE users SET phone = ? WHERE id = ?');
                $stmt->execute([$newPhone, $userId]);
                $phoneUpdateMessage = 'Номер телефона успешно обновлен';
                // Обновляем данные в сессии
                $_SESSION['user']['phone'] = $newPhone;
                // Перезагружаем данные из БД для отображения
                $stmt = $pdo->prepare('SELECT first_name, last_name, email, phone, created_at FROM users WHERE id = ?');
                $stmt->execute([$userId]);
                $userData = $stmt->fetch();
            } catch (Exception $e) {
                $phoneUpdateError = 'Ошибка при обновлении телефона';
                error_log('Phone update error: ' . $e->getMessage());
            }
        } else {
            $phoneUpdateError = 'Некорректный номер телефона';
        }
    } else {
        $phoneUpdateError = 'Введите номер телефона';
    }
}

// Загружаем полные данные из БД
$stmt = $pdo->prepare('SELECT first_name, last_name, email, phone, created_at FROM users WHERE id = ?');
$stmt->execute([$userId]);
$userData = $stmt->fetch();

if (!$userData) {
    session_destroy();
    redirect('login.php');
}

// Функция для получения статуса заказа на русском
function getOrderStatusText($status) {
    $statuses = [
        'new' => 'Новый',
        'confirmed' => 'Подтвержден',
        'processing' => 'В обработке',
        'shipped' => 'В пути',
        'delivered' => 'Получен',
        'cancelled' => 'Отменен',
        'refunded' => 'Возвращен'
    ];
    return $statuses[$status] ?? $status;
}

// Загружаем заказы пользователя
$orders = [];
if ($activeTab === 'orders') {
    $stmt = $pdo->prepare('
        SELECT 
            o.id,
            o.order_number,
            o.status,
            o.payment_status,
            o.total,
            o.currency,
            o.created_at,
            COUNT(oi.id) as items_count
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ');
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();
    
    // Загружаем товары для каждого заказа
    foreach ($orders as &$order) {
        $stmt = $pdo->prepare('
            SELECT 
                oi.product_name,
                oi.quantity,
                oi.price,
                oi.total,
                p.slug,
                (SELECT path FROM product_images WHERE product_id = oi.product_id ORDER BY is_main DESC LIMIT 1) as image_path
            FROM order_items oi
            LEFT JOIN products p ON p.id = oi.product_id
            WHERE oi.order_id = ?
        ');
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll();
    }
    unset($order);
}

$pageTitle = 'Профиль — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>
<style>.main-content { margin-top: 0 !important; } body { overflow-x: hidden; }</style>

<div class="profile-page auth-page">
    <!-- Декоративные элементы фона -->
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-bg-circle"></div>
    <div class="auth-floating-icons">
        <i class="fas fa-plus auth-floating-icon"></i>
        <i class="fas fa-heartbeat auth-floating-icon"></i>
        <i class="fas fa-stethoscope auth-floating-icon"></i>
        <i class="fas fa-user-md auth-floating-icon"></i>
        <i class="fas fa-medkit auth-floating-icon"></i>
        <i class="fas fa-hospital auth-floating-icon"></i>
        <i class="fas fa-pills auth-floating-icon"></i>
        <i class="fas fa-tshirt auth-floating-icon"></i>
    </div>

    <div class="profile-container">
        <h1 class="profile-title">Мой профиль</h1>

        <!-- Вкладки -->
        <div class="profile-tabs">
            <a href="?tab=profile" class="profile-tab <?= $activeTab === 'profile' ? 'active' : '' ?>">
                <i class="fas fa-user"></i> Профиль
            </a>
            <a href="?tab=orders" class="profile-tab <?= $activeTab === 'orders' ? 'active' : '' ?>">
                <i class="fas fa-shopping-bag"></i> Мои заказы
            </a>
        </div>

        <!-- Контент вкладки "Профиль" -->
        <?php if ($activeTab === 'profile'): ?>
        
        <?php if ($phoneUpdateMessage): ?>
            <div class="profile-alert profile-alert-success">
                <?= e($phoneUpdateMessage) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($phoneUpdateError): ?>
            <div class="profile-alert profile-alert-error">
                <?= e($phoneUpdateError) ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-info">
            <div class="profile-row">
                <span class="profile-label"><i class="fas fa-user"></i> Имя:</span>
                <span class="profile-value"><?= e($userData['first_name']) ?></span>
            </div>
            <div class="profile-row">
                <span class="profile-label"><i class="fas fa-user"></i> Фамилия:</span>
                <span class="profile-value"><?= e($userData['last_name']) ?></span>
            </div>
            <div class="profile-row">
                <span class="profile-label"><i class="fas fa-envelope"></i> Email:</span>
                <span class="profile-value"><?= e($userData['email']) ?></span>
            </div>
            <div class="profile-row">
                <span class="profile-label"><i class="fas fa-phone"></i> Телефон:</span>
                <span class="profile-value">
                    <?php if (!empty($userData['phone'])): ?>
                        <span style="color: #28a745; font-weight: 600;"><?= e($userData['phone']) ?></span>
                    <?php else: ?>
                        <span style="color: #999; font-style: italic;">Не указан</span>
                    <?php endif; ?>
                </span>
            </div>
            <div class="profile-row">
                <span class="profile-label"><i class="fas fa-calendar"></i> Дата регистрации:</span>
                <span class="profile-value"><?= date('d.m.Y', strtotime($userData['created_at'])) ?></span>
            </div>
        </div>
        
        <!-- Форма редактирования телефона -->
        <div class="profile-phone-edit">
            <h3><?= empty($userData['phone']) ? 'Добавить номер телефона' : 'Изменить номер телефона' ?></h3>
            <form method="POST" class="profile-phone-form">
                <div class="profile-phone-field">
                    <input type="tel" 
                           id="profile_phone" 
                           name="phone" 
                           value="<?= e($userData['phone'] ?? '') ?>" 
                           placeholder="+375(XX)-XXX-XX-XX"
                           class="profile-phone-input"
                           required>
                    <button type="submit" name="update_phone" class="profile-phone-btn">
                        <i class="fas fa-save"></i> <?= empty($userData['phone']) ? 'Добавить' : 'Сохранить изменения' ?>
                    </button>
                </div>
            </form>
        </div>

        <div class="profile-actions">
            <a href="cart.php" class="profile-btn profile-btn-cart">
                <i class="fas fa-shopping-cart"></i> Корзина
            </a>
            <a href="logout.php" class="profile-btn profile-btn-logout">
                <i class="fas fa-sign-out-alt"></i> Выйти из аккаунта
            </a>
        </div>
        <?php endif; ?>

        <!-- Контент вкладки "Мои заказы" -->
        <?php if ($activeTab === 'orders'): ?>
        <div class="orders-section">
            <?php if (empty($orders)): ?>
                <div class="orders-empty">
                    <i class="fas fa-shopping-bag"></i>
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" class="btn-primary">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php 
                    $statusSteps = ['new', 'confirmed', 'processing', 'shipped', 'delivered'];
                    $statusIcons = [
                        'new' => 'fa-clipboard-list',
                        'confirmed' => 'fa-check-circle',
                        'processing' => 'fa-cogs',
                        'shipped' => 'fa-truck',
                        'delivered' => 'fa-box-open',
                    ];
                    $statusLabels = [
                        'new' => 'Новый',
                        'confirmed' => 'Подтверждён',
                        'processing' => 'Обработка',
                        'shipped' => 'В пути',
                        'delivered' => 'Получен',
                    ];
                    ?>
                    <?php foreach ($orders as $order): ?>
                    <?php
                        $isCancelled = in_array($order['status'], ['cancelled', 'refunded']);
                        $currentStepIndex = array_search($order['status'], $statusSteps);
                        if ($currentStepIndex === false) $currentStepIndex = -1;
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-number">
                                <strong>Заказ №<?= e($order['order_number']) ?></strong>
                                <span class="order-date"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span>
                            </div>
                            <div class="order-status">
                                <span class="status-badge status-<?= $order['status'] ?>">
                                    <?= getOrderStatusText($order['status']) ?>
                                </span>
                            </div>
                        </div>

                        <?php if ($isCancelled): ?>
                        <div class="order-cancelled-notice">
                            <i class="fas fa-times-circle"></i>
                            <span>Заказ <?= $order['status'] === 'cancelled' ? 'отменён' : 'возвращён' ?></span>
                        </div>
                        <?php else: ?>
                        <div class="order-progress">
                            <?php foreach ($statusSteps as $i => $step): ?>
                            <?php
                                $isCompleted = $i <= $currentStepIndex;
                                $isCurrent = $i === $currentStepIndex;
                                $stepClass = $isCompleted ? 'completed' : '';
                                if ($isCurrent) $stepClass .= ' current';
                            ?>
                            <div class="progress-step <?= $stepClass ?>">
                                <div class="progress-icon">
                                    <i class="fas <?= $statusIcons[$step] ?>"></i>
                                </div>
                                <span class="progress-label"><?= $statusLabels[$step] ?></span>
                                <?php if ($i < count($statusSteps) - 1): ?>
                                <div class="progress-line <?= $i < $currentStepIndex ? 'completed' : '' ?>"></div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="order-items">
                            <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item">
                                <?php if ($item['image_path']): ?>
                                <div class="order-item-image">
                                    <img src="<?= e($item['image_path']) ?>" alt="<?= e($item['product_name']) ?>">
                                </div>
                                <?php endif; ?>
                                <div class="order-item-info">
                                    <div class="order-item-name">
                                        <?php if ($item['slug']): ?>
                                            <a href="product.php?slug=<?= e($item['slug']) ?>"><?= e($item['product_name']) ?></a>
                                        <?php else: ?>
                                            <?= e($item['product_name']) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-item-details">
                                        <span>Количество: <?= $item['quantity'] ?></span>
                                        <span>Цена: <?= number_format($item['price'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                                    </div>
                                </div>
                                <div class="order-item-total">
                                    <?= number_format($item['total'], 0, ',', ' ') ?> <?= $order['currency'] ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="order-footer">
                            <div class="order-total">
                                <strong>Итого: <?= number_format($order['total'], 0, ',', ' ') ?> <?= $order['currency'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
