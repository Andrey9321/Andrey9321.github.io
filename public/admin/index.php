<?php
/**
 * Админ-панель - Главная страница
 */

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$pageTitle = 'Админ-панель — MedForma';
require_once __DIR__ . '/../../includes/header.php';

// Статистика
$stats = [];

// Количество товаров
$stmt = $pdo->query('SELECT COUNT(*) as count FROM products');
$stats['products'] = $stmt->fetch()['count'];

// Количество заказов
$stmt = $pdo->query('SELECT COUNT(*) as count FROM orders');
$stats['orders'] = $stmt->fetch()['count'];

// Количество пользователей
$stmt = $pdo->query('SELECT COUNT(*) as count FROM users WHERE role = "customer"');
$stats['customers'] = $stmt->fetch()['count'];

// Новые заказы за сегодня
$stmt = $pdo->query('SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()');
$stats['orders_today'] = $stmt->fetch()['count'];

// Последние заказы
$stmt = $pdo->prepare('
    SELECT o.id, o.order_number, o.status, o.total, o.currency, o.created_at, o.customer_name
    FROM orders o
    ORDER BY o.created_at DESC
    LIMIT 5
');
$stmt->execute();
$recentOrders = $stmt->fetchAll();
?>

<div class="admin-page">
    <div class="admin-container">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-title">Панель управления</h1>
                <p class="admin-breadcrumb"><a href="index.php">Главная</a></p>
            </div>
        </div>
        <div class="admin-welcome">
            <div class="welcome-content">
                <h2 class="admin-title" style="font-size: 20px;">Добро пожаловать в админ-панель</h2>
                <p class="admin-subtitle">Управляйте товарами, заказами и настройками магазина</p>
            </div>
            <div class="welcome-icon" style="font-size: 48px; opacity: 0.3;">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>

        <!-- Статистика -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['products'] ?></div>
                    <div class="stat-label">Товаров</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['orders'] ?></div>
                    <div class="stat-label">Заказов</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['customers'] ?></div>
                    <div class="stat-label">Покупателей</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['orders_today'] ?></div>
                    <div class="stat-label">Заказов сегодня</div>
                </div>
            </div>
        </div>

        <!-- Быстрые действия -->
        <div class="admin-actions">
            <h2 class="admin-section-title">Быстрые действия</h2>
            <div class="action-buttons">
                <a href="products.php" class="action-btn">
                    <i class="fas fa-box"></i>
                    <span>Управление товарами</span>
                </a>
                <a href="products.php?action=add" class="action-btn action-btn-accent">
                    <i class="fas fa-plus"></i>
                    <span>Добавить товар</span>
                </a>
                <a href="orders.php" class="action-btn">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Управление заказами</span>
                </a>
                <a href="../index.php" class="action-btn action-btn-outline">
                    <i class="fas fa-home"></i>
                    <span>На сайт</span>
                </a>
            </div>
        </div>

        <!-- Последние заказы -->
        <div class="admin-section">
            <div class="admin-section-header">
                <h2 class="admin-section-title">Последние заказы</h2>
                <div class="admin-section-actions">
                    <a href="export_orders.php" class="action-btn action-btn-excel" title="Скачать отчёт в Excel">
                        <i class="fas fa-file-excel"></i> Сформировать отчёт
                    </a>
                    <a href="orders.php" class="admin-link">Посмотреть все <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php if (empty($recentOrders)): ?>
                <p>Заказов пока нет</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Номер заказа</th>
                            <th>Клиент</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td data-label="Номер заказа"><?= e($order['order_number']) ?></td>
                            <td data-label="Клиент"><?= e($order['customer_name']) ?></td>
                            <td data-label="Сумма"><?= number_format($order['total'], 0, ',', ' ') ?> <?= $order['currency'] ?></td>
                            <td data-label="Статус">
                                <span class="status-badge status-<?= $order['status'] ?>">
                                    <?php
                                    $statuses = [
                                        'new' => 'Новый',
                                        'confirmed' => 'Подтвержден',
                                        'processing' => 'В обработке',
                                        'shipped' => 'В пути',
                                        'delivered' => 'Получен',
                                        'cancelled' => 'Отменен'
                                    ];
                                    echo $statuses[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </td>
                            <td data-label="Дата"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            <td data-label="Действия">
                                <a href="orders.php?id=<?= $order['id'] ?>" class="btn-small btn-view">
                                    <i class="fas fa-eye"></i> Просмотр
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

    </main>
    </div><!-- .admin-layout -->
</body>
</html>
