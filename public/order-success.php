<?php
/**
 * Страница успешного оформления заказа
 */

require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['order_success'])) {
    redirect('index.php');
}

$orderData = $_SESSION['order_success'];
unset($_SESSION['order_success']);

// Получаем информацию о товарах из заказа для предложения оставить отзыв
$orderProducts = [];
if (!empty($orderData['product_ids'])) {
    $placeholders = str_repeat('?,', count($orderData['product_ids']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, name, slug FROM products WHERE id IN ($placeholders) AND is_active = 1");
    $stmt->execute($orderData['product_ids']);
    $orderProducts = $stmt->fetchAll();
}

$pageTitle = 'Заказ оформлен — MedForma';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="order-success-page">
    <div class="order-success-container">
        <div class="order-success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="order-success-title">Заказ успешно оформлен!</h1>
        <p class="order-success-message">
            Благодарим вас за заказ в интернет-магазине MedForma.
        </p>
        
        <div class="order-success-info">
            <p><strong>Номер заказа:</strong> <?= e($orderData['order_number']) ?></p>
            <p><strong>Сумма заказа:</strong> <?= (int) $orderData['total'] ?> BYN</p>
        </div>
        
        <p class="order-success-email">
            На ваш email отправлено письмо с деталями заказа.
        </p>
        
        <?php if (!empty($orderProducts)): ?>
        <div class="order-success-review-section">
            <h2 class="order-success-review-title">
                <i class="fas fa-star"></i> Оставьте отзыв о товарах
            </h2>
            <p class="order-success-review-text">
                Поделитесь своим мнением о приобретенных товарах. Ваш отзыв поможет другим покупателям!
            </p>
            <div class="order-success-review-products">
                <?php foreach ($orderProducts as $product): ?>
                    <div class="order-success-review-product">
                        <a href="product.php?<?= $product['slug'] ? 'slug=' . e($product['slug']) : 'id=' . $product['id'] ?>" class="order-success-review-link">
                            <i class="fas fa-comment"></i>
                            <span><?= e($product['name']) ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="order-success-actions">
            <a href="index.php" class="order-success-btn">Вернуться на главную</a>
            <a href="profile.php" class="order-success-btn order-success-btn-secondary">Мои заказы</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
