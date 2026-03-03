<?php
/**
 * Админ-панель - Управление заказами
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : null;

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

// Обработка изменения статуса заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && $orderId) {
    $newStatus = $_POST['status'] ?? '';
    $validStatuses = ['new', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'];
    
    if (in_array($newStatus, $validStatuses)) {
        try {
            $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $stmt->execute([$newStatus, $orderId]);
            redirect('orders.php?action=view&id=' . $orderId . '&updated=1');
        } catch (Exception $e) {
            $error = 'Ошибка при обновлении статуса: ' . $e->getMessage();
        }
    }
}

// Просмотр деталей заказа
if ($action === 'view' && $orderId) {
    $stmt = $pdo->prepare('
        SELECT o.*, u.email as user_email
        FROM orders o
        LEFT JOIN users u ON u.id = o.user_id
        WHERE o.id = ?
    ');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    
    if (!$order) {
        redirect('orders.php');
    }
    
    // Загружаем товары заказа
    $stmt = $pdo->prepare('
        SELECT 
            oi.*,
            p.slug,
            (SELECT path FROM product_images WHERE product_id = oi.product_id ORDER BY is_main DESC LIMIT 1) as image_path
        FROM order_items oi
        LEFT JOIN products p ON p.id = oi.product_id
        WHERE oi.order_id = ?
    ');
    $stmt->execute([$orderId]);
    $orderItems = $stmt->fetchAll();
}

// Список заказов
if ($action === 'list' || !$action) {
    $statusFilter = $_GET['status'] ?? '';
    $search = $_GET['search'] ?? '';
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    $where = [];
    $params = [];
    
    if ($statusFilter) {
        $where[] = 'o.status = ?';
        $params[] = $statusFilter;
    }
    
    if ($search) {
        $where[] = '(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_email LIKE ?)';
        $searchParam = "%{$search}%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $stmt = $pdo->prepare("
        SELECT 
            o.id,
            o.order_number,
            o.status,
            o.payment_status,
            o.total,
            o.currency,
            o.customer_name,
            o.customer_email,
            o.created_at,
            COUNT(oi.id) as items_count
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id
        {$whereClause}
        GROUP BY o.id
        ORDER BY o.created_at DESC
        LIMIT {$perPage} OFFSET {$offset}
    ");
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
    
    // Общее количество
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders o {$whereClause}");
    $stmt->execute($params);
    $total = $stmt->fetch()['count'];
    $totalPages = ceil($total / $perPage);
    
    // Статистика по статусам
    $stmt = $pdo->query('
        SELECT status, COUNT(*) as count 
        FROM orders 
        GROUP BY status
    ');
    $statusStats = [];
    while ($row = $stmt->fetch()) {
        $statusStats[$row['status']] = $row['count'];
    }
}

$pageTitle = 'Управление заказами — Админ-панель';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Продажи</h1>
                <p class="admin-breadcrumb"><a href="index.php">Главная</a> &gt; <a href="orders.php">Заказы</a></p>
            </div>
            <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Назад</a>
        </div>

        <?php if ($action === 'list' || !$action): ?>
            <!-- Список заказов -->
            <?php if (isset($_GET['updated'])): ?>
                <div class="admin-alert admin-alert-success">Статус заказа успешно обновлен</div>
            <?php endif; ?>
            
            <!-- Фильтры и поиск -->
            <div class="admin-toolbar">
                <form method="GET" class="admin-search">
                    <input type="text" name="search" placeholder="Поиск по номеру, имени, email..." 
                           value="<?= e($search) ?>" class="admin-search-input">
                    <button type="submit" class="admin-search-btn"><i class="fas fa-search"></i></button>
                </form>
                <a href="export_orders.php" class="action-btn action-btn-excel" title="Скачать все заказы в Excel">
                    <i class="fas fa-file-excel"></i> Сформировать отчёт
                </a>
            </div>
            
            <!-- Статистика по статусам -->
            <div class="status-filters">
                <a href="?status=" class="status-filter <?= !$statusFilter ? 'active' : '' ?>">
                    Все заказы
                    <span class="filter-count"><?= array_sum($statusStats) ?></span>
                </a>
                <a href="?status=new" class="status-filter <?= $statusFilter === 'new' ? 'active' : '' ?>">
                    Новые
                    <span class="filter-count"><?= $statusStats['new'] ?? 0 ?></span>
                </a>
                <a href="?status=confirmed" class="status-filter <?= $statusFilter === 'confirmed' ? 'active' : '' ?>">
                    Подтвержденные
                    <span class="filter-count"><?= $statusStats['confirmed'] ?? 0 ?></span>
                </a>
                <a href="?status=processing" class="status-filter <?= $statusFilter === 'processing' ? 'active' : '' ?>">
                    В обработке
                    <span class="filter-count"><?= $statusStats['processing'] ?? 0 ?></span>
                </a>
                <a href="?status=shipped" class="status-filter <?= $statusFilter === 'shipped' ? 'active' : '' ?>">
                    В пути
                    <span class="filter-count"><?= $statusStats['shipped'] ?? 0 ?></span>
                </a>
                <a href="?status=delivered" class="status-filter <?= $statusFilter === 'delivered' ? 'active' : '' ?>">
                    Получены
                    <span class="filter-count"><?= $statusStats['delivered'] ?? 0 ?></span>
                </a>
            </div>

            <div class="admin-section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Номер заказа</th>
                            <th>Клиент</th>
                            <th>Email</th>
                            <th>Товаров</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px;">
                                    Заказы не найдены
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td data-label="Номер заказа">
                                    <strong><?= e($order['order_number']) ?></strong>
                                </td>
                                <td data-label="Клиент"><?= e($order['customer_name']) ?></td>
                                <td data-label="Email"><?= e($order['customer_email']) ?></td>
                                <td data-label="Товаров"><?= $order['items_count'] ?></td>
                                <td data-label="Сумма">
                                    <strong><?= number_format($order['total'], 0, ',', ' ') ?> <?= $order['currency'] ?></strong>
                                </td>
                                <td data-label="Статус">
                                    <span class="status-badge status-<?= $order['status'] ?>">
                                        <?= getOrderStatusText($order['status']) ?>
                                    </span>
                                </td>
                                <td data-label="Дата"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                                <td data-label="Действия">
                                    <a href="?action=view&id=<?= $order['id'] ?>" class="btn-small btn-view">
                                        <i class="fas fa-eye"></i> Просмотр
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if ($totalPages > 1): ?>
                    <div class="admin-pagination">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?page=<?= $i ?>&status=<?= urlencode($statusFilter) ?>&search=<?= urlencode($search) ?>" 
                               class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($action === 'view' && $order): ?>
            <!-- Детали заказа -->
            <?php if (isset($_GET['updated'])): ?>
                <div class="admin-alert admin-alert-success">Статус заказа успешно обновлен</div>
            <?php endif; ?>
            
            <div class="admin-section">
                <div class="order-details-header">
                    <div>
                        <h2>Заказ №<?= e($order['order_number']) ?></h2>
                        <p class="order-date">Дата создания: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="order-status-current">
                        <span class="status-badge status-<?= $order['status'] ?>">
                            <?= getOrderStatusText($order['status']) ?>
                        </span>
                    </div>
                </div>
                
                <!-- Изменение статуса -->
                <div class="order-status-change">
                    <form method="POST" class="status-form">
                        <label for="status">Изменить статус:</label>
                        <select name="status" id="status" class="status-select">
                            <option value="new" <?= $order['status'] === 'new' ? 'selected' : '' ?>>Новый</option>
                            <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Подтвержден</option>
                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>В обработке</option>
                            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>В пути</option>
                            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Получен</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                        </select>
                        <button type="submit" name="update_status" class="btn-primary">
                            <i class="fas fa-save"></i> Сохранить
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Информация о клиенте -->
            <div class="admin-section">
                <h3><i class="fas fa-user"></i> Информация о клиенте</h3>
                <div class="order-info-grid">
                    <div class="info-item">
                        <span class="info-label">Имя:</span>
                        <span class="info-value"><?= e($order['customer_name']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?= e($order['customer_email']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Телефон:</span>
                        <span class="info-value"><?= e($order['customer_phone']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Адрес доставки:</span>
                        <span class="info-value"><?= e($order['shipping_address']) ?></span>
                    </div>
                    <?php if ($order['comment']): ?>
                    <div class="info-item info-item-full">
                        <span class="info-label">Комментарий:</span>
                        <span class="info-value"><?= e($order['comment']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Товары заказа -->
            <div class="admin-section">
                <h3><i class="fas fa-box"></i> Товары в заказе</h3>
                <div class="order-items-list">
                    <?php foreach ($orderItems as $item): ?>
                    <div class="order-item-detail">
                        <?php if ($item['image_path']): ?>
                        <div class="order-item-image">
                            <?php 
                            // Исправляем путь к изображению для админ панели
                            $imagePath = $item['image_path'];
                            if (strpos($imagePath, 'images/') === 0) {
                                $imagePath = '../' . $imagePath;
                            } elseif (strpos($imagePath, '/') !== 0 && strpos($imagePath, 'http') !== 0) {
                                $imagePath = '../images/' . $imagePath;
                            }
                            ?>
                            <img src="<?= e($imagePath) ?>" alt="<?= e($item['product_name']) ?>">
                        </div>
                        <?php endif; ?>
                        <div class="order-item-info">
                            <div class="order-item-name">
                                <?php if ($item['slug']): ?>
                                    <a href="../product.php?slug=<?= e($item['slug']) ?>"><?= e($item['product_name']) ?></a>
                                <?php else: ?>
                                    <?= e($item['product_name']) ?>
                                <?php endif; ?>
                            </div>
                            <?php if ($item['product_sku']): ?>
                            <div class="order-item-sku">Артикул: <?= e($item['product_sku']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="order-item-quantity">
                            <span class="quantity-label">Количество:</span>
                            <span class="quantity-value"><?= $item['quantity'] ?></span>
                        </div>
                        <div class="order-item-price">
                            <span class="price-label">Цена:</span>
                            <span class="price-value"><?= number_format($item['price'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                        </div>
                        <div class="order-item-total">
                            <span class="total-label">Итого:</span>
                            <span class="total-value"><?= number_format($item['total'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-total-section">
                    <div class="total-row">
                        <span>Подытог:</span>
                        <span><?= number_format($order['subtotal'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                    <div class="total-row">
                        <span>Скидка:</span>
                        <span>-<?= number_format($order['discount'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($order['shipping_cost'] > 0): ?>
                    <div class="total-row">
                        <span>Доставка:</span>
                        <span><?= number_format($order['shipping_cost'], 0, ',', ' ') ?> <?= $order['currency'] ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="total-row total-final">
                        <span><strong>Итого:</strong></span>
                        <span><strong><?= number_format($order['total'], 0, ',', ' ') ?> <?= $order['currency'] ?></strong></span>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="orders.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Назад к списку
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

    </main>
    </div><!-- .admin-layout -->
</body>
</html>
